# Bookly2

Bookly2 is a web-based appointment booking and service management application developed as part of an internship at Coconsult.

The platform connects customers with service providers through an appointment management system, an interactive map and verified customer reviews.

## Technologies

- PHP 8.3
- Laravel 13
- MySQL
- Laravel Fortify
- Blade
- Bootstrap 5
- JavaScript
- Leaflet and OpenStreetMap
- PHPUnit
- Git and GitHub

## User roles

### Administrator

- Manage user accounts.
- Manage providers, services and categories.
- Manage weekly availability.
- Manage appointments.
- Access the administration dashboard.

### Provider

- Manage personal services.
- Configure weekly working hours.
- Manage profile pictures and location.
- Confirm, cancel and complete appointments.
- View customer reviews.
- Access the provider dashboard.

### Customer

- Register and log in.
- Browse and filter services.
- Discover providers through an interactive map.
- Search for nearby providers.
- Book and cancel appointments.
- Rate and review completed appointments.
- Access the customer dashboard.

## Main features

- Role-based authentication and authorization.
- Service categorization and advanced search.
- Interactive provider map with distance filtering.
- Provider profiles and profile pictures.
- Weekly availability management.
- Automatic time-slot calculation.
- Appointment overlap prevention.
- Appointment lifecycle management.
- Verified customer ratings and reviews.

## Appointment statuses

| Status | Description |
|---|---|
| PENDING | Waiting for confirmation |
| CONFIRMED | Accepted by the provider or administrator |
| CANCELLED | Cancelled appointment |
| COMPLETED | Finished appointment |

## Installation

### Requirements

- PHP 8.3 or later
- Composer
- MySQL
- Git
- Node.js and npm if frontend asset compilation is required

### Setup

1. Clone the repository: `git clone https://github.com/Oussema-Wali/bookly2.git`
2. Enter the project directory: `cd bookly2`
3. Install PHP dependencies: `composer install`
4. Copy `.env.example` to `.env`.
5. Generate the application key: `php artisan key:generate`
6. Create a MySQL database named `bookly2`.
7. Configure the database connection in `.env`.
8. Run database migrations: `php artisan migrate`
9. Populate service categories: `php artisan db:seed --class=CategorySeeder`
10. Create the storage link: `php artisan storage:link`
11. If required, install and compile frontend assets using `npm install` and `npm run build`.
12. Start the application: `php artisan serve`

The application is available at http://127.0.0.1:8000.

An administrator account must be configured separately before using the administration features.

## Security

- Role-based middleware.
- Server-side input validation.
- CSRF protection.
- Password hashing.
- Resource ownership verification.
- Database transactions and row locking.
- Restricted appointment status transitions.
- Review eligibility verification.

## Automated testing

The project includes three feature test suites.

| Test suite | Passed tests |
|---|---:|
| RoleAccessTest | 11 |
| BookingTest | 10 |
| AdvancedSecurityTest | 15 |
| **Total** | **36** |

All 36 tests passed with 75 assertions during local testing. A manual concurrent booking smoke test also passed.

Automated tests must use a separate MySQL database named `bookly2_test`, configured through `.env.testing`.

Run the test suites using:

- `php artisan test --filter=RoleAccessTest`
- `php artisan test --filter=BookingTest`
- `php artisan test --filter=AdvancedSecurityTest`

## Database backup

Database backups and uploaded provider pictures are stored separately from the Git repository to protect user information.

## Known limitations

- Concurrent booking protection has not been verified through synchronized automated tests.
- Map features require an internet connection.
- Backup restoration and full responsive compatibility require final verification.

## Author

Oussema Wali

Computer Science Engineering Student

Internship project — Coconsult

2026