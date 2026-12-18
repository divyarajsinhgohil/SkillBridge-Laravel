<p align="center"><img src="docs/readme/flyer.svg" width="99.2%" align="top" alt="SkillBridge. What do you know worth sharing? A skill exchange where the same person can teach one thing and learn another."><br><a href="#read-a-flyer"><img src="docs/readme/tab-read-a-flyer.svg" width="12.4%" align="top" alt="Read a flyer"></a><a href="#see-it"><img src="docs/readme/tab-see-it.svg" width="12.4%" align="top" alt="See it"></a><a href="#how-it-works"><img src="docs/readme/tab-how-it-works.svg" width="12.4%" align="top" alt="How it works"></a><a href="#house-rules"><img src="docs/readme/tab-house-rules.svg" width="12.4%" align="top" alt="House rules"></a><img src="docs/readme/tab-taken.svg" width="12.4%" align="top" alt="This tab is already taken"><a href="#features"><img src="docs/readme/tab-features.svg" width="12.4%" align="top" alt="Features"></a><a href="#set-it-up"><img src="docs/readme/tab-set-it-up.svg" width="12.4%" align="top" alt="Set it up"></a><a href="#demo-logins"><img src="docs/readme/tab-demo-logins.svg" width="12.4%" align="top" alt="Demo logins"></a></p>

# SkillBridge

You know the paper flyers on a college noticeboard, the ones with phone numbers cut into strips at the bottom? SkillBridge is that noticeboard as a website.

Someone pins up a skill they can teach. Someone who wants to learn it tears off a tab. They talk, pick a time, and meet online or in person. Nobody pays, and nobody is only a "teacher" or only a "student": one account does both.

## Read a flyer

<img src="docs/readme/how-to-read-a-flyer.jpg" align="right" width="40%" alt="A SkillBridge flyer for Acoustic guitar from zero, with five numbered points. Three of its seven tabs are torn off.">

The flyer is not decoration. Every part of it shows something real from the database.

1. **Paper colour** is the subject. With the demo data, Music is orange and Business is green on every page.
2. **The facts line** gives the level, the format and how many people have asked.
3. **The star** is the average rating. Only learners who finished can leave one.
4. **A missing tab** is a real learning request. Three people asked, so three tabs are gone.
5. **A tab that is still there** is yours to take. It opens the skill, where you write to the teacher.

Two tabs always stay on, so a popular skill never looks closed.

The drawing logic is in [`skill-card.blade.php`](resources/views/partials/skill-card.blade.php) and [`flyer.css`](resources/css/flyer.css).

<br clear="both">

## See it

<p><img src="docs/readme/home.jpg" width="100%" alt="SkillBridge home page: a blue wall with paper flyers pinned to it and a search box"></p>

| The learner asks | The teacher answers |
|---|---|
| <img src="docs/readme/ask-to-learn.jpg" alt="Skill page for Acoustic guitar from zero, with a Take a tab form"> | <img src="docs/readme/dashboard.jpg" alt="Member dashboard listing the people who want to learn"> |

The names and requests in these pictures are demo data.

## How it works

```mermaid
sequenceDiagram
    actor T as Teacher
    participant B as The board
    actor L as Learner
    actor A as Admin
    T->>B: Posts a skill
    Note over B: Hidden until it is approved
    A->>B: Approves it
    L->>B: Finds the flyer
    L->>T: Takes a tab and writes a message
    alt Teacher says yes
        T->>L: Accepts, and private chat opens
        L->>T: Books one of the teacher's free times
        T->>L: Marks the learning as completed
        L->>B: Leaves a review and a star rating
        B->>L: Issues a certificate with its own code
    else Teacher says no
        T->>L: Declines, and the learner may ask again later
    end
```

## House rules

Every noticeboard has rules. These are checked on the server, so hiding a button is never the only protection.

