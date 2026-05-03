# Fitness World Gym Website

![Fitness World Gym Logo](https://via.placeholder.com/800x200?text=Fitness+World+Gym+Website)

A professional, modern, and fully responsive gym website built with **WordPress** and **Elementor**. This project is designed to provide a seamless experience for gym members to explore classes, meet trainers, and stay updated with the latest gym news.

## 🚀 Features

- **Modern UI/UX**: Clean and professional design tailored for fitness enthusiasts.
- **Responsive Design**: Fully optimized for mobile, tablet, and desktop devices.
- **Page Builder**: Built using **Elementor Pro** for easy drag-and-drop customization.
- **Dynamic Content**:
    - **Class Schedules**: Display workout classes and timings.
    - **Trainer Profiles**: Showcase expert trainers with their specialties.
    - **Contact Forms**: Easy-to-use contact forms powered by Contact Form 7.
- **Social Proof**: Real-time notifications using **NotificationX**.
- **Email Marketing**: Integrated **Newsletter** plugin for subscriber management.
- **Documentation**: Built-in knowledge base using **BetterDocs**.
- **Job Listings**: Career section powered by **EasyJobs**.

## 🛠️ Tech Stack

- **Core**: [WordPress](https://wordpress.org/)
- **Theme**: [Hello Elementor](https://elementor.com/hello-theme/) (with Child Theme)
- **Page Builder**: [Elementor](https://elementor.com/) & [Elementor Pro](https://elementor.com/pro/)
- **Backend**: PHP, MySQL
- **Frontend**: HTML5, CSS3, JavaScript

## 🔌 Essential Plugins Used

| Plugin | Purpose |
| :--- | :--- |
| **Elementor Pro** | High-end page building and theme customization. |
| **ElementsKit Lite** | Header & Footer builder with extra widgets. |
| **Essential Addons** | Advanced elements for Elementor. |
| **Smart Slider 3** | Beautiful responsive sliders. |
| **Contact Form 7** | Custom contact forms and lead generation. |
| **NotificationX** | Marketing plugin for social proof and FOMO. |
| **Newsletter** | Complete newsletter system for email marketing. |
| **BetterDocs** | Creating and managing documentation/FAQs. |
| **EasyJobs** | Management of job recruitment and listings. |

## ⚙️ Installation & Setup

### Prerequisites
- A local server environment like **XAMPP**, **WAMP**, or **LocalWP**.
- PHP version 7.4 or higher.
- MySQL/MariaDB database.

### Steps
1. **Clone the Repository**:
   ```bash
   git clone https://github.com/PranvNikam09/Fitness_World_Gym_Website.git
   ```
2. **Move to Server Directory**:
   Move the project folder to your local server's root (e.g., `C:/xampp/htdocs/`).
3. **Database Setup**:
   - Create a new database in phpMyAdmin (e.g., `fitness_gym_db`).
   - Import the provided `.sql` file (if available in the repository).
4. **Configure WordPress**:
   - Rename `wp-config-sample.php` to `wp-config.php`.
   - Update the database credentials:
     ```php
     define('DB_NAME', 'fitness_gym_db');
     define('DB_USER', 'root');
     define('DB_PASSWORD', '');
     define('DB_HOST', 'localhost');
     ```
5. **Final Touch**:
   - Access the site via `http://localhost/Fitness_World_Gym_Website`.
   - Log in to the admin panel at `/wp-admin` to configure settings.

## 📸 Screenshots

*(Add screenshots of your website here to make the README more visual!)*

## 📄 License

This project is licensed under the [GPLv2 License](license.txt).

---
*Developed with ❤️ by [Pranav Nikam](https://github.com/PranvNikam09)*
