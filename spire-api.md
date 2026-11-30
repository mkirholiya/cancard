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

The sync fetches every Spire page into memory, then processes the result in batches of 400:

For each new user, the import keeps the existing Spire field mapping: customer number to `customer_id` and `username`, Spire record ID to `customerno`, Spire name to `company`, and address city/province plus salesperson and last invoice to their corresponding Spire columns. The Spire name is also used for the required `users.name` field. Imported accounts receive a random password hash and remain at the table's default status.

Records are skipped when the Spire ID or customer number is missing, the email is missing or already in use, or the Spire ID/customer number is already present locally. The sync reports imported and skipped totals and skip reasons. Running it again does not insert already-imported Spire IDs.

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
| `skipped` | Total skipped records |
| `duplicate_customerno` | Records whose Spire ID is already stored in `users.customerno` |
| `duplicate_customer_no` | Records whose Spire customer number is already used as a username |
| `missing_email` | Records with no usable primary or contact email |
| `duplicate_email` | Records whose email is already used locally or by another record in the import |
| `invalid_records` | Records without a Spire ID or customer number |

Request failures and invalid API responses are logged and returned as an unsuccessful JSON response.
