# Page illustrations

Source files for the dashboard-style images in `public/assets/images/`
(cloud-*.webp, business-features.webp, dedi-hero.webp, dedi-infrastructure.webp).
Each image is an HTML page styled with `base.css`.

To change one: edit its `.html` file, then render it to a transparent WebP with
headless Chrome. `render.py` does this (needs Python with Pillow):

    python render.py cloud-hero dedi-hero

The output lands in `out/`; copy the `.webp` into `public/assets/images/`.
To use your own photo instead, just replace the `.webp` file with the same name.

## Cloud Servers, Managed Hosting, SSL and About Us

`gen.py` holds the hero and bento-card images for these four pages (cs-*, managed-hero,
mh-*, ssl-*, about-*). Edit the function for an image, then run `python gen.py <name>`.
Pages show these images when the file exists and fall back to the older HTML cards otherwise.
Bento images are set with 'image' in config/pages.php (SSL page: ssl-bento-*.webp by card).
