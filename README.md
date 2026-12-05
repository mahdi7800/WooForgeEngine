# WooForge Engine

<p align="center">
  <img src="WooForgeEngine-Logo.webp" alt="WooForge Engine Logo" width="220">
</p>
<p align="center">
**Version:** 2.0.0
</p>
<p align="center">
*A modular WordPress plugin for reusable website functionality and WooCommerce utilities.*
</p>

<p align="center">
  <a href="https://wordpress.org/">
    <img src="https://img.shields.io/badge/WordPress-Plugin-21759B?logo=wordpress&logoColor=white" alt="WordPress Plugin">
  </a>
  <img src="https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.0+">
  <img src="https://img.shields.io/badge/Architecture-OOP-555555" alt="OOP">
  <img src="https://img.shields.io/badge/License-GPL--2.0--or--later-blue" alt="GPL License">
</p>

<p align="center">
  <a href="#english">English</a> |
  <a href="#فارسی">فارسی</a>
</p>

---

# English

## Overview

**WooForgeEngine** is a modular WordPress plugin that provides reusable website functionality through object-oriented classes and helper utilities.

The plugin includes user authentication, newsletter subscriptions, contact forms, slider and banner management, FAQs, product wishlists, notifications, and WooCommerce-related utilities. Many front-end interactions are handled through the WordPress AJAX API, allowing a theme to provide its own presentation layer.

## Features in Version 2.0.0

### User Authentication

- User login with username or email and password
- WordPress user registration
- Password recovery by email
- Password changes using a recovery token
- Random password generation
- Optional SMS verification-code workflows when enabled in the plugin settings

### Newsletter and User Communication

- AJAX-based newsletter subscriptions
- Duplicate email checking
- Subscriber activation and deactivation
- A post-publish hook intended to email active subscribers
- Contact form processing and email delivery through `wp_mail()`
- SMTP settings page and a dedicated PHPMailer configuration class

### Content Management

- Create, update, delete, and retrieve sliders
- Create, update, delete, and retrieve banners
- Manage FAQ headers, questions, and answers
- Notification module and notification retrieval methods

### User Interaction

- Add and remove products from a wishlist
- Retrieve the current user's wishlist and wishlist item count
- Bookmark posts and maintain a bookmark counter

### Website Settings

- General plugin settings
- SMTP settings
- Contact details and working hours
- Social media profiles
- SMS provider settings
- Feature toggles for modules such as the newsletter and wishlist

### Helper Utilities

- Gregorian and Jalali date conversion
- Relative time formatting
- Estimated post reading time
- Post view tracking
- Google Search referral tracking
- Post excerpt and message truncation
- Username, display name, and token generation
- Age calculation and full-name formatting

### WooCommerce Utilities

- Product discount percentage calculation
- Product price output
- Out-of-stock label output
- Discount and special-sale label output

> WooCommerce-specific methods require WooCommerce to be active and the `WC_Product` class to be available.

## Project Structure

```text
WooForgeEngine/
├── CoreWooForgeEngine.php
├── AutoLoadWooForgeEngine.php
├── _inc/
│   ├── assets/
│   ├── db/
│   ├── function/
│   ├── meta-box/
│   ├── setting/
│   ├── theme-setup/
│   └── widget/
├── assets/
│   ├── admin/
│   └── front/
├── class/
│   ├── Auth.php
│   ├── Banner.php
│   ├── CRUD.php
│   ├── Email.php
│   ├── Faq.php
│   ├── Newsletter.php
│   ├── Notification.php
│   ├── SendEmail.php
│   ├── Slider.php
│   ├── Sms.php
│   ├── Validation.php
│   ├── Wishlist.php
│   └── nav_walker/
├── helper/
│   ├── GoogleReferer.php
│   ├── PostExcerpt.php
│   ├── PostView.php
│   └── ReadPost.php
├── lib/
│   └── jdf.php
├── trait/
│   ├── LocaleTrait.php
│   └── SecurityTrait.php
├── utility/
│   └── utility.php
└── view/
    └── admin/
        ├── setting/
        └── widget/
```

