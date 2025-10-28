

![DummyGator Logo](img/logo.svg)

An all-in-one dummy data generator application built with PHP, JavaScript (jQuery), and Faker.js. Designed for developers and testers needing placeholder data quickly.

## Features ✨

DummyGator provides generators for various data types, organized into easy-to-use tabs:

* **Image:** Create custom placeholder images with specific dimensions, background colors (solid/gradient), text (size or custom), fonts, and download formats (PNG/JPG/WebP).
* **Avatar:** Generate random avatar URLs using various styles from the DiceBear API, seeded by Faker.js.
* **Text:** Produce Lorem Ipsum dummy text (words, sentences, paragraphs, lines).
* **Person:** Generate customizable personal data like names, jobs, contact info, and basic demographics.
* **Username:** Create random usernames, along with associated names, emails, passwords, and hints.
* **Location:** Generate consistent US-based addresses (street, city, state, zip).
* **Company:** Create customizable company details, including name, industry, slogan (description), founding year, employee count, contact info, etc.
* **Ecommerce:** Generate random product details like name, description length, price (with currency selection), size, color, and category.

## Screenshots 📸

Here's a glimpse of each generator tab:

![Image Tab Screenshot](screenshots/image-tab.png)

*(Allows creating custom placeholder images)*

![Tab Screenshot](screenshots/avatar-tab.png)

*(Generates random avatars using DiceBear styles)*

![Tab Screenshot](screenshots/text-tab.png)

*(Generates Lorem Ipsum text)*

![Tab Screenshot](screenshots/person-tab.png)

*(Generates customizable personal data)*

![Tab Screenshot](screenshots/username-tab.png)

*(Generates user account details)*

![Tab Screenshot](screenshots/location-tab.png)

*(Generates Random addresses)*

![Tab Screenshot](screenshots/company-tab.png)

*(Generates customizable company information)*

![Tab Screenshot](screenshots/ecommerce-tab.png)

*(Generates product details with options)*

## How to Run 🚀

1.  **Prerequisites:** You need a local web server environment with PHP enabled (like [Laragon](https://laragon.org/), XAMPP, MAMP). The Image Generator tab requires the **GD library** extension to be enabled in your PHP configuration.
2.  **Clone/Download:** Place the `DummyGator` project folder into your web server's document root (e.g., `C:\laragon\www\DummyGator`).
3.  **Access:** Open your web browser and navigate to the local URL (e.g., `http://dummygator.test` if using Laragon's auto virtual host, or `http://localhost/DummyGator`).

*(If you decide to switch back to `fakerphp/faker` later, you would add `composer install` here.)*

## Dependencies 📦

* **Frontend:**
    * [jQuery](https://jquery.com/) (v3.2.1 via CDN)
    * [Bootstrap](https://getbootstrap.com/docs/3.3/) (v3.3.7 via CDN)
    * [Faker.js](https://github.com/faker-js/faker) (v3.1.0 via CDN) - *Note: A legacy version is used for direct browser compatibility.*
    * [Font Awesome](https://fontawesome.com/) (v4.7.0 via CDN) - For icons.
    * [Dashicon](https://github.com/WordPress/dashicons) - For icons.
* **Backend (for Image Generator):**
    * PHP (>= 7.x recommended)
    * GD Library PHP Extension (usually enabled by default)

## License 📜

This project is licensed under the **MIT License**. See the [LICENSE](LICENSE) file for details.