# TAU-SEN 305: Multi-User Blog Platform

## Student information

- **Full name:** John Emmanuel Henry
- **Matriculation number:** 24/30COEC026
- **Course:** TAU-SEN 305 — Advanced Web Application Development
- **PHP:** 8.5
- **Laravel:** 13.49

## Overview

A multi-user blog with a responsive Blade interface and a versioned REST API. API authentication uses JWT through `php-open-source-saver/jwt-auth`. Users can publish and manage their own posts, browse posts by category or search term, and comment on published posts.

## Requirements

- PHP 8.3 or later and Composer
- Node.js and npm
- SQLite (the default configuration) or another database supported by Laravel

## Local setup

```powershell
git clone <repository-url>
cd tau-sen305-holiday-2430coec026
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Update `.env` if you want to use a database other than SQLite. Do not commit `.env`, JWT secrets, or other credentials. The seeder creates a local demo account (`henry@example.com` / `password`); change or remove these credentials before deploying.

Visit `http://127.0.0.1:8000` for the web application. For frontend development, use `npm run dev` in a second terminal.

## Web features

- Public paginated homepage with category filtering and search.
- Public post pages with comments.
- Registration and session-based sign-in.
- Authenticated post creation, editing, and deletion, restricted to the post owner.
- Authenticated comment creation and deletion, restricted to the comment author.
- Validation feedback and flash messages.

## REST API

All routes are prefixed with `/api/v1`. Successful collection responses use Laravel API Resources and pagination metadata. JWT-protected routes require:

```http
Authorization: Bearer <access_token>
Accept: application/json
```

| Method | Endpoint | Access | Description |
| --- | --- | --- | --- |
| POST | `/auth/register` | Public | Register and receive an access token |
| POST | `/auth/login` | Public | Sign in and receive an access token |
| GET | `/auth/me` | JWT | Return the authenticated user |
| POST | `/auth/refresh` | JWT | Refresh the current access token |
| POST | `/auth/logout` | JWT | Invalidate the current access token |
| GET | `/categories` | Public | List categories |
| GET | `/posts?category=<slug>&search=<term>` | Public | List published, paginated posts with optional filters |
| GET | `/posts/{id}` | Public | Get a published post and its comments |
| POST | `/posts` | JWT | Create a post |
| PUT/PATCH | `/posts/{id}` | JWT | Update an owned post |
| DELETE | `/posts/{id}` | JWT | Delete an owned post |
| POST | `/posts/{id}/comments` | JWT | Comment on a published post |
| DELETE | `/comments/{id}` | JWT | Delete an owned comment |

Post creation accepts `title`, `category_id`, and `body`; `status` may be `draft` or `published` and defaults to `draft`. Updating posts accepts any subset of these fields. Register with `name`, `email`, `password`, and `password_confirmation`; login with `email` and `password`.

The API returns `401` for missing or invalid authentication, `403` for ownership violations, `404` for missing or unpublished public posts, and `422` for validation errors. Successful creations return `201`; successful deletions return `204`.

### Postman

Import [`docs/api_collection.json`](docs/api_collection.json) into Postman. Set `base_url` to `http://127.0.0.1:8000/api/v1`. Copy the `access_token` returned by register or login into the collection's `token` variable before calling protected routes. The `post_id` and `comment_id` variables are sample IDs; replace them with IDs returned by create requests.

## Database seed data

`php artisan migrate --seed` creates five categories, sample users, published posts, drafts, and comments. The main local account is `henry@example.com` with password `password`.

## Tests

```powershell
php artisan test
```

The API feature tests cover public post filtering, JWT authentication lifecycle, protected post CRUD, validation, and ownership checks for posts and comments.

## Screenshots

Save screenshots of the running web interface and successful Postman JWT requests in [`screenshots/`](screenshots/). Capture your own local run so the screenshots reflect the actual seeded data and test results.

<details>
<summary>View homepage and sign-in screenshots in light and dark mode</summary>

<p align="center">
  <img src="screenshots/homepage-light.png" alt="TAU-SEN 305 Blog Platform homepage in light mode" width="48%">
  <img src="screenshots/homepage-dark.png" alt="TAU-SEN 305 Blog Platform homepage in dark mode" width="48%">
</p>

<h3>Sign-in page</h3>
<p align="center">
  <img src="screenshots/login-light.png" alt="TAU-SEN 305 Blog Platform sign-in page in light mode" width="48%">
  <img src="screenshots/login-dark.png" alt="TAU-SEN 305 Blog Platform sign-in page in dark mode" width="48%">
</p>

<h3>Post editor</h3>
<p align="center">
  <img src="screenshots/post-editor.png" alt="TAU-SEN 305 Blog Platform post editor" width="70%">
</p>
</details>