## Architecture

- `CoreWooForgeEngine.php` is the plugin entry point. It defines plugin paths, loads core files, and registers the main WordPress hooks.
- `AutoLoadWooForgeEngine.php` automatically loads classes from the `class`, `helper`, `utility`, and `trait` directories.
- The abstract `CRUD` class provides a shared structure for administrative insert, update, delete, and select operations.
- `SecurityTrait` and `LocaleTrait` provide reusable request-security and locale-related functionality.
- Front-end JavaScript sends AJAX requests to WordPress `admin-ajax.php`.
- Admin views are stored in `view/admin`, while CSS and JavaScript assets are stored in `assets`.

## Requirements

- WordPress
- PHP 8.0 or later
- MySQL or MariaDB supported by the installed WordPress version
- WooCommerce is required only for WooCommerce-specific product utilities
- PHP `cURL` is required for SMS gateway communication
- PHP `mbstring` is required by some text-processing helpers

## Installation

1. Download or clone this repository.
2. Place the `WooForgeEngine` directory in:

```text
wp-content/plugins/
```

3. Open the WordPress admin dashboard.
4. Go to **Plugins** and activate **WooForge Engine**.
5. During activation, the plugin creates its required database tables using `dbDelta()`.
6. Configure the plugin settings required by your website.

## Initial Configuration

After activation, open the plugin settings in the WordPress dashboard and configure the modules you plan to use:

- SMTP configuration fields for outgoing email setup
- Contact information and social media profiles
- Newsletter settings and activation
- SMS provider credentials and SMS registration settings
- General options for features such as the wishlist

The current `Sms` class contains integrations for `melipayamak` and `sms_ir`. SMS functionality requires the PHP `cURL` extension and valid provider credentials.

## Theme Integration

Some front-end features are connected through HTML selectors and JavaScript. The file `assets/front/js/ajax.js` detects the required IDs and classes and submits requests through the WordPress AJAX API.

The plugin localizes the following JavaScript values:

- `ajax.ajaxurl`: the `admin-ajax.php` URL
- `ajax._nonce`: the nonce used by front-end requests

### Newsletter Form Example

```html
<form id="wooen-plugin-newsletter">
    <input
        type="email"
        id="wooen-input-email-newsletter"
        placeholder="Email address"
        required
    >

    <button type="submit" id="btn_newsletter">
        <span>Subscribe</span>
    </button>
</form>
```

For the contact form, use the form ID `wooen-plugin-contact-us` and the following field classes:

- `wooen-input-email-contact-us`
- `wooen-input-name-contact-us`
- `wooen-input-phone-contact-us`
- `wooen-input-subject-contact-us`
- `wooen-input-message-contact-us`

The contact form submit button is identified by `wooen-btn-contact-us`.

**Note:** The front-end integrations described above use HTML selectors and AJAX requests; they do not depend on shortcodes.

## Public Methods

### Module Data Retrieval

| Class | Method | Description |
|---|---|---|
| `Banner` | `wooen_get_banner_to_front()` | Retrieves the latest three banners |
| `Slider` | `wooen_get_slider_to_front()` | Retrieves slider data for the front end |
| `Faq` | `wooen_get_faq_to_front()` | Retrieves FAQ data |
| `Wishlist` | `wooen_get_user_wishlist()` | Retrieves the current user's wishlist |
| `Wishlist` | `wooen_get_user_count_wishlist()` | Returns the wishlist item count |
| `Notification` | `wooen_select_front()` | Retrieves notifications |
| `Notification` | `wooen_notification_count()` | Returns the notification count |

Example:

```php
$banner = new Banner();
$banners = $banner->wooen_get_banner_to_front();
```

### Utility Methods

The following methods are available as static methods of the `utility` class:

| Method | Description |
|---|---|
| `utility::wooen_date()` | Converts Gregorian and Jalali dates |
| `utility::wooen_get_time_ago()` | Formats relative time |
| `utility::wooen_calculateDiscountPercentage()` | Calculates a product discount percentage |
| `utility::wooen_get_product_price()` | Outputs a WooCommerce product price |
| `utility::wooen_get_product_stock_label()` | Outputs an out-of-stock label |
| `utility::wooen_get_product_discount_label()` | Outputs a discount or special-sale label |
| `utility::wooen_get_type_notif()` | Returns notification-type icon markup |
| `utility::wooen_calculator_age()` | Calculates age from a date |
| `utility::wooen_create_full_name()` | Builds a full name |

### Helper Classes

| Class | Main methods | Description |
|---|---|---|
| `PostView` | `wooen_set_post_view()`, `wooen_get_post_view()` | Tracks and retrieves post views |
| `ReadPost` | `wooen_read_post_time()` | Estimates post reading time |
| `PostExcerpt` | `wooen_post_excerpt()`, `wooen_post_excerpt_slider()`, `wooen_message_notices_excerpt_more()` | Truncates excerpts and messages |
| `GoogleReferer` | `wooen_set_google_referer()`, `wooen_get_google_referer()` | Tracks Google Search referrals |

## License

This plugin is licensed under **GPL-2.0-or-later**.

## Developer

