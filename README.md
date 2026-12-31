# 🍽️ Laravel Restaurant Menu

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white)
![Lucide](https://img.shields.io/badge/icons-Lucide-F56565?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**Laravel Restaurant Menu** is a small restaurant website built with **Laravel 13**, **Blade** and **Tailwind CSS 4**. Guests open the home page with a hero slider, browse the menu, open a dish and **reserve it** in a few seconds. Staff manage the menu in a clean **admin panel**: add a dish with a photo, edit it, delete it and see quick statistics. Demo data is seeded, so the site looks complete right after install.

![Home page](./screenshots/home.webp)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Getting Started](#-getting-started)
- [Routes](#-routes)
- [Structure](#-structure)
- [Tech Stack](#-tech-stack)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## ✨ Features

### 🍕 For guests

- 🖼️ **Hero slider:** full-width slides change every 5 seconds, and the dots jump to any slide.
- ⭐ **"Why Choose Us" block:** feature cards with Lucide icons, stored in the database.
- 📋 **Menu page:** every dish as a card with a photo, category, price, rating and short description.
- 🍝 **Dish page:** a large photo, category, cooking time, price and a reservation form.
- 📝 **Reservations:** name, optional phone and quantity (1–20), checked on the server.
- 🧾 **My Orders:** reservations with the dish, quantity, total price, date and a delete button.

### 🛠️ For staff

- 📊 **Menu table with statistics:** total items, categories, average rating and average price.
- ➕ **Add a dish:** name, category, price, cooking time, rating, description and a photo (JPG, PNG or WebP up to 2 MB) with a live preview.
- ✏️ **Edit and 🗑️ delete:** an old photo is removed from storage when it is replaced or the dish is deleted.
- 🚦 **Validation messages** under every field, and the form keeps what you typed.

### ⚙️ Under the hood

- 🌱 **Seeders:** three slides, six features and six dishes.
- 📱 **Responsive:** Tailwind CSS layout for phones, tablets and desktops.
- ⚡ **Vite 8** build with Tailwind CSS 4 and tree-shaken Lucide icons.

## 📸 Screenshots

### 🏠 Home and menu

| Home page (full) | Menu |
| :---: | :---: |
| ![Home page](./screenshots/home-full.webp) | ![Menu](./screenshots/menu.webp) |

### 🍝 Dish and reservation

| Dish page | Reservation form filled in |
| :---: | :---: |
| ![Dish page](./screenshots/dish.webp) | ![Reservation form](./screenshots/reservation-form.webp) |

| My Orders after two reservations |
| :---: |
| ![My Orders](./screenshots/reservation-success.webp) |

### 🛠️ Admin panel

| Admin home | Menu management |
| :---: | :---: |
| ![Admin home](./screenshots/admin-home.webp) | ![Menu management](./screenshots/admin-menu.webp) |

| Add a dish | Validation messages |
| :---: | :---: |
| ![Add a dish](./screenshots/admin-create.webp) | ![Validation messages](./screenshots/admin-create-errors.webp) |

| Edit a dish |
| :---: |
| ![Edit a dish](./screenshots/admin-edit.webp) |

### 📱 Mobile (390 px)

| Home | Menu | Dish | My Orders | Admin |
| :---: | :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.webp" alt="Mobile home" width="170"> | <img src="./screenshots/mobile-menu.webp" alt="Mobile menu" width="170"> | <img src="./screenshots/mobile-dish.webp" alt="Mobile dish page" width="170"> | <img src="./screenshots/mobile-reservations.webp" alt="Mobile My Orders" width="170"> | <img src="./screenshots/mobile-admin-menu.webp" alt="Mobile admin menu" width="170"> |

## 🧭 How to Use

### 🙋 Guests

1. Open the **home page** and click **Explore Menu** (or **Menu** in the header).
2. Pick a dish and click **View Details**.
3. Fill in **Make a Reservation**: your name, phone (optional) and quantity.
4. Click **Confirm Reservation**. You land on **My Orders**, where the reservation and its total price appear. **Delete** cancels it.

### 👩‍🍳 Staff

1. Open **`/admin`** and go to **Menu**.
2. Click **Add New Item**, fill in the fields (cooking time like `20-25 min`) and upload a photo.
3. Use the ✏️ and 🗑️ buttons in the table to edit or delete a dish.

> ⚠️ The admin panel has **no login** yet. Protect `/admin` with the `auth` middleware before you put the site online.

## 🚀 Getting Started

### ✅ Requirements

- 🐘 PHP **8.3+** with the usual Laravel extensions (`pdo_sqlite` or `pdo_mysql`)
- 📦 Composer
- 🟩 Node.js **20+** and npm
- 🗄️ SQLite, MySQL or MariaDB

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/laravel-restaurant-menu.git
cd laravel-restaurant-menu
```

### 2️⃣ Install and configure

```bash
composer install
cp .env.example .env
php artisan key:generate
```

`.env.example` points at the MySQL database `laravel_restaurant_db`. Create it, or switch to SQLite:

```dotenv
DB_CONNECTION=sqlite
# and comment out the other DB_* lines
```

```bash
touch database/database.sqlite
```

### 3️⃣ Create the tables with demo data

```bash
php artisan migrate --seed
php artisan storage:link   # needed for uploaded dish photos
```

### 4️⃣ Build the front end and run

```bash
npm ci
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000> for the site and <http://127.0.0.1:8000/admin> for the admin panel.

🔥 For development with hot reload, start the server, queue, logs and Vite at once:

```bash
composer run dev
```

## 🔗 Routes

| Method | URL | Purpose |
| --- | --- | --- |
| GET | `/` | Home page (slider + features) |
| GET | `/menu` | All dishes |
| GET | `/menu/{id}` | Dish page and reservation form |
| GET | `/reservation` | My Orders |
| POST | `/reservation` | Create a reservation |
| DELETE | `/reservation/{id}` | Delete a reservation |
| GET | `/admin` | Admin home |
| GET | `/admin/menu` | Menu management table |
| GET | `/admin/menu/create` | Add-dish form |
| POST | `/admin/menu` | Save a new dish |
| GET | `/admin/menu/{id}/edit` | Edit-dish form |
| PUT | `/admin/menu/{id}` | Update a dish |
| DELETE | `/admin/menu/{id}` | Delete a dish |

## 🗂 Structure

```
laravel-restaurant-menu/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php          # Slides + features for the home page
│   │   ├── MenuController.php          # Public menu list and dish page
│   │   ├── ReservationController.php   # Create, list and delete reservations
│   │   └── AdminMenuController.php      # Admin CRUD for dishes + photo upload
│   └── Models/                         # Menu, Reservation, Slide, Feature, User
├── database/
│   ├── migrations/                     # menus, reservations, slides, features…
│   └── seeders/                        # Demo slides, features and dishes
├── resources/
│   ├── css/app.css                     # Tailwind CSS 4
│   ├── js/app.js                       # Lucide icons + hero slider
│   └── views/
│       ├── layouts/app.blade.php       # Public layout (header + footer)
│       ├── home.blade.php
│       ├── menu/                       # index, show
│       ├── reservation.blade.php       # My Orders
│       └── admin/                      # Admin layout, home, menu CRUD
├── routes/web.php                      # All routes
├── tests/                              # PHPUnit tests
├── screenshots/                        # Pictures used in this README
├── LICENSE
└── README.md
```

## 🛠 Tech Stack

- 🔴 **Laravel 13** (PHP 8.3+): routing, Eloquent, validation, file storage.
- 🧩 **Blade** templates with a public layout and an admin layout.
- 🎨 **Tailwind CSS 4** through the `@tailwindcss/vite` plugin.
- ⚡ **Vite 8** with `laravel-vite-plugin`.
- ✨ **[Lucide](https://lucide.dev) icons**, imported from npm.
- 🗄️ **SQLite or MySQL** through Eloquent.

## 🤝 Contributing

Contributions are welcome! 💡 A few ideas:

- 🔐 an admin login to protect `/admin`;
- 📅 manage reservations, slides and features from the admin panel;
- 🔍 a category filter and a search on the public menu page;
- 🌍 an Uzbek and Russian interface.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Run `php artisan test`.
4. Commit, push and open a pull request.

## 📄 License

[MIT](LICENSE) © 2026 Iqbolshoh Ilhomjonov. Dish and interior photos come from [Unsplash](https://unsplash.com) and [Pixabay](https://pixabay.com). Icons: [Lucide](https://lucide.dev) (ISC).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
