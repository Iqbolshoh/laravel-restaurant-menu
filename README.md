# 🍽️ Laravel Restaurant Menu

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**Laravel Restaurant Menu** is a small restaurant website built with Laravel and Blade. Guests browse the menu, open a dish to see its details and reserve it in a few seconds. Restaurant staff manage the menu from a clean admin panel: add dishes with a photo, edit them and remove them.

![Restaurant Menu home page](./screenshots/home.webp)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Getting Started](#️-getting-started)
- [Routes](#-routes)
- [Project Structure](#-project-structure)
- [Technologies Used](#-technologies-used)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## 🚀 Features

- 🖼️ **Hero slider** — full-width slides that change every 5 seconds; the dots jump to any slide.
- ⭐ **"Why Choose Us" block** — feature cards with Lucide icons, stored in the database.
- 📋 **Menu page** — every dish as a card with a photo, price and short description.
- 🍕 **Dish page** — large photo, category, cooking time, price and a reservation form.
- 📝 **Reservations** — name, optional phone and quantity (1–20); the input is validated on the server.
- 🧾 **My Orders** — all reservations with the dish, quantity, total price and a delete button.
- 🛠️ **Admin panel** — menu table with statistics (total items, categories, average rating, average price).
- ➕ **Create / edit / delete dishes** — image upload (JPG, PNG, WebP up to 2 MB) with live preview; old images are removed from storage when replaced or deleted.
- 🌱 **Seeders** — demo slides, features and six dishes, so the site looks complete right after install.
- 📱 **Responsive** — Tailwind CSS layout that works on phones, tablets and desktops.

## 👀 Screenshots

| Home page | Menu |
| :---: | :---: |
| ![Home](./screenshots/home-full.webp) | ![Menu](./screenshots/menu.webp) |
| **Dish details and reservation** | **My Orders** |
| ![Dish details](./screenshots/menu-item.webp) | ![My Orders](./screenshots/reservations.webp) |
| **Admin — menu management** | **Admin — add a dish** |
| ![Admin menu](./screenshots/admin-menu.webp) | ![Admin create](./screenshots/admin-create.webp) |
| **Admin — edit a dish** | **Mobile** |
| ![Admin edit](./screenshots/admin-edit.webp) | <img src="./screenshots/mobile-home.webp" alt="Mobile home" width="200"> <img src="./screenshots/mobile-menu.webp" alt="Mobile menu" width="200"> <img src="./screenshots/mobile-menu-item.webp" alt="Mobile dish page" width="200"> |

## 🧭 How to Use

### For guests

1. Open the **home page** and click **Explore Menu** (or **Menu** in the header).
2. Pick a dish and click **View Details**.
3. Fill in the **Make a Reservation** form: your name, phone (optional) and quantity.
4. Click **Confirm Reservation** — you are taken to **My Orders**, where the reservation and its total price appear. Use **Delete** to cancel it.

### For staff

1. Open **`/admin`** and go to **Menu**.
2. Click **Add New Item**, fill in the name, category, price, cooking time (for example `20-25 min`), rating, description and upload a photo.
3. Use the ✏️ and 🗑️ buttons in the table to edit or delete a dish.

> ⚠️ The admin panel has **no login** yet. Protect `/admin` (for example with Laravel Breeze and the `auth` middleware) before you put the site online.

## 🛠️ Getting Started

### Requirements

- PHP **8.3+** with the usual Laravel extensions
- Composer
- Node.js **20+** and npm
- MySQL / MariaDB or SQLite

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

The example config uses MySQL with the database `laravel_restaurant_db`. Create it, or switch to SQLite in `.env`:

```dotenv
DB_CONNECTION=sqlite
# and remove the other DB_* lines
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
npm install
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000> for the site and <http://127.0.0.1:8000/admin> for the admin panel.

For development with hot reload, run everything at once:

```bash
composer run dev   # server + queue + logs + Vite
```

## 🔗 Routes

| Method | URL | Purpose |
| --- | --- | --- |
| GET | `/` | Home page (slider + features) |
| GET | `/menu` | All dishes |
| GET | `/menu/{id}` | Dish details and reservation form |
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

## 📂 Project Structure

```
laravel-restaurant-menu/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php          # Slides + features for the home page
│   │   ├── MenuController.php          # Public menu list and dish page
│   │   ├── ReservationController.php   # Create, list and delete reservations
│   │   └── AdminMenuContoller.php      # Admin CRUD for dishes + image upload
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
│       └── admin/                      # dashboard layout, home, menu CRUD
├── routes/web.php                      # All routes
└── screenshots/                        # Images used in this README
```

## 🖥 Technologies Used

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Lucide](https://img.shields.io/badge/Lucide_Icons-F56565?style=for-the-badge&logo=lucide&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

## 🤝 Contributing

Contributions are welcome! Some ideas:

- admin login (Laravel Breeze) to protect `/admin`;
- manage reservations, slides and features from the admin panel;
- link reservations to user accounts so each guest sees only their own orders;
- make the admin search box filter the menu table;
- menu filters by category and a search on the public menu page.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📜 License

This project is open-source and available under the [MIT License](./LICENSE).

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
