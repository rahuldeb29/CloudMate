# Archived files

Copies of files the site no longer uses, kept here in case you need them.
The originals are still in their old locations. Once the site looks right,
delete these originals (the copies here are your backup):

## Old pages and unused templates
- index.php (static home page from before Laravel)
- shared-hosting.php (static shared hosting page from before Laravel)
- resources/views/welcome.blade.php (Laravel's default welcome page)

## Empty Livewire placeholders
- app/Livewire/DomainSearch.php, HostingPricing.php, HostingSelector.php
- resources/views/livewire/ (whole folder)

## Unused Vite / Tailwind setup and duplicate JS
- vite.config.js, package.json
- resources/css/ and resources/js/ (whole folders)
- public/assets/js/app.js, public/assets/js/bootstrap.js

## Delete without archiving
- core/ (only contains an empty init.php)
- migration-backup/ (already a backup of old CSS/JS)

## Old images, replaced by optimised WebP versions
- public/assets/images/hero shared hosting.webp  -> hero-shared-hosting.webp
- public/assets/images/server stack.webp  -> server-stack.webp
- public/assets/images/hero wordpress hosting.png  -> hero-wordpress-hosting.webp
- public/assets/images/business website wordpress hosting  page.png  -> business-website-wordpress-hosting.webp
- public/assets/images/woo commerce wp.png  -> woocommerce-wp.webp
- public/assets/images/blog/*.png  -> blog/*.webp (same names)

Note: with index.php removed from the project root, http://localhost/Cloudmate/
will no longer show the old static page. The Laravel site is served from the
public/ folder (http://localhost/Cloudmate/public/ or `php artisan serve`).
