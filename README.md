# InstaApp

An Instagram-like social media application built with **Laravel 12** (API) and **Vue 3** (SPA), using **SQLite** as the database.

## Features

- 🔐 User Registration & Login (Sanctum token auth)
- 📝 Create posts with text and/or image uploads
- ❤️ Like / unlike posts (double-tap on image to like)
- 💬 Comment on posts
- 🛡️ Access control — users can only delete their own posts & comments
- 🚀 TypeScript + Composition API throughout the Vue frontend

## Tech Stack

| Layer    | Technology                    |
| -------- | ----------------------------- |
| Backend  | Laravel 12, Laravel Sanctum   |
| Frontend | Vue 3, Vue Router, TypeScript |
| Styling  | Tailwind CSS v4               |
| Database | SQLite                        |
| Build    | Vite                          |
| Linting  | ESLint, Prettier              |

## Prerequisites

- **PHP** ≥ 8.2
- **Composer** ≥ 2.x
- **Node.js** ≥ 18.x
- **pnpm** ≥ 9.x

## Getting Started

### 1. Clone the repository

```bash
git clone <your-repo-url> instaapp
cd instaapp
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Set up the database

The project uses SQLite by default. Create the database file:

```bash
touch database/database.sqlite   # Linux/macOS
# On Windows: New-Item database/database.sqlite -ItemType File
```

Then run migrations:

```bash
php artisan migrate
```

### 5. Link storage (for image uploads)

```bash
php artisan storage:link
```

### 6. Seed demo data (optional)

```bash
php artisan db:seed
```

This creates a test user (`test@example.com` / `password`) with 10 sample posts.

### 7. Install frontend dependencies

```bash
pnpm install
```

### 8. Start the development servers

Open **two terminals**:

```bash
# Terminal 1 — Laravel API server
php artisan serve

# Terminal 2 — Vite dev server (HMR)
pnpm dev
```

Then open **http://localhost:8000** in your browser.

### Production build

To build static frontend assets for deployment:

```bash
pnpm build
```

After building, you only need `php artisan serve` — Vite assets are served from `public/build`.

## Available Scripts

| Command         | Description                          |
| --------------- | ------------------------------------ |
| `pnpm dev`      | Start Vite dev server with HMR       |
| `pnpm build`    | Build production frontend assets     |
| `pnpm lint`     | Run ESLint on TypeScript & Vue files |
| `pnpm prettier` | Format code with Prettier            |

## Project Structure

```
├── app/
│   ├── Http/Controllers/   # AuthController, PostController, CommentController, LikeController
│   ├── Models/              # User, Post, Comment, Like
│   └── Policies/            # PostPolicy, CommentPolicy
├── database/
│   ├── factories/           # PostFactory
│   ├── migrations/          # Schema definitions
│   └── seeders/             # DatabaseSeeder
├── resources/
│   ├── css/app.css          # Tailwind CSS entry
│   └── js/
│       ├── components/      # PostItem.vue
│       ├── composables/     # useAuth.ts
│       ├── pages/           # Login.vue, Register.vue, Timeline.vue
│       ├── types.ts         # TypeScript interfaces (User, Post, Comment, Like)
│       ├── axios.ts         # Axios instance with Sanctum interceptor
│       └── router.ts        # Vue Router with auth navigation guards
├── routes/api.php           # API route definitions
└── vite.config.js           # Vite + Laravel + Vue + Tailwind config
```

## API Endpoints

| Method | Endpoint                   | Auth | Description            |
| ------ | -------------------------- | ---- | ---------------------- |
| POST   | `/api/register`            | ✗    | Register a new user    |
| POST   | `/api/login`               | ✗    | Log in, get token      |
| POST   | `/api/logout`              | ✓    | Revoke current token   |
| GET    | `/api/user`                | ✓    | Get authenticated user |
| GET    | `/api/posts`               | ✓    | List all posts         |
| POST   | `/api/posts`               | ✓    | Create a post          |
| DELETE | `/api/posts/{id}`          | ✓    | Delete own post        |
| POST   | `/api/posts/{id}/like`     | ✓    | Toggle like on post    |
| POST   | `/api/posts/{id}/comments` | ✓    | Add comment to post    |
| DELETE | `/api/comments/{id}`       | ✓    | Delete own comment     |

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
