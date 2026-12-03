# Clinic Appointment System

A web application for managing medical appointments in a clinic, built with Laravel and MySQL.

## Problem

In many clinics, appointments are written on paper, which causes double bookings, forgotten visits and long waiting times. This project lets patients book online, doctors manage their schedule, and the administration monitor the clinic's activity.

## Main features

- Authentication with three roles: admin, doctor and patient
- Booking, modifying and cancelling appointments, with availability checks
- Doctor agenda (daily and weekly view)
- Consultation history for each patient
- Admin dashboard with statistics and email reminders

## Technologies

- PHP 8.2, Laravel 12
- MySQL (XAMPP)
- Git and GitHub

## Installation

1. Clone the repository and open the project folder.
2. Install the dependencies: `composer install`
3. Copy `.env.example` to `.env` and set your database settings.
4. Generate the application key: `php artisan key:generate`
5. Create a MySQL database named `clinic_appointment`.
6. Create the tables: `php artisan migrate`
7. Start the application: `php artisan serve`

## Status

Work in progress. Final version expected in February 2027.