# Inkwell
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php)
![Spatie](https://img.shields.io/badge/Spatie_Permission-7.x-blue)

Inkwell is a personal blogging platform where the owner can publish posts 
and registered users can comment. Built with Laravel 12, featuring 
role-based access control (admin/user), full authentication, and a 
many-to-many category system.


## Preview
<img src="screenshots/Inkwell.png" width="900" alt="Inkwell Preview">


## Roadmap
- [x] Databases
- [x] Auth (login, register, logout)
- [x] CRUD post (admin)
- [x] Comments's system
- [ ] Test suite PHPUnit

## Features
- Role-based access control (admin / user) via Spatie Permission
- Admin dashboard: create, edit and delete posts with category tagging
- Authenticated users can comment and delete their own comments
- Many-to-many relationship between posts and categories
- Pagination on the post listing page

## Getting Started
### Requirements
- PHP 8.2+
- Composer
- Node.js
### Installation
```bash
git clone https://github.com/tuousername/inkwell.git
cd inkwell
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run dev
```

## License
MIT
