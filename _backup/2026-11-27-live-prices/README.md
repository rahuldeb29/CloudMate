# Backup: live prices on the Reseller Hosting and Cloud Hosting pages (27 Nov 2026)

Copies of both config files and both page views from before this change.

## What changed
- **Reseller Hosting**: plans are now R1 HDD ₹708, R2 HDD ₹1,416, R3 SSD ₹944 and
  R4 SSD ₹1,652 per month, from www.cloudmate.in/reseller-hosting.
  - Plan cards show cPanel accounts, storage, and RAM + CPU.
  - The table's "Bandwidth" row became "RAM and CPU", because the live site doesn't list bandwidth.
- **Cloud Hosting**: plans are now CS-1 ₹944, CS-2 ₹1,321.60, CS-3 ₹2,643.20 and
  CS-4 ₹4,248 per month, from www.cloudmate.in/cloud.
  - Prices show paise.
  - The bandwidth line reads "TB Monthly Traffic".
- **Order buttons**: both pages now go to the real client-area cart links
  (`reseller_checkout_urls` and `cloud_checkout_urls` in config/cloudmate.php)
  instead of an email enquiry.
- **Compare Plans**: starting prices follow automatically (Cloud ₹944, Reseller ₹708).
  The Cloud "Control" cell reads "Unmanaged, full control".
- **Design**: unchanged. Same cards, ribbons, highlighted plan and yearly toggle.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-27-live-prices\config, _backup\2026-11-27-live-prices\resources .
```

```powershell
php artisan view:clear; php artisan config:clear
```
