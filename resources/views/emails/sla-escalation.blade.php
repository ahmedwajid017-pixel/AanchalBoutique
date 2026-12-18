
<!DOCTYPE html>
<html>
<head>
    <title>SLA Escalation Notification</title>
</head>
<body>
    <h2>SLA Escalation Alert</h2>

    <p>Hello,</p>

    <p>
        The following support ticket is approaching its SLA deadline.
        Please review it as soon as possible.
    </p>

    <p><strong>Ticket Number:</strong> {{ $ticket->ticket_number }}</p>
    <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
    <p><strong>Priority:</strong> {{ ucfirst($ticket->priority) }}</p>
    <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</p>
    <p><strong>SLA Deadline:</strong> {{ $ticket->sla_deadline?->format('d M Y, h:i A') }}</p>

    <p>Please take the necessary action before the deadline.</p>

    <p>Regards,<br>Aanchal Boutique Support System</p>
</body>
</html>