| Rule | Where it lives |
|---|---|
| Nothing is pinned up unchecked. A new skill stays hidden until an admin approves it. | [`SkillController`](app/Http/Controllers/SkillController.php) |
| You can't ask to learn your own skill. | [`RequestController`](app/Http/Controllers/RequestController.php) |
| One open request per person, per skill. | [`RequestController`](app/Http/Controllers/RequestController.php) |
| No chat before a yes. Messages open only after the teacher accepts. | [`ConversationController`](app/Http/Controllers/ConversationController.php) |
| One time slot, one learner. The row is locked while it is being booked. | [`AdvancedFeatureController`](app/Http/Controllers/AdvancedFeatureController.php) |
| No review without learning. One review per completed request. | [`AdvancedFeatureController`](app/Http/Controllers/AdvancedFeatureController.php) |

And one for the page itself: motion is optional. If your device asks for reduced motion, the board holds still ([`motion.css`](resources/css/motion.css)).

## Features

### Members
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

### Admins
- User, category and skill management
- New skill listings are submitted for moderation; admin can activate/approve them from Skills
- Analytics dashboard with users, skills, requests, bookings, reports, reviews and certificates
- Recent monthly registration chart and popular skill table
- Content reports queue with status and admin notes
- CSV exports for users, skills, requests, bookings and reviews

### Built with
Laravel 13 (PHP 8.3+), MySQL 8+, Blade, custom CSS and JavaScript, Vite.

### Good to know
- The learning assistant uses local catalogue matching and does not call an external AI service.
- Certificates get a unique reference code and can be printed or saved as PDF through the browser. This is not a government or accredited qualification.
- Notifications use Laravel's database channel. Email delivery, SMS, real-time websocket chat, online payments, GPS distance search and two-factor authentication require separate provider/configuration work and are not claimed as active features.
- Booking slot creation checks time overlaps; booking writes use a transaction to reduce double-booking races.
- Login is limited to 5 attempts per minute.

## Set it up

These steps are for Ubuntu. You need PHP 8.3+, Composer, MySQL 8+, Node.js 20.19+ (or 22.12+), npm and the PHP extensions required by Laravel (including PDO MySQL, OpenSSL, Mbstring, Tokenizer, XML/DOM, Ctype, JSON, Fileinfo).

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
4. Create the environment file:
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
5. Install PHP and frontend dependencies, and create the app key:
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

### Useful routes

| Page | Address |
|---|---|
| Home | `/` |
| Explore skills | `/explore-skills` |
| Dashboard | `/dashboard` |
| Saved skills | `/saved-skills` |
| Recommendations | `/recommendations` |
| Learning progress | `/learning-progress` |
| Availability and bookings | `/availability` |
| Certificates | `/certificates` |
| Learning assistant | `/learning-assistant` |
| Admin dashboard | `/admin` |
| Admin analytics | `/admin/analytics` |
| Admin reports | `/admin/reports` |

### Troubleshooting
- Check PHP extensions with `php -m`; install missing extensions reported by Laravel.
- Check database credentials in `.env`.
- After changing `.env`, run `php artisan optimize:clear`.
- If frontend assets are missing, run `npm install && npm run build`.
- Inspect `storage/logs/laravel.log` for runtime errors.
- Do not run `migrate:fresh` on a database containing data you need; it deletes all tables.

## Demo logins

The password for every demo account is `password`.

| Who | Email | Try this |
|---|---|---|
| Admin | `admin@skillbridge.test` | Approve a new skill |
| Aarav | `aarav@skillbridge.test` | Teaches Laravel and street photography |
| Diya | `diya@skillbridge.test` | Teaches UI/UX design |
| Kabir | `kabir@skillbridge.test` | Teaches English and Python |
| Mira | `mira@skillbridge.test` | Teaches Instagram marketing and Canva |
| Riya | `riya@skillbridge.test` | Teaches acoustic guitar |

To see both sides, log in as Aarav in one browser and Riya in a private window. Take a tab on the guitar flyer as Aarav, then accept it as Riya. A tab goes missing on the board.

Change all demo passwords before using this on a public server.


---

Built by [Divyarajsinh Gohil](https://github.com/divyarajsinhgohil).


If this project helped you, consider giving it a star.
