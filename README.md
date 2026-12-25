# Megan Estores – Portfolio with Admin Dashboard

IT 110 Final Project, Caraga State University.

A public portfolio (profile, skills, projects) with a private dashboard where the portfolio owner adds, edits and deletes projects. Built on the **Laravel Vue Starter Kit** (Laravel 13, Inertia 3, Vue 3, Tailwind CSS 4), with **FormKit** for the project form and **Laravel Form Requests** for server-side validation.

## Features

| Module                               | What it does                                                                                                                                                                          |
| ------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Public portfolio (`/`)               | Profile, skills, education/experience and the latest saved projects (newest first). Profile and skills live in Vue (`resources/js/data/profile.ts`); projects come from the database. |
| Manage Projects (`/projects/manage`) | Owner-only page opened from the starter kit sidebar. Add, edit and delete projects in the right-hand panel. Changes show on the public portfolio after a refresh.                     |
| Dashboard (`/dashboard`)             | Owner overview: project and category counts, latest project, and a table of all projects. Clicking a row shows that project in the preview panel.                                    |
| Contact form (`/#contact`)           | Public FormKit form (name, email, message) validated by a Form Request and rate limited (5 per minute).                                                                              |
| Inbox (`/messages`)                  | Owner-only private inbox. Newest messages first, a "New" label, **Mark as read**, and an unread badge in the sidebar.                                                                |
| Owner access                         | Uses the starter kit sign-in. Signed-out visitors are sent to the login page. Signed-in users who are not the owner get a 403 (denied) page.                                          |

## Tech and database

- Backend: Laravel 13, PHP 8.3+, Fortify sign-in (from the starter kit)
- Frontend: Inertia 3, Vue 3, TypeScript, Tailwind CSS 4, FormKit, Axios
- Database: **SQLite** (file `database/database.sqlite`, created by the setup steps below). No database server is needed.
- Tables: `users` (starter kit, plus an `is_owner` flag) `projects` (`title`, `description`, `category`, `project_url`, `technologies`, `image_url`) and `messages` (`name`, `email`, `message`, `read_at`).

## Requirements

- PHP 8.3 or newer with the `sqlite3`/`pdo_sqlite`, `mbstring`, `xml`, `curl` and `zip` extensions
- Composer 2
- Node.js 22 or newer and npm

## Setup and run

```bash
git clone https://github.com/megan-hub-arc/Portfolio_Project.git
cd Portfolio_Project

composer setup      # installs PHP + npm packages, creates .env, app key, SQLite file,
                    # runs migrations, seeds the owner account and sample projects, builds assets
php artisan serve   # http://localhost:8000
```

For development with hot reload, run `php artisan serve` in one terminal and `npm run dev` in another.

Manual equivalent of `composer setup`:

```bash
composer install
copy .env.example .env        # macOS/Linux: cp .env.example .env
php artisan key:generate
type nul > database\database.sqlite   # macOS/Linux: touch database/database.sqlite
php artisan migrate --force --seed
npm install
npm run build
```

## Creating the demo owner account

Only one account is the portfolio owner. It is created by the database seeder from the `OWNER_*` values in `.env` (copied from `.env.example`):

```env
OWNER_NAME="Portfolio Owner"
OWNER_EMAIL=owner@example.com
OWNER_PASSWORD=password
```

1. Optionally change those three values in `.env` (use your own password).
2. Run `php artisan db:seed` (this is already part of `composer setup`). Re-running it resets the owner's password to the value in `.env` and does not duplicate the sample projects.
3. Open `/login` and sign in with the owner email and password.

The default `password` is for local demos only. In production the seeder refuses to run unless `OWNER_PASSWORD` is set. The real `.env` file is git-ignored and must never be committed.

Anyone who registers through `/register` is a normal user, **not** the owner, and cannot open Manage Projects. That is how the "non-owner is denied" check is demonstrated.

## How access is restricted

