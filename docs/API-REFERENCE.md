<div align="center"><img src="../cubepay-logo.png" alt="CubePay" width="220"></div>

# 📚 مرجع کامل API

> 📦 **[بسته‌های اتصال PHP، Python و Node.js](./INTEGRATION-KITS.md)** — راهنمای شروع، دانلود ZIP و ذخیرهٔ پایدار سفارش برای درگاه کارتی عادی؛ نمونه‌های قبلی همچنان در دسترس‌اند.

> 📖 **[مرجع آموزش‌های CubePay](https://cubevps.ir/panel/help/)** — راهنماهای دسته‌بندی‌شده و قابل جست‌وجو، مناسب موبایل و بدون نیاز به ورود.

این فایل جزئیات فنی کامل API رو داره (برای کسانی که مستقیم با API کار می‌کنن، نه از طریق SDK). اگه فقط می‌خواید سریع وصل بشید، به‌جاش [`generic-integration-guide.md`](../integrations/generic-integration-guide.md) رو ببینید.

---

## 🚀 شروع سریع (تماس مستقیم با API)

برای استفاده از API نیاز به یک **توکن دسترسی (API Token)** دارید. این توکن رو از ربات مدیریت فروشندگان (`@cubepy_bot`) بعد از ثبت‌نام و تایید حساب دریافت می‌کنید.

برای ساخت، تأیید و [استعلام اختصاصی فروشنده](#استعلام-اختصاصی-فروشنده) توکن رو در هدر بفرستید. [استعلام وضعیت پرداخت](#استعلام-وضعیت-پرداخت) به توکن نیاز نداره.

```
Authorization: Bearer YOUR_API_TOKEN
```

⚠️ نکته‌ی مهم: برخلاف بعضی درگاه‌ها، آدرس‌های زیر با پسوند `.php` هستن — حتماً دقیقاً همون‌طور که تو پنل فروشنده‌تون نوشته کپی کنید.

---

## 🛒 ایجاد تراکنش (Create Payment)

**Endpoint:**
```
POST https://cubevps.ir/smspay/api/create-payment.php
```

### 📋 پارامترها

| نام | نوع | اجباری | توضیحات |
|---|---|---|---|
| `amount` | int | ✅ | مبلغ تراکنش به **ریال** (حداقل ۱۰۰۰ ریال) |
| `order_id` | string | ✅ | شناسه‌ی یکتای سفارش شما |
| `callback_url` | string | ✅ | آدرسی که بعد از پرداخت موفق به آن اطلاع داده می‌شود (باید عمومی و غیرداخلی باشد) |
| `redirect_after_payment` | bool | ❌ | اگر `false` بدهید، بعد از تاییدِ پرداخت مرورگرِ مشتری به `callback_url` هدایت **نمی‌شود** — فقط پیامِ «پرداخت تایید شد» را در همان صفحه می‌بیند. `callback_url` سرور-به-سرور همچنان و بدون تغییر صدا زده می‌شود. برای یکپارچه‌سازی‌های ربات‌محور (که نتیجه را از طریق پیام تلگرام، نه ریدایرکتِ مرورگر، به مشتری می‌رسانند) `false` بدهید تا دامنه‌ی شما هیچ‌وقت به مشتری نشان داده نشود. **اگر این پارامتر را نفرستید**، تنظیمِ حسابِ خودتان اعمال می‌شود — «🏪 فروشگاه من → 💳 روش‌های پرداخت → 🔀 ریدایرکت بعد از پرداخت» در ربات. مقدارِ صریحِ این پارامتر همیشه بر تنظیمِ حساب اولویت دارد. حساب‌های جدید با این تنظیم **خاموش** شروع می‌کنند (چون بیشترِ اتصال‌ها ربات‌محورند)؛ حساب‌هایی که از قبل وجود داشته‌اند بدون تغییر **روشن** مانده‌اند. |
| `ttl_minutes` | int | ❌ | مهلت پرداخت، بین `5` تا `1440` دقیقه — پیش‌فرض از تنظیمات پلتفرم (فعلاً ۳۰ دقیقه) |
| `customer_user_id` | string | ❌ | شناسه‌ی مشتری شما (مثلاً آیدی عددی تلگرام)، حداکثر ۶۴ کاراکتر |
| `customer_username` | string | ❌ | نام کاربری اختیاری مشتری؛ بدون @ ذخیره می‌شود، ۱ تا ۶۴ حرف لاتین/عدد/زیرخط. نام نامعتبر مانع ساخت فاکتور نمی‌شود. |
| `description` | string | ❌ | توضیح سفارش، حداکثر ۲۵۵ کاراکتر |
| `type` | string | ❌ | **خوانده نمی‌شود.** در نسخه‌های قدیمی این راهنما «اجباری» نوشته شده بود؛ سرور هرگز این فیلد را نمی‌خواند. فرستادنش ضرری ندارد، ولی لازم هم نیست. |
> شناسه و نام کاربریِ ارسالی فروشگاه، دادهٔ نمایشی‌اند و احراز هویت تلگرام محسوب نمی‌شوند. اطلاعات خریدار را هنگام ساخت فاکتور ارسال کنید؛ شناسهٔ فروشنده جایگزین شناسهٔ خریدار نیست. فاکتورهای قدیمیِ فاقد اطلاعات خودکار پر نمی‌شوند. ذخیرهٔ نام کاربری به نصب به‌روزرسانی سرور و ستون مربوط وابسته است.


> ⚠️ `order_id` نباید با `topup-` شروع شود — این پیشوند برای شارژ کیف‌پول پلتفرم رزرو شده و `422` می‌گیرید.

### ✅ نمونه پاسخ موفق

```json
{
  "success": true,
  "authority": "0123456789abcdef0123456789abcdef0123456789abcdef01",
  "payment_link": "https://cubevps.ir/smspay/pay.php?authority=0123456789abcdef0123456789abcdef0123456789abcdef01",
  "pay_amount": 200720,
  "pay_amount_toman": 20072,
  "is_test": false,
  "card": {
    "number": "6219861900412221",
    "holder": "نام صاحب کارت",
    "sheba": null
  },
  "expires_at": "2026-09-11T18:27:00+03:30",
  "expires_in_minutes": 30,
  "show_card_in_bot": false
}
```

🤖 **`card` برای چیه؟** اگه فروش‌تون از طریق رباته و نمی‌خواید مشتری رو به صفحه‌ی وب بفرستید، با همین فیلدها می‌تونید پرداخت رو **مستقیم داخل ربات خودتون** نشون بدید (شماره کارت، نام صاحب کارت، مبلغ دقیق، مهلت) — نمونه‌ی آماده در [راهنمای اتصال عمومی](../integrations/generic-integration-guide.md#-نمایش-پرداخت-داخل-ربات-بدون-صفحهی-وب).

🎛 **`show_card_in_bot` یعنی چی؟** خواسته‌ی خودتونه که تو ربات تنظیم کردید — «🏪 فروشگاه من → 💳 روش‌های پرداخت → 🤖 نمایش کارت در ربات». ما کاری نمی‌کنیم، فقط این خواسته رو به کدِ شما اعلام می‌کنیم: اگه `true` بود یعنی «کارت رو تو ربات هم نشون بده». واسطِ آماده‌ی میرزابات خودش ازش پیروی می‌کنه؛ اگه کدِ خودتون رو نوشتید، هرطور خواستید ازش استفاده کنید (یا کلاً نادیده بگیرید). 👉 اینکه بسته به نوعِ اتصال‌تون دقیقاً باید چی‌کار کنید: [نمایش کارت داخل ربات](./CARD-IN-BOT.md).

⚠️ **کارت رو از قبل ذخیره و تکرار نکنید:** اگر «چرخش کارت» را روشن کرده باشید، هر فاکتور ممکن است کارتِ متفاوتی بگیرد. همیشه همان کارتی را نشان دهید که در پاسخِ *همین* فاکتور آمده است.

📌 **`pay_amount_toman` را جدی بگیرید:** این مبلغ دقیق قابل‌پرداخت است، نه لزوماً همون عددی که خودتون فرستادید. سیستم برای اینکه بتونه پیامک‌های بانکی رو دقیق تشخیص بده، چند تومان تصادفی به مبلغ اضافه می‌کنه (مثلاً ۲۰,۰۰۰ می‌شه ۲۰,۰۷۲). اگر «سهم مشتری از کارمزد» را هم تنظیم کرده باشید، آن هم به همین مبلغ اضافه می‌شود. **لینک `payment_link` رو مستقیم به مشتری بدید** — خود صفحه‌ی پرداخت این مبلغ دقیق رو به‌وضوح نشون می‌ده، نیازی نیست خودتون چیزی محاسبه کنید.

### ❌ نمونه پاسخ خطا

```json
{
  "success": false,
  "message": "مبلغ نامعتبر است (ریال، حداقل ۱۰۰۰)."
}
```

---

## استعلام اختصاصی فروشنده

> این مسیر اختیاریه و بعد از فعال‌سازی روی سرور قابل استفاده است. اتصال‌های قبلی بدون تغییر کار می‌کنن. تا زمان تأیید فعال‌سازی، از مسیر فعلی خودتون استفاده کنید.

برای دکمهٔ «بررسی پرداخت» در ربات، درخواست زیر رو از سرور فروشگاه بفرستید. توکن رو فقط روی سرور نگه دارید. شناسهٔ ذخیره‌شده برای سفارش همین خریدار رو جای مقدار نمونه بذارید.

```http
POST https://cubevps.ir/smspay/api/payment-status.php
Authorization: Bearer YOUR_API_TOKEN
Content-Type: application/json

{"authority":"0123456789abcdef0123456789abcdef0123456789abcdef01"}
```

مسیر هم‌ارز نسخهٔ اول `/smspay/api/v1/payment-status.php`

این استعلام بلافاصله وضعیت فاکتور کارت‌به‌کارت رو می‌خونه و تأیید نهایی رو مصرف نمی‌کنه. توکن واقعی فقط فاکتورهای واقعی همون فروشنده رو می‌بینه و توکن آزمایشی فقط فاکتورهای آزمایشی خودش رو.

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

**موفقیت استعلام مجوز تحویل نیست.** برای `pending` صبر کنید. برای `paid` فقط روی سرور، `verify-payment.php` رو با توکن همون فروشنده فراخوانی کنید. برای تحویل واقعی، آزمایشی نبودن فاکتور، موفقیت تأیید نهایی، شناسهٔ سفارش و مبلغ اولیه به ریال رو بررسی و تحویل رو فقط یک بار ثبت کنید. برای `verified` سابقهٔ تحویل رو تطبیق بدید. در وضعیت `expired` یا `failed` بررسی دوره‌ای رو متوقف کنید.

| HTTP | معنی و اقدام |
|---|---|
| 401 / 403 | توکن یا وضعیت فعال‌سازی حساب رو بررسی کنید. |
| 404 | فاکتور در این حساب و محیط پیدا نشد. برای مسیر تازه، فعال بودن سرویس رو هم بررسی کنید. |
| 405 / 422 | از POST و شناسهٔ معتبر در بدنهٔ JSON استفاده کنید. |
| 429 | در صورت فعال بودن محدودیت، به اندازهٔ `Retry-After` ثانیه صبر کنید. سهمیهٔ استعلام از ساخت و تأیید جداست. |
| 503 | وضعیت نامشخصه. با فاصله دوباره بررسی کنید. |

### نمونه‌های آماده برای ربات

متغیرهای محیطی `CUBEPAY_API_TOKEN` و `CUBEPAY_AUTHORITY` رو تنظیم کنید. هر نمونه فقط یک درخواست می‌فرسته و محیط و وضعیت رو نمایش می‌ده.

| نمونه | اجرا |
|---|---|
| [PHP 8.1+ (cURL)](./examples/payment-status.php) | `php payment-status.php` |
| [Python 3.9+](./examples/payment-status.py) | `python3 payment-status.py` |
| [Node.js 18+](./examples/payment-status.mjs) | `node payment-status.mjs` |

---

## استعلام وضعیت پرداخت

برای دکمهٔ «بررسی پرداخت» ربات، مقدار `authority` همون سفارش رو از پاسخ `create-payment.php` ذخیره کنید و از روی سرور خودتون بفرستید. این مسیر مخصوص فاکتور کارت‌به‌کارته و توکن فروشنده نمی‌خواد. لینک کامل فاکتور و شناسه‌اش رو عمومی نکنید.

```http
GET https://cubevps.ir/smspay/status.php?authority=AUTHORITY
```

جای `AUTHORITY` شناسهٔ واقعی فاکتور رو بذارید (۵۰ کاراکتر از `0-9` و `a-f`). با پارامتر اختیاری `known_status` می‌تونید آخرین وضعیت شناخته‌شده رو بفرستید. برای فاکتور در انتظار، پاسخ ممکنه به‌طور پیش‌فرض تا ۲۰ ثانیه طول بکشه. برای هر فاکتور فقط یک درخواست همزمان بفرستید و در صورت قطع ارتباط با فاصله دوباره بررسی کنید.

### نمونهٔ استعلام با cURL

در هر دو نمونه، متغیر محیطی `CUBEPAY_AUTHORITY` رو با شناسهٔ واقعی فاکتور تنظیم کنید.

```bash
curl --silent --show-error --fail --max-time 30 --get \
  'https://cubevps.ir/smspay/status.php' \
  --data-urlencode "authority=${CUBEPAY_AUTHORITY:?Missing CUBEPAY_AUTHORITY}" \
  --data-urlencode 'known_status=pending'
```

### نمونهٔ پاسخ برای فاکتور در انتظار

```json
{
  "success": true,
  "status": "pending",
  "seconds_left": 240,
  "receipt_rejected": false,
  "redirect": null
}
```

**اینجا `success: true` فقط یعنی استعلام انجام شده.** برای نمایش نتیجه، فیلد `status` رو بخونید.

| وضعیت | اقدام ربات |
|---|---|
| `pending` | هنوز واریزی ثبت نشده. زمان باقی‌مونده رو از `seconds_left` بخونید. |
| `paid` | واریز ثبت شده. برای تأیید نهایی، `verify-payment.php` رو با توکن فروشنده و شناسهٔ ذخیره‌شده صدا بزنید. |
| `verified` | قبلاً تأیید شده. سابقهٔ تحویل رو بررسی کنید تا سفارش دوباره تحویل داده نشه. |
| `expired` یا `failed` | فاکتور منقضی یا ناموفق شده. تحویل ندید و بررسی دوره‌ای رو متوقف کنید. |

`receipt_rejected` وضعیت رد رسید رو نشون می‌ده. `redirect` ممکنه آدرس بازگشت مرورگر یا `null` باشه. برای شناسهٔ نامعتبر کد `422` و برای فاکتور پیدا نشده کد `404` برمی‌گرده. خطای ارتباطی یعنی وضعیت هنوز مشخص نیست.

### نمونهٔ Node.js برای یک بار بررسی

کد رو با Node.js 18 یا بالاتر در یک فایل `.mjs` اجرا کنید. این نمونه فقط وضعیت رو چاپ می‌کنه.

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

**قبل از تحویل** مطمئن بشید فاکتور برای همین کاربر ساخته شده و آزمایشی نیست. فقط با پاسخ موفق `verify-payment.php` شامل `success: true` و `status: "verified"`، بعد از تطبیق `order_id` و `amount` با شناسه و مبلغ اولیهٔ سفارش به ریال، تحویل رو یک‌بار ثبت کنید. اگر کال‌بک و دکمهٔ بررسی همزمان اجرا شدن، از ثبت تکراری با کلید یکتای سفارش جلوگیری کنید.

---

## 🔍 تایید تراکنش (Verify Payment)

**Endpoint:**
```
POST https://cubevps.ir/smspay/api/verify-payment.php
```

### 📋 پارامترها

| نام | نوع | اجباری | توضیحات |
|---|---|---|---|
| `authority` | string | ✅ | کدی که از مرحله‌ی ایجاد تراکنش دریافت کرده‌اید |

### ✅ نمونه پاسخ (اولین تایید موفق)

```json
{
  "success": true,
  "message": "پرداخت تایید شد.",
  "order_id": "ORD123",
  "amount": 200000,
  "status": "verified",
  "match_confidence": 100,
  "match_flags": []
}
```

| فیلد | توضیح |
|---|---|
| `match_confidence` | عددی بین ۰ تا ۱۰۰ — میزان اطمینان از اینکه این واریزی مربوط به همین فاکتور است. ممکن است `null` باشد. |
| `match_flags` | آرایه‌ای از رشته‌ها؛ اگر چیزی در تطبیق غیرعادی بوده اینجا علامت می‌خورد. آرایه‌ی خالی یعنی تطبیق تمیز. |

### 📌 پاسخ‌های دیگر (بسته به وضعیت فعلی تراکنش)

| وضعیت | HTTP Status | معنی |
|---|---|---|
| `verified` (تکراری) | `409` | این تراکنش قبلاً یک‌بار تایید شده — دوباره سرویس نسازید |
| `pending` | `402` | هنوز پرداختی ثبت نشده |
| `expired` / `failed` | `410` | مهلت تراکنش تمام شده یا ناموفق بوده |
| تراکنش پیدا نشد | `404` | این فاکتور برای فروشنده پیدا نشد |
| `authority` نامعتبر | `422` | قالب شناسه درست نیست |

⚠️ فقط **اولین** فراخوانی موفق `verify-payment` مقدار `success: true` برمی‌گردونه. این عمداً این‌طوریه تا اگه به‌هر دلیلی (رفرش کاربر، تلاش دوباره‌ی خودتون و…) دوبار صدا زده بشه، سرویس/شارژ رو دوبار به کاربر ندید.

---

## ⏳ اعتبار و قوانین تراکنش

- هر فاکتور به‌طور پیش‌فرض **۳۰ دقیقه** اعتبار داره؛ بعدش منقضی می‌شه و پرداخت دیگه امکان‌پذیر نیست. برای هر فاکتور می‌تونید با `ttl_minutes` (بین ۵ تا ۱۴۴۰ دقیقه) این مهلت رو خودتون تعیین کنید.
- اگه با یک `order_id` تکراری دوباره `create-payment` بزنید، و فاکتور قبلی هنوز **در انتظار پرداخت** باشه، همون `authority`/`payment_link` قبلی برگردونده می‌شه (فاکتور جدید ساخته نمی‌شه).
- مبلغ‌ها همه‌جا (درخواست و پاسخ) به **ریال** هستن، مگر جایی که صراحتاً «تومان» نوشته شده باشه (مثل `pay_amount_toman`).

---

## 🔄 اطلاعات ارسالی به `callback_url`

به‌محض تشخیص واریز (از روی پیامک بانکی)، این درخواست به آدرس `callback_url` شما ارسال می‌شه:

**به‌صورت POST (بدنه‌ی JSON):**
```json
{
  "success": true,
  "status": "paid",
  "authority": "0123456789abcdef0123456789abcdef0123456789abcdef01",
  "order_id": "ORD123",
  "amount": 200000
}
```

**و همزمان به‌صورت querystring هم به همون آدرس اضافه می‌شه** (برای سازگاری با بک‌اندهایی که فقط GET رو می‌خونن):
```
?authority=...&order_id=...&status=paid
```

📌 بعد از دریافت این کال‌بک، حتماً `verify-payment` رو صدا بزنید تا مطمئن بشید (این کال‌بک صرفاً یه اطلاع‌رسانیه، نه تاییدیه‌ی نهایی).

🔐 **این آدرس امضا ندارد.** هر کسی که آدرس سرور شما را بداند می‌تواند یک POST جعلی بفرستد. پس کال‌بک را فقط به‌عنوان «بیدارباش» بگیرید و تصمیم نهایی را **تنها** بر اساس پاسخ `verify-payment` بگیرید.

⏱ اگر کال‌بک به سرورتون نرسید، [وضعیت فاکتور](#استعلام-وضعیت-پرداخت) رو بررسی کنید. برای کال‌بک و استعلام دستی از همون منطق تأیید و تحویل استفاده کنید.

---

### 🐘 PHP

```php
<?php
$accessToken = "YOUR_API_TOKEN";

$data = [
    "amount" => 200000,
    "order_id" => "ORD123",
    "callback_url" => "https://yourbot.example.com/callback.php",
    "type" => "card",
    "description" => "شارژ کیف پول",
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
    echo "لینک پرداخت: " . $result['payment_link'];
} else {
    echo "خطا: " . $result['message'];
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
    "description": "شارژ کیف پول",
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

📎 نمونه کد کامل‌تر (Laravel، کلاینت PHP آماده و…) در [`examples/`](./examples/).

📎 برای اسپک کامل ماشین‌خوان، فایل [`openapi.yaml`](./openapi.yaml) رو ببینید، یا مستقیم امتحانش کنید:

- 🧪 [باز کردن در Swagger Editor](https://editor.swagger.io/?url=https://raw.githubusercontent.com/cubepy/cubepay-doc/main/docs/openapi.yaml)
- 💻 [مشاهده در VS Code (وب)](https://vscode.dev/github/cubepy/cubepay-doc/blob/main/docs/openapi.yaml)

---

## ⚠️ کدها و پیام‌های رایج

| پیام | HTTP Status | دلیل |
|---|---|---|
| توکن ارسال نشده / نامعتبر است | `401` | هدر Authorization خالیه یا توکن اشتباهه |
| حساب فروشندگی شما هنوز تایید نشده... | `403` | هنوز ادمین درخواست شما رو تایید نکرده |
| مبلغ نامعتبر است | `422` | کمتر از ۱۰۰۰ ریال یا عدد نیست |
| order_id / callback_url نامعتبر است | `422` | فرمت یا طول اشتباهه (callback باید https معتبر و غیرداخلی باشه) |
| موجودی کیف‌پول کارمزد کافی نیست | `402` | باید کیف‌پول کارمزدتون رو شارژ کنید. پاسخ شامل `wallet_balance_toman` و `required_toman` هم هست. |
| شما هنوز هیچ کارتی ثبت نکرده‌اید | `422` | اول از منوی «مدیریت کارت‌ها» تو ربات یک کارت اضافه کنید |
| برای فعال‌سازی، ابتدا باید … شارژ اولیه … | `403` | شارژ اولیه انجام نشده. توکن آزمایشی از این محدودیت معافه. |
| تعداد درخواست بیش از حد مجاز است | `429` | سقف **۶۰ درخواست در دقیقه** برای هر توکن |
| ظرفیت فاکتور همزمان پر است | `503` | چند لحظه بعد دوباره امتحان کنید (تشخیص واریزی از روی مبلغ یکتاست، پس تعداد فاکتورِ همزمانِ هم‌مبلغ محدوده) |
| خطای داخلی در ساخت فاکتور | `500` | دوباره تلاش کنید؛ اگر ادامه داشت به ادمین اطلاع بدید |

---

## 🔗 لینک‌ها

🤖 ربات مدیریت فروشندگان: [@cubepy_bot](https://t.me/cubepy_bot)


## 🧾 رسید دیرهنگام

[قواعد رسید پس از انقضا](./LATE-RECEIPTS.md) را ببینید. تأیید دستی بعدی باید با همان authority استعلام شود؛ انقضای قبلی باعث حذف دائمی سفارش محلی نشود.


---

[انتقال شناسهٔ خریدار در اتصال فروشگاه](BUYER-IDENTITY.md)
