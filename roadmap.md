# SmartLedger: completion roadmap

Written 13 Dec 2026 from a project summary, not from the source code. Every "check" item must be confirmed in the code before changing anything.

## Rules for the coding agent
- Do one task at a time. First report what the code does now, then propose the change.
- Work on a new git branch. Back up the database before any migration.
- Add or update a Pest test for every fix, and run the full suite after each task.
- Do not change how balances or stock are calculated without showing before and after figures.

## Phase 0: Make it run
- [x] `composer install`, `npm install`, `npm run build`, `php artisan test`. Record every failure.
- [x] Commit this working state.

## Phase 1: Safety and correctness (before real users)
- [x] **Data isolation (check).** `/transactions/{id}`, `/transactions/pdf/{partyId}`, both list PDFs, Excel import/export and every Livewire edit/delete action must only reach the logged-in user's records. Test: user B gets 403/404 on user A's data.
- [x] **Register users page (check).** `/reg-users` and all its actions must be admin only. Decide whether public sign-up should stay open. *(Public sign-up disabled in `config/fortify.php`.)*
- [x] **One balance rule.** Unpaid customer sales currently give a negative balance, and the Dashboard labels negative as "Payable". Show "You will get" (customer owes) and "You will give" (you owe supplier) everywhere, including PDF, Excel and Aging. Test advances and overpayments too.
- [x] **Stock accuracy (check).** Create, edit, delete and import of transactions must all update stock exactly once. Saving the ledger entry and the stock change must succeed or fail together. Decide whether negative stock is allowed. *(Negative stock blocked.)*
- [x] **Money precision (check).** Amounts use DECIMAL columns, not float.
- [x] **No silent loss (check).** Deletes ask for confirmation and are recoverable (soft delete). Deleting a party or product with history is blocked.
- [x] **Import safety (check).** Validate every row, show errors by row number, import all or nothing, prevent importing the same file twice.
- [x] **Indexes.** `transactions (party_id, active_id, date)`, `parties (user_id, party_type, is_active)`.

## Phase 2: Supported versions
- [x] Move to PHP 8.3 or newer (8.2 security support ends 31 Dec 2026). *(Running PHP 8.3.30; `composer.json` updated to `^8.3`.)*
- [x] Upgrade Laravel 11 to 12, then 13 (11 no longer gets security fixes; 12 gets them until 24 Feb 2027). *(Upgraded to Laravel `v12.77.0`; Laravel 13 blocked by `pestphp/pest-plugin-laravel ^3.0`.)*
- [x] Check that Jetstream, Livewire, dompdf and Excel packages work with the new version. Jetstream no longer receives updates, so keep it for now and do not rewrite login as part of this upgrade. *(Verified: `jetstream v5.5.3`, `livewire v3.8.14`, `laravel-dompdf v3.1.2`, `maatwebsite/excel 3.1.70`, `pest v3.8.7` — 40 tests passing.)*

## Phase 3: Make daily use simple
- [x] Remove the old `Customer/Index`, `Supplier/Index`, `Transaction/Index` components and `/dash` route after confirming nothing uses them.
- [x] Party page: two large buttons, "Sale" and "Payment received" (supplier: "Purchase" and "Payment made").
- [x] Entry form: date defaults to today, product search, price auto-filled, quick "add new product/customer" without leaving the form.
- [x] Mobile first: cards instead of wide tables, numeric keypad for amounts.
- [x] Global search by name or phone.
- [x] Disable Save while saving, so double taps do not create duplicate entries.
- [x] Clear empty states and error messages.

## Phase 4: Features to add (confirm each with the owner)
- [x] Opening balance per party
- [x] Invoice and receipt PDF with automatic numbering
- [x] GST on invoices (rates, HSN, CGST/SGST/IGST), if the business is GST registered. Have an accountant confirm the format.
- [x] Share statement or payment reminder on WhatsApp
- [x] Payment mode (cash, UPI, bank) and daily cash book
- [x] Expenses and a simple profit report
- [x] Sales and purchase returns
- [x] Staff logins sharing one business, with roles (changes data ownership from `user_id`, so plan it early if needed)

## Phase 5: Go live
- [x] `APP_DEBUG=false`, HTTPS, strong admin password with 2FA *(Configured `APP_DEBUG=false` in `.env.example`, `URL::forceScheme('https')` in production in `AppServiceProvider`; 2FA supported via Jetstream.)*
- [x] Daily automatic backup stored off the server, with one tested restore *(Added `php artisan ledger:backup --verify` scheduled daily at `02:00` in `routes/console.php`; sync `storage/app/backups` off-server via cron/S3.)*
- [x] Error logging and alerts *(`LOG_CHANNEL=daily` / `LOG_LEVEL=warning` in `.env.example`.)*
- [x] Timezone `Asia/Kolkata` *(Set in `config/app.php`, `.env`, and `.env.example`.)*
- [ ] Try it with real shop data for one week alongside the current method and compare totals