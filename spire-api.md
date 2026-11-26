# Spire Customer API Integration

This document describes the Spire customer API calls used by the customer-number sync. The integration reads customer records from Spire and updates matching local customer records; it does not create or modify records in Spire.

Implementation: [`app/Services/SpireService.php`](./app/Services/SpireService.php)

## Configuration

Set these values in the application's `.env` file:

| Variable | Purpose | Default |
| --- | --- | --- |
| `SPIRE_BASE_URL` | Spire API base URL, including the API version | `http://cloud.cancard.com:8443/api/v2` |
| `SPIRE_COMPANY` | Spire company identifier | `testcancard` |
| `SPIRE_AUTH_TOKEN` | Base64-encoded `username:password`; the value without the `Basic ` prefix | Empty |
| `SPIRE_TIMEOUT` | HTTP timeout in seconds | `30` |
| `SPIRE_PAGE_LIMIT` | Number of customers requested per page | `100` |
| `SPIRE_USE_MOCK` | Read the local mock JSON instead of calling Spire | `true` |

When using the live API, set `SPIRE_USE_MOCK=false` and configure credentials in `.env`. Do not commit credentials. `SPIRE_AUTH_TOKEN` takes precedence; otherwise, the service builds the Basic authentication token from `SPIRE_USERNAME` and `SPIRE_PASSWORD`.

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

The fields used for matching are:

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

`id` is the Spire record ID; `customerNo` is the Spire customer number. The customer address email and contact emails are eligible for matching.

## Matching and local updates

The sync:

1. Normalizes email addresses by trimming whitespace and converting to lowercase.
2. Uses the primary address email before contact emails when an email appears in both.
3. Considers only local users with an email and no existing `customerno`.
4. Skips a match if that Spire `customerNo` is already assigned to another local user.
5. On a match, stores Spire `customerNo` in `users.customer_id`, Spire `id` in `users.customerno`, and Spire `name` in `users.company`.
6. Leaves users with an existing `customerno` unchanged on later syncs.

Records without a non-empty `customerNo` are not used to build the email map. If a Spire record has no `id`, the sync can still set `customer_id`, but leaves `customerno` unchanged. The customer profile uses `users.customerno` (the Spire record ID) when requesting communications.

## Admin sync endpoint

The customer-list **Spire Sync** button calls:

```text
POST /admin/customer/sync-spire
```

This endpoint requires an authenticated admin with the `admin.customers.edit` permission and a valid Laravel CSRF token. It returns JSON containing `success`, `message`, and `stats`:

| Statistic | Meaning |
| --- | --- |
| `spire_records` | Number of records retrieved from Spire |
| `updated` | Number of local users updated |
| `skipped` | Users already holding a customer number, plus matches skipped because the Spire customer number is already assigned |
| `not_matched` | Eligible local users whose email did not match Spire |
| `updated_users` | Local user ID, email, Spire customer number, and Spire record ID for each updated user |

Request failures and invalid API responses are logged and returned as an unsuccessful JSON response.
