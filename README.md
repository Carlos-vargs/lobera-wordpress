# Lobera · Real estate theme for WordPress

A custom classic WordPress theme, with no plugins, for a demo real estate agency.
It recreates the [Real Estate Landing Page – Nestora](https://dribbble.com/shots/26722099-Real-Estate-Landing-Page-Nestora)
design by **Nure Alam** and adds detail views, editable content, forms, security and SEO.

**Live demo:** https://lobera-demo.infy.click

![Lobera home page](docs/screenshots/home.jpg)

## Features

- **Full landing page:** hero, about, properties, services, testimonials, FAQ and closing call to action.
- **Sticky glass navigation:** adapts to light and dark backgrounds, with a highlight that slides between items.
- **Testimonial carousel** that plays automatically and pauses on hover.
- **Responsive** on desktop, tablet and mobile.
- **Editable from the dashboard:** text, photos, buttons, menus and social links.
- **Detail views** for properties and services, with an inquiry form.
- **Terms of Service and Privacy Policy** pages.
- **No plugins:** content types, forms, security and SEO live in the theme.

## Screenshots

### Desktop

| Navigation on a light background | Testimonials |
|---|---|
| ![Sticky navigation on a light background](docs/screenshots/nav-light.jpg) | ![Testimonial carousel](docs/screenshots/testimonials.jpg) |

| Property detail | Services |
|---|---|
| ![Property detail page](docs/screenshots/property.jpg) | ![Services list](docs/screenshots/services.jpg) |

| Privacy Policy | Customizer |
|---|---|
| ![Privacy Policy page](docs/screenshots/privacy.jpg) | ![Lobera panel in the Customizer](docs/screenshots/customizer.jpg) |

### Mobile

| Home | Menu | Property |
|---|---|---|
| ![Home on mobile](docs/screenshots/mobile-home.jpg) | ![Menu on mobile](docs/screenshots/mobile-menu.jpg) | ![Property on mobile](docs/screenshots/mobile-property.jpg) |

<details>
<summary>Full home page</summary>

![Full home page](docs/screenshots/home-full.jpg)

</details>

## Installation

Requires a recent WordPress and PHP 8.0 or later.

1. Build the package:
   ```bash
   python3 -c "import shutil; shutil.make_archive('dist/lobera', 'zip', 'theme', 'lobera')"
   ```
2. In the dashboard, go to Appearance → Themes → Add → Upload Theme and choose `dist/lobera.zip`.
3. Activate **Lobera**. Sample content, menus and legal pages are created automatically.

To update, upload the new zip and choose *Replace installed with uploaded*.

## Local development

Runs on Docker. Create a `.env` file (not versioned):

```dotenv
DB_PASSWORD=
WP_ADMIN_USER=
WP_ADMIN_PASSWORD=
```

Start the services:

```bash
docker compose up -d
```

On a fresh database, install WordPress and activate the theme:

```bash
set -a && . ./.env && set +a && docker compose run --rm cli wp core install --url=http://localhost:8088 --title=Lobera --admin_user="$WP_ADMIN_USER" --admin_password="$WP_ADMIN_PASSWORD" --admin_email=admin@example.test --skip-email
```

```bash
docker compose run --rm cli wp rewrite structure '/%postname%/'
```

```bash
docker compose run --rm cli wp theme activate lobera
```

The site is at http://localhost:8088 and the dashboard at http://localhost:8088/wp-admin.
`theme/lobera` is mounted into the container, so changes show up on reload.

## Editing content

The theme's own dashboard labels are in Spanish; they are shown in parentheses.

| What | Where |
|---|---|
| Properties, services, testimonials and FAQ | Their own menus (Propiedades, Servicios, Testimonios, Preguntas) |
| Text, photos, buttons, budgets and social links | Appearance → Customize → Lobera |
| Top menu and footer links | Appearance → Menus |
| Logo, site name and site icon | Customize → Site Identity |
| Terms and privacy | Pages |
| Subscriptions and inquiries | Subscribers menu (Suscriptores) |

A social network with no link is hidden.

## Structure

```text
theme/lobera/
├── front-page.php      Home page
├── single.php          Property and service detail
├── index.php           Lists, pages and 404
├── header.php, footer.php
├── parts/              Reusable partials
├── inc/
│   ├── content.php     Content types and Customizer
│   ├── leads.php       Forms
│   ├── seed.php        Starter content and upgrades
│   ├── legal.php       Terms and privacy
│   ├── security.php    WordPress hardening
│   ├── seo.php         Meta tags and structured data
│   └── brand.php       Icons and login screen
└── assets/             CSS, JavaScript and images
tools/                  Image cropping, brand and screenshots
```

## Security and SEO

- Security headers; XML-RPC, application passwords and the file editor are disabled.
- No user enumeration, and a temporary lockout after repeated failed logins.
- Forms have a spam honeypot and a submission limit.
- Titles, meta descriptions, Open Graph, Twitter Cards, structured data and `/wp-sitemap.xml`.

If you install an SEO plugin, remove `inc/seo.php` to avoid duplicate tags.

## Tools

- `tools/crop.py`: crops the photos from a capture of the design (`design/full.jpg`, not included).
- `tools/brand.py`: generates the wolf icon and the social sharing image.
- `tools/screenshots.mjs`: retakes the screenshots in this README with Playwright:
  ```bash
  node --env-file=.env tools/screenshots.mjs
  ```

## Credits and license

The design and photographs belong to **Nure Alam** and are used for practice only: do not copy them
or use them commercially. Properties, prices and testimonials are fictional.
