# Requirements

## 1. Actors

| Actor | What they can do |
|---|---|
| Patient | Register, book, modify and cancel appointments, view their history |
| Doctor | View their agenda, confirm or refuse appointments, write consultation reports |
| Admin | Manage doctors and specialties, view all appointments, view statistics |

## 2. Main features

1. Authentication with three roles (admin, doctor, patient)
2. Booking, modifying and cancelling appointments, with availability checks
3. Doctor agenda (daily and weekly view)
4. Consultation history for each patient
5. Admin dashboard with statistics and email reminders

## 3. Business rules

1. A doctor cannot have two appointments at the same time slot.
2. An appointment can only be booked within the doctor's availability.
3. An appointment cannot be booked in the past.
4. A patient can cancel an appointment up to 24 hours before it.
5. Only the doctor concerned can write the consultation report.

## 4. Planned database tables

users, specialties, doctors, availabilities, appointments, consultations