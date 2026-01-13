<h2>Appointment Status Updated</h2>
<p>Dear {{ $appointment->patient->name }},</p>
<p>Your appointment with Dr. {{ $appointment->doctor->name }} on {{ $appointment->appointment_date }} at {{ $appointment->appointment_time }} is now <strong>{{ $appointment->status }}</strong>.</p>
<p>Thank you!</p>
