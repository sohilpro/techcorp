# NexaTech | قالب وردپرس شرکتی (نمونه‌کار)

قالب اختصاصی و RTL وردپرس برای یک شرکت فناوری فرضی؛ بدون صفحه‌ساز (Page Builder)، با کد تمیز، سئوی داخلی، فرم تماس بدون افزونه و محیط توسعه کاملاً Docker.

> نام شرکت و محتوای سایت فرضی است و فقط برای نمایش مهارت‌های طراحی و توسعه وردپرس ساخته شده است.

**دمو آنلاین:** (پس از دیپلوی اضافه می‌شود)

## تصاویر

| صفحه اصلی | نمونه‌کارها |
|---|---|
| ![Home](docs/screenshots/home.png) | ![Projects](docs/screenshots/projects.png) |

| صفحه پروژه | موبایل |
|---|---|
| ![Project](docs/screenshots/project-single.png) | ![Mobile](docs/screenshots/mobile.png) |

## امکانات

- طراحی ریسپانسیو و RTL کامل با فونت وزیرمتن (Self-host)
- صفحه اصلی ماژولار: هیرو، آمار متحرک، خدمات، پروژه‌ها، چرا ما، تیم، نظرات مشتریان، CTA
- نوع‌های پست اختصاصی: خدمات، پروژه‌ها (با دسته‌بندی و تکنولوژی)، تیم، نظرات مشتریان
- فیلدهای سفارشی ACF که با کد ثبت شده‌اند (قابل نسخه‌گذاری در Git)
- فرم تماس بدون افزونه: Nonce، Honeypot، محدودیت نرخ، اعتبارسنجی سمت سرور و کلاینت، ذخیره پیام در پنل و ارسال ایمیل
- وبلاگ با فیلتر دسته‌بندی، زمان مطالعه، مقاله‌های مرتبط و **تاریخ شمسی** (بدون افزونه)
- سئوی داخلی: عنوان و متای اختصاصی هر صفحه، Canonical، Open Graph، Twitter Card، Schema.org (JSON-LD)، sitemap
- بهینه‌سازی سرعت و دسترسی‌پذیری (هدف Lighthouse ۹۰+)
- سخت‌سازی امنیتی سبک (هدرهای امنیتی، غیرفعال‌سازی XML-RPC، جلوگیری از شناسایی کاربران)

## تکنولوژی‌ها

PHP 8.3 · WordPress · ACF (رایگان) · MariaDB · Docker Compose · WP-CLI · HTML/CSS (بدون فریم‌ورک) · JavaScript خالص

## راه‌اندازی سریع (Windows)

پیش‌نیاز: Docker Desktop و Git.

```cmd
git clone https://github.com/YOUR-USERNAME/techcorp.git
cd techcorp
scripts\setup.bat
```

| سرویس | آدرس |
|---|---|
| سایت | http://localhost:8080 |
| پنل مدیریت | http://localhost:8080/wp-admin |
| phpMyAdmin | http://localhost:8081 |
| Mailpit (ایمیل‌های تست) | http://localhost:8025 |

نام کاربری و گذرواژه پیش‌فرض در فایل `.env` تعریف می‌شود (فقط برای محیط لوکال).

## اسکریپت‌ها

| اسکریپت | کاربرد |
|---|---|
| `scripts\setup.bat` | نصب کامل وردپرس، قالب، افزونه و محتوای نمونه |
| `scripts\build-all.bat` | ساخت قالب (zip)، خروجی دیتابیس و آپلودها در `dist\` |
| `scripts\reset.bat` | حذف کامل محیط (دیتابیس و فایل‌ها) |

## ساختار قالب

```
themes/techcorp/
├── inc/            # setup, enqueue, helpers, post-types, acf-fields, seo, contact-form, security
├── template-parts/ # بخش‌های صفحه اصلی و کارت‌های مشترک
├── assets/         # CSS, JS, فونت
└── *.php           # قالب‌های صفحه (front-page, single-*, archive-*, ...)
```

## تصمیم‌های فنی

- **بدون Page Builder:** کنترل کامل روی HTML/CSS، سرعت بالاتر و کد قابل نگهداری
- **ACF در کد:** فیلدها با `acf_add_local_field_group` تعریف شده‌اند تا با Git نسخه‌گذاری شوند
- **سئوی دستی:** سبک‌تر از افزونه‌های سئو؛ تنظیمات هر صفحه با فیلدهای ACF
- **CSS مدرن:** Custom Properties و Logical Properties، پس RTL بدون هک کار می‌کند
- **فرم تماس امن:** پردازش با `admin-post.php`، تأیید Nonce و پاک‌سازی ورودی‌ها

## شخصی‌سازی

- رنگ‌ها و فاصله‌ها: متغیرهای `:root` در `assets/css/main.css`
- اطلاعات برند و Schema: تابع `tc_org()` در `inc/seo.php`
- منو و صفحات: پنل وردپرس ← نمایش ← فهرست‌ها

## مجوزها

کد قالب تحت GPL v2 یا بالاتر است. فونت وزیرمتن تحت مجوز SIL OFL توزیع می‌شود (github.com/rastikerdar/vazirmatn).