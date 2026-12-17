# معماری قالب

قالب **کلاسیک PHP** (نه FSE) با `theme.json` برای هماهنگی ویرایشگر بلوک. صفر وابستگی به افزونه.

## ساختار پوشه‌ها

```
ttc/
├── style.css                 # هدر قالب
├── theme.json
├── functions.php             # فقط لود inc/
├── screenshot.png
├── header.php / footer.php / sidebar.php
├── index.php / front-page.php / home.php
├── single.php / page.php / archive.php / search.php / 404.php / comments.php
├── archive-ttc_course.php / single-ttc_course.php / taxonomy-ttc_course_group.php
├── archive-ttc_teacher.php / single-ttc_teacher.php
├── page-templates/
│   ├── about.php             # About TTC (۸ بخش)
│   ├── contact.php           # Contact TTC
│   ├── shop-landing.php      # Educational Shop (چاپی + ویدیویی)
│   ├── learning-hub.php      # Learning Tips
│   └── full-width.php
├── woocommerce/              # override حداقلی قالب‌های ووکامرس (فقط wrapper)
├── template-parts/
│   ├── header/  footer/  home/  course/  teacher/  post/  product/  global/
├── inc/
│   ├── setup.php             # supports، منوها، اندازه تصاویر
│   ├── enqueue.php
│   ├── i18n/                 # سیستم دوزبانه داخلی (در صورت تایید)
│   ├── post-types.php        # ttc_course، ttc_teacher
│   ├── taxonomies.php        # ttc_course_group، ttc_level، tip_type
│   ├── meta-boxes.php
│   ├── customizer.php        # صفحه اصلی، تماس، شبکه‌های اجتماعی، کانال‌ها
│   ├── template-tags.php
│   ├── schema.php
│   ├── compat/
│   │   ├── woocommerce.php   # فقط اگر class_exists('WooCommerce')
│   │   ├── rank-math.php     # breadcrumb و schema
│   │   └── formlook.php      # شورتکد فرم در صورت وجود
│   └── helpers.php
├── assets/ css/ js/ fonts/ images/
└── languages/ ttc.pot، fa_IR.po/mo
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
