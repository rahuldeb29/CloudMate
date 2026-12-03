# Merging this site into the cloudmate.in repository

The live site's repository (`cloudmate-website`, branch `master`) is a plain-PHP site.
This repository is its Laravel replacement. This file explains how to bring this site in
**without merge conflicts, without breaking the live tools, and without changing the design**.

> Rehearsed on 2026-12-03 against a copy of `cloudmate-website-master.zip`: following the
> steps below, the pull request merges into `master` with **no conflicts**.

---

## Why "copy onto a branch of master", not "merge two repositories"

The two repositories don't share any git history. Merging them directly
(`git merge --allow-unrelated-histories`) conflicts on every file that exists in both
(`.gitignore`, `composer.json`, `composer.lock`, `.htaccess`, `.github/workflows/deploy.yml`).

Instead, create a branch **from `master`** and replace the old site's files with this one in a
normal commit. The pull request is then an ordinary change to `master`, and git has nothing to
conflict over.

---

## Before you start (one time, on the server and GitHub)

1. **Change every password and key that is committed in the old repository.** They stay in
   git history even after the files are deleted, so delete them from the providers and make new ones:
   - SMTP password and reCAPTCHA secret (`mail.php`)
   - Stripe secret key (`payments/hosting/addFunds.php`)
   - OVH application key/secret/consumer key and the database password (`products/unblock-spam.php`)
   - database login (`mysql.php` and the file it loads)
   - ipinfo.io token (`core/init.php`)
   - the FTP password possibly in `.vscode/sftp.json`

   Then update the new values in those two tool files on the server (and in git if you keep them there).
2. **PHP 8.2 or newer.** The old site runs on `ea-php81`; Laravel 12 needs 8.2+. Set it in
   cPanel → MultiPHP Manager for the domain (cPanel rewrites its own handler block).
   `composer.json` pins Composer's `platform.php` to 8.2.0, so `composer update` on a newer
   PHP never picks a library the server can't run. Raise it only after the server's PHP is raised.
3. **Create `.env` on the server** in the web folder (next to `artisan`), from `.env.example`:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://www.cloudmate.in`
   - `SITE_URL=https://www.cloudmate.in`
   - `APP_KEY=` → generate one locally with `php artisan key:generate --show`
   - the `MAIL_*` settings (the Report Abuse form sends email through them)

   `.env` is never in git and the deploy never uploads it.
4. Make `storage/` and `bootstrap/cache/` writable by PHP (cPanel File Manager → permissions 755/775).

---

## The merge, step by step

Commit everything in this repository first: step 2 copies the committed files only.

Do this right before merging. If someone edits an old page on `master` after the branch is
cut, git will ask what to do with that file (it was deleted here). Either way, recreate the
branch from the latest `master`.

```bash
git clone <cloudmate-website repo URL> cloudmate-website
cd cloudmate-website
git switch -c laravel-site master

# 1. Remove the old site, keeping the four live tools and the verification file
git rm -r -q --cached .
git checkout HEAD -- products/unblock-spam.php payments/hosting/addFunds.php \
                     toold/threat-updates.php bpju6dsvnafd475sgcnlbgt7jvcwfj.html
git clean -fdq -e products/ -e payments/ -e toold/ -e bpju6dsvnafd475sgcnlbgt7jvcwfj.html

# 2. Copy this repository's files in (everything git tracks here, no .git folder)
#    e.g. from a checkout of this repo next to it:
git -C ../Cloudmate archive HEAD | tar -x

# 3. Commit and push the branch, then open a pull request into master
git add -A
git commit -m "Replace the site with the Laravel version"
git push -u origin laravel-site
```

Merging the pull request deploys the site (the workflow runs on every push to `master`).

### What stays from the old repository

| Kept | Why |
| --- | --- |
| `products/unblock-spam.php` | IP unblock tool customers use. Loads `vendor/autoload.php`; `ovh/ovh` is now in our `composer.json`. |
| `payments/hosting/addFunds.php` | WHMCS "add funds" page. Its logo is kept at `public/assets/images/templates/navbar/logo-l.png`. |
| `toold/threat-updates.php` | Cron job that writes `/threat-feed.txt`. Same server path, not reachable from the web. |
| `bpju6dsvnafd475sgcnlbgt7jvcwfj.html` | Site-ownership verification. |
| `/blog` | WordPress. Never in git, never uploaded, untouched on the server. |

Everything else (the old `.php` pages, `assets/`, `core/`, `PHPMailer/`, `mail.php`, the committed
`vendor/`, `error_log` ...) is replaced. Every old page address redirects to its new page
(`routes/web.php`), including the `.php` versions, so links and search rankings carry over.

### Problems in the kept tools (not fixed here: their code is unchanged)

`products/unblock-spam.php`:
- `if ($validate = 1)` assigns instead of compares, so a request with just `?ip=…&subnet=…`
  unblocks any IP through the OVH API with **no password check**.
- `id` goes straight into SQL (`WHERE actionid='$actionid'`), which allows SQL injection.

Both should be fixed (`===`, a prepared statement, and checking `admpass`) when the keys are rotated.

---

## How the live server works after the merge

- The deploy still uploads the **repository root** to the same FTP folder, using the same
  GitHub secrets (`FTP_SERVER`, `FTP_USER`, `FTP_PASS`).
- The new **root `.htaccess`** sends every request into Laravel's `public/` folder, except
  `/blog`, `/products`, `/payments` and the threat-feed / verification files. `.env`,
  `config/`, `storage/` and the other app folders can't be reached from the web.
- The deploy runs the tests first; if one fails, nothing is uploaded.
- It also runs `composer install --no-dev`, since `vendor/` is no longer in git.

## Practices taken over from the old repository

| From the old site | Here |
| --- | --- |
| HTTPS + `www.cloudmate.in` redirect | root `.htaccess` (only on the live domain, not localhost) |
| Security headers (HSTS, nosniff, X-Frame-Options, Referrer-Policy) | root and `public/.htaccess` |
| Long browser caching | CSS/JS now cached for 1 year (safe: their URLs carry `?v=<file time>`) |
| `www.cloudmate.in` as the canonical address | `SITE_URL` default, sitemap, `robots.txt`, blog links |
| Ignored server files (`error_log`, threat feeds, `blog`, `sftp.json` ...) | `.gitignore` |
| FTP deploy on push to `master` | `.github/workflows/deploy.yml` (now with tests + Composer) |

Not taken over, on purpose: passwords in code (we use `.env`), `vendor/` in git, and the per-visit
ipinfo.io lookup (it slows every page; if USD prices are wanted later, use Cloudflare's free
`CF-IPCountry` header instead).

---

## After the first deploy, check

- https://www.cloudmate.in loads; http:// and non-www addresses redirect to it
- an old address, e.g. `/vps` or `/ssl.php`, redirects to the new page
- `/blog/`, `/products/unblock-spam.php`, `/payments/hosting/addFunds.php` and `/threat-feed.txt` still work
- `/.env` and `/config/app.php` return "Not Found"
- the Report Abuse form sends its email
