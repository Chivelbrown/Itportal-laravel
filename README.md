# UCC IT Department Portal — Phase 2 (Laravel PWA)

## Team Information
* **Duo Number:** [Enter Duo Number]
* **Member 1:** Chivel Brown (ID: 20255908)
* **Member 2:** Howard Cameron (ID: 20232617)

## Project Description
Phase 2 of the University of the Commonwealth Caribbean (UCC) Department of Information Technology Portal, rebuilt in Laravel and MySQL and extended into an installable Progressive Web Application (PWA). The application gives students mobile-first access to departmental courses, faculty contacts (with direct `tel:` and `mailto:` links), admissions requirements, official social media feeds, an interactive Contact the HOD form, a pre-addressed HOD Email FAB, a JSON API (`/api/courses`), and an authenticated admin area for managing courses, staff profiles, and messages.

---

## Setup & Installation Instructions

1. **Clone the Repository & Install Dependencies**
   ```bash
   git clone https://github.com
   cd Itportal-laravel
   composer install
   npm install && npm run build
   ```

2. **Environment & MySQL Database Configuration**
   Copy `.env.example` to `.env` and generate the application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update the MySQL database settings inside `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=itportal_phase2
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Create an empty MySQL database named `itportal_phase2` before running migrations.)*

3. **Run Migrations and Seeders**
   Builds all database tables (`users`, `courses`, `staff`, `messages`) and seeds the 10 IT courses, 5 faculty/staff members, and the admin account:
   ```bash
   php artisan migrate --seed
   ```

4. **Create the Public Storage Link**
   Links `public/storage` to `storage/app/public` so uploaded staff photos display properly:
   ```bash
   php artisan storage:link
   ```

5. **Generate PWA Manifest & Start the Application**
   ```bash
   php artisan erag:update-manifest
   php artisan serve
   ```
   Open **`http://localhost:8000`** in Google Chrome or Microsoft Edge to use the portal, inspect the manifest/service worker, or install the PWA.

---

## Admin Test Login Details
* **Login URL:** `http://localhost:8000/login`
* **Email:** `admin@itportal.com`
* **Password:** `admin12345`

---

## Contribution Table

| Team Member | UCC ID | Contributions |

**Chivel Brown** | 20255908 | Set up Laravel starter kit, MySQL migrations, Eloquent models (`Course`, `Staff`, `Message`), database seeders, admin CRUD controllers, Form Request validation, public Storage photo upload/deletion, JSON API (`/api/courses`), and responsive Blade UI layout. 

**Howard Cameron** | 20232617 | Assisted with repository setup, testing routes and database seeders, configuring `erag/laravel-pwa` (`config/pwa.php`, manifest icons, offline fallback page), capturing mobile/desktop/PWA DevTools screenshots, and finalizing documentation. 

---

## AI Use Statement & Prompt Log

### AI Use Statement
Generative AI (Google Gemini) was used during Phase 1 to generate the department logo and staff profile photos, and during Phase 2 as a development and troubleshooting assistant. Specifically, AI helped with installing and setting up the Laravel application, diagnosing and fixing a blank error page so the application would start and load properly, integrating the logo in Blade, refining responsive CSS styling, embedding official social media feeds, generating `192x192` and `512x512` PWA manifest icons, and structuring this documentation. All code and configurations were reviewed, executed, and verified by both team members.

### Prompt Log
1. *"Generate a logo for an IT department portal and create staff profile pictures for a university department website."*
2. *"Help me install the Laravel application and configure the environment."*
3. *"The webpage is showing a blank screen—assist with fixing the error page so the site starts and loads properly."*
4. *"How to display the UCC logo in the Blade header and copy it into `public/images` using Windows PowerShell."*
5. *"Rebuild the navigation bar in `layouts/public.blade.php` using our named routes in `routes/web.php` and style standalone links as buttons."*
6. *"Fix form input overflow inside `.card` containers and update `social-media.blade.php` with official Facebook, X, and Instagram embeds."*
7. *"Wire the Email FAB to the HOD's email (`mailto:`), generate `192x192` and `512x512` PNG icons, and run `php artisan erag:update-manifest`."*

---

## Certification Statement

We certify that this project represents our own original work for Phase 2 of the UCC Information Technology Department Portal, except where external packages (`erag/laravel-pwa`) and AI assistance are explicitly documented above. Both team members contributed to the development, testing, and verification of this submission.

* **Signed:** Chivel Brown (20255908) — Date: December 1, 2026
* **Signed:** Howard Cameron (20232617) — Date: December 1, 2026

---

## Screenshots
See the `screenshots/` folder in this repository for all required screenshots (mobile-sized home screen, Staff Directory, Courses list, Course details, Admissions, Social Media embeds, Contact the HOD form & Email FAB, Admin Course list, Chrome/Edge DevTools Application panel showing the Manifest and Service Worker, installed PWA window, and offline page).
