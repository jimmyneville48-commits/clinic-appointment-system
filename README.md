# Clinic Appointment System

A web application for managing medical appointments in a clinic, built with Laravel 12 and MySQL.

## Problem

In many clinics, appointments are written on paper, which causes double bookings, forgotten visits and long waiting times. This application lets patients book online, doctors manage their agenda, and the administration monitor the activity of the clinic.

## Features

**Patient**
- Register and log in
- Choose a doctor and a date, see the free time slots, and book
- Cancel an appointment up to 24 hours before it starts
- Consult the history of consultations (report and prescription)
- Receive an email reminder the day before an appointment

**Doctor**
- Define weekly availabilities (no overlaps)
- See the agenda, confirm or refuse appointments
- Write a consultation report and a prescription

**Admin**
- Manage specialties and doctors (login account and profile in one form)
- See all appointments and statistics (by status, by doctor, by month)

## Business rules

1. A doctor cannot have two appointments at the same time slot.
2. An appointment can only be booked within the doctor's availability.
3. An appointment cannot be booked in the past.
4. A patient can cancel an appointment up to 24 hours before it.
5. Only the doctor concerned can write the consultation report.

## Technologies

PHP 8.2, Laravel 12 (Blade, Breeze authentication), MySQL, Tailwind CSS, PHPUnit, Git and GitHub.

## Installation

1. Clone the repository and open the project folder.
2. Install the PHP dependencies: `composer install`
3. Install and build the frontend: `npm install` then `npm run build`
4. Copy `.env.example` to `.env`, then set `DB_CONNECTION=mysql`, `DB_DATABASE=clinic_appointment` and your MySQL user and password.
5. Generate the application key: `php artisan key:generate`
6. Create an empty MySQL database named `clinic_appointment`.
7. Create the tables and demo data: `php artisan migrate --seed`
8. Start the application: `php artisan serve` and open http://127.0.0.1:8000

## Demo accounts (local use only, created by the seeder)

| Role | Email | Password |
|---|---|---|
| Admin | admin@clinic.test | password123 |
| Doctor | doctor@clinic.test | password123 |
| Patient | patient@clinic.test | password123 |

## Tests

Run `php artisan test`. The tests use an in-memory SQLite database, so your MySQL data is never touched. They cover the booking rules, the 24-hour cancellation, role access, availabilities and email reminders.

## Email reminders

`php artisan appointments:send-reminders` emails patients who have an appointment tomorrow, once only. It is scheduled every day at 08:00 (run `php artisan schedule:work` during development). By default emails are written to `storage/logs/laravel.log`.

## Documentation

- [Requirements](docs/requirements.md)
- [Database design](docs/database.md)
- [Use cases](docs/use-cases.md)
- [Demo script](docs/demo-script.md)
- [Report outline](docs/report-outline.md)

## Workflow

Work is done on `feature/*` branches, merged into `develop` through Pull Requests, and released on `main`.