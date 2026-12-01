# Balaji Enterprise — Mobile & REST API v1 Integration Guide

This document describes the versioned REST APIs powering the **Customer Android App** (`/api/v1/*`), **Driver Android App** (`/api/v1/driver/*`), **Shared Config / Serviceability**, and **Razorpay Webhooks**.

---

## 1. Base URL, Headers & Response Envelope

- **Base URL**: `https://<your-domain>/api/v1`
- **Mandatory Request Headers**:
  - `Accept: application/json`
  - `Content-Type: application/json` (for POST/PUT/PATCH bodies)
- **Standard JSON Envelope** (`App\Support\ApiResponse`):

```json
{
  "success": true,
  "message": "OK",
  "data": {},
  "meta": {},
  "errors": []
}
```

- **HTTP Status Codes**:
  - `200` / `201`: Success
  - `401`: Unauthenticated / expired or revoked JWT cookie
  - `403`: Forbidden (blocked customer, inactive driver, or cross-user IDOR attempt)
  - `404`: Resource not found
  - `422`: Validation or domain rule failure (e.g., OTP cooldown, insufficient stock, cutoff passed, bad Razorpay signature)
  - `429`: Rate limit exceeded

---

## 2. Authentication & `HttpOnly` Cookie Storage (Android)

Both Android apps authenticate via **HS256 JWT + Rotating Refresh Tokens** delivered strictly in **`HttpOnly; SameSite=Strict` cookies** (never stored in `SharedPreferences`/`localStorage` plaintext tokens or returned in JSON payloads).

### Android Networking Setup (`OkHttp` + Persistent `CookieJar`)
1. Attach a persistent `CookieJar` (e.g., encrypted `SharedPreferences`-backed cookie jar) to your `OkHttpClient`.
2. Ensure cookies are stored and replayed automatically over HTTPS (`JWT_COOKIE_SECURE=true` in production).
3. On `401` responses:
   - Customer App calls `POST /api/v1/customer/auth/refresh` (uses `customer_refresh_token` cookie).
   - Driver App calls `POST /api/v1/driver/auth/refresh` (uses `driver_refresh_token` cookie).
   - Refresh tokens **rotate on every call**; replaying an already-used refresh token revokes the entire token family (`401`).
4. **Audience Isolation**:
   - Customer tokens (`customer_access_token`, `customer_refresh_token`) only work on `/api/v1/customer/*`.
   - Driver tokens (`driver_access_token`, `driver_refresh_token`) only work on `/api/v1/driver/*`.
   - Logging out everywhere (`logout-all`) or blocking/deactivating an account increments `token_version` so active access JWTs fail immediately.

### Role-Wise Auth Response Shape
Both `POST /api/v1/customer/auth/otp/verify` and `POST /api/v1/driver/auth/login` return:

```json
{
  "success": true,
  "message": "Authenticated successfully.",
  "data": {
    "role": "customer",
    "user": { "...": "CustomerResource or DriverResource" },
    "token_expires_in": 900
  }
}
```

---

## 3. Shared Public & Payment Webhook Endpoints (`routes/api.php`)