- `users.is_owner` is not mass-assignable; only the seeder sets it.
- `AppServiceProvider` defines the `manage-projects` gate (`is_owner` must be true).
- `routes/web.php` wraps the project routes in `auth` and `can:manage-projects`.
- `ProjectRequest` authorizes with the same gate, as a second layer, and validates the form.

## Project structure

```
app/Http/Controllers/PortfolioController.php   public page (latest projects)
app/Http/Controllers/ProjectController.php     manage, store, update, destroy
app/Http/Controllers/DashboardController.php   dashboard summary
app/Http/Controllers/MessageController.php     contact send, inbox, mark as read
app/Http/Requests/ContactMessageRequest.php     contact validation
app/Models/Message.php
app/Http/Requests/ProjectRequest.php            validation rules + owner authorization (add and edit)
app/Models/Project.php
database/migrations/                           is_owner column, projects table, messages table
database/seeders/                              owner account + sample projects
resources/js/pages/Portfolio.vue               public portfolio
resources/js/pages/Projects/Manage.vue          Manage Projects page (FormKit form + list)
resources/js/pages/Messages/Inbox.vue           owner inbox
resources/js/services/                         Axios client and project requests
resources/js/composables/useProjectEditor.ts   form state, add / edit / delete
resources/js/components/ProjectList.vue        project list with Edit and Delete
resources/js/components/portfolio/             portfolio sections
index.html, css/, images/                       the original HTML/CSS portfolio (kept at the repo root, reference only)
```

## Tests

```bash
composer setup        # once, so the Vite assets are built
php artisan test
```

The suite has 69 tests (317 assertions) and passes. `ProjectManagementTest` covers add, edit, delete, validation (missing title saves nothing), guest redirect and non-owner denial. `ContactMessageTest` covers sending a message, validation, the rate limit, owner-only inbox access, ordering, mark as read and the unread count. `DashboardOverviewTest` covers the dashboard summary. `composer lint` formats PHP; `npm run check:fix` formats the frontend.

## Screenshots

| Public portfolio | Projects section |
| --- | --- |
| ![Public portfolio](docs/screenshots/public-portfolio.jpg) | ![Projects](docs/screenshots/public-projects.jpg) |

| Dashboard | Manage Projects |
| --- | --- |
| ![Dashboard](docs/screenshots/dashboard.jpg) | ![Manage Projects](docs/screenshots/manage-projects.jpg) |

| Contact form | Owner inbox |
| --- | --- |
| ![Contact form](docs/screenshots/contact-form.jpg) | ![Inbox](docs/screenshots/inbox.jpg) |

Phone width (375 px):

![Projects on a phone](docs/screenshots/phone-public-projects.jpg)

## Browser checks

Checked by hand in the browser on a local server (`http://127.0.0.1:8000`).

| Check | Expected result | Result |
| --- | --- | --- |
| Add, edit and delete a project | Each change appears on the public portfolio after a refresh | [x] Passed |
| Submit an invalid project | Leaving the title empty shows "Please enter a project title." and saves no record | [x] Passed |
| Owner access | A signed-out visitor is sent to the login page; a signed-in non-owner gets a 403 page | [x] Signed-out redirect to `/login` passed in the browser (also for `/messages`). The non-owner 403 is covered by automated tests (`ProjectManagementTest`, `ContactMessageTest`). |
| Layout | Public portfolio and dashboard are usable at phone and desktop widths | [x] Passed on the public page (projects and contact) and the dashboard at 375 px and desktop |
| Contact form (bonus) | Empty form shows field messages and saves nothing; a valid message is saved and appears in the inbox as "New" | [x] Passed |
| Inbox (bonus) | Owner sees messages, **Mark as read** works and the sidebar badge clears | [x] Passed |

## Bonus modules

- **Contact and Inbox: done.** Public contact form, private owner inbox, mark as read, sidebar unread badge.
- **Hosting: not done.** The project runs locally with the steps above, so there is no hosted URL.

## Credits

Starter kit: [laravel/vue-starter-kit](https://github.com/laravel/vue-starter-kit).
