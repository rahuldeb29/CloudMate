# Backup: real links in the home page Case Studies and Blog sections (27 Nov 2026)

Copies of resources/views/components/case-study.blade.php and blog.blade.php from
before this change. Only the `href` values changed (from `#` to the live
cloudmate.in/blog articles, opening in a new tab). Text, classes and layout are unchanged.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-27-home-links\resources .
```

```powershell
php artisan view:clear
```
