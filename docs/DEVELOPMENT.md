# راهنمای توسعه

## پیش‌نیاز
Docker و Docker Compose.

## اجرا
```bash
docker compose up -d
# http://localhost:8080  — نصب وردپرس را تکمیل کن، زبان فارسی، و قالب TTC را فعال کن
docker compose down          # توقف (داده‌ها در volume می‌مانند)
docker compose down -v       # پاک‌کردن کامل
```
پوشه `ttc/` ریپو (خود قالب) در `wp-content/themes/ttc` مونت می‌شود؛ هر تغییری بلافاصله دیده می‌شود.

## WP-CLI
```bash
docker compose --profile tools run --rm cli wp theme activate ttc
docker compose --profile tools run --rm cli wp language core install fa_IR --activate
```

## استانداردها
- WordPress Coding Standards (PHPCS) — `composer lint` (در مرحله ساخت اضافه می‌شود)
- بررسی با افزونه Theme Check پیش از هر انتشار
- پیام کامیت‌ها: Conventional Commits (`feat:`، `fix:`، `docs:` …)
- شاخه‌ها: `main` همیشه قابل انتشار؛ کار روی `feat/*` و `docs/*`
