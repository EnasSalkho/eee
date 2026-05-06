# Syrian Platform Laravel

A web platform built with Laravel for managing Syrian community projects.

## Tech Stack

- **Backend:** Laravel (PHP), Laravel Passport (API authentication)
- **Frontend:** Blade, Bootstrap
- **Database:** MySQL
- **Other:** Composer, NPM

## Project Structure

```
/app           # Application logic
/routes        # Route definitions
/resources     # Views & assets
/database      # Migrations & seeders
/public        # Public files
```

## Main Features

- User authentication & roles (OAuth2 via Laravel Passport)
- Project management dashboard
- Community posts & comments
- Admin panel for content moderation
- Database seeding for demo data

## Setup & Run

1. **Clone the repo:**

```bash
git clone https://github.com/yourusername/syrian-platform-laravel.git
cd syrian-platform-laravel
```

2. **Install dependencies:**

```bash
composer install
npm install
```

3. **Configure environment:**

- Copy `.env.example` to `.env` and update DB credentials.
- Generate app key:
  ```bash
  php artisan key:generate
  ```

4. **Run migrations & seeders:**

```bash
php artisan migrate --seed
```

5. **Generate Passport client:**

```bash
php artisan passport:client
```

6. **Start the server:**

```bash
php artisan serve
npm run dev
```

Visit `http://localhost:8000` to access the platform.
