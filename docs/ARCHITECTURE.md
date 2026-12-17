# معماری قالب

قالب **کلاسیک PHP** (نه FSE) با `theme.json` برای هماهنگی ویرایشگر بلوک. صفر وابستگی به افزونه.

## ساختار پوشه‌ها

```
ttc/
├── style.css                 # هدر قالب (TTC — The Teachers Club، نسخه 2.0.0)
├── theme.json                # رنگ‌ها، فونت‌ها، اندازه‌ها برای ویرایشگر
├── functions.php             # فقط لود فایل‌های inc/
├── screenshot.png            # تصویر قالب در پیشخوان (1200×900)
├── header.php / footer.php / searchform.php / comments.php
├── index.php / front-page.php / archive.php / search.php / single.php / page.php / 404.php
├── archive-ttc_course.php / taxonomy-ttc_level.php / single-ttc_course.php
├── archive-ttc_teacher.php / single-ttc_teacher.php
├── page-templates/
│   ├── about.php             # About TTC (۸ بخش)
│   ├── contact.php           # Contact TTC (کارت‌های واتس‌اپ + فرم Form LOOQ)
│   ├── shop-landing.php      # Educational Shop (چاپی + ویدیویی)
│   ├── learning-hub.php      # Learning Tips (تب مقاله / اینفوگرافیک)
│   └── full-width.php
├── template-parts/ course/card, teacher/card, post/card, global/product-card, global/none
├── inc/
│   ├── helpers.php           # ttc_url()، ttc_has_wc()، ttc_whatsapp_url()، ...
│   ├── icons.php             # آیکن‌های SVG داخلی (بدون فونت آیکن)
│   ├── i18n/languages.php    # موتور دوزبانه (EN در /، FA در /fa/)
│   ├── i18n/strings.php      # دیکشنری فارسی رشته‌های قالب
│   ├── i18n/admin.php        # باکس زبان، اتصال ترجمه، ستون و فیلتر زبان
│   ├── setup.php             # supports، جایگاه منوها (primary/footer برای هر زبان)، اندازه تصاویر
│   ├── enqueue.php
│   ├── post-types.php        # ttc_course، ttc_teacher، ttc_level، ttc_tip_type
│   ├── meta-boxes.php        # فیلدهای دوره و معلم
│   ├── customizer.php        # متن‌ها و گزینه‌ها (پیش‌فرض‌ها + سفارشی‌سازی)
│   ├── settings-page.php     # منوی «TTC Settings» در پیشخوان
│   ├── setup-wizard.php      # نمایش › TTC Setup (برگه‌ها، منوها، محتوای نمونه)
│   ├── demo-content.php      # درون‌ریزی/حذف محتوای نمونه از assets/demo/demo.json
│   ├── template-tags.php
│   ├── schema.php            # JSON-LD و meta description فقط وقتی Rank Math فعال نیست
│   └── compat/ woocommerce.php، formlook.php، rank-math.php  (همه فقط در صورت فعال بودن افزونه)
└── assets/ css/ js/ fonts/ images/ demo/ (demo.json + ۳۲ تصویر نمونه)
```

## مدل محتوا

| نوع | شناسه | فیلدها |
|---|---|---|
| دوره | `ttc_course` | عنوان، توضیح، تصویر، گروه، سطح/پایه، بخش‌ها (Speaking/Writing یا Foundation/Booster/Exam)، مدت، جلسات، حالت (آنلاین)، وضعیت ثبت‌نام، **محصول ووکامرس مرتبط** (اختیاری)، لینک جایگزین ثبت‌نام (واتس‌اپ)، سرفصل‌ها، ویژه (برای صفحه اصلی) |
| معلم | `ttc_teacher` | نام، عکس، معرفی کوتاه، تخصص‌ها، مدارک، لینک تماس، ویژه |
| مقاله / Tip | `post` | با طبقه‌بندی `tip_type`: Short Article · Infographic |
| محصول | `product` (ووکامرس) | دسته‌ها: PDF Notes · Booklets · Packages |

| طبقه‌بندی | شناسه | مقادیر |
|---|---|---|
| گروه دوره | `ttc_course_group` | General English · School English |
| سطح/پایه | `ttc_level` | A1، A2، B1، B2 · Grade 7 … Grade 12 |
| نوع مطلب | `ttc_tip_type` | Short Article · Infographic |

### فروش بدون وابستگی
- اگر ووکامرس فعال باشد و دوره به محصولی وصل باشد: قیمت و دکمه «افزودن به سبد» از ووکامرس
- در غیر این صورت: دکمه «ثبت‌نام» به لینک جایگزین (مثلا واتس‌اپ)

## قراردادها
- پیشوند `ttc_` برای توابع، هوک‌ها، متاها و هندل‌ها؛ text domain `ttc`
- CSS با متغیرهای `--ttc-*` و ویژگی‌های منطقی (`margin-inline-start`) تا RTL و LTR هر دو درست باشند
- JS ماژولار و بدون jQuery
