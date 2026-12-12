# Demo script (5 to 7 minutes)

## Before the demo
- Start MySQL in XAMPP and run `php artisan serve`.
- Have these accounts ready: admin, doctor and patient (see the README).
- Make sure Dr Alice has a weekly availability on a Monday and that you know the date of the next Monday.
- Keep screenshots or a short screen recording as a backup in case something fails.

## Scenario
1. **Introduction (30 s).** Say the problem in one sentence: paper appointments cause double bookings and forgotten visits.
2. **Admin (1 min).** Log in as admin. Show Specialties and Doctors, create one doctor, then open "All appointments and statistics".
3. **Doctor availabilities (1 min).** Log in as the doctor. Open My availabilities. Add a slot, then try an overlapping slot and show the refusal message.
4. **Patient booking (1 min 30 s).** Log in as the patient. Book an appointment: choose the doctor and the Monday date, show the free times, book one, then show that this time disappears from the list.
5. **Doctor confirms and writes the report (1 min 30 s).** Log in as the doctor. Confirm the appointment, write the report and the prescription.
6. **Patient history (30 s).** Log in as the patient. Open My consultation history.
7. **Quality (1 min).** Show `php artisan test` (all green), the Pull Requests on GitHub, and a role being blocked (403 page).
8. **Conclusion (30 s).** Limits (no online payment, no SMS) and improvements.

## Likely questions
- How do you prevent double booking? The free slots are computed on the server and checked again when saving.
- How is access protected? A role middleware blocks every page that does not match the user's role.
- How did you test the 24-hour rule? Automated tests fix the clock to a chosen date.