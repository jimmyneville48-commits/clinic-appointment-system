<p>Hello {{ $appointment->patient->name }},</p>

<p>This is a reminder of your appointment:</p>

<ul>
    <li>Doctor: {{ $appointment->doctor->user->name }} ({{ $appointment->doctor->specialty->name }})</li>
    <li>Date: {{ $appointment->appointment_date->format('Y-m-d') }}</li>
    <li>Time: {{ substr($appointment->appointment_time, 0, 5) }}</li>
</ul>

<p>If you cannot come, please contact the clinic as soon as possible.</p>

<p>Clinic Appointment System</p>