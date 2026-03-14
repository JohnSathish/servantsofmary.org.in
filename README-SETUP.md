# Servants of Mary Website - Setup Instructions

## Prerequisites

- XAMPP (Apache, MySQL, PHP 7.4+)
- Browser

## 1. Create Database

1. Start XAMPP (Apache + MySQL)
2. Open phpMyAdmin: http://localhost/phpmyadmin
3. Create a new database named `servantsofmary`
4. Collation: `utf8mb4_general_ci` (or leave default)

## 2. Configure WordPress

The `wp-config.php` is pre-configured for XAMPP with:
- **DB Name:** servantsofmary
- **DB User:** root
- **DB Password:** (empty)

If your XAMPP uses different credentials, edit `wp-config.php`.

## 3. Install WordPress

1. Visit: **http://localhost/servantsofmary.org.in**
2. Complete the 5-minute WordPress installation
3. Set site title: **Society of Servants of Mary**
4. Create admin username and password
5. Use any email for admin

## 4. Activate Theme

1. Go to **Appearance → Themes**
2. Activate **Servants of Mary**

## 5. Set Homepage

1. Go to **Settings → Reading**
2. Select **A static page**
3. Homepage: Create/select a page (e.g. "Home")
4. Save

## 6. Create Required Pages

Create these pages and assign templates:

| Page | Template | Slug |
|------|----------|------|
| About Us | About Us | about |
| Contact Us | Contact Us | contact |
| Donate / Support | Donate / Support | donate |

For each page:
1. **Pages → Add New**
2. Enter title
3. In **Page Attributes** (right sidebar), select the Template
4. Set the permalink slug (e.g. `about` for About Us)
5. Publish

## 7. Optional: Add Hero Slides

1. Go to **Hero Slides** in the admin menu
2. Add New for each slide
3. Add title, description, featured image
4. Set **Call to Action** (button text and URL) in the meta box
5. Set **Order** (menu order) to control slide sequence

## 8. Customizer Settings

Go to **Appearance → Customize**:
- **Contact & Society Info:** Phone, Email, Address, Reg No (pre-filled)
- Update email if available

## 9. Add Logo (Optional)

1. **Appearance → Customize → Site Identity**
2. Click **Select logo** and upload your logo
3. Or place `logo.png` in: `wp-content/themes/servantsofmary-theme/assets/images/`

## 10. Menu (Optional)

1. **Appearance → Menus**
2. Create a menu and assign to **Primary Menu** and **Footer Menu**
3. Add pages: Home, About, Contact, Donate

If no menu is set, the theme uses a default menu with Home, About, Contact, Donate.

## Society Details (Pre-configured)

- **Name:** Society of Servants of Mary
- **Reg No:** S.9/1982
- **Phone:** 8300952864
- **Address:** The Society of Servants of Mary, Panakahalli P.O, Thalavadi-638461, Erode (Dt), Tamil Nadu, S. India

These can be edited in **Appearance → Customize → Contact & Society Info**.
