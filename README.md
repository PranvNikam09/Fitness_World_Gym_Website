# 🏋️ Fitness World Gym Website

<div align="center">

![WordPress](https://img.shields.io/badge/WordPress-6.x-21759B?style=for-the-badge&logo=wordpress&logoColor=white)
![Elementor](https://img.shields.io/badge/Elementor-Pro-92003B?style=for-the-badge&logo=elementor&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-GPLv2-blue?style=for-the-badge)

**A professional, modern, and fully responsive gym website built with WordPress & Elementor Pro**

🌐 [Live Demo](http://fitnessworld.wuaze.com) &nbsp;|&nbsp; 📁 [Repository](https://github.com/PranvNikam09/Fitness_World_Gym_Website)

</div>

---

## 📖 Table of Contents

- [About The Project](#about-the-project)
- [✨ Features](#-features)
- [🛠️ Tech Stack](#️-tech-stack)
- [🔌 Plugins Used](#-plugins-used)
- [📁 Project Structure](#-project-structure)
- [⚙️ Installation & Setup](#️-installation--setup)
  - [Local Setup (XAMPP/WAMP)](#local-setup-xampwamp)
  - [Live Hosting (InfinityFree)](#live-hosting-infinityfree)
- [🗄️ Database Configuration](#️-database-configuration)
- [📸 Screenshots](#-screenshots)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [👤 Author](#-author)

---

## About The Project

**Fitness World** is a fully functional gym website designed and developed using **WordPress CMS** with the **Elementor Pro** page builder. The project is hosted live on **InfinityFree** free hosting (`fitnessworld.wuaze.com`) and is designed to represent a modern gym business online.

The website provides a seamless experience for gym members and visitors to:
- Explore available fitness classes and schedules
- Meet and learn about expert trainers
- Read the latest gym news and updates
- Sign up for newsletters and get notified about promotions
- Browse job openings at the gym
- Access a built-in knowledge base / FAQ section

---

## ✨ Features

- 🎨 **Modern UI/UX** — Clean, professional design crafted for fitness enthusiasts
- 📱 **Fully Responsive** — Optimized for mobile, tablet, and desktop screens
- ⚡ **Elementor Pro Powered** — Easy drag-and-drop page customization
- 🗓️ **Class Schedules** — Dynamic display of workout classes and timings
- 👨‍🏫 **Trainer Profiles** — Showcase expert trainers with their specialties
- 📬 **Contact Forms** — Lead generation forms powered by Contact Form 7
- 🔔 **Social Proof** — Real-time FOMO notifications via NotificationX
- 📧 **Email Marketing** — Built-in newsletter system for subscriber management
- 📚 **Knowledge Base / FAQ** — Managed through BetterDocs
- 💼 **Job Listings** — Career section powered by EasyJobs
- 🛡️ **Spam Protection** — Akismet anti-spam integration
- 📤 **SMTP Email** — Reliable email delivery via WP Mail SMTP
- 🖼️ **Beautiful Sliders** — Visually stunning sliders via Smart Slider 3
- 🏗️ **Custom Child Theme** — Based on Hello Elementor with custom child theme for safe customization

---

## 🛠️ Tech Stack

| Layer | Technology |
| :--- | :--- |
| **CMS** | [WordPress](https://wordpress.org/) 6.x |
| **Theme** | [Hello Elementor](https://elementor.com/hello-theme/) + Custom Child Theme |
| **Page Builder** | [Elementor](https://elementor.com/) & [Elementor Pro](https://elementor.com/pro/) |
| **Backend** | PHP 7.4+, MySQL 8.0 |
| **Frontend** | HTML5, CSS3, JavaScript |
| **Hosting** | [InfinityFree](https://infinityfree.com/) (`fitnessworld.wuaze.com`) |
| **DB Host** | `sql306.byetcluster.com` |

---

## 🔌 Plugins Used

| Plugin | Version | Purpose |
| :--- | :--- | :--- |
| **Elementor Pro** | Latest | Advanced page building & theme customization |
| **ElementsKit Lite** | Latest | Header & Footer builder with extra widgets |
| **Essential Addons for Elementor** | Latest | 80+ advanced widgets for Elementor |
| **Essential Blocks** | Latest | Gutenberg blocks for better content editing |
| **Smart Slider 3** | Latest | Beautiful and responsive image/content sliders |
| **Contact Form 7** | Latest | Custom contact forms and lead capture |
| **NotificationX** | Latest | Social proof & FOMO marketing notifications |
| **Newsletter** | Latest | Complete email newsletter & subscriber system |
| **BetterDocs** | Latest | Knowledge base and FAQ documentation |
| **EasyJobs** | Latest | Job listing and recruitment management |
| **Templately** | Latest | Ready-made templates for Elementor & Gutenberg |
| **WP Mail SMTP** | Latest | Reliable transactional email via SMTP |
| **WP File Manager** | Latest | Manage files directly from WordPress dashboard |
| **WP Child Theme Generator** | Latest | Generate child themes easily |
| **Akismet Anti-Spam** | Latest | Spam protection for forms and comments |

---

## 📁 Project Structure

```
Fitness_World_Gym_Website/
│
├── wp-admin/                    # WordPress admin panel files
├── wp-content/
│   ├── plugins/                 # All installed plugins
│   │   ├── elementor/
│   │   ├── elementor-pro/
│   │   ├── elementskit-lite/
│   │   ├── essential-addons-for-elementor-lite/
│   │   ├── essential-blocks/
│   │   ├── smart-slider-3/
│   │   ├── contact-form-7/
│   │   ├── notificationx/
│   │   ├── newsletter/
│   │   ├── betterdocs/
│   │   ├── easyjobs/
│   │   ├── templately/
│   │   ├── wp-mail-smtp/
│   │   ├── wp-file-manager/
│   │   └── akismet/
│   ├── themes/
│   │   └── themes/
│   │       ├── hello-elementor/          # Parent theme
│   │       ├── hello-elementor-child/    # Custom child theme ✅
│   │       ├── twentytwentythree/
│   │       ├── twentytwentyfour/
│   │       └── twentytwentyfive/
│   └── uploads/                 # Media files (images, videos, etc.)
├── wp-includes/                 # WordPress core includes
├── screenshots/                 # Project screenshots
├── wp-config.php                # WordPress configuration file
├── wp-config-sample.php         # Sample config template
├── index.php                    # WordPress entry point
├── .htaccess                    # Apache rewrite rules
├── license.txt                  # GPLv2 License
└── README.md                    # This file
```

---

## ⚙️ Installation & Setup

### Prerequisites

- A local server environment: **XAMPP**, **WAMP**, or **LocalWP**
- PHP version **7.4 or higher**
- MySQL / MariaDB database
- A modern web browser

---

### Local Setup (XAMPP/WAMP)

**Step 1 — Clone the Repository**

```bash
git clone https://github.com/PranvNikam09/Fitness_World_Gym_Website.git
```

**Step 2 — Move to Server Root**

Copy/move the cloned folder to your local server root:
- XAMPP → `C:/xampp/htdocs/Fitness_World_Gym_Website`
- WAMP → `C:/wamp64/www/Fitness_World_Gym_Website`

**Step 3 — Database Setup**

1. Start Apache and MySQL from your XAMPP/WAMP control panel.
2. Open [phpMyAdmin](http://localhost/phpmyadmin).
3. Create a new database:
   ```sql
   CREATE DATABASE fitness_gym_db;
   ```
4. Import the provided `.sql` dump file (if available in the repository).

**Step 4 — Configure wp-config.php**

Rename `wp-config-sample.php` to `wp-config.php` and update the database credentials:

```php
define( 'DB_NAME',     'fitness_gym_db' );
define( 'DB_USER',     'root' );
define( 'DB_PASSWORD', '' );          // Empty by default in XAMPP
define( 'DB_HOST',     'localhost' );
```

Also update the table prefix if needed (default is `wpgm_`):
```php
$table_prefix = 'wpgm_';
```

**Step 5 — Access the Site**

| URL | Purpose |
| :--- | :--- |
| `http://localhost/Fitness_World_Gym_Website` | Frontend Website |
| `http://localhost/Fitness_World_Gym_Website/wp-admin` | WordPress Admin Panel |

---

### Live Hosting (InfinityFree)

This project is hosted live on **InfinityFree** free hosting.

| Detail | Value |
| :--- | :--- |
| **Live URL** | `http://fitnessworld.wuaze.com` |
| **Hosting Provider** | InfinityFree |
| **DB Host** | `sql306.byetcluster.com` |
| **DB Name** | `if0_38084550_wp993` |
| **Table Prefix** | `wpgm_` |

> **⚠️ Note:** Never commit real database credentials to a public repository. The `wp-config.php` should be added to `.gitignore` in production use.

---

## 🗄️ Database Configuration

The WordPress database is configured with a custom table prefix `wpgm_`. When setting up locally, ensure your database import uses this same prefix or update it accordingly in `wp-config.php`.

```php
$table_prefix = 'wpgm_';
```

---

## 📸 Screenshots

### 🏠 Homepage
![Homepage](./screenshots/homepage.png)

### 🏋️ Classes Page
> *Screenshot coming soon — visit the live site at [fitnessworld.wuaze.com](http://fitnessworld.wuaze.com)*

### 👨‍🏫 Trainers Page
> *Screenshot coming soon — visit the live site at [fitnessworld.wuaze.com](http://fitnessworld.wuaze.com)*

### 📞 Contact Page
> *Screenshot coming soon — visit the live site at [fitnessworld.wuaze.com](http://fitnessworld.wuaze.com)*

> 💡 **To add more screenshots:** Take a screenshot of each page, save it to the `./screenshots/` folder, and update the paths above.

---

## 🤝 Contributing

Contributions are welcome! If you'd like to improve this project:

1. **Fork** the repository
2. Create your feature branch: `git checkout -b feature/YourFeature`
3. Commit your changes: `git commit -m 'Add YourFeature'`
4. Push to the branch: `git push origin feature/YourFeature`
5. Open a **Pull Request**

---

## 📄 License

This project is licensed under the **GNU General Public License v2.0 (GPLv2)**.

See [license.txt](./license.txt) for more details.

---

## 👤 Author

**Pranav Nikam**

[![GitHub](https://img.shields.io/badge/GitHub-PranvNikam09-181717?style=for-the-badge&logo=github)](https://github.com/PranvNikam09)

---

<div align="center">
  <p>Made with ❤️ by <a href="https://github.com/PranvNikam09">Pranav Nikam</a></p>
  <p>⭐ If you find this project useful, please consider giving it a star!</p>
</div>
