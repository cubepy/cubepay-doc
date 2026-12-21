## 2026-12-21 — Merchant payment status

Added the optional [merchant lookup](./docs/API-REFERENCE.md#merchant-payment-status) guide with PHP, Python and Node.js examples. Availability depends on server rollout.

## 2026-12-21 — Card payment status

Added [status lookup examples](./docs/API-REFERENCE.md#check-payment-status) for cURL and Node.js, explained when to verify a payment, and documented `GET /smspay/status.php` in OpenAPI.

## 2026-10-21 — Retired-service cleanup and Android 2.8.2

Removed discontinued-service instructions from the current documentation. App 2.8.2 build 80 removes the old transaction badge and unused resources while preserving settings, reports and the sending queue. [Official app](https://github.com/cubepy/cubepay-doc/releases/tag/android-latest).

## 2026-10-15 — Mismatch notification synchronization

Documented automatic bot notification edits after Mini App approval/rejection, button removal, display-only retries and older-message limitations. Updated help content and search. [Guide](docs/MISMATCH-CONFIRMATION.md).

## 2026-10-15 — Mismatch confirmation without a buyer receipt

Documented the bot and Mini App paths, bank/order verification, and retained ambiguity, expiry and duplicate safeguards. Added a help-site content/search update package. [Guide](docs/MISMATCH-CONFIRMATION.md). No APK release or change to late-receipt rules.

![CubePay](../cubepay-logo.png)

## 2026-10-12 — Buyer identity

Added the guarded Faoxima installer, buyer identity guide, and links to upstream Faoxima/Mirzabot PRs. The custom Mirzabot bridge forwards buyer identity and the PHP example client accepts an optional username. No historical invoices or APK release changed.


## 2026-10-11 — Android 2.6.3, build 65

- Each delivery/test result and CSV row now includes the originating filter and bank sender.
- Existing reports are preserved; missing historical filter identity is explicitly unknown.
- The same signed build 65 was published with tag v2.6.3 and the stable public link updated. Build 63 is archived.
- Persian and English Android guides now describe the new report labels.

## 2026-10-11 — Integration kits and late receipts

- Added PHP, Python and Node.js kits with persistent orders, amount/order checks and duplicate callback handling.
- Added bilingual quick starts, a ZIP download and offline contract tests.
- Documented eligible receipt submission and merchant decisions within one hour after original expiry, without extending the payment deadline.
- Existing integrations and the Android APK are unchanged.


All notable changes to this project are recorded here, in chronological order.

---

## 2026-10-10 — Product presentation

- Added original branding, product screenshots with demo data, and merchant/developer entry points.
- Placed downloads, iPhone setup, API documentation and support at the top.
- Updated both languages and maintainer guidance. This is a documentation update, not a new app release.

## 2026-10-10 — Android 2.6.2, build 63 published

- Published the official build 63 APK at the stable download URL; retained 2.6.1 as a prior-version asset.
- Updated Android setup for easy onboarding, active-code recovery, permissions and both forwarding methods.
- Corrected the obsolete second-path toggle and explained connection tests versus payment confirmation and fulfillment.
- iPhone instructions continue to support both internet and SMS forwarding.
- Documented optional buyer usernames and the limits of identity on historical invoices.

## 2026-10-09 — Restore both iPhone forwarding methods

- Restored internet-independent SMS forwarding instructions alongside internet forwarding.
- Distinguished the bank sender, CubePay destination and registered outgoing SIM; kept SMS independent of network errors.
- Preserved working setups and documented both-method operation and SMS charges.

## 2026-10-09 — Simplified iPhone setup

- Three setup stages with separate iOS 27 and earlier-version instructions.
- Clarified the single-action template, complete personal URL replacement and message input.
- Moved troubleshooting out of the main flow and separated bot tests from phone automation checks.

## [2.11.0] — the web panel got documented, group alerts, and first-party QR

Five of this round's seven changes landed in the web panel — which **until today had not a single page of documentation**. Now it does.

### Added
- **[`docs/WEB-PANEL.md`](docs/WEB-PANEL.md)** (both languages) — the panel guide: signing in, why it sometimes asks for a code again, what each section does, and explicitly **what is bot-only**.
- **[`docs/GROUP-ALERTS.md`](docs/GROUP-ALERTS.md)** (both languages) — announcing every confirmed payment in a Telegram group. For merchants with staff who should see payments without having access to the account.
- **Crypto wallet management in the panel** — three currencies, each with its own address. Two rules are now documented: changing the address voids the previous approval, and the last wallet cannot be deleted while crypto is on.
- **Co-owner in the panel** — view, remove, and **withdraw an invite that was never accepted** (that last one did not exist in the bot either; invites never expired and could not be taken back). Adding stays bot-only on purpose, because it needs the other person's consent.
- **Payment methods and the sandbox token in the panel** — four switches that used to be bot-only.
- **A QR on every payment link** in the panel, with a save button — for print, menus and shop windows.
- **Share buttons on manual invoices** in the bot — Telegram and WhatsApp.
- Five new rows and questions across [`START-HERE.md`](START-HERE.md) and [`docs/FAQ.md`](docs/FAQ.md) (both languages): what the panel is, where to add a co-owner, link QRs, and group alerts.

### Changed
- **The crypto payment page's QR no longer comes from `api.qrserver.com`.** Until now every page load sent the customer's deposit address to an outside server, and if that server was down or blocked the QR simply did not appear. It is now generated in the customer's own browser with `qrcode-generator 2.0.4` (MIT), shipped unmodified from npm with its `sha256` verified at install time. The output is SVG, so it stays sharp in print too.
- **Fixed the panel's "turn on crypto" error message.** It claimed the wallet address could "only be saved from the bot" — untrue since that section was added to the panel itself.

### Security
- **Saving and deleting a crypto wallet address in the panel now requires re-confirmation.** The first version of that feature did not, and that was a mistake: the settlement destination is read from `payout_wallets_json`, the `whitelisted` flag gates no payout anywhere in the code, and on accounts set to instant settlement the next incoming payment would go to the new address automatically. A stolen session could therefore redirect the money — a bigger risk than adding a card, which already had this guard. Removing a co-owner and withdrawing an invite were added to the same list.

## [2.10.0] — Simplified the landing page

A merchant said the docs were complicated. They were right — but the problem wasn't length, it was **duplicated navigation**: the `README` listed the same destinations three times in three shapes.

### Removed
- **The repository file tree from `README`** (both languages). It duplicated the platform table, was missing three files that exist, and needed hand-updating with every new doc.

### Changed
- **The "Quick Start" section is shorter**: one recommended endpoint and two links, instead of three endpoint blocks and three reference links.
- **SMS-forwarding guides moved out of the platform table.** They sat next to "which platform do I connect to", when they are really a setup step. They now live in Step 2 of [`START-HERE.md`](START-HERE.md), linked directly — that step previously had no links at all.

---

### Changed
- **[`docs/examples/python-example.py`](docs/examples/python-example.py) was rewritten.** The old version only showed the legacy card endpoint. It now covers the whole flow in one file: creating the order through the unified router, building the payment message (including the in-bot card when `show_card_in_bot` is on), confirming with `verify-payment`, and checking the crypto callback signature.

### Added
- Two rows in the routing table of [`START-HERE.md`](START-HERE.md) — one for Python, one for other languages. Anyone not writing PHP previously had no obvious path.
- A note at the top of the "render the payment inside your bot" section of the generic guide, sending non-PHP readers straight to the example for their language.

---

### Fixed
- Five places in the docs still gave the old path "⚙️ More Settings → 💳 Payment Methods". That button has lived under "🏪 My Store" for a while now. Fixed in `START-HERE.md`, `docs/FAQ.md`, both languages of `CRYPTO-API-REFERENCE.md`, and `generic-integration-guide.md`.

---

### Changed
- **[PR #17](https://github.com/Mmd-Amir/Faoxima/pull/17) and [PR #23](https://github.com/Mmd-Amir/Faoxima/pull/23) were merged and shipped in `v1.0.1`.** Both "show the card inside the bot" and "pass the fee to the customer" are now native to Foxima.
- The Foxima guide and [`docs/CARD-IN-BOT.md`](docs/CARD-IN-BOT.md) changed from "on `main` but not in a release" to "available from `v1.0.1`".
- Added a "⚖️ Passing the fee on to the customer" section to the Foxima guide, with the value table and a worked example, plus its row in the gateway-settings table.
- [`customer-fee-passthrough-guide.md`](integrations/customer-fee-passthrough-guide.md) no longer says the feature was retired for Foxima — it ships natively now.

---

### Changed
- **Foxima now has this feature** — [PR #17](https://github.com/Mmd-Amir/Faoxima/pull/17) was merged. The Foxima guide and [`docs/CARD-IN-BOT.md`](docs/CARD-IN-BOT.md) changed from "pending review" to instructions for enabling it.
- Both docs now say explicitly that the change is **on `main` but not yet in the `v1.0.0` release** — anyone who installed from the release has to update the bot first, or flipping the toggle does nothing.

---

### Changed
- **The Foxima guide was rewritten from scratch** → [`integrations/faoxima-guide.md`](../integrations/faoxima-guide.md). As of Foxima v1.0.0 the CubePay gateway ships inside the bot itself, so setup is three steps: get your token, enter it under "💎 Finance & reports → 🟦 CubePay → ⚙️ Settings → 🔑 Set API token", and switch the gateway on.
- The guide explains that card and crypto both run through that one gateway (the unified router), and that the customer is not redirected out of the bot after paying.

### Removed
- **`integrations/faoxima-ready-files/`** (eleven PHP files plus its guide) and **`integrations/faoxima-integration-guide.md`** (the manual-edit guide) are gone — the native gateway makes them unnecessary. Their code remains in git history.

### Added
- An English version of [`docs/CARD-IN-BOT.md`](docs/CARD-IN-BOT.md), which until now existed only in Persian.

---

### Added
- A troubleshooting section in [`docs/CARD-IN-BOT.md`](docs/CARD-IN-BOT.md): when no card is registered under "💳 Manage cards", the API returns an empty card and no in-bot message is sent — while the web payment page still shows a card, which makes the cause easy to miss.

---

### Added
- **[`docs/CARD-IN-BOT.md`](docs/CARD-IN-BOT.md)** — one page that says, for each kind of integration (Foxima ready files, the Mirzabot custom-gateway bridge, free Mirzabot, your own code, WooCommerce), exactly what is needed to use "show card in bot".
- A "show the card inside the bot" section in the free-Mirzabot guide, which previously did not mention the feature at all.

### Fixed
- **Corrected misleading wording in the docs.** The Foxima guide said "no need to touch the file" and the FAQ answer implied the same, when in fact the toggle only surfaces `show_card_in_bot` in the API response and the merchant's own file has to be a version that reads it. Both now say plainly: update the file first, then flip the toggle.
- The Mirzabot bridge README was rewritten from "only one thing is needed" into three explicit steps (update the file → bot token → toggle).

---

### Added

- **A "🤖 Show card in bot" setting** under "🏪 My Store → 💳 Payment methods". In 2.4.1 this could only be switched on by editing a file on the merchant's own host; it now lives on the account, like the post-payment redirect, and the ready files follow it by themselves.
- The create-invoice response carries `show_card_in_bot`, so any custom integration can read the same preference. It defaults to off, so no merchant sees a change unless they ask for one.
- The in-file constants (`CUBEPAY_SHOW_CARD_IN_BOT` / `SHOW_CARD_IN_BOT`) remain as a local override: `true` means always on, whatever the account says.

### Compatibility

- Integrations that do not know the field keep working untouched, and the ready files behave exactly as before when the response lacks it (an older server).
- The Mirzabot bridge still needs `TELEGRAM_BOT_TOKEN`, since that file runs outside the bot; the account setting only decides on/off.

---

### Added

- A `CUBEPAY_SHOW_CARD_IN_BOT` constant in `business_logic_1.php`. It defaults to `false`, so no merchant sees any change; set it to `true` and a second message goes to the customer alongside the payment link, carrying the card number, holder, exact amount and deadline.
- It is only sent when CubePay's response includes a card (the card path). The main message with the pay button is built by Foxima's own code, so this sits *next to* it rather than replacing it — the guide says so explicitly, so nobody expects a replacement.
- The same switch was added to the [Mirzabot bridge](../integrations/mirzabot-custom-gateway/) (`SHOW_CARD_IN_BOT` + `TELEGRAM_BOT_TOKEN`). There the bridge only hands a link back to the bot, so sending a message needs the merchant's own Telegram bot token; leave it empty and the feature stays quietly off.

---

### Added

- **The create-invoice response now includes `card`, `expires_at` and `expires_in_minutes`.** The API only ever returned a link to the payment page, so a merchant who wanted to show the card number and amount *inside their own bot* — never sending the customer to the web at all — had no way to do it, even though that data was already stored on the invoice. Added to `create-payment.php` and the card path of `create-order.php`.
- A copy-paste "show the payment inside your bot" example in the [generic integration guide](integrations/generic-integration-guide.md) (Persian and English).
- **A ready-made bridge for Mirzabot's "custom gateway"** — [`integrations/mirzabot-custom-gateway/`](../integrations/mirzabot-custom-gateway/). Newer Mirzabot builds dropped their built-in gateways in favour of a custom API; this single file speaks both ends and re-checks every callback with CubePay before telling the bot to deliver.

### Fixed

- **The "existing open invoice" path returned no card.** When a customer pressed pay a second time, the server returned the still-open invoice without `card`, leaving the merchant's bot with nothing to display. It now returns the card and the *remaining* minutes, not the original TTL.

### Compatibility

- Purely additive: no field was removed or changed, so every existing integration keeps working. These fields are only ever returned to the merchant's own token.

---

### Changed

- **"🧾 Create manual invoice" is now "🔗 Payment link".** The feature was already what merchants were asking for — your own amount and validity window, a unique link with its own unique amount — but its name and wording ("this is a test environment…") made it read as a toy rather than something to hand a customer. No logic changed, only labels and copy; the old button still works (Telegram caches keyboards on some phones).
- **It moved menus:** "🔗 Payment link" went from "⚙️ More settings" to "🏪 My Store". Creating a link for a customer is everyday selling, not configuration.

### Added

- **"🧪 Test invoice"** under the "🧪 Connection test" menu. It uses the sandbox token: no real money moves, no fee is reserved, no card is required, and the payment page offers "simulate successful/failed payment" buttons.
- The bot's own copy states plainly that a test invoice does **not** exercise the SMS path (there is no real bank SMS), and points to "🧪 SMS test (forwarder)" / "🧪 Webhook test" or a small real payment link instead — which is what merchants had been using the manual invoice for.

---

### Added

- **A "🔀 Redirect after payment" toggle** under "🏪 My Store → 💳 Payment methods". Turning the redirect off used to require editing the bot's or site's code; it is now a button. An explicit `redirect_after_payment` in the API request still wins over it.
- **A "🤖 My bot's username" setting** in the same menu. Once saved, the success card on the payment page shows a **"Close and go to the bot"** button instead of "Close this page", taking the customer straight into that bot's chat.
- **A floating "Your payment was successful" card** on the payment page, replacing the small line at the bottom. It is shared by all four payment-page themes and only appears when the redirect is off.

### Fixed

- **The "choose a method" path ignored `redirect_after_payment` entirely.** Whenever both card and crypto were enabled, the card invoice was created without the flag, so the customer was always redirected regardless of the setting. The value is now resolved before the paths branch and stored on the order.

### Changed

- **New accounts start with the redirect off** (most integrations are bot-driven). Existing accounts were left on, unchanged.
- **The Foxima ready files** send the parameter explicitly as `false`; the same change was submitted upstream for Mirzabot as a pull request.

---

### Added

- **The SMS secret is now read from three places:** the `X-CubePay-Secret` header, the request body (JSON/POST), and — as before — the URL query string. That is also the precedence order.
- The bot and mini app now present the **clean URL + secret-in-body** form as the recommended setup, with a separate copy button for the body template.

### Changed

- The Android and iOS guides were updated to match, including *why*: HTTPS encrypts the request so the secret never leaks on the wire, but the web server's access log stores the full URL *after* decryption — and on shared hosting the log format cannot be changed. Browser history and screenshots have the same problem.

### Compatibility

- **No merchant is cut off.** The old form (`?secret=...` in the URL) remains fully supported and was deliberately kept: many general-purpose forwarder apps only send GET with URL parameters. Migrating is entirely optional and not urgent.

---

### Changed

- **The Android and iOS guides no longer present the webhook as a "method you choose".** The webhook is always on and there is no button to switch it off — the "Prerequisite" section used to say "select the Webhook method", which led merchants to believe that turning on MeliPayamak forwarding would cut their webhook off.
- **A new "Second path: forward to the MeliPayamak number" section was added to the Android guide**, and the equivalent note in the iOS guide was completed: the two paths complement each other rather than replacing one another, and they belong in **the same** forwarder-app filter (not a new one).

### Fixed

- **A trap a real merchant fell into is now documented explicitly:** the MeliPayamak path is only accepted server-side while the "Second path" button in the panel is on. While it is off, an SMS forwarded to the number is **discarded** — yet the forwarder app reports "sent successfully", because it only sees the message leaving the phone, not whether the server accepted it. This is the one case where the app's green report does not mean the path works.
- **Android troubleshooting section:** an **HTTP 403** on the webhook is now explained by its actual cause — the `secret` inside the app no longer matches the `secret` currently in the panel (usually a stale URL left in the app).

---

### Fixed

- **The post-payment chain no longer gets lost when the process dies.** On a real install (a crowded shared host) the process was sometimes killed midway after payment: the service got created, but the delivery message, the buyer's wallet deduction, and the channel report never happened. The ready-file set now makes the wallet deduction **atomic and at-most-once** (transaction + marker), **auto-rescues** any half-finished order on the next callback (missed deduction + a compensating channel report), and speeds up an image-processing hotspot (22 Gaussian blurs for the QR background) ~40× — the main thing getting the process killed.
- **Built-in diagnostic log:** `payment/ZarinPay/cubepay-callback.log` records the delivery path step by step (self-rotating, ~1MB max) — turning future debugging from hours into minutes.

### Changed

- Two files joined the required ready-file set: `database_helpers_2.php` and `bot_api_helpers.php` (paths in the guide). The former is a companion to the new `successful.php` — install both or neither.

---

### Added

- **New guide for bot platforms:** ["Passing the fee on to the customer"](integrations/customer-fee-passthrough-guide.md) — the spec of this pattern plus reference code, for any platform (Mirzabot, Seamless, Zitac, …) that wants to offer the same capability. (Persian + English)

---

### Added

- **🎫 Support tickets inside the bot.** From "📢 News & support → 🎫 Open a ticket", describe your problem; a numbered ticket is created and the support reply arrives in the same bot. "📋 My tickets" shows each ticket's status. Escalation from the AI assistant now feeds the same ticket system.

### Changed

- **🏷 Store IDs are now automatic.** New merchants no longer type a name during sign-up; they automatically get an ID like `cubepay-1000`, and registration is one step shorter.
- **"Mismatched deposit" messages are clearer.** Each message now carries its own code, the SMS time, the card's last 4 digits (when present) and a list of your other pending invoices — with several invoices and deposits in flight, every message identifies exactly which deposit it is about.

### Fixed

- **A duplicated bank SMS no longer produces duplicated messages.** If the same bank SMS reaches the system more than once (forwarder retry, or two channels at once), only the first delivery is processed — one deposit, one message, one decision.

---

### Changed

- **The Android app is now downloaded from GitHub, and its link no longer changes.** The new address:

  ```
  https://github.com/cubepy/cubepay-doc/releases/download/android-latest/CubePay.apk
  ```

  It always points at the latest build, so you can bookmark it or put it in your own internal guide and forget about it. The download button inside the bot now goes to the same place.

### Fixed

- **The build served by the docs and the build served by the bot's button were not the same.** The file was kept in two separate places and one of them had fallen behind. Both now come from a single source, so that mismatch can no longer happen.

> If you already have the app installed, there is nothing to do — just use the new link for future updates.

---

### Changed

- **The toman-to-crypto rate now comes from several independent sources.** Previously, if the single rate source was unreachable the system silently fell back to a fixed number — and if that number had drifted from the market, withdrawals used the wrong rate with nobody aware. Now if one source is down, the next is tried.
- **Implausible rates are rejected.** Each new rate is compared against the last known-good one; if it differs by more than the allowed margin it is not accepted. This guards against the worst case: some sources publish the **official** currency rate rather than the free-market one, which is about 35% lower and would have paid out roughly 50% more crypto than you are owed.
- **A genuine market jump is still recognised.** If every source reports a new rate and two independent sources agree on it, the market really did move and the new rate is accepted — so the system does not get stuck on a stale one.

> The rate is still **locked at the moment you submit a withdrawal request**, so later market movement does not affect it.

---

### Fixed

- **A withdrawal that had failed could, in rare circumstances, also be recorded as settled.** When sending crypto fails, the amount returns to your available balance immediately; but it was possible for that same withdrawal to later be marked successful too, leaving the ledger inconsistent.

  Now **every withdrawal has exactly one final outcome** — either successful or returned, never both. That guarantee is enforced at the database level, not only in application logic.

> This never occurred on any merchant's account; it was found during a routine review. No action is needed from you.

---

### Fixed

- The settings button in the admin panel's merchant list did not open.

### Security


> These changes affect only the admin panel (which was already restricted to the bot owner) and change nothing in the merchant-facing API.

---

### Fixed

- **Crypto callback was never fired** — due to a missing line in the IPN webhook, when a crypto payment reached a final state (`finished`/`failed`/`expired`), the notification to the merchant's `callback_url` never actually happened — even though the function was fully written and the HMAC signature implemented inside it. That meant merchants relying solely on the callback (rather than `check-order-status.php`) were never told automatically that their customer's crypto payment had completed. Now fixed.
- **No retries and no delivery confirmation** — the callback used to be sent exactly once, and the result (whether it actually reached the merchant's server) was never checked. It now retries up to 3 times with delays, and inspects and logs the merchant server's HTTP response code.

### 📌 Recommendation for merchants

Even though this bug is fixed, we recommend polling [`check-order-status.php`](./docs/CRYPTO-API-REFERENCE.md#status-check-polling-optional) periodically for orders still "pending", in addition to relying on the callback — networks are always unpredictable, and this is one extra layer of certainty.

---

## [2.0.0] — CubePay becomes a Payment OS (long-polling, risk engine, sandbox, developer portal, settlement, queue)

This is the largest update to CubePay so far — it effectively turns the gateway from a "card-to-card confirmer" into a more complete financial backend. Nothing in the existing API contract (`create-payment`, `verify-payment`) changed; everything here is additive, not a replacement.

### Added

- **Long-polling for payment status** — instead of answering immediately, the request stays open for up to 20 seconds and responds the moment the status changes. Real-time confirmation latency dropped from ~4 seconds (the old polling) to ~1 second, with no WebSocket or new infrastructure. The duration is configurable.
- **A real wallet ledger** — the "Wallet" tab now separates "available balance" from "pending" (fees reserved against open, not-yet-expired invoices), together with the full history of every wallet transaction.
- **Risk engine (customer phase)** — each invoice gets a 0-100 risk score on the first visit to the payment page (based on repeated IPs, several different merchants from one IP, deviation from the merchant's average amount, suspicious User-Agent). It is only an advisory signal and never blocks a payment.
- **Risk engine (merchant phase)** — the `🚨 Merchant risk` admin menu lists merchants with a high deposit-mismatch rate, a high failure rate, a high average customer risk, or a sudden jump in volume.
- **Merchant dashboard (analytics tab)** — 14-day turnover chart, success rate, average transaction amount, busiest hours, and the ratio of automatic to manual confirmations.
- **Sandbox mode** — every merchant gets a test token (`test_...`) separate from the real one; invoices created with it neither deduct a real fee nor need a real card, and the payment page shows "simulate success/failure" buttons instead of a card number. For testing an integration before going live.
- **Developer portal** — full documentation plus a live API explorer; you can create and simulate an invoice directly with the test token, without writing any code.
- **API versioning** — all the main endpoints are now also available under `/api/v1/` (the old paths keep working unchanged), so future updates never break existing merchants.
- **SMS processing queue optimisation** — the SMS webhook now answers the forwarder app immediately after recording the payment, and performs the slow network work (Telegram, merchant webhook) afterwards — to avoid timeouts and pointless retries under load.

### Fixed

- Multi-payment router bug: on the "both payment methods" path, card invoices were never stored, so card payments always came back as "pending" even after a successful payment. They are now stored and read correctly.
- The "📚 API documentation" link (both in the bot and in the Mini App), which pointed at an empty/abandoned GitHub repository, now points at the real developer portal.

### Security

- Risk scores and anomaly signals are advisory input for manual review only, and make no automatic decisions (no blocking, no rejecting payments).
- The sandbox simulation endpoint verifies that the invoice really is a test invoice before doing anything; on a real invoice it always returns 403.

---

## [1.13.1] — Fix: crypto payment callbacks were never actually sent

> ℹ️ Numbering note: this entry and the Persian `2.0.1` describe the same fix. The two changelogs drifted apart in numbering — match entries by content, not by version tag.

### Fixed

- **Crypto callback was never fired** — due to a missing call in the IPN webhook handler, when a crypto payment reached a final state (`finished`/`failed`/`expired`), the notification to the merchant's `callback_url` never actually happened — even though the function that builds and signs (HMAC) the payload was fully implemented. This meant merchants relying solely on the callback (instead of `check-order-status.php`) never learned that their customer's crypto payment had completed. This is now fixed.
- **No retries, no delivery verification** — callback delivery previously happened only once, and the result (whether it actually reached the merchant's server) was never checked. It now retries up to 3 times with delays, and checks/logs the merchant server's HTTP response code.

### 📌 Recommendation for merchants

Even though this bug is fixed, we still recommend also running a periodic check with [`check-order-status.php`](./docs/CRYPTO-API-REFERENCE.md#status-check-polling-optional) for orders still "pending", in addition to relying on the callback — networks are unpredictable, and this is an extra layer of reliability.

---

### Added

- **Crypto payment callback to the merchant's site** — until now, only card payments notified the merchant's `callback_url`; now crypto payments do too (via a new `callback_url` parameter in `create-crypto-payment.php` and the unified router), signed with HMAC-SHA256 (key = the merchant's API token) to prevent forgery.
- After a successful/failed crypto payment, the customer's browser automatically returns to the merchant's site (exactly like the existing card-payment behavior).
- **WooCommerce plugin v1.1.0** — support for crypto payments via a new optional settings field (fully backward-compatible); new technical docs: [`docs/CRYPTO-API-REFERENCE.md`](./docs/CRYPTO-API-REFERENCE.md)
- **Multiple crypto wallets per merchant** — previously each merchant could only register one address/currency; if their customers paid in several currencies, settling the other currencies would get stuck. Now a separate address is registered for each currency (USDT-BEP20 / TRX / TON).
- The "Merchant Crypto Wallets" admin panel now lists per (merchant, currency) pair, not just per merchant.

### Fixed

- 🔴 **Important security bug:** the cron-job financial scripts (weekly/daily settlement, commission withdrawal, expiring abandoned invoices) had no protection and could be run directly from a browser. They now only run from the command line (CLI).
- 🔴 Logs, SQLite files, and config files were in web-accessible folders, and directory listing was also enabled; closed off with `.htaccess`.
- A display bug on the crypto payment page that caused the deposit address not to show after selecting a currency (the payment itself was recorded correctly, only the display was broken).

### Security

- HMAC-SHA256 signature for crypto payment callbacks (full details in [`docs/CRYPTO-API-REFERENCE.md`](./docs/CRYPTO-API-REFERENCE.md))
- Sensitive cron-job scripts restricted to CLI execution only
- Direct web access to logs/configs/local databases blocked

---

### Added

- **Crypto payments** — in addition to card-to-card, customers can now also pay with **USDT (BEP20/BSC network), TRX, or TON**. Settlement happens through NOWPayments and its Sub-partner mechanism (each merchant has a separate, independent account).
- **The customer picks the currency themselves** — exactly like well-known crypto gateways; the merchant doesn't need to specify the currency in advance.
- **Unified payment router (`pay/create-order.php`)** — a single endpoint that, depending on the merchant's settings, creates a card invoice directly, creates a crypto invoice directly, or shows the customer a "Card or Crypto?" page and routes them based on their choice.
- **Independent enable/disable per payment method** — from the new "💳 Payment Methods" menu, a merchant can turn card-to-card and crypto on/off independently (with the restriction that at least one must always stay enabled).
- **Merchant-chosen crypto payout schedule** — weekly, daily, or instant (immediately after every successful payment).
- **Crypto wallet management** — merchants register their receiving address and currency from "💰 Crypto Payout Wallet," see their live unsettled balance, and can withdraw early (ahead of their configured schedule) with the "💸 Withdraw Now" button.
- **Admin panel for managing wallet whitelisting** — a complete list of merchant-registered addresses, separated into "pending" and "approved."
- **60-minute validity period for crypto invoices** (matching card invoices) + a live countdown on the payment page.
- **Full no-code testing** — "🧾 Create Manual Invoice" now has three options: card, crypto, or both (to see exactly what a real customer experiences, under any settings combination).
- Redesigned the crypto payment page and the "choose method" page using the same design language as the card-to-card page (Vazirmatn font, ticket-style layout, brand color) so the user experience is consistent across the whole flow.

### Changed

- The platform fee on crypto transactions is calculated as a percentage (not a fixed Toman amount), since the amount is in crypto, not Rial.
- The Toman commission wallet (for card-to-card) and each merchant's crypto balance are kept **completely independent, with no overlap whatsoever**, even if the merchant enables both methods at once.

### Fixed

- Transaction date/time display in the bot, which used to show the Gregorian calendar in the server's time zone, was converted to the Persian (Jalali) calendar and real local time.

### Security

- Incoming IPN authentication from NOWPayments is checked via an HMAC-SHA512 signature.
- Creating a crypto payment from the customer side (in the browser) never has access to the merchant's API token; all sensitive requests happen server-side.

---

### Added

- **The merchant web panel is now complete** — in addition to earlier features (wallet, transactions, discrepancies), you can now do the following right from the Mini App: fully manage cards (add/remove/enable/rotation mode), change the fee-compensation percentage, create manual invoices, choose and test the bank-SMS receiving method (webhook/MeliPayamak), view referral info, and export to Excel.
- **"🧪 Test SMS Connection" button** — creates a free test invoice and sends a synthetic bank SMS through the real path (webhook or MeliPayamak) so you can confirm your pipeline is healthy without an actual deposit.
- **A separate forwarding number for the MeliPayamak method** — for when your Telegram account differs from the phone/SIM linked to your bank.
- **Terms warning before the initial top-up** — before paying, you explicitly confirm you've read the terms and documentation, and that the amount is non-refundable.

### Changed

- The bot's menu was fully reorganized and categorized (grouped buttons with submenus instead of one long list) and buttons are now arranged two-by-two.
- The "SMS Connection Guide" button was renamed to "Choose Deposit Confirmation Method."
- A Forwarder app connection guide was added for the MeliPayamak method too (previously only available for webhook).

### Fixed

- 🔴 The number format MeliPayamak sends for the SMS sender (without a leading zero) used to be flagged as invalid.
- A temporary issue that caused the merchant web panel to sometimes get stuck on "Loading" was fixed.

---

### Added

- **A second deposit-detection method: SMS forwarding via MeliPayamak** — in addition to the webhook (URL), merchants can now forward their bank SMS directly (SMS-to-SMS) to a MeliPayamak shortcode; the merchant is identified by the sender's phone number, without needing the phone to have constant internet access
- Merchants can define a **forwarding number separate from their account's registration number** (for when the Telegram account uses one phone/SIM but the bank SMS comes from a different number)
- From a new settings page ("📡 Bank SMS Receiving Method"), the admin can:
  - Turn webhook and MeliPayamak on/off independently (disabling either one deactivates that method's tokens)
  - Configure/regenerate the MeliPayamak shortcode and its global token
- A step-by-step Forwarder app guide for the MeliPayamak method (destination = Phone Number/SMS instead of a URL), alongside the webhook guide
- **Admins can register an IBAN (Sheba) number for each merchant** (from within "Manage Merchants")
- **A platform IBAN number** for merchant wallet top-ups, separate from and alongside the existing card
- **Terms warning before the initial top-up**: the initial top-up message now explicitly states that paying means accepting the terms, having fully read the GitHub documentation, and that the amount is non-refundable; the merchant must explicitly confirm this warning before seeing the actual payment button
- The admin menu was split into two levels: the main menu now only has "🛠 Management" and "🏪 My Store"; all other sections (merchants, fees & stats, system settings, announcements & logs) moved under "Management"

### Changed

- The merchant and admin menus, which had gotten crowded, were redesigned into smaller categories with buttons arranged two-by-two (instead of stacked vertically)
- The "SMS Connection Guide" button was renamed to "Choose Deposit Confirmation Method" for clarity

### Fixed

- 🔴 **Phone number detection bug:** the number format MeliPayamak sends for the SMS sender (without a leading zero, like `9123456789`) used to be incorrectly flagged as invalid, causing real transactions to go unconfirmed; this format is now supported

---

### Fixed

Misleading "already charged" message on the wallet top-up result page — now a success message with the real balance is shown in this case too

The payment page amount changed from Toman to Rial to match banking apps

A "Return to bot" button was added to the payment/wallet top-up pages

Removed the "Web dashboard" reply-keyboard button from menus — replaced with the Telegram Menu Button (more stable initData)

### Added

Detection of mismatched deposit amounts (less/more than the invoice amount) + notification to the merchant with manual approve/reject buttons

---

### Added

- **Mandatory initial top-up** — a new merchant must deposit a test amount (default 40,000 Toman) before their token/webhook is activated; enforced both in the bot and in the API itself
- **API rate limiting** — in addition to the SMS webhook, `create-payment` and `verify-payment` now also have rate limits (60 per minute per merchant)
- Complete documentation overhaul: `START-HERE.md` (path-selection guide), `generic-integration-guide.md` (integration guide without Foxima), `API-REFERENCE.md` (technical reference separate from the README)

### Changed

- Invoice expiry time changed from 30 to 15 minutes, configurable (platform default)
- Ability to set a custom expiry time for each manual invoice (5 to 1440 minutes)

---

### Fixed

- 🔴 **Important fee logic bug:** the split percentage used to also reduce the amount deducted from the wallet. Now the fixed fee is **always deducted in full** from the merchant's wallet; the percentage only determines how much of it is passed on to the customer
- 🔴 **Important security bug:** if a merchant hadn't registered a card, their invoice would use the platform owner's card instead of erroring out (risk of money going to the wrong person). Now, without a card, no invoice (automatic or manual) can be created at all

### Added

- **Referral program** — each merchant gets a dedicated invite code/link; a percentage (default 15%, adjustable) of the referred merchant's actual fees is added to the referrer's wallet — deducted from the platform's profit, not from the referred merchant, so it's inherently safe from abuse
- The admin can now also view their own merchant account (token, cards) from within the bot
- A dedicated, separate card for "merchant wallet top-ups" — completely distinct from the platform's own sales cards

---

### Added

- Invoice messages (wallet top-up / manual invoice) are now **automatically edited** after payment — no more leftover unusable buttons
- Redesigned and removed the "ZarinPal" name across all Faoxima layers (admin chat, web panel, gateway status list) — replaced with "CubePay"
- A "ready-made files" package for quickly connecting Faoxima, without manual editing

---

### Added

- Tiered wallet top-up bonus (5% to 20% depending on the amount)
- A complete, documented review of the financial path: atomic locking, blocking transactions when balance is insufficient, direct notification to the merchant when balance runs low

---

### Added

- Optional IBAN (Sheba) display next to the card (only for instant transfers)
- Increased the unique invoice identifier (authority) length from 32 to 50 characters
- **Manual invoices** — create a payment link from the bot, no coding required
- Live display of the merchant's fee amount in "My Panel"

---

### Added

- Terms-and-conditions confirmation during merchant registration
- Full transaction Excel (CSV) export from the bot
- Official FAQ and Changelog documentation

---

### Added

- Mandatory Telegram channel membership to use the bot
- Phone number verification by sharing a real Telegram contact (not manual typing)
- A "Main Menu" button in every section
- A guide for downloading and configuring the SMS Forwarder app, with a prominent warning about the phone needing constant internet access

### Fixed

- Business name/card name not being escaped in Telegram HTML messages, which could break the message entirely
- The "Manage Merchants" section was showing/editing an old, unused column for the card

---

### Added

- Multiple cards per merchant + rotation mode (manual / random / hourly)
- Configurable custom fee per merchant
- Automatic wallet top-up from within the bot
- Direct Telegram notification to the merchant after every successful transaction
- Overall transaction statistics for the admin (daily/weekly/monthly/total)
- Full merchant management from the bot (edit, change status, delete)

### Fixed

- Fee reservation was made atomic so the wallet can't go negative under high concurrency
- Prevented duplicate registration with a unique lock on the Telegram ID

### Security

- Prevented SSRF on merchants' callback addresses
- Rate limiting on the SMS webhook

---

### Added

- Converted from a single-user system into a multi-merchant platform
- A separate merchant management bot (registration, admin approval, merchant panel)
- Official PHP SDK (`CubePayClient.php`)

---

### Added

- Creating and confirming card-to-card transactions with automatic detection from bank SMS
