<div align="center">

# NexaTech

**قالب اختصاصی وردپرس برای شرکت‌های فناوری**

مدرن · سریع · RTL · بدون صفحه‌ساز · با تجربه کاربری سینمایی

[فارسی](README.md) · [English](README.en.md)

![WordPress](https://img.shields.io/badge/WordPress-6.4%2B-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![ACF](https://img.shields.io/badge/ACF-Free-0ea5e9)
![RTL](https://img.shields.io/badge/RTL-Persian-8b5cf6)
![License](https://img.shields.io/badge/License-GPLv2%2B-blue)
[![Telegram](https://img.shields.io/badge/Telegram-%40sohilpro-26A5E4?logo=telegram&logoColor=white)](https://t.me/sohilpro)

<br>

![NexaTech: صفحه اصلی](docs/screenshots/home.png)

</div>

<div dir="rtl">

<a id="intro"></a>

## ✨ معرفی

**NexaTech** یک وب‌سایت شرکتی کامل برای یک شرکت فناوری فرضی است که به‌عنوان **نمونه‌کار** طراحی و توسعه داده شده. قالب از صفر و بدون هیچ صفحه‌ساز (Elementor و مشابه) نوشته شده و روی سه چیز تمرکز دارد:

- 🎨 **تجربه کاربری مدرن:** تم تیره/روشن، هیرو Aurora، چیدمان Bento، اسکرول نرم، انیمیشن‌های اسکرول‌محور و کرسر هوشمند
- 🧱 **مهندسی تمیز:** نوع‌های پست اختصاصی، فیلدهای ACF که در کد تعریف شده‌اند، فرم تماس امن بدون افزونه و سئوی داخلی
- 🚀 **تجربه توسعه‌دهنده:** محیط Docker که با **یک دستور** بالا می‌آید و با داده نمونه کامل پر می‌شود

> ⚠️ نام شرکت، متن‌ها و آمار این سایت فرضی‌اند و فقط برای نمایش مهارت‌های طراحی و توسعه وردپرس ساخته شده‌اند.

**فهرست:**
[امکانات](#features) ·
[درباره سازنده](#about) ·
[تکنولوژی‌ها](#stack) ·
[شروع سریع](#quick-start) ·
[نحوه عملکرد](#architecture) ·
[ساختار پروژه](#structure) ·
[اسکریپت‌ها](#scripts) ·
[مدیریت محتوا](#content) ·
[شخصی‌سازی](#customize) ·
[استقرار](#deploy) ·
[رفع اشکال](#troubleshooting) ·
[تشکر و مجوزها](#credits)

---

<a id="screenshots"></a>

## 🖼️ تصاویر

| | |
|:---:|:---:|
| ![تم تیره](docs/screenshots/home.png)<br>**صفحه اصلی (تم تیره)** | ![تم روشن](docs/screenshots/home-light.png)<br>**صفحه اصلی (تم روشن)** |
| ![خدمات](docs/screenshots/services.png)<br>**خدمات با چیدمان Bento** | ![Case Study](docs/screenshots/case-study.png)<br>**صفحه Case Study** |
| ![تماس](docs/screenshots/contact.png)<br>**تماس با ما** | ![موبایل](docs/screenshots/mobile.png)<br>**نسخه موبایل** |

---

<a id="features"></a>

## 🚀 امکانات

### 🎨 طراحی و تجربه کاربری

- **تم تیره و روشن** با دکمه تغییر، ذخیره انتخاب کاربر و بدون چشمک هنگام لود
- **هدر شناور شیشه‌ای** (Glassmorphism) که با اسکرول جمع می‌شود و **نوار پیشرفت اسکرول**
- **هیرو Aurora:** بلاب‌های نورانی متحرک، گرید محو، نور دنبال‌کننده ماوس، تیتر کلمه‌به‌کلمه و صحنه شیشه‌ای با چرخش ظریف
- **Marquee هوشمند** که سرعت و جهتش به سرعت اسکرول وابسته است
- **Bento Grid** برای خدمات، **چیدمان نامتقارن** برای پروژه‌ها و **Spotlight Hover** روی کارت‌ها
- **اسکرول نرم (Lenis)** و انیمیشن‌های اسکرول‌محور: Parallax، متن اسکرب‌شونده (Manifesto) با بخش پین‌شونده، تیتر چسبنده با آیتم‌های فعال، شمارنده‌ها، ظهور کلمه‌به‌کلمه تیترها
- **کرسر سفارشی** که روی لینک، کارت، گالری و فیلد فرم شکل عوض می‌کند
- **View Transitions** برای جابه‌جایی نرم بین صفحه‌ها (در مرورگرهای پشتیبان)
- احترام کامل به `prefers-reduced-motion`؛ همه انیمیشن‌ها در این حالت خاموش می‌شوند

### 🧩 محتوا و ساختار

- نوع‌های پست اختصاصی: **خدمات**، **پروژه‌ها**، **تیم**، **نظرات مشتریان** (به‌همراه دسته‌بندی و تکنولوژی پروژه‌ها)
- **Case Study** برای هر پروژه: مسیر چالش ← راهکار ← نتیجه، تایم‌لاین اجرا، شاخص‌های کلیدی با شمارنده، **نمودار خطی SVG** (بدون کتابخانه)، گالری با Lightbox، نقل‌قول مشتری و کارت پروژه بعدی
- **وبلاگ** با فیلتر دسته‌بندی، زمان مطالعه، مقاله‌های مرتبط و **تاریخ شمسی** (بدون افزونه)
- جستجوی سراسری (خدمات، پروژه‌ها، مقاله‌ها، صفحه‌ها) و صفحه ۴۰۴ اختصاصی
- فیلدهای ACF که با کد ثبت می‌شوند؛ پس **با Git نسخه‌گذاری** می‌شوند

### 📬 فرم تماس بدون افزونه

- Nonce، Honeypot، زمان‌سنج ضد ربات و محدودیت **۵ ارسال در ساعت** برای هر IP
- اعتبارسنجی سمت کلاینت و سرور، ارسال AJAX با **fallback کامل بدون جاوااسکریپت**
- ذخیره پیام‌ها در پنل مدیریت (پیام‌های تماس) و ارسال ایمیل؛ در محیط لوکال از طریق **Mailpit**

### 🔎 سئو، سرعت و دسترسی‌پذیری

- عنوان و توضیحات متای اختصاصی هر صفحه (با فیلد ACF)، Canonical، Open Graph، Twitter Card و **Schema.org JSON-LD** (Organization، WebSite، BreadcrumbList، BlogPosting، Service، CreativeWork)
- Sitemap و robots.txt بهینه
- فونت Self-host با Preload، اسکریپت‌های `defer`، نسخه‌دهی خودکار فایل‌ها، تولید WebP و حذف موارد اضافه وردپرس
- Skip link، حلقه Focus واضح، نقش‌ها و برچسب‌های ARIA، کنتراست مناسب در هر دو تم
- هدف: **Lighthouse بالای ۹۰** در هر چهار شاخص

### 🔐 امنیت

- هدرهای امنیتی، غیرفعال‌سازی XML-RPC، جلوگیری از شناسایی نام کاربری‌ها و پیام خطای عمومی در ورود
- همه ورودی‌ها پاک‌سازی و خروجی‌ها Escape می‌شوند

---

<a id="about"></a>

## 👨‍💻 درباره سازنده

### سلام، من **sohilpro** هستم 👋

توسعه‌دهنده وردپرس با تمرکز روی ساخت وب‌سایت‌های **سریع، تمیز و کاربرپسند** برای کسب‌وکارها؛ از طراحی رابط و قالب اختصاصی تا سئو، بهینه‌سازی سرعت و راه‌اندازی محیط توسعه حرفه‌ای.

| 🎯 چه کاری انجام می‌دهم | توضیح |
|---|---|
| **قالب‌نویسی اختصاصی وردپرس** | بدون صفحه‌ساز، با کد تمیز، قابل نگهداری و سریع |
| **طراحی رابط کاربری مدرن** | سیستم طراحی، تم تیره/روشن، انیمیشن و تجربه کاربری دقیق |
| **سئو و بهینه‌سازی سرعت** | متا، Schema.org، Core Web Vitals و دسترسی‌پذیری |
| **سایت‌های فارسی و RTL** | تاریخ شمسی، تایپوگرافی فارسی و چیدمان راست‌به‌چپ |
| **محیط توسعه Docker** | راه‌اندازی یک‌دستوره، داده نمونه و اسکریپت‌های خروجی/استقرار |

**برای سفارش پروژه وردپرسی یا همکاری، در تلگرام پیام بدهید:**

[![Telegram](https://img.shields.io/badge/گفتگو_در_تلگرام-%40sohilpro-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/sohilpro)

اگر این پروژه برایتان مفید بود، ⭐ دادن به مخزن خیلی کمک می‌کند.

---

<a id="stack"></a>

## 🛠️ تکنولوژی‌ها

| لایه | ابزار |
|---|---|
| **بک‌اند** | WordPress، PHP 8.3 |
| **فیلدهای سفارشی** | Advanced Custom Fields (نسخه رایگان) |
| **پایگاه داده** | MariaDB 11 |
| **فرانت‌اند** | HTML، CSS مدرن (Custom Properties، Logical Properties، `color-mix`، `@view-transition`)، JavaScript خالص (ES2020) |
| **اسکرول نرم** | [Lenis](https://github.com/darkroomengineering/lenis) (به‌صورت Self-host) |
| **فونت** | [وزیرمتن](https://github.com/rastikerdar/vazirmatn) (Self-host) |
| **محیط توسعه** | Docker Compose، WP-CLI، phpMyAdmin، Mailpit |

> هیچ فریم‌ورک CSS/JS سنگین و هیچ صفحه‌سازی استفاده نشده است.

---

<a id="quick-start"></a>

## ⚡ شروع سریع

### پیش‌نیازها

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (فعال و در حال اجرا)
- [Git](https://git-scm.com/)

### نصب با یک دستور (Windows)

<div dir="ltr">

```cmd
git clone https://github.com/YOUR-USERNAME/techcorp.git
cd techcorp
scripts\setup.bat
```

</div>

> اگر در PowerShell هستید، اسکریپت را با `.\scripts\setup.bat` اجرا کنید.

اسکریپت `setup.bat` این کارها را به‌ترتیب انجام می‌دهد: ساخت `.env` از روی `.env.example` ← بالا آوردن کانتینرها ← انتظار برای آماده شدن وردپرس ← نصب وردپرس ← نصب زبان فارسی و تنظیم منطقه زمانی تهران ← نصب و فعال‌سازی ACF ← فعال‌سازی قالب ← ساخت محتوای نمونه (صفحه‌ها، منوها، خدمات، پروژه‌ها، Case Studyها، تیم، نظرات و مقاله‌ها همراه تصویر).

### نصب دستی (هر سیستم‌عاملی)

<div dir="ltr">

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

</div>

(قبل از اجرا، فایل `.env.example` را با نام `.env` کپی کنید.)

### آدرس‌ها

| سرویس | آدرس |
|---|---|
| 🌐 سایت | http://localhost:8080 |
| 🔧 پنل مدیریت | http://localhost:8080/wp-admin |
| 🗄️ phpMyAdmin | http://localhost:8081 |
| ✉️ Mailpit (ایمیل‌های تست) | http://localhost:8025 |

نام کاربری و گذرواژه پیش‌فرض در `.env` تعریف شده‌اند (`admin` / `admin12345`) و **فقط برای محیط لوکال** هستند.

---

<a id="architecture"></a>

## 🧠 نحوه عملکرد

### ۱. محیط توسعه (Docker)

<div dir="ltr">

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

</div>

| سرویس | نقش |
|---|---|
| `wordpress` | وردپرس روی Apache و PHP 8.3؛ پوشه `themes/techcorp` مستقیماً mount شده است، پس هر تغییر فایل **فوراً** دیده می‌شود |
| `db` | MariaDB با healthcheck؛ وردپرس تا آماده شدن آن صبر می‌کند |
| `wpcli` | اجرای دستورهای WP-CLI و اسکریپت‌های seed (فقط با `docker compose run`) |
| `phpmyadmin` | مدیریت دیتابیس |
| `mailpit` | دریافت ایمیل‌های فرم تماس در لوکال (بدون ارسال به بیرون) |

### ۲. معماری قالب

منطق قالب در ماژول‌های کوچک داخل `inc/` تقسیم شده و `functions.php` فقط آن‌ها را بارگذاری می‌کند:

| فایل | مسئولیت |
|---|---|
| `setup.php` | قابلیت‌های قالب، منوها، اندازه تصاویر، تنظیم کوئری آرشیوها |
| `enqueue.php` | بارگذاری CSS/JS با نسخه‌دهی خودکار (`filemtime`) و `defer` |
| `helpers.php` | آیکون‌ها، تاریخ شمسی، زمان مطالعه، Breadcrumb، پارس فیلدهای چندخطی، نمودار SVG |
| `post-types.php` | ثبت CPTها و تکسونومی‌ها |
| `acf-fields.php` | گروه فیلدهای ACF (پروژه، Case Study، خدمات، تیم، سئو و ...) |
| `seo.php` | متا، Canonical، Open Graph، JSON-LD، sitemap |
| `performance.php` | حذف موارد اضافه `<head>`، WebP، بهینه‌سازی لود |
| `security.php` | هدرهای امنیتی و سخت‌سازی سبک |
| `contact-form.php` | پردازش فرم تماس، ذخیره پیام و ارسال ایمیل |

### ۳. قالب‌ها و محتوا

| صفحه | فایل |
|---|---|
| صفحه اصلی | `front-page.php` که بخش‌های `template-parts/home/*` را به‌ترتیب بارگذاری می‌کند |
| درباره ما / تماس | `page-about.php` / `page-contact.php` (بر اساس slug صفحه) |
| خدمات | `archive-service.php` و `single-service.php` |
| پروژه‌ها | `archive-project.php`، `taxonomy.php` (فیلتر دسته‌بندی) و `single-project.php` |
| Case Study | `single-project.php` اگر فیلدهای مطالعه موردی پر باشند، `template-parts/case-study.php` را رندر می‌کند؛ وگرنه چیدمان کلاسیک |
| وبلاگ | `home.php`، `archive.php`، `single.php` |
| جستجو و ۴۰۴ | `search.php`، `404.php` |

**مدل محتوا:**

| نوع | توضیح | فیلدهای کلیدی |
|---|---|---|
| `service` | خدمات | آیکون SVG، ویژگی‌ها |
| `project` | پروژه‌ها (+ `project_category`، `project_tech`) | مشتری، سال، شاخص، فیلدهای Case Study |
| `team_member` | تیم | سمت، لینک‌ها |
| `testimonial` | نظرات مشتریان | متن، سمت، شرکت |
| `contact_message` | پیام‌های فرم تماس (خصوصی) | ایمیل، تلفن، موضوع |

### ۴. لایه فرانت‌اند

- **CSS لایه‌ای:** `main.css` ← `sections.css` ← `inner.css` ← `pages.css` ← `design.css`. آخرین فایل (سیستم طراحی نسل ۲) روی بقیه می‌نشیند و با **Design Tokens** (`--brand-*`، `--ink`، `--card`، ...) تم تیره/روشن را مدیریت می‌کند.
- **Progressive Enhancement:** کلاس‌های `js` و `fx` روی `<html>` قبل از اولین رندر ست می‌شوند؛ بدون جاوااسکریپت همه محتوا قابل مشاهده و کاربردی می‌ماند.
- **JavaScript ماژولار:**

| فایل | کار |
|---|---|
| `main.js` | تم، هدر، منوی موبایل، Spotlight، دکمه‌های مغناطیسی، بج سازنده |
| `scroll-fx.js` | Lenis، Parallax، ظهور تیترها، شمارنده‌ها، Manifesto، Marquee |
| `cursor.js` | کرسر هوشمند (فقط ماوس دسکتاپ) |
| `contact.js` | اعتبارسنجی و ارسال AJAX فرم تماس (فقط صفحه تماس) |
| `case-study.js` | ظهور نمودار و Lightbox (فقط صفحه پروژه) |

### ۵. فرم تماس

<div dir="ltr">

```mermaid
sequenceDiagram
  participant U as Visitor
  participant JS as contact.js
  participant WP as admin-post.php
  participant M as Mailpit / SMTP
  U->>JS: Submit form
  JS->>JS: Client-side validation
  JS->>WP: POST (fetch, Accept: JSON)
  WP->>WP: Nonce, honeypot, time-trap, rate limit
  WP->>WP: Sanitize and validate
  WP->>WP: Save contact_message (private CPT)
  WP->>M: wp_mail()
  WP-->>JS: JSON { ok, message, errors }
  JS-->>U: Inline success / field errors
```

</div>

### ۶. داده نمونه (Seed)

- `tools/seed.php`: صفحه‌ها، منوها، خدمات، پروژه‌ها، تیم، نظرات و مقاله‌ها؛ تصاویر نمونه با **PHP GD** ساخته می‌شوند (بدون دانلود)
- `tools/seed-case-studies.php`: متن و داده Case Study سه پروژه به‌همراه ۵ تصویر گالری برای هر کدام

هر دو اسکریپت **چندباره قابل اجرا** هستند و داده تکراری نمی‌سازند.

---

<a id="structure"></a>

## 📁 ساختار پروژه

<div dir="ltr">

```text
techcorp/
├── README.md · README.en.md · LICENSE
├── .env.example · .gitignore · .gitattributes · .editorconfig
├── docker-compose.yml · uploads.ini
├── docker/perf.conf
├── docs/screenshots/
├── scripts/            # setup, reset, export-db, export-uploads, package-theme, build-all, get-lenis
├── tools/              # seed.php, seed-case-studies.php
└── themes/techcorp/
    ├── style.css · functions.php · screenshot.png
    ├── header.php · footer.php · front-page.php · page.php
    ├── page-about.php · page-contact.php
    ├── archive-service.php · single-service.php
    ├── archive-project.php · single-project.php · taxonomy.php
    ├── home.php · archive.php · single.php · search.php · searchform.php · 404.php
    ├── inc/            # setup, enqueue, helpers, post-types, acf-fields,
    │                   # seo, performance, security, contact-form
    ├── template-parts/ # home/*, page-header, service-card, project-card,
    │                   # project-archive, post-card, blog-archive,
    │                   # case-study, project-classic
    └── assets/
        ├── css/        # main, sections, inner, pages, design
        ├── js/         # main, scroll-fx, cursor, contact, case-study
        ├── fonts/      # Vazirmatn.woff2
        └── vendor/     # lenis.min.js
```

</div>

---

<a id="scripts"></a>

## 🧰 اسکریپت‌ها (Windows)

| اسکریپت | کاربرد |
|---|---|
| `scripts\setup.bat` | نصب کامل از صفر (وردپرس، قالب، افزونه، محتوای نمونه) |
| `scripts\reset.bat` | حذف کامل محیط (دیتابیس و فایل‌ها)؛ با تأیید `YES` |
| `scripts\export-db.bat` | خروجی دیتابیس به `dist\techcorp.sql` |
| `scripts\export-uploads.bat` | خروجی آپلودها به `dist\uploads.zip` |
| `scripts\package-theme.bat` | بسته نصبی قالب `dist\techcorp-theme.zip` |
| `scripts\build-all.bat` | اجرای هر سه خروجی بالا با هم |
| `scripts\get-lenis.bat` | دانلود Lenis (فقط اگر `assets\vendor\lenis.min.js` موجود نبود) |

---

<a id="content"></a>

## 📝 مدیریت محتوا

### افزودن یک Case Study

در پنل: **پروژه‌ها ← ویرایش (یا افزودن) ← باکس «مطالعه موردی (Case Study)»**. اگر فیلدهای چالش/راهکار/نتیجه پر باشند، صفحه پروژه خودکار به‌صورت Case Study رندر می‌شود. فیلدهای چندخطی با جداکننده `|` پر می‌شوند:

| فیلد | قالب هر خط | مثال |
|---|---|---|
| مراحل اجرا | `عنوان \| مدت \| توضیح` | `طراحی \| هفته ۵ تا ۸ \| طراحی تجربه کاربری` |
| شاخص‌های کلیدی | `عدد \| پسوند \| عنوان` | `40 \| ٪ \| کاهش هزینه‌ها` |
| داده‌های نمودار | `برچسب \| عدد` (حداقل ۲ خط) | `ماه ۱ \| 820` |

تصاویر گالری (تا ۶ عدد) از تب «گالری» انتخاب می‌شوند.

### تنظیمات سئوی هر صفحه

در ویرایش هر صفحه، مقاله، خدمت یا پروژه، باکس **«تنظیمات سئو»** (عنوان سئو، توضیحات متا و noindex) وجود دارد. اگر خالی بماند، از عنوان و خلاصه خود محتوا استفاده می‌شود.

---

<a id="customize"></a>

## 🎛️ شخصی‌سازی

| می‌خواهید تغییر دهید | کجا |
|---|---|
| رنگ‌ها و توکن‌های طراحی | بخش `:root` در `assets/css/design.css` |
| اطلاعات برند و Schema.org | تابع `tc_org()` در `inc/seo.php` |
| نام و آیدی تلگرام سازنده | تابع `tc_creator()` در `inc/helpers.php` |
| تم پیش‌فرض (تیره/روشن) | متغیر `theme` در اسکریپت ابتدای `header.php` |
| متن هیرو و بخش Manifesto | `template-parts/home/hero.php` و `manifesto.php` |
| اطلاعات تماس | `page-contact.php` و `footer.php` |
| سرعت اسکرول نرم | مقدار `lerp` در `assets/js/scroll-fx.js` |

---

<a id="deploy"></a>

## 🌍 استقرار

خروجی `scripts\build-all.bat` شامل سه فایل در پوشه `dist\` است:

| فایل | کاربرد |
|---|---|
| `techcorp-theme.zip` | بسته قالب (آپلود از پنل وردپرس یا FTP) |
| `techcorp.sql` | دیتابیس |
| `uploads.zip` | تصاویر و فایل‌های آپلودی |

**مراحل کلی روی هاست وردپرسی:**

1. وردپرس را نصب و افزونه **ACF** (نسخه رایگان) را فعال کنید.
2. قالب را از **نمایش ← پوسته‌ها ← افزودن ← بارگذاری** نصب و فعال کنید.
3. دیتابیس را ایمپورت و آدرس‌ها را جایگزین کنید:

<div dir="ltr">

```bash
wp search-replace "http://localhost:8080" "https://your-domain.com" --all-tables
```

</div>

4. محتوای `uploads.zip` را داخل `wp-content/uploads` استخراج کنید.
5. در **تنظیمات ← پیوندهای یکتا** یک‌بار «ذخیره» را بزنید.
6. گذرواژه ادمین را عوض کنید (کاربر `admin` و گذرواژه پیش‌فرض را نگه ندارید) و ایمیل مدیر را واقعی کنید.

> ✉️ **ایمیل فرم تماس:** ارسال از طریق Mailpit فقط در محیط لوکال (`WP_ENVIRONMENT_TYPE=local`) فعال است. روی هاست واقعی از ایمیل خود هاست یا یک سرویس SMTP استفاده می‌شود.

---

<a id="troubleshooting"></a>

## 🩺 رفع اشکال

| مشکل | راه‌حل |
|---|---|
| پورت `8080` اشغال است | مقدار `WP_PORT` را در `.env` عوض و دوباره `setup.bat` را اجرا کنید |
| `setup.bat` خطا داد | `docker compose logs --tail 50 wordpress` را ببینید |
| فونت وزیرمتن لود نمی‌شود (۴۰۴) | فایل `Vazirmatn.woff2` را در `themes/techcorp/assets/fonts/` قرار دهید |
| اسکرول نرم کار نمی‌کند | `scripts\get-lenis.bat` را اجرا کنید (فایل `assets\vendor\lenis.min.js` لازم است) |
| تصاویر نمونه ساخته نشدند | افزونه GD در PHP لازم است (در ایمیج رسمی وردپرس فعال است) |
| تغییرات CSS/JS دیده نمی‌شود | `Ctrl+F5` بزنید (کش مرورگر) |
| می‌خواهید از صفر شروع کنید | `scripts\reset.bat` سپس `scripts\setup.bat` |

---

<a id="credits"></a>

## 🙏 تشکر و مجوزها

| مورد | مجوز |
|---|---|
| کد قالب و پروژه | GPL v2 یا بالاتر |
| [WordPress](https://wordpress.org) و [ACF](https://www.advancedcustomfields.com) | GPL |
| [Lenis](https://github.com/darkroomengineering/lenis) | MIT |
| [وزیرمتن](https://github.com/rastikerdar/vazirmatn) | SIL OFL 1.1 |

---

<div align="center">

**طراحی و توسعه با ❤️ توسط [sohilpro](https://t.me/sohilpro)**

[![Telegram](https://img.shields.io/badge/Telegram-%40sohilpro-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/sohilpro)

</div>

</div>
