<p>Hi {{ $appointment->client->name ?? 'Client' }},</p>

<p>Your appointment has been scheduled:</p>

<ul>
    <li>Service: {{ $appointment->service->name ?? 'N/A' }}</li>
    <li>Date & Time: {{ $appointment->appointment_date->format('F j, Y') }} at
        {{\Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A')}}</li>
    <li>Status: {{ ucfirst($appointment->status) }}</li>
</ul>

<p>Thank you.</p>