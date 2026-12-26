# Personal Portfolio with an Admin Dashboard

A web-based personal portfolio with a private administration dashboard for managing portfolio information and projects.

Developed as the IT 110 Web Systems and Technologies Final Project at Caraga State University.

## Features

### Public Portfolio

- Display personal profile and introduction.
- Display skills and competencies.
- Display education and experience.
- Showcase published projects.
- Display uploaded project images and PDF documents.
- Automatically retrieve published projects from the database.

### Admin Dashboard

- Secure owner-only authentication.
- Dashboard statistics and recent projects.
- Create, view, update, and delete projects.
- Upload and replace project images and PDF documents.
- Publish and unpublish projects.
- Manage portfolio profile information.
- Manage skills.
- Manage education and experience.

### Security and Validation

- Laravel authentication.
- Owner-only access restrictions.
- Laravel Form Request validation.
- FormKit frontend validation.
- Server-side validation for project information and uploaded files.

## Technology Stack

| Technology    | Purpose                                |
| ------------- | -------------------------------------- |
| Laravel 13    | Backend framework                      |
| PHP 8.4       | Server-side programming                |
| Vue 3         | Frontend framework                     |
| Inertia.js    | Backend and frontend integration       |
| Tailwind CSS  | Interface styling                      |
| FormKit       | Project form components and validation |
| PostgreSQL 17 | Main application database              |
| SQLite        | Automated testing database             |
| Vite          | Frontend build tool                    |

## System Requirements

- PHP 8.4 or compatible supported version
- Composer
- Node.js and npm
- PostgreSQL
- Git

## Installation and Setup

### 1. Clone the repository

```bash
git clone https://github.com/DiCa2004/diane-portfolio.git
cd diane-portfolio
```

### 2. Install dependencies

```bash
composer install
npm ci
```

### 3. Configure the environment

Copy the environment example:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Create the PostgreSQL database

Create a PostgreSQL database using your preferred PostgreSQL administration tool.

Example database configuration:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=diane_portfolio
DB_USERNAME=diane_portfolio_app
DB_PASSWORD=your_database_password
```

Update the remaining environment settings, including:

```env
APP_URL=http://127.0.0.1:8000
PORTFOLIO_OWNER_EMAIL=your-owner-email@example.com
```

Use your own database credentials and portfolio owner email.

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Create the portfolio owner account

Public registration is disabled. Create the designated owner account using Laravel Tinker:

```bash
php artisan tinker
```

Create the account with your own details:

```php
\App\Models\User::create([
    'name' => 'Portfolio Owner',
    'email' => 'your-owner-email@example.com',
    'password' => \Illuminate\Support\Facades\Hash::make('your-strong-password'),
]);
```

The account email must match `PORTFOLIO_OWNER_EMAIL` in your `.env` file.

Use a strong password and keep the actual credentials private.

### 7. Create the public storage link

```bash
php artisan storage:link
```

### 8. Build frontend assets

```bash
npm run build
```

### 9. Start the development server

```bash
php artisan serve
```

Open the application:

http://127.0.0.1:8000

## Automated Testing

Run the automated test suite:

```bash
php artisan test
```

The PHPUnit configuration uses an in-memory SQLite database for testing, separate from the PostgreSQL application database.

Tests cover:

- Authentication
- Dashboard access restrictions
- Portfolio owner authorization
- Project creation
- Project validation
- Project updating and deletion
- Profile management
- Security settings

## Browser Testing Checklist

The following application behaviors are included in the verification process:

- [ ] Public portfolio loads correctly.
- [ ] Published projects appear on the homepage.
- [ ] Draft projects are hidden from public visitors.
- [ ] Newest projects receive display priority.
- [ ] Project creation works.
- [ ] Project editing works.
- [ ] Project deletion works.
- [ ] Missing required fields trigger validation errors.
- [ ] Uploaded images are accessible.
- [ ] Uploaded PDF documents are accessible.
- [ ] Guests are redirected to login when accessing administration pages.
- [ ] The portfolio owner can access the dashboard.
- [ ] Non-owner accounts are denied access.
- [ ] Dashboard statistics match database records.
- [ ] Public portfolio and admin pages work on desktop and mobile devices.

## Screenshots

Place project demonstration screenshots in:

`docs/screenshots/`

Suggested screenshots:

- Public portfolio homepage
- Admin dashboard
- Project management page
- Add and edit project forms
- Project validation messages
- Public project display
- Mobile portfolio layout

## Security Notes

- Never commit `.env` or actual database credentials.
- Use a strong password for the portfolio owner account.
- Only the designated portfolio owner can access project management.
- Uploaded files are stored using Laravel's public storage disk.
