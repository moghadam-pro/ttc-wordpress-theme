# TTC — قالب اختصاصی وردپرس برای وب‌سایت آموزشی

قالب کلاسیک (PHP) و اختصاصی وردپرس برای **TTC — The Teachers Club** ([ttc.moghadam.pro](https://ttc.moghadam.pro))، مرکز آموزش زبان انگلیسی. دوزبانه (فارسی/انگلیسی)، موبایل‌محور، سازگار با ووکامرس و بدون وابستگی به هیچ افزونه‌ای.

> وضعیت: **در حال طراحی** — نسخه ۲ از صفر بازنویسی می‌شود. اسکلت قدیمی (نسخه ۱.۰) جایگزین خواهد شد.

## مستندات

| سند | محتوا |
|---|---|
| [docs/CONTENT.md](docs/CONTENT.md) | محتوای تاییدشده هر صفحه |
| [docs/REQUIREMENTS.md](docs/REQUIREMENTS.md) | اهداف، مخاطب، پیش‌نیازها و سوال‌های باز |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | ساختار پوشه‌ها، سلسله‌مراتب قالب‌ها، انواع محتوا |
| [docs/PAGES.md](docs/PAGES.md) | فهرست کامل صفحات و بخش‌های هر صفحه |
| [docs/DESIGN.md](docs/DESIGN.md) | سیستم طراحی: رنگ، فونت، فاصله‌ها، کامپوننت‌ها |
| [docs/DEVELOPMENT.md](docs/DEVELOPMENT.md) | راه‌اندازی محیط توسعه با Docker، استانداردها |
| [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) | ساخت فایل zip و بارگذاری روی سایت |
| [docs/ROADMAP.md](docs/ROADMAP.md) | مراحل ساخت و چک‌لیست |
| [CHANGELOG.md](CHANGELOG.md) | تاریخچه نسخه‌ها |

## شروع سریع

```bash
docker compose up -d        # وردپرس محلی روی http://localhost:8080
```

کد قالب در پوشه [`ttc/`](ttc/) است و به‌صورت خودکار در `wp-content/themes/ttc` مونت می‌شود. جزئیات در [DEVELOPMENT.md](docs/DEVELOPMENT.md).

## مجوز

GPL-2.0-or-later — مثل خود وردپرس.
