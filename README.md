# SkillBridge — Advanced Laravel Skill Exchange Platform

SkillBridge is a Laravel + MySQL platform where people can share skills, request learning sessions, communicate, track progress, and manage a learning community.

## Technology
- Laravel 13 / PHP 8.3+
- MySQL 8+
- Blade templates, custom CSS and JavaScript
- Vite / npm assets
- Database notifications

## Features included
### Client side
- Register, login, logout, profile and password management
- Browse skills with keyword, category, level, format and location filters
- Sort by newest, most requested and highest rated
- Skill request workflow (pending, accepted, rejected, completed)
- Saved skills / favorites
- Catalogue-based skill recommendations and learning assistant
- Private conversations and database notifications
- Learning progress, target date and notes
- Teacher availability calendar and session booking requests
- Completed-request reviews and star ratings
- Certificate codes with print / Save as PDF via browser
- Report a skill for admin review
- Contact form and personal dashboard

### Admin side
- User, category and skill management
- New skill listings are submitted for moderation; admin can activate/approve them from Skills
- Analytics dashboard with users, skills, requests, bookings, reports, reviews and certificates
- Recent monthly registration chart and popular skill table
- Content reports queue with status and admin notes
- CSV exports for users, skills, requests, bookings and reviews
- Login route rate limit (5 attempts per minute)

## Important notes
- The learning assistant uses local catalogue matching and does not call an external AI service.
- Certificates are generated as verifiable unique reference codes and can be printed/saved as PDF through the browser. This is not a government or accredited qualification.
- Notifications use Laravel's database channel. Email delivery, SMS, real-time websocket chat, online payments, GPS distance search and two-factor authentication require separate provider/configuration work and are not claimed as active features.
- Review creation is restricted to the learner on a completed learning request.
- Booking slot creation checks time overlaps; booking writes use a transaction to reduce double-booking races.

## Installation on Ubuntu
Requirements: PHP 8.3+, Composer, MySQL 8+, Node.js 20+, npm and PHP extensions required by Laravel (including PDO MySQL, OpenSSL, Mbstring, Tokenizer, XML/DOM, Ctype, JSON, Fileinfo).

1. Extract the ZIP into `/var/www/traning`. The archive creates the `SkillBridge-Laravel` project folder.
2. Open terminal:
   ```bash
   cd /var/www/traning/SkillBridge-Laravel
   ```
3. Create the database:
   ```bash
   sudo mysql
   ```
   Then run:
   ```sql
   CREATE DATABASE skillbridge CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   EXIT;
   ```
4. Create environment file and app key:
   ```bash
   cp .env.example .env
   nano .env
   ```
   Set:
   ```dotenv
   APP_NAME=SkillBridge
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=skillbridge
   DB_USERNAME=root
   DB_PASSWORD=YOUR_MYSQL_PASSWORD
   ```
   Replace `YOUR_MYSQL_PASSWORD` with the password configured on your machine. If your MySQL root account uses socket authentication, use your configured application database user instead.
5. Install PHP and frontend dependencies:
   ```bash
   composer install
   php artisan key:generate
   npm install
   npm run build
   ```
6. Run database migrations and demo seed data:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   php artisan optimize:clear
   ```
7. Start the app:
   ```bash
   php artisan serve
   ```
8. Open `http://127.0.0.1:8000`.

## Demo accounts
- Admin: `admin@skillbridge.test` / `password`
- Client: `aarav@skillbridge.test` / `password`
- Other demo clients: `diya@skillbridge.test`, `kabir@skillbridge.test`, `mira@skillbridge.test`, `riya@skillbridge.test` — password `password`

Change all demo passwords before using this on a public server.

## Useful routes
- Client homepage: `/`
- Explore skills: `/explore-skills`
- Dashboard: `/dashboard`
- Saved skills: `/saved-skills`
- Recommendations: `/recommendations`
- Learning progress: `/learning-progress`
- Availability and bookings: `/availability`
- Certificates: `/certificates`
- Learning assistant: `/learning-assistant`
- Admin dashboard: `/admin`
- Admin analytics: `/admin/analytics`
- Admin reports: `/admin/reports`

## Troubleshooting
- Check PHP extensions with `php -m`; install missing extensions reported by Laravel.
- Check database credentials in `.env`.
- After changing `.env`, run `php artisan optimize:clear`.
- If frontend assets are missing, run `npm install && npm run build`.
- Inspect `storage/logs/laravel.log` for runtime errors.
- Do not run `migrate:fresh` on a database containing data you need; it deletes all tables.
