# Laravel Blog Social

A social blogging platform built with **Laravel 12** and **Livewire 3**. Users can publish posts with media, like and comment on posts, follow activity on user profiles and get **real-time notifications** powered by Pusher.

## ✨ Features

- 🔐 Authentication with Laravel Breeze (register / login)
- 📝 Create, edit and delete posts, with image/media uploads
- ❤️ Likes and 💬 comments on posts
- 👤 Public user profiles listing each user's posts
- 🔔 Real-time notifications (Pusher broadcasting)
- 🛡️ Authorization with Laravel Policies (only the owner can edit/delete a post)
- ⚡ Reactive UI components with Livewire 3

## 🛠️ Tech stack

| Layer | Tools |
|---|---|
| Backend | PHP 8.2, Laravel 12 |
| Frontend | Blade, Livewire 3, Alpine.js, Tailwind CSS, Vite |
| Auth | Laravel Breeze |
| Real-time | Pusher + Laravel Echo |
| Database | SQLite by default, MySQL-ready (Eloquent ORM, migrations) |

## 🚀 Getting started

```bash
git clone https://github.com/Moussa404/laravel-blog-social.git
cd laravel-blog-social

composer install
npm install

cp .env.example .env
php artisan key:generate

# set BROADCAST_CONNECTION=pusher and your PUSHER_* keys in .env, then:
php artisan migrate
php artisan storage:link

npm run dev
php artisan serve
```

Open http://localhost:8000.

## 👤 Author

**Moussa Jaafar** — Junior Full-Stack Developer (Laravel · React · Next.js), Beirut
[LinkedIn](https://www.linkedin.com/in/moussa-j-784081254/) · [GitHub](https://github.com/Moussa404)
