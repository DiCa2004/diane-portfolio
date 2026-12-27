# Personal Portfolio with an Admin Dashboard

A web-based personal portfolio with a private administration dashboard for managing portfolio information, projects, and visitor messages.

Developed as the IT 110 Web Systems and Technologies Final Project at Caraga State University.

## Features

### Public Portfolio

- Display personal profile and introduction.
- Display skills and competencies.
- Display education and experience.
- Showcase published projects.
- Display uploaded project images and PDF documents.
- Automatically retrieve published projects from the database.
- Provide a contact form requiring visitors to enter their name, email address, and message.
- Validate contact form submissions before sending.
- Save submitted contact messages in the database.

### Admin Dashboard

- Secure owner-only authentication.
- Dashboard statistics and recent projects.
- Create, view, update, and delete projects.
- Upload and replace project images and PDF documents.
- Publish and unpublish projects.
- Manage portfolio profile information.
- Manage skills.
- Manage education and experience.
- View visitor messages through a private contact inbox.
- View sender names, email addresses, messages, and submission dates.
- Track total and unread messages.
- Mark received messages as read.
- Display the unread message count in the admin sidebar.

### Security and Validation

- Laravel authentication.
- Owner-only access restrictions.
- Laravel Form Request validation.
- FormKit frontend validation.
- Server-side validation for project information, uploaded files, and contact messages.
- Protection of administrative pages from unauthorized users.
- Rate limiting for contact form submissions.

## Technology Stack

| Technology    | Purpose                                 |
| ------------- | --------------------------------------- |
| Laravel 13    | Backend framework                       |
| PHP 8.4       | Server-side programming                 |
| Vue 3         | Frontend framework                      |
| Inertia.js    | Backend and frontend integration        |
| Tailwind CSS  | Interface styling                       |
| FormKit       | Form components and frontend validation |
| PostgreSQL 17 | Main application database               |
| SQLite        | Automated testing database              |
| Vite          | Frontend build tool                     |

## System Requirements

- PHP 8.4.1 or newer
- Composer 2
- Node.js 22 or newer
- npm
- PostgreSQL 17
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

### 5. Configure email for contact notifications (Optional)

Submitted contact messages are saved in the database and can be viewed through the private admin inbox.

The application can also send an email notification to the email address saved in the portfolio profile when a working SMTP service is configured.

Configure your email provider's SMTP settings in `.env`.

Example configuration:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS=your-sender-email@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

Use the SMTP settings provided by your email service. Keep actual email credentials private.

The default `.env.example` uses the log mailer. Configure a working SMTP service to deliver notifications to an actual email inbox.

**Important:** Email delivery is optional. Contact messages are stored in the database independently of email delivery, so submissions remain available in the private admin inbox even when SMTP is not configured or email delivery fails.

### 6. Run database migrations

```bash
php artisan migrate
```

### 7. Create the portfolio owner account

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

### 8. Create the public storage link

```bash
php artisan storage:link
```

### 9. Build frontend assets

```bash
npm run build
```

### 10. Start the development server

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
- Contact message submission
- Contact message validation
- Private inbox access restrictions
- Marking contact messages as read

### Complete CI Checks

Run the complete project verification command:

```bash
composer ci:check
```

This command runs:

- JavaScript formatting and lint checks
- Vue and TypeScript checks
- Laravel Pint code-style checks
- PHPStan static analysis
- Automated PHPUnit tests

The project also uses GitHub Actions to automatically execute CI checks when changes are pushed to the `main` branch or submitted through a pull request.

## Browser Testing Checklist

The following application behaviors were included in browser testing:

- Public portfolio loads correctly.
- Published projects appear on the homepage.
- Draft projects are hidden from public visitors.
- Project ordering displays correctly.
- Project creation works.
- Project editing works.
- Project deletion works.
- Missing required fields trigger validation errors.
- Uploaded images are accessible.
- Uploaded PDF documents are accessible.
- Guests are redirected to login when accessing administration pages.
- The portfolio owner can access the dashboard.
- Non-owner accounts are denied access.
- Dashboard statistics match database records.
- Contact form requires a visitor's name, email address, and message.
- Invalid contact form submissions trigger validation errors.
- Valid contact form submissions are saved in the database.
- Submitted messages appear in the private admin inbox.
- The inbox displays the correct total and unread message counts.
- Messages can be marked as read.
- The unread count updates after a message is marked as read.
- Guests cannot access the private contact inbox.
- Non-owner accounts cannot access the private contact inbox.
- Public portfolio and admin pages work on desktop and mobile devices.

### Browser Testing Summary

Manual browser testing was performed to verify the main features and functionality of the application.

The public portfolio was checked on desktop and mobile screen sizes. Project creation, editing, and deletion were tested through the admin dashboard, and changes were verified on the public portfolio after refreshing the page.

Form validation was tested to ensure that incomplete or invalid submissions display appropriate error messages. Access restrictions were also verified by confirming that guests are redirected to the login page and authenticated non-owner accounts receive a 403 Forbidden response when accessing protected administration pages.

The contact form and private inbox were tested successfully. Submitted messages were saved in PostgreSQL, displayed in the portfolio owner's inbox, and successfully marked as read. The unread message counter updated accordingly.

## Screenshots

The following screenshots demonstrate the public portfolio, administrative dashboard, project management features, validation, and mobile layout.

All screenshots are stored in the `screenshots/` directory.

### Public Portfolio

**Homepage**

![Public portfolio homepage](screenshots/public-home.png)

**Projects**

![Public projects](screenshots/public-projects.png)

**Skills**

![Public skills section](screenshots/public-skills.png)

**Mobile Homepage**

![Public portfolio mobile layout](screenshots/public-home-mobile.png)

### Admin Dashboard and Project Management

**Admin Dashboard**

![Admin dashboard](screenshots/admin-dashboard.png)

**Manage Projects**

![Manage projects](screenshots/manage-projects.png)

**Add Project**

![Add project form](screenshots/add-project.png)

**Edit Project**

![Edit project form](screenshots/edit-project.png)

**Project Validation**

![Project validation messages](screenshots/project-validation.png)

### Contact Form

![Contact form](screenshots/contact-form.png)

## Security Notes

- Never commit `.env` or actual database credentials.
- Use a strong password for the portfolio owner account.
- Only the designated portfolio owner can access project management and the private contact inbox.
- Contact form submissions are validated and rate-limited.
- Uploaded files are stored using Laravel's public storage disk.