**Mahdi Davoodi**  
GitHub: [@mahdi7800](https://github.com/mahdi7800)  
Website: [shanulwp.ir](https://shanulwp.ir)

---

**WooForgeEngine**  
*Modular functionality for WordPress projects.*


## Support the Project

If you find WooForge Engine useful, consider supporting its development.

Your support helps improve the project, maintain existing features, and develop new functionality.

<p align="center">
  <a href="https://daramet.com/d_mahdi47?webintent&donate=600000&message=thanks">
    <strong>❤️ Support WooForge Engine</strong>
  </a>
</p>

---

## معرفی

**WooForgeEngine** یک افزونه ماژولار برای وردپرس است که مجموعه‌ای از قابلیت‌های موردنیاز وب‌سایت را در قالب کلاس‌ها و ابزارهای قابل استفاده مجدد ارائه می‌کند.

این افزونه با رویکرد شی‌گرایی (OOP) توسعه داده شده و بخش‌هایی مانند احراز هویت کاربران، خبرنامه، فرم تماس، مدیریت اسلایدر و بنر، پرسش‌های متداول، علاقه‌مندی محصولات و ابزارهای مرتبط با WooCommerce را پوشش می‌دهد. ارتباط بسیاری از قابلیت‌های سمت کاربر از طریق WordPress AJAX انجام می‌شود و قالب می‌تواند رابط کاربری متناسب با طراحی خود را ارائه کند.

## امکانات نسخه 2.0.0

### احراز هویت کاربران

- ورود با نام کاربری یا ایمیل و رمز عبور
- ثبت‌نام کاربر وردپرس
- بازیابی رمز عبور از طریق ایمیل
- تغییر رمز عبور با استفاده از توکن بازیابی
- تولید رمز عبور تصادفی
- امکان استفاده از فرایند ارسال و اعتبارسنجی کد تأیید پیامکی، در صورت فعال‌سازی تنظیمات مربوطه

### خبرنامه و ارتباط با کاربران

- ثبت ایمیل کاربران در خبرنامه از طریق AJAX
- بررسی ایمیل‌های تکراری
- فعال یا غیرفعال کردن اشتراک کاربران
- وجود Hook برای ارسال ایمیل خبر انتشار نوشته به مشترکان فعال
- دریافت پیام‌های فرم تماس و ارسال آن‌ها از طریق `wp_mail()`
- صفحه تنظیمات SMTP و کلاس اختصاصی پیکربندی PHPMailer

### مدیریت محتوای سایت

- ایجاد، ویرایش، حذف و دریافت اسلایدرها
- ایجاد، ویرایش، حذف و دریافت بنرها
- مدیریت عنوان‌ها و جزئیات پرسش‌های متداول (FAQ)
- ماژول اعلان‌ها و متدهای دریافت اعلان‌ها

### تعامل کاربران

- افزودن و حذف محصولات از فهرست علاقه‌مندی‌ها (Wishlist)
- دریافت فهرست علاقه‌مندی‌های کاربر و تعداد آن‌ها
- نشان‌گذاری نوشته‌ها و ثبت شمارنده نشان‌گذاری

### تنظیمات وب‌سایت

- تنظیمات عمومی افزونه
- تنظیمات SMTP
- تنظیم اطلاعات تماس و ساعات کاری
- تنظیم شبکه‌های اجتماعی
- تنظیمات پیامک و اطلاعات پنل پیامکی
- تنظیمات فعال‌سازی قابلیت‌هایی مانند خبرنامه و Wishlist

### ابزارهای کمکی

- تبدیل تاریخ میلادی و شمسی
- نمایش زمان نسبی انتشار محتوا
- محاسبه زمان تقریبی مطالعه نوشته
- ثبت و دریافت تعداد بازدید نوشته
- ثبت و دریافت ورودی‌های ارجاع‌شده از Google Search
- کوتاه‌سازی خلاصه نوشته‌ها و پیام‌ها
- تولید نام کاربری، نام نمایشی و توکن
- محاسبه سن و ساخت نام کامل

### ابزارهای WooCommerce

- محاسبه درصد تخفیف محصول
- نمایش قیمت محصول
- نمایش برچسب ناموجود بودن محصول
- نمایش برچسب تخفیف یا فروش ویژه

> متدهای بخش WooCommerce به فعال بودن WooCommerce و در دسترس بودن کلاس `WC_Product` نیاز دارند.

## ساختار پروژه

ساختار اصلی نسخه فعلی افزونه به شکل زیر است:

```text
WooForgeEngine/
├── CoreWooForgeEngine.php
├── AutoLoadWooForgeEngine.php
├── _inc/
│   ├── assets/
│   ├── db/
│   ├── function/
│   ├── meta-box/
│   ├── setting/
│   ├── theme-setup/
│   └── widget/
├── assets/
│   ├── admin/
│   └── front/
├── class/
│   ├── Auth.php
│   ├── Banner.php
│   ├── CRUD.php
│   ├── Email.php
│   ├── Faq.php
│   ├── Newsletter.php
│   ├── Notification.php
│   ├── SendEmail.php
│   ├── Slider.php
│   ├── Sms.php
│   ├── Validation.php
│   ├── Wishlist.php
│   └── nav_walker/
├── helper/
│   ├── GoogleReferer.php
│   ├── PostExcerpt.php
│   ├── PostView.php
│   └── ReadPost.php
├── lib/
│   └── jdf.php
├── trait/
│   ├── LocaleTrait.php
│   └── SecurityTrait.php
├── utility/
│   └── utility.php
└── view/
    └── admin/
        ├── setting/
        └── widget/
```

### معماری داخلی

- `CoreWooForgeEngine.php` نقطه شروع افزونه و مسئول تعریف مسیرها، بارگذاری فایل‌ها و ثبت رویدادهای اصلی وردپرس است.
- `AutoLoadWooForgeEngine.php` کلاس‌های موجود در پوشه‌های `class`، `helper`، `utility` و `trait` را به‌صورت خودکار بارگذاری می‌کند.
- کلاس انتزاعی `CRUD` ساختار مشترکی برای عملیات مدیریتی ایجاد، ویرایش، حذف و دریافت اطلاعات فراهم می‌کند.
- `SecurityTrait` و `LocaleTrait` به‌ترتیب برای عملیات مرتبط با امنیت درخواست و تشخیص زبان استفاده می‌شوند.
- فایل‌های JavaScript سمت کاربر، درخواست‌های AJAX را به `admin-ajax.php` ارسال می‌کنند.
- فایل‌های رابط مدیریت در پوشه `view/admin` و دارایی‌های CSS و JavaScript در پوشه `assets` قرار دارند.

## پیش‌نیازها

- WordPress
- PHP 8.0 یا بالاتر
- MySQL یا MariaDB سازگار با نسخه موردنیاز WordPress
- افزونه WooCommerce فقط برای استفاده از ابزارهای اختصاصی محصولات WooCommerce
- افزونه PHP `cURL` برای استفاده از ارتباط با سرویس‌های پیامکی
- افزونه PHP `mbstring` برای استفاده از برخی ابزارهای پردازش متن

## نصب

1. مخزن را دانلود یا Clone کنید.
2. پوشه `WooForgeEngine` را در مسیر زیر قرار دهید:

```text
wp-content/plugins/
```

3. وارد پیشخوان وردپرس شوید.
4. از مسیر **Plugins** افزونه **WooForge Engine** را فعال کنید.
5. هنگام فعال‌سازی، جدول‌های موردنیاز افزونه با استفاده از `dbDelta()` ایجاد می‌شوند.
6. از بخش تنظیمات افزونه، گزینه‌های موردنیاز پروژه را پیکربندی کنید.

## تنظیمات اولیه

پس از فعال‌سازی افزونه، بخش تنظیمات آن را در پیشخوان وردپرس باز کنید. بسته به قابلیت‌هایی که استفاده می‌کنید، تنظیمات زیر را انجام دهید:

- فیلدهای تنظیمات SMTP برای پیکربندی ارسال ایمیل
- اطلاعات تماس و شبکه‌های اجتماعی
- تنظیمات خبرنامه و فعال‌سازی آن
- اطلاعات پنل پیامکی و تنظیمات ثبت‌نام پیامکی
- تنظیمات عمومی مرتبط با Wishlist و سایر قابلیت‌ها

برای ارسال پیامک، اطلاعات سرویس‌دهنده پیامکی باید در تنظیمات قرار گیرد و افزونه PHP `cURL` نیز روی سرور فعال باشد. کلاس `Sms` در سورس فعلی، پنل‌های `melipayamak` و `sms_ir` را پشتیبانی می‌کند.

## اتصال به قالب

بخشی از قابلیت‌های Front-End افزونه از طریق HTML و JavaScript قالب به کار گرفته می‌شوند. فایل `assets/front/js/ajax.js` عناصر موردنیاز را با شناسه‌ها و کلاس‌های مشخص پیدا می‌کند و درخواست‌ها را از طریق WordPress AJAX ارسال می‌کند.

اطلاعات AJAX نیز در متغیر JavaScript به نام `ajax` قرار می‌گیرد:

- `ajax.ajaxurl`: آدرس `admin-ajax.php`
- `ajax._nonce`: مقدار nonce مورد استفاده در درخواست‌ها

### نمونه اتصال فرم خبرنامه

```html
<form id="wooen-plugin-newsletter">
    <input
        type="email"
        id="wooen-input-email-newsletter"
        placeholder="Email address"
        required
    >

    <button type="submit" id="btn_newsletter">
        <span>Subscribe</span>
    </button>
</form>
```

برای اتصال فرم تماس با ما نیز شناسه فرم باید `wooen-plugin-contact-us` باشد و فیلدها باید کلاس‌های مورد انتظار فایل JavaScript را داشته باشند:

- `wooen-input-email-contact-us`
- `wooen-input-name-contact-us`
- `wooen-input-phone-contact-us`
- `wooen-input-subject-contact-us`
- `wooen-input-message-contact-us`

دکمه ارسال فرم تماس با شناسه `wooen-btn-contact-us` شناسایی می‌شود.

**نکته:** در ساختار فعلی، این قابلیت‌ها بر اساس شناسه‌ها و کلاس‌های HTML و درخواست AJAX متصل می‌شوند و برای فرم‌های معرفی‌شده در این بخش به Shortcode متکی نیستند.

## متدهای قابل استفاده در قالب

### دریافت اطلاعات ماژول‌ها

| کلاس | متد | کاربرد |
|---|---|---|
| `Banner` | `wooen_get_banner_to_front()` | دریافت سه بنر آخر برای Front-End |
| `Slider` | `wooen_get_slider_to_front()` | دریافت اطلاعات اسلایدر برای Front-End |
| `Faq` | `wooen_get_faq_to_front()` | دریافت اطلاعات FAQ |
| `Wishlist` | `wooen_get_user_wishlist()` | دریافت Wishlist کاربر جاری |
| `Wishlist` | `wooen_get_user_count_wishlist()` | دریافت تعداد محصولات Wishlist |
| `Notification` | `wooen_select_front()` | دریافت اعلان‌ها |
| `Notification` | `wooen_notification_count()` | دریافت تعداد اعلان‌ها |

نمونه دریافت بنرها:

```php
$banner = new Banner();
$banners = $banner->wooen_get_banner_to_front();
```

### ابزارهای عمومی

متدهای زیر به‌صورت استاتیک در کلاس `utility` قرار دارند:

| متد | کاربرد |
|---|---|
| `utility::wooen_date()` | تبدیل تاریخ میلادی و شمسی |
| `utility::wooen_get_time_ago()` | نمایش زمان نسبی |
| `utility::wooen_calculateDiscountPercentage()` | محاسبه درصد تخفیف |
| `utility::wooen_get_product_price()` | نمایش قیمت محصول WooCommerce |
| `utility::wooen_get_product_stock_label()` | نمایش وضعیت ناموجود بودن محصول |
| `utility::wooen_get_product_discount_label()` | نمایش برچسب تخفیف یا فروش ویژه |
| `utility::wooen_get_type_notif()` | دریافت HTML آیکون نوع اعلان |
| `utility::wooen_calculator_age()` | محاسبه سن |
| `utility::wooen_create_full_name()` | ساخت نام کامل |

### کلاس‌های کمکی

| کلاس | متدهای مهم | کاربرد |
|---|---|---|
| `PostView` | `wooen_set_post_view()`, `wooen_get_post_view()` | ثبت و دریافت بازدید نوشته |
| `ReadPost` | `wooen_read_post_time()` | محاسبه زمان مطالعه نوشته |
| `PostExcerpt` | `wooen_post_excerpt()`, `wooen_post_excerpt_slider()`, `wooen_message_notices_excerpt_more()` | کوتاه‌سازی متن |
| `GoogleReferer` | `wooen_set_google_referer()`, `wooen_get_google_referer()` | شمارش ورودی‌های Google Search |

## مجوز

این افزونه تحت مجوز **GPL-2.0-or-later** منتشر می‌شود.

## توسعه‌دهنده

**Mahdi Davoodi**  
GitHub: [@mahdi7800](https://github.com/mahdi7800)  
Website: [shanulwp.ir](https://shanulwp.ir)

---

## حمایت از پروژه

اگر WooForge Engine برای شما مفید بوده و از آن در پروژه‌های خود استفاده می‌کنید، می‌توانید با حمایت مالی به توسعه و بهبود آن کمک کنید.

حمایت شما به نگهداری پروژه، توسعه قابلیت‌های جدید و بهبود امکانات فعلی کمک می‌کند.

<p align="center">
  <a href="https://daramet.com/d_mahdi47?webintent&donate=600000&message=thanks">
    <strong>❤️ حمایت مالی از WooForge Engine</strong>
  </a>
</p>

---

<p align="center">
  **WooForge Engine**
  <br>
  <sub>Modular functionality. Cleaner WordPress development.</sub>
  <br>
  <sub>قابلیت‌های ماژولار، توسعه تمیزتر وردپرس</sub>
</p>
