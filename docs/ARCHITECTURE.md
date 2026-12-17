# معماری قالب

قالب **کلاسیک PHP** است (نه FSE) تا کنترل کامل روی خروجی داشته باشیم، ولی از `theme.json` برای هماهنگی ویرایشگر بلوک با سیستم طراحی استفاده می‌کند.

## ساختار پوشه‌ها

```
ttc/
├── style.css                 # هدر قالب (متادیتا) — استایل اصلی در assets
├── theme.json                # رنگ‌ها، فونت‌ها و فاصله‌ها برای ویرایشگر
├── functions.php             # فقط لود فایل‌های inc/
├── screenshot.png            # 1200×900
├── header.php / footer.php
├── index.php                 # fallback نهایی
├── front-page.php            # صفحه اصلی
├── home.php                  # لیست مقالات (صفحه نوشته‌ها)
├── single.php                # تک مقاله
├── page.php                  # برگه عمومی
├── archive.php               # آرشیو عمومی
├── archive-ttc_course.php    # لیست دوره‌ها
├── single-ttc_course.php     # صفحه دوره
├── taxonomy-ttc_level.php
├── search.php / searchform.php
├── 404.php
├── comments.php
├── page-templates/
│   ├── template-about.php
│   ├── template-contact.php
│   ├── template-faq.php
│   └── template-full-width.php
├── template-parts/
│   ├── header/  (site-branding, nav-primary, nav-mobile)
│   ├── footer/  (widgets, social, copyright)
│   ├── home/    (hero, intro, courses, features, testimonials, posts, cta)
│   ├── course/  (card, meta, curriculum, sidebar)
│   ├── post/    (card, meta, share)
│   └── global/  (breadcrumb, pagination, no-results)
├── inc/
│   ├── setup.php             # theme supports, منوها، اندازه تصاویر
│   ├── enqueue.php           # CSS/JS با نسخه‌گذاری
│   ├── post-types.php        # ttc_course، ttc_testimonial
│   ├── taxonomies.php        # ttc_level، ttc_topic
│   ├── meta-boxes.php        # فیلدهای دوره (مدت، قیمت، لینک ثبت‌نام، سرفصل‌ها)
│   ├── customizer.php        # تنظیمات صفحه اصلی و اطلاعات تماس
│   ├── template-tags.php     # توابع نمایشی
│   ├── schema.php            # JSON-LD
│   ├── widgets.php
│   └── helpers.php
├── assets/
│   ├── css/  (main.css + بخش‌ها)
│   ├── js/   (main.js — منوی موبایل، آکاردئون، بدون jQuery)
│   ├── fonts/ (Vazirmatn woff2)
│   └── images/
└── languages/ (ttc.pot, fa_IR.po/mo)
```

## انواع محتوا

| نوع | شناسه | فیلدها |
|---|---|---|
| دوره | `ttc_course` | عنوان، توضیح، تصویر شاخص، مدت، تعداد جلسات، قیمت، وضعیت (در حال ثبت‌نام/به‌زودی/تمام‌شده)، لینک ثبت‌نام، سرفصل‌ها (تکرارشونده) |
| نظر هنرجو | `ttc_testimonial` | متن، نام، سمت/دوره، تصویر |

| طبقه‌بندی | شناسه | روی |
|---|---|---|
| سطح | `ttc_level` | دوره |
| موضوع | `ttc_topic` | دوره |

> نکته: انواع محتوا داخل قالب ثبت می‌شوند. اگر بعدا قالب عوض شود محتوا می‌ماند ولی نمایش داده نمی‌شود؛ در صورت نیاز در فاز بعد به یک افزونه کوچک (mu-plugin) منتقل می‌شوند.

## قراردادها
- پیشوند همه توابع، هوک‌ها و هندل‌ها: `ttc_`
- Text domain: `ttc`
- همه خروجی‌ها escape (`esc_html`، `esc_url`، `esc_attr`، `wp_kses_post`) و ورودی‌ها sanitize + nonce
- CSS با متغیرهای سفارشی (`--ttc-*`) و ویژگی‌های منطقی (`margin-inline-start`) تا راست‌چین/چپ‌چین هر دو درست باشد
