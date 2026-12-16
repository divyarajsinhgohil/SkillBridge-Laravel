# SkillBridge Advanced Feature Guide

## Available features in this build

| Feature | Client | Admin | Notes |
|---|---|---|---|
| Search by keyword, category, level, format, location | Yes | Skill management search | Filters preserve query while paging |
| Sort by newest / most requested / highest rated | Yes | Analytics popular skills | Ratings appear after reviews exist |
| Saved skills | Yes | — | Users can add/remove their own shortlist |
| Catalogue recommendations | Yes | — | Uses saved/requested skill categories |
| Learning assistant | Yes | — | Local catalogue matcher; no external AI API |
| Learning progress, notes, target date | Yes | — | Created from an active skill detail page |
| Availability slots | Yes | — | Owner can add/remove slots; overlap validation |
| Session booking | Yes | — | Learner requests; teacher confirms/cancels/completes |
| Ratings and reviews | Yes | Moderation via reports / review data export | Only for completed learning requests; one review per request |
| Certificate code / print | Yes | Certificate count | Issued after request completion; print from browser |
| Skill reporting | Yes | Yes | Admin can change status and add notes |
| Skill moderation | Submit for approval | Approve/hide via Skills edit page | Newly submitted skills are inactive until approved |
| Platform analytics | — | Yes | Summary stats, monthly registrations, popular skills |
| CSV exports | — | Yes | Users, skills, requests, bookings, reviews |
| Database notifications | Yes | Existing app functionality | Stored in database |
| Conversations | Yes | — | Existing conversation feature; not websocket real-time |
| Login rate limiting | Yes | — | Login POST limited to 5 attempts per minute |

## Deliberate limitations
This ZIP does not claim to include a production AI model, payment gateway, GPS distance calculations, websocket real-time messaging, email/SMS delivery, two-factor authentication, external file sharing, or an accredited certificate issuer. Those require additional services, credentials, deployment configuration, or security review. The learning assistant and recommendations are local catalogue-based helpers.

## Verification performed for this archive
- PHP syntax lint: passed for app, route, and migration PHP files.
- Blade compilation: passed for all Blade templates.
- Laravel route registry: loaded 64 routes; view route-name references checked with no missing names.
- Frontend production asset build: passed.
- Database migrations and full automated tests could not be executed in the build sandbox because its PHP installation lacks PDO database drivers and some PHPUnit/DOM extensions. Run the migration and test commands on the target Ubuntu machine after installing the required PHP extensions.
