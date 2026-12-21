<div align="center"><img src="../../cubepay-logo.png" alt="CubePay" width="220"></div>

# 📚 Full API Reference

> 📦 **[PHP, Python and Node.js integration kits](./INTEGRATION-KITS.md)** — quick start, ZIP download and persistent orders for regular card payments. Existing examples remain available.

> 📖 **[CubePay help center (Persian)](https://cubevps.ir/panel/help/)** — Searchable, mobile-friendly guides; no sign-in required.

This file has the complete technical details of the API (for those working directly with the API, not through an SDK). If you just want to connect quickly, see [`generic-integration-guide.md`](../integrations/generic-integration-guide.md) instead.

---

## 🚀 Quick Start (Direct API Calls)

To use the API you need an **API Token**. You get this token from the merchant management bot (`@cubepy_bot`) after registering and having your account approved.

Send the token for creation, verification and [merchant status lookup](#merchant-payment-status). [Check payment status](#check-payment-status) works without a token.

```
Authorization: Bearer YOUR_API_TOKEN
```

⚠️ Important: unlike some gateways, the endpoints below end in `.php` — make sure you copy them exactly as shown in your merchant panel.

---

## 🛒 Create Payment

**Endpoint:**
```
POST https://cubevps.ir/smspay/api/create-payment.php
```

### 📋 Parameters

| Name | Type | Required | Description |
|---|---|---|---|
| `amount` | int | ✅ | Transaction amount in **Rial** (minimum 1000 Rial) |
| `order_id` | string | ✅ | Your unique order identifier |
| `callback_url` | string | ✅ | The address notified after a successful payment |
| `redirect_after_payment` | bool | ❌ | Pass `false` and the customer's browser is **not** redirected to `callback_url` after payment is confirmed — they simply see a "payment confirmed" message on the same page. `callback_url` is still called server-to-server, unchanged. Use `false` for bot-driven integrations (which deliver the result through a Telegram message rather than a browser redirect), so your domain is never shown to the customer. **If you omit this parameter**, your account setting applies — "🏪 My Store → 💳 Payment methods → 🔀 Redirect after payment" in the bot. An explicit value always overrides the account setting. New accounts start with the toggle **off** (most integrations are bot-driven); accounts that already existed were left **on**, unchanged. |
| `type` | string | ✅ | Currently only `card` |
| `customer_user_id` | string | ❌ | Your customer's identifier (e.g. their Telegram numeric ID) |
| `customer_username` | string | ❌ | Optional buyer username; stored without @, 1–64 Latin letters/digits/underscores. Invalid metadata does not block invoice creation. |
| `description` | string | ❌ | Order description |
> Buyer identifiers supplied by a store are display metadata, not Telegram authentication. Send the buyer identity when creating the invoice; do not substitute the merchant ID. Missing identities on old invoices are not automatically backfilled. Username storage requires the corresponding server update and database column.



### ✅ Sample Success Response

```json
{
  "success": true,
  "authority": "0123456789abcdef0123456789abcdef0123456789abcdef01",
  "payment_link": "https://cubevps.ir/smspay/pay.php?authority=0123456789abcdef0123456789abcdef0123456789abcdef01",
  "pay_amount": 200720,
  "pay_amount_toman": 20072,
  "card": {
    "number": "6219861900412221",
    "holder": "Card holder name",
    "sheba": null
  },
  "expires_at": "2026-09-11T18:27:00+03:30",
  "expires_in_minutes": 30,
  "show_card_in_bot": false
}
```

🤖 **What is `card` for?** If you sell through a bot and would rather not send the customer to a web page, these fields let you render the payment **inside your own bot** — card number, holder, exact amount, deadline.

🎛 **What is `show_card_in_bot`?** It is your own preference, set in the bot under "🏪 My Store → 💳 Payment methods → 🤖 Show card in bot". We do nothing with it ourselves — we just pass your choice back to your code: `true` means "also show the card inside the bot". Our Mirzabot bridge obeys it automatically; if you wrote your own code, use it however you like (or ignore it).

⚠️ **Do not cache and reuse the card:** with card rotation enabled, each invoice may be assigned a different card. Always show the card returned for *that* invoice.

📌 **Take `pay_amount_toman` seriously:** this is the exact amount payable, not necessarily the number you sent. To reliably match bank SMS messages, the system adds a small random amount to the total (e.g. 20,000 becomes 20,072). **Give the `payment_link` directly to the customer** — the payment page itself clearly shows this exact amount, so you don't need to calculate anything yourself.

### ❌ Sample Error Response

```json
{
  "success": false,
  "message": "Invalid amount (Rial, minimum 1000)."
}
```

---

## Merchant payment status

> Optional endpoint available after server rollout. Existing integrations can continue unchanged. Keep your current flow until activation is confirmed.

For a bot’s “Check payment” button, send this request from your backend. Keep the token server-side and use the authority stored for the current buyer’s order.

```http
POST https://cubevps.ir/smspay/api/payment-status.php
Authorization: Bearer YOUR_API_TOKEN
Content-Type: application/json

{"authority":"0123456789abcdef0123456789abcdef0123456789abcdef01"}
```

Equivalent v1 path `/smspay/api/v1/payment-status.php`

This returns a card invoice snapshot immediately and leaves verification available. Each merchant can only see their own invoices. Live and sandbox tokens access their respective environments.

```json
{
  "success": true,
  "status": "pending",
  "order_id": "ORD123",
  "amount": 200000,
  "is_test": false,
  "seconds_left": 240,
  "receipt_rejected": false
}
```

**Lookup success alone never authorizes delivery.** Wait for a pending invoice. On `paid`, call `verify-payment.php` on your backend with the same merchant token. For real fulfillment require a live invoice, a successful verification and matching order ID and original amount in rials. Fulfill once. Reconcile `verified` against local delivery records. Stop polling on `expired` or `failed`.

| HTTP | Meaning and action |
|---|---|
| 401 / 403 | Check the token and merchant activation. |
| 404 | No matching invoice in this account and environment. For new deployments confirm availability too. |
| 405 / 422 | Use POST and a valid authority in the JSON body. |
| 429 | If rate limiting is active, wait the number of seconds in `Retry-After`. The lookup quota is separate from creation and verification. |
| 503 | Status unknown. Retry with backoff. |

### Runnable bot examples

Set `CUBEPAY_API_TOKEN` and `CUBEPAY_AUTHORITY`. Each example makes a single request and prints the environment and status.

| Example | Run |
|---|---|
| [PHP 8.1+ (cURL)](./examples/payment-status.php) | `php payment-status.php` |
| [Python 3.9+](./examples/payment-status.py) | `python3 payment-status.py` |
| [Node.js 18+](./examples/payment-status.mjs) | `node payment-status.mjs` |

---

## Check payment status

For a bot’s “Check payment” button, save the `authority` returned by `create-payment.php` with the order and query it from your server. This card payment endpoint requires no merchant token. Keep the invoice link and identifier private.

```http
GET https://cubevps.ir/smspay/status.php?authority=AUTHORITY
```

Replace `AUTHORITY` with the actual invoice identifier (50 characters from `0-9` and `a-f`). The optional `known_status` parameter carries the last observed status. A pending invoice can take up to 20 seconds to return by default. Keep one request in flight per invoice and back off after network errors.

### Check with cURL

Set the `CUBEPAY_AUTHORITY` environment variable to the actual invoice identifier for both examples.

```bash
curl --silent --show-error --fail --max-time 30 --get \
  'https://cubevps.ir/smspay/status.php' \
  --data-urlencode "authority=${CUBEPAY_AUTHORITY:?Missing CUBEPAY_AUTHORITY}" \
  --data-urlencode 'known_status=pending'
```

### Example response for a pending invoice

```json
{
  "success": true,
  "status": "pending",
  "seconds_left": 240,
  "receipt_rejected": false,
  "redirect": null
}
```

**Here, `success: true` only means the lookup succeeded.** Read `status` to decide what to display.

| Status | Bot action |
|---|---|
| `pending` | No payment recorded yet. Read the remaining time from `seconds_left`. |
| `paid` | A deposit was recorded. Call `verify-payment.php` with the merchant token and stored authority. |
| `verified` | Already verified. Check the fulfillment record to avoid duplicate delivery. |
| `expired` or `failed` | The invoice expired or failed. Stop polling and withhold delivery. |

`receipt_rejected` indicates whether a receipt was rejected. `redirect` contains a browser return URL or `null`. An invalid identifier returns HTTP `422` and a missing invoice returns `404`. A network error leaves the payment status unknown.

### One status check with Node.js

Run this as an `.mjs` file with Node.js 18 or later. It only prints the status.

```js
async function getCardStatus(authority) {
  if (typeof authority !== "string" || !/^[a-f0-9]{50}$/.test(authority)) {
    throw new Error("Invalid authority");
  }
  const url = new URL("https://cubevps.ir/smspay/status.php");
  url.searchParams.set("authority", authority);
  url.searchParams.set("known_status", "pending");
  const response = await fetch(url, {
    signal: AbortSignal.timeout(30000),
    redirect: "error"
  });
  if (!response.ok) throw new Error(`Status HTTP ${response.status}`);
  const data = await response.json();
  const states = ["pending", "paid", "verified", "expired", "failed"];
  if (data.success !== true || !states.includes(data.status)) {
    throw new Error("Unexpected status response");
  }
  return data.status;
}

try {
  const status = await getCardStatus(process.env.CUBEPAY_AUTHORITY);
  console.log(status);
} catch {
  console.error("Could not check payment status");
  process.exitCode = 1;
}
```

**Before fulfillment**, check that the invoice belongs to the current buyer and is a live invoice. Require `success: true` and `status: "verified"` from `verify-payment.php` and match `order_id` and `amount` against the stored order ID and original amount in rials. Use a unique order key to prevent duplicate fulfillment if the callback and the button run concurrently.

---

## 🔍 Verify Payment

**Endpoint:**
```
POST https://cubevps.ir/smspay/api/verify-payment.php
```

### 📋 Parameters

| Name | Type | Required | Description |
|---|---|---|---|
| `authority` | string | ✅ | The code you received from the create-payment step |

### ✅ Sample Response (First Successful Verification)

```json
{
  "success": true,
  "message": "Payment verified.",
  "order_id": "ORD123",
  "amount": 200000,
  "status": "verified"
}
```

### 📌 Other Responses (Depending on Current Transaction State)

| Status | HTTP Status | Meaning |
|---|---|---|
| `verified` (duplicate) | `409` | This transaction has already been verified once — don't deliver the service again |
| `pending` | `402` | No payment recorded yet |
| `expired` / `failed` | `410` | The transaction's time limit expired, or it failed |
| Invoice missing | `404` | No such invoice for this merchant |
| Invalid `authority` | `422` | Incorrect identifier format |

⚠️ Only the **first** successful `verify-payment` call returns `success: true`. This is intentional so that if it's called twice for any reason (user refresh, your own retry, etc.), you don't deliver the service/credit to the user twice.

---

## ⏳ Transaction Validity & Rules

- Every invoice is valid for **30 minutes**; after that it expires and can no longer be paid.
- If you call `create-payment` again with a duplicate `order_id` while the previous invoice is still **awaiting payment**, the same `authority`/`payment_link` is returned (no new invoice is created).
- Amounts everywhere (request and response) are in **Rial**, unless explicitly labeled "Toman" (like `pay_amount_toman`).

---

## 🔄 Data Sent to `callback_url`

As soon as a deposit is detected (from the bank SMS), this request is sent to your `callback_url`:

**As a POST (JSON body):**
```json
{
  "success": true,
  "status": "paid",
  "authority": "0123456789abcdef0123456789abcdef0123456789abcdef01",
  "order_id": "ORD123",
  "amount": 200000
}
```

**And simultaneously as querystring parameters on the same URL** (for compatibility with backends that only read GET):
```
?authority=...&order_id=...&status=paid
```

📌 After receiving this callback, always call `verify-payment` to make sure (this callback is just a notification, not the final confirmation).

---

## 💻 Code Samples

### 🐘 PHP

```php
<?php
$accessToken = "YOUR_API_TOKEN";

$data = [
    "amount" => 200000,
    "order_id" => "ORD123",
    "callback_url" => "https://yourbot.example.com/callback.php",
    "type" => "card",
    "description" => "Wallet top-up",
    "customer_user_id" => "123456789",
];

$ch = curl_init("https://cubevps.ir/smspay/api/create-payment.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer {$accessToken}",
]);

$response = curl_exec($ch);
$result = json_decode($response, true);

if (!empty($result['success'])) {
    echo "Payment link: " . $result['payment_link'];
} else {
    echo "Error: " . $result['message'];
}
```

### 🐍 Python

```python
import requests

url = "https://cubevps.ir/smspay/api/create-payment.php"
headers = {
    "Content-Type": "application/json",
    "Authorization": "Bearer YOUR_API_TOKEN",
}
data = {
    "amount": 200000,
    "order_id": "ORD123",
    "callback_url": "https://yourbot.example.com/callback",
    "type": "card",
    "description": "Wallet top-up",
}

response = requests.post(url, json=data, headers=headers)
print(response.json())
```

### 🟢 Node.js

```javascript
const axios = require("axios");

const data = {
  amount: 200000,
  order_id: "ORD123",
  callback_url: "https://yourbot.example.com/callback",
  type: "card",
};

axios.post("https://cubevps.ir/smspay/api/create-payment.php", data, {
  headers: {
    "Content-Type": "application/json",
    "Authorization": "Bearer YOUR_API_TOKEN",
  },
})
  .then((res) => console.log(res.data))
  .catch((err) => console.error(err.response?.data));
```

### 💻 cURL

```bash
curl -X POST https://cubevps.ir/smspay/api/create-payment.php \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -d '{
    "amount": 200000,
    "order_id": "ORD123",
    "callback_url": "https://yourbot.example.com/callback",
    "type": "card"
  }'
```

📎 More complete samples (Laravel, a ready-made PHP client, etc.) in [`examples/`](../../docs/examples/).

📎 For the full machine-readable spec, see the [`openapi.yaml`](../../docs/openapi.yaml) file, or try it directly:

- 🧪 [Open in Swagger Editor](https://editor.swagger.io/?url=https://raw.githubusercontent.com/cubepy/cubepay-doc/main/docs/openapi.yaml)
- 💻 [View in VS Code (web)](https://vscode.dev/github/cubepy/cubepay-doc/blob/main/docs/openapi.yaml)

---

## ⚠️ Common Codes & Messages

| Message | HTTP Status | Reason |
|---|---|---|
| Token not sent / invalid | `401` | The Authorization header is empty or the token is wrong |
| Your merchant account has not been approved yet... | `403` | An admin hasn't approved your request yet |
| Invalid amount | `422` | Less than 1000 Rial or not a number |
| Invalid order_id / callback_url | `422` | Wrong format or length (callback must be a valid, non-internal https URL) |
| Insufficient fee wallet balance | `402` | You need to top up your commission wallet |
| Concurrent invoice capacity full | `503` | Very rare; try again in a moment |

---

## 🔗 Links

🤖 Merchant management bot: [@cubepy_bot](https://t.me/cubepy_bot)


## Late receipts

See [late receipt rules](./LATE-RECEIPTS.md). Verify a later manual approval using the original authority; never treat an expired callback as proof of payment.


---

[Passing buyer identity from your shop](BUYER-IDENTITY.md)
