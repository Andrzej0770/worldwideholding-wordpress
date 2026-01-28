# Worldwide Holding — WordPress Theme

Custom WordPress theme developed for Worldwide Holding.

The theme is focused on:
- clean modern UI
- multilingual support (PL / EN / RU / UA)
- custom modal contact form
- responsive layout (mobile-first)
- lightweight, no page builders

---

## 📦 Project Structure
worldwideholding-theme/
├── assets/
│   ├── css/
│   │   └── main.css
│   └── js/
│       └── main.js
├── header.php
├── footer.php
├── front-page.php
├── functions.php
├── index.php
├── style.css
└── .gitignore
---

## 🌍 Languages

The theme supports the following languages:
- Polish (PL)
- English (EN)
- Russian (RU)
- Ukrainian (UA)

Language switching is handled via URL parameter (`?lang=`) and custom PHP helpers.

---

## ✉️ Contact Form

- Built with Contact Form 7
- Separate form for each language
- Modal-based UI
- Automatic close after successful submission
- Scroll lock/unlock handled via JavaScript

---

## 🛠 Requirements

- WordPress 6+
- PHP 8.0+
- Contact Form 7 plugin

---

## 🚀 Installation

1. Clone or download the repository
2. Copy the theme folder into:

wp-content/themes/
3. Activate Worldwide Holding theme in WordPress admin
4. Install and configure Contact Form 7

---

## 🔧 Development

```bash
git clone https://github.com/Andrzej0770/worldwideholding-wordpress.git
After making changes:
git add .
git commit -m "Your message"
git push