| Method | Endpoint | Auth / Rate Limit | Purpose |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/app/config` | Public (`60/min`) | Business branding, logo URL, cutoff time, COD/Online flags, Razorpay `key_id`, active `delivery_slots` |
| `GET` | `/api/v1/serviceability?pincode=380058` | Public (`60/min`) | Serviceability flag + matching active delivery areas & fees for a pincode |
| `POST` | `/api/v1/webhooks/razorpay` | `X-Razorpay-Signature` HMAC-SHA256 (`120/min`) | Idempotently handles `payment.captured`, `order.paid`, and `payment.failed` events |

---

## 4. Customer Android App Endpoints (`routes/api_customer.php`)

### Public Catalogue (`60/min`)
- `GET /api/v1/categories` — Active categories ordered by `sort_order`
- `GET /api/v1/products?category_id=&search=&featured=1` — Paginated active/in-stock vegetables with Gujarati/Hindi names, daily price deltas, and weight options
- `GET /api/v1/products/{product}` — Single active product details

### Customer Auth
- `POST /api/v1/customer/auth/otp/request` (`otp-request`: 3 per 10 min per mobile, 10/hr per IP; 60s resend cooldown) — Body: `{ "mobile": "9876543210" }`
- `POST /api/v1/customer/auth/otp/verify` (`otp-verify`: 5/min) — Body: `{ "mobile": "9876543210", "otp": "123456", "name": "Optional Name" }`
- `POST /api/v1/customer/auth/refresh` (`jwt-refresh`: 10/min) — Rotates cookies
- `POST /api/v1/customer/auth/logout` (`customer_jwt`) — Revokes current refresh token & clears cookies
- `POST /api/v1/customer/auth/logout-all` (`customer_jwt`) — Increments `token_version`, revokes all refresh tokens & clears cookies

### Customer Profile, Addresses, Coupons & Orders (`customer_jwt` + active check + `120/min`)
- `GET /api/v1/customer/me` | `PUT /api/v1/customer/me`
- `POST /api/v1/customer/device-token` — Body: `{ "fcm_token": "..." }`
- `GET /api/v1/customer/addresses` | `POST /api/v1/customer/addresses`
- `PUT /api/v1/customer/addresses/{address}` | `DELETE /api/v1/customer/addresses/{address}`
- `POST /api/v1/customer/addresses/{address}/default`
- `POST /api/v1/customer/coupons/validate` — Body: `{ "code": "SAVE20", "subtotal": 200 }`
- `GET /api/v1/customer/orders` | `GET /api/v1/customer/orders/{order}`
- `POST /api/v1/customer/orders` — Places COD or Online order
- `POST /api/v1/customer/orders/{order}/verify-payment` — Body: `{ "razorpay_order_id", "razorpay_payment_id", "razorpay_signature" }`
- `POST /api/v1/customer/orders/{order}/cancel` — Body: `{ "reason": "..." }` (releases stock & refunds paid online orders)

### Razorpay Android Checkout Flow
1. Call `POST /api/v1/customer/orders` with `"payment_method": "online"` (or `"upi"`).
2. Response includes `data.razorpay`: `{ "razorpay_order_id", "amount_paise", "currency": "INR", "key_id" }`.
3. Open Razorpay Android SDK (`Checkout`) with `order_id` and `amount` (in paise).
4. On SDK `onPaymentSuccess`, send `razorpay_order_id`, `razorpay_payment_id`, and `razorpay_signature` to `POST /api/v1/customer/orders/{order}/verify-payment`.
5. Configure Razorpay server webhook to `POST /api/v1/webhooks/razorpay` for async capture/failure reconciliation.

---

## 5. Driver Android App Endpoints (`routes/api_driver.php`)

### Driver Auth
- `POST /api/v1/driver/auth/login` (`driver-auth`: 5/min) — Body: `{ "mobile": "9898989898", "password": "..." }`
- `POST /api/v1/driver/auth/refresh` (`jwt-refresh`: 10/min)
- `POST /api/v1/driver/auth/logout` (`driver_jwt`)
- `POST /api/v1/driver/auth/logout-all` (`driver_jwt`)

### Driver Profile, Deliveries & COD Settlements (`driver_jwt` + active check + `120/min`)
- `GET /api/v1/driver/me` — Profile, assigned areas, today's assigned/delivered counts & COD cash-in-hand
- `PATCH /api/v1/driver/duty-status` — Body: `{ "status": "active" | "off_duty" }`
- `POST /api/v1/driver/device-token` — Body: `{ "fcm_token": "..." }`
- `GET /api/v1/driver/orders?date=&slot=&status=` — Assigned orders with Google Maps deep-link & `amount_to_collect`
- `GET /api/v1/driver/orders/{order}` — Full itemized order details (scoped to `delivery_boy_id`)
- `POST /api/v1/driver/orders/{order}/start-delivery` — Moves order to `out_for_delivery`
- `POST /api/v1/driver/orders/{order}/deliver` — Body: `{ "cod_collected": true }` (marks `delivered`, updates `payment_status = paid` & increments daily COD settlement)
- `POST /api/v1/driver/orders/{order}/fail-delivery` — Body: `{ "reason": "..." }`
- `GET /api/v1/driver/cod-summary?date=` — Daily COD collection vs settlement ledger
- `POST /api/v1/driver/cod-settlements/submit` — Body: `{ "date": "YYYY-MM-DD", "submitted_amount": 500, "notes": "..." }`
