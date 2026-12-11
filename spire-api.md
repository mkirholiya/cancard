# Spire Customer API Integration

This document describes how the customer-list sync imports customer records from Spire into the local `users` table. It does not create or modify records in Spire.

Implementation: [`app/Services/SpireService.php`](./app/Services/SpireService.php)

## Configuration

Set these values in the application's `.env` file:

| Variable | Purpose | Default |
| --- | --- | --- |
| `SPIRE_BASE_URL` | Spire API base URL, including the API version | `http://cloud.cancard.com:8443/api/v2` |
| `SPIRE_COMPANY` | Spire company identifier | `testcancard` |
| `SPIRE_AUTH_TOKEN` | Base64-encoded `username:password`; the value without the `Basic ` prefix | Empty |
| `SPIRE_TIMEOUT` | HTTP timeout in seconds | `30` |

Configure credentials in `.env`. Do not commit credentials. `SPIRE_AUTH_TOKEN` takes precedence; otherwise, the service builds the Basic authentication token from `SPIRE_USERNAME` and `SPIRE_PASSWORD`.

## Spire endpoint

The service sends an HTTP `GET` request to:

```text
{SPIRE_BASE_URL}/companies/{SPIRE_COMPANY}/customers/?start={start}&limit={limit}
```

Headers:

```text
Authorization: Basic <configured token>
Accept: application/json
```

The response is expected to be JSON with a `records` array. The service requests pages starting at `0`, incrementing `start` by the number of records returned, until a page contains fewer records than the configured page limit.

The fields used by the import include:

```json
{
  "id": 123,
  "customerNo": "CUST-001",
  "address": {
    "email": "billing@example.invalid",
    "contacts": [
      { "email": "contact@example.invalid" }
    ]
  }
}
```

`id` is stored in `users.customerno`; `customerNo` is stored in both `users.customer_id` and `users.username`. The primary address email is used for `users.email`, falling back to the first contact email if needed.

## Import behavior

The sync requests every customer (`limit=0`). If Spire reports a `count` larger than the records returned, the remaining records are fetched in pages of 1000. Each record is then handled as follows:

1. **Already linked** (Spire ID found in `users.customerno`): the Spire-owned columns (city, province, salesperson name/code, last invoice) are updated, but only when Spire's change date (the later of `modified` and `lastModified`) is newer than the local `updated_at`.
2. **Existing local customer with the same email** and no Spire link yet: the account is linked instead of duplicated. `customerno`, `customer_id`, `company` and the Spire columns are set. `username` is set to the customer number only if the account has no username and no other account uses that number; otherwise the username is left unchanged and the record is counted under `username_conflicts`.
3. **New customer**: a user is inserted with the customer number as `customer_id` and `username`, the Spire ID as `customerno`, the Spire name as `name` and `company`, the Spire columns, status `2` (pending) and the shared import password.

Customer numbers are compared case-insensitively, matching MySQL's unique index on `users.username`. Emails come from the address email or the first contact email. The first valid address is used when the field holds several addresses or free text. When a new customer has no valid email, or the email already belongs to an account that is linked to a different Spire customer, a placeholder `temp…@example.invalid` address is used. Rows still rejected by a unique index at insert time are counted as skipped.

The contact sync (`syncCustomerContacts`) later replaces a placeholder email with a real one from the customer's Spire contacts. It prefers billing contacts over shipping ones, and the "Main" contact first. An email is not used if another account already has it, or if several placeholder customers share it. The number replaced is returned as `emails_filled` in the contact sync stats.

Contacts are read from `/contacts/` (filtered to `address.linkType` = `CUST`, matched to users by `address.linkNo`) for a full sync, or from `/customers/{id}/contacts/` for one customer. Both are paged through, because Spire returns 10 records per page by default.

## Admin sync endpoint

The customer-list **Spire Sync** button calls:

```text
POST /admin/customer/sync-spire
```

This endpoint requires an authenticated admin with the `admin.customers.edit` permission and a valid Laravel CSRF token. It returns JSON containing `success`, `message`, and `stats`:

| Statistic | Meaning |
| --- | --- |
| `spire_records` | Number of records retrieved from Spire |
| `inserted` | Number of new local users inserted |
| `linked` | Existing local users (matched by email) linked to their Spire customer |
| `updated` | Linked users whose Spire columns were updated |
| `unchanged` | Linked users with no newer or changed Spire data |
| `username_conflicts` | Linked users whose username was left unchanged because it was already set or the customer number belongs to another account |
| `skipped` | Total skipped records |
| `duplicate_customerno` | Records whose Spire ID is already stored in `users.customerno` |
| `duplicate_customer_no` | Records whose Spire customer number is already used as a username |
| `missing_email` | New users imported with a placeholder email because Spire has no valid email |
| `duplicate_email` | New users imported with a placeholder email because their email is already taken |
| `invalid_records` | Records without a Spire ID or customer number |

Request failures and invalid API responses are logged and returned as an unsuccessful JSON response.
