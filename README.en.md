<div align="center">

# NexaTech

**A custom RTL WordPress theme for technology companies**

Modern · Fast · Page-builder-free · Cinematic UX

[فارسی](README.md) · [English](README.en.md)

![WordPress](https://img.shields.io/badge/WordPress-6.4%2B-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![ACF](https://img.shields.io/badge/ACF-Free-0ea5e9)
![RTL](https://img.shields.io/badge/RTL-Persian-8b5cf6)
![License](https://img.shields.io/badge/License-GPLv2%2B-blue)
[![Telegram](https://img.shields.io/badge/Telegram-%40sohilpro-26A5E4?logo=telegram&logoColor=white)](https://t.me/sohilpro)

<br>

![NexaTech home page](docs/screenshots/home.png)

</div>

## ✨ Overview

**NexaTech** is a complete corporate website for a fictional technology company, built as a **portfolio piece**. The theme is written from scratch with **no page builder** and focuses on three things:

- 🎨 **Modern UX:** dark/light themes, Aurora hero, Bento layout, smooth scrolling, scroll-driven animations and a smart custom cursor
- 🧱 **Clean engineering:** custom post types, ACF fields registered in code, a plugin-free contact form and built-in SEO
- 🚀 **Developer experience:** a Docker environment that comes up with **one command**, pre-filled with demo content

> ⚠️ The company name, copy and statistics are fictional and exist only to showcase WordPress design and development skills.

## 🖼️ Screenshots

| | |
|:---:|:---:|
| ![Dark](docs/screenshots/home.png)<br>**Home (dark)** | ![Light](docs/screenshots/home-light.png)<br>**Home (light)** |
| ![Services](docs/screenshots/services.png)<br>**Services (Bento grid)** | ![Case study](docs/screenshots/case-study.png)<br>**Case study page** |
| ![Contact](docs/screenshots/contact.png)<br>**Contact** | ![Mobile](docs/screenshots/mobile.png)<br>**Mobile** |

## 🚀 Features

**Design & UX**
- Dark/light theme with a toggle, persisted choice and no flash on load
- Floating glass header, scroll progress bar, Aurora hero with cursor-following light, word-by-word headline reveal
- Velocity-aware marquee, Bento services grid, asymmetric projects layout, spotlight hover on cards
- Smooth scrolling ([Lenis](https://github.com/darkroomengineering/lenis)) and scroll-driven effects: parallax, a pinned scrubbed-text manifesto, sticky heading with active items, counters
- Smart custom cursor that morphs over links, cards, gallery items and form fields
- Cross-document View Transitions (where supported); everything respects `prefers-reduced-motion`

**Content**
- Custom post types: Services, Projects (with categories and technologies), Team, Testimonials
- **Case studies:** challenge → solution → result flow, execution timeline, KPI counters, dependency-free **SVG line chart**, gallery with native `<dialog>` lightbox, client quote, next-project card
- Blog with category filter, reading time, related posts and **Jalali (Persian) dates** without plugins
- Global search and a dedicated 404 page
- ACF field groups defined in code, so they are **version-controlled**

**Contact form (no plugin)**
- Nonce, honeypot, time-trap and a rate limit of **5 submissions/hour/IP**
- Client and server validation, AJAX with a full no-JS fallback
- Messages saved to a private admin screen and emailed (via **Mailpit** locally)

**SEO, performance, accessibility**
- Per-page title/description/noindex (ACF), canonical, Open Graph, Twitter Cards, **JSON-LD** graph (Organization, WebSite, BreadcrumbList, BlogPosting, Service, CreativeWork), sitemap and robots.txt
- Self-hosted font with preload, deferred scripts, automatic asset versioning, WebP generation, head cleanup
- Skip link, visible focus ring, ARIA, good contrast in both themes. Target: **Lighthouse 90+**

**Security:** security headers, XML-RPC disabled, user-enumeration protection, generic login errors, sanitized input and escaped output.

## 👨‍💻 About the author

### Hi, I'm **sohilpro** 👋

A WordPress developer focused on building **fast, clean and user-friendly** websites for businesses: from custom theme and interface design to SEO, performance tuning and a professional development setup.

| 🎯 What I do | Details |
|---|---|
| **Custom WordPress themes** | No page builders; clean, maintainable and fast code |
| **Modern UI design** | Design systems, dark/light themes, motion and detailed UX |
| **SEO & performance** | Meta, Schema.org, Core Web Vitals and accessibility |
| **Persian / RTL websites** | Jalali dates, Persian typography and right-to-left layouts |
| **Docker dev environments** | One-command setup, demo data and export/deploy scripts |

**For WordPress projects or collaboration, message me on Telegram:**

[![Telegram](https://img.shields.io/badge/Chat_on_Telegram-%40sohilpro-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/sohilpro)

If you find this project useful, a ⭐ on the repo goes a long way.

## 🛠️ Tech stack

| Layer | Tools |
|---|---|
| Backend | WordPress, PHP 8.3 |
| Custom fields | Advanced Custom Fields (free) |
| Database | MariaDB 11 |
| Frontend | HTML, modern CSS (custom properties, logical properties, `color-mix`, `@view-transition`), vanilla JavaScript (ES2020) |
| Smooth scroll | [Lenis](https://github.com/darkroomengineering/lenis) (self-hosted) |
| Font | [Vazirmatn](https://github.com/rastikerdar/vazirmatn) (self-hosted) |
| Dev environment | Docker Compose, WP-CLI, phpMyAdmin, Mailpit |

No heavy CSS/JS framework and no page builder is used.

## ⚡ Quick start

**Prerequisites:** [Docker Desktop](https://www.docker.com/products/docker-desktop/) (running) and [Git](https://git-scm.com/).

### One command (Windows)

```cmd
git clone https://github.com/YOUR-USERNAME/techcorp.git
cd techcorp
scripts\setup.bat
```

In PowerShell, run `.\scripts\setup.bat`. The script creates `.env`, starts the containers, waits for WordPress, installs it, sets the Persian language and Tehran timezone, installs ACF, activates the theme and seeds demo content (pages, menus, services, projects, case studies, team, testimonials, posts, with images).

### Manual setup (any OS)

Copy `.env.example` to `.env`, then:

```bash
docker compose up -d --wait
docker compose run --rm wpcli core install --url=http://localhost:8080 --title=NexaTech --admin_user=admin --admin_password=admin12345 --admin_email=admin@example.com --skip-email
docker compose run --rm wpcli language core install fa_IR --activate
docker compose run --rm wpcli option update timezone_string Asia/Tehran
docker compose run --rm wpcli plugin install advanced-custom-fields --activate
docker compose run --rm wpcli theme activate techcorp
docker compose run --rm wpcli eval-file /tools/seed.php
docker compose run --rm wpcli eval-file /tools/seed-case-studies.php
```

### URLs

| Service | URL |
|---|---|
| 🌐 Site | http://localhost:8080 |
| 🔧 Admin | http://localhost:8080/wp-admin |
| 🗄️ phpMyAdmin | http://localhost:8081 |
| ✉️ Mailpit | http://localhost:8025 |

Default credentials (`admin` / `admin12345`) live in `.env` and are for **local use only**.

## 🧠 How it works

```mermaid
flowchart LR
  B["Browser"] -->|":8080"| WP["wordpress<br/>PHP 8.3 + Apache"]
  WP --> DB[("MariaDB 11")]
  PMA["phpMyAdmin :8081"] --> DB
  CLI["wpcli (WP-CLI)"] --> WP
  CLI --> DB
  WP -. "SMTP :1025" .-> MP["Mailpit :8025"]
  T["themes/techcorp<br/>(bind mount)"] -.-> WP
  S["tools/*.php<br/>(seed scripts)"] -.-> CLI
```

- **Live theme editing:** `themes/techcorp` is bind-mounted into the container, so file changes show up immediately.
- **Modular theme logic:** `functions.php` only loads small modules from `inc/`: `setup`, `enqueue`, `helpers`, `post-types`, `acf-fields`, `seo`, `performance`, `security`, `contact-form`.
- **Layered CSS:** `main` → `sections` → `inner` → `pages` → `design`. The last layer is the design system (tokens such as `--brand-*`, `--ink`, `--card`) and drives the dark/light themes.
- **Progressive enhancement:** `js` and `fx` classes are set on `<html>` before first paint; without JavaScript all content stays visible and usable.
- **Case studies:** `single-project.php` renders `template-parts/case-study.php` when the case-study fields are filled, otherwise the classic layout. Multi-line ACF fields use a `|` separator (free ACF has no repeater): timeline `title | duration | description`, KPIs `number | suffix | label`, chart `label | value`.
- **Contact form flow:** fetch → `admin-post.php` → nonce, honeypot, time-trap, rate limit → sanitize/validate → save private `contact_message` → `wp_mail()` → JSON response.
- **Seeding:** `tools/seed.php` and `tools/seed-case-studies.php` are idempotent; demo images are generated with PHP GD (no downloads).

## 📁 Project structure

```text
techcorp/
├── README.md · README.en.md · LICENSE
├── .env.example · docker-compose.yml · uploads.ini
├── docker/perf.conf
├── docs/screenshots/
├── scripts/            # setup, reset, export-db, export-uploads, package-theme, build-all, get-lenis
├── tools/              # seed.php, seed-case-studies.php
└── themes/techcorp/
    ├── style.css · functions.php · screenshot.png
    ├── header.php · footer.php · front-page.php · page-*.php
    ├── archive-*.php · single-*.php · taxonomy.php · home.php · single.php · search.php · 404.php
    ├── inc/            # modular theme logic
    ├── template-parts/ # home sections, cards, case-study, ...
    └── assets/         # css/, js/, fonts/, vendor/
```

## 🧰 Scripts (Windows)

| Script | Purpose |
|---|---|
| `scripts\setup.bat` | Full setup from scratch |
| `scripts\reset.bat` | Remove the whole environment (asks for `YES`) |
| `scripts\export-db.bat` | Export database to `dist\techcorp.sql` |
| `scripts\export-uploads.bat` | Export uploads to `dist\uploads.zip` |
| `scripts\package-theme.bat` | Build `dist\techcorp-theme.zip` |
| `scripts\build-all.bat` | Run all three exports |
| `scripts\get-lenis.bat` | Download Lenis if `assets\vendor\lenis.min.js` is missing |

## 🎛️ Customization

| To change | Where |
|---|---|
| Colors and design tokens | `:root` in `assets/css/design.css` |
| Brand info and Schema.org data | `tc_org()` in `inc/seo.php` |
| Author name and Telegram ID | `tc_creator()` in `inc/helpers.php` |
| Default theme (dark/light) | `theme` variable in the inline script of `header.php` |
| Hero and manifesto copy | `template-parts/home/hero.php`, `manifesto.php` |
| Smooth-scroll feel | `lerp` in `assets/js/scroll-fx.js` |

## 🌍 Deployment

`scripts\build-all.bat` produces `dist\techcorp-theme.zip`, `dist\techcorp.sql` and `dist\uploads.zip`. On a WordPress host: install WordPress and the free **ACF** plugin, upload and activate the theme, import the database, replace the URLs, extract the uploads into `wp-content/uploads`, re-save permalinks, then change the admin password and email.

```bash
wp search-replace "http://localhost:8080" "https://your-domain.com" --all-tables
```

> Mail goes to Mailpit only when `WP_ENVIRONMENT_TYPE` is `local`. In production, use your host's mail or an SMTP service.

## 🩺 Troubleshooting

| Problem | Fix |
|---|---|
| Port `8080` is busy | Change `WP_PORT` in `.env` and re-run `setup.bat` |
| Setup failed | `docker compose logs --tail 50 wordpress` |
| Font 404 | Put `Vazirmatn.woff2` in `themes/techcorp/assets/fonts/` |
| No smooth scroll | Run `scripts\get-lenis.bat` |
| Demo images missing | PHP GD is required (enabled in the official WordPress image) |
| Start over | `scripts\reset.bat`, then `scripts\setup.bat` |

## 🙏 Credits & licenses

| Item | License |
|---|---|
| Theme and project code | GPL v2 or later |
| [WordPress](https://wordpress.org) and [ACF](https://www.advancedcustomfields.com) | GPL |
| [Lenis](https://github.com/darkroomengineering/lenis) | MIT |
| [Vazirmatn](https://github.com/rastikerdar/vazirmatn) | SIL OFL 1.1 |

---

<div align="center">

**Designed & built with ❤️ by [sohilpro](https://t.me/sohilpro)**

[![Telegram](https://img.shields.io/badge/Telegram-%40sohilpro-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/sohilpro)

</div>
