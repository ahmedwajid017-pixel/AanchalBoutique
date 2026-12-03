<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard - Aanchal Boutique</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #8b4560;
            color: white;
        }

        a {
            color: #8b4560;
            text-decoration: none;
        }

        .status {
            text-transform: capitalize;
        }

        button {
            background: #8b4560;
            color: white;
            padding: 9px 15px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <div>
            <h2>Aanchal Boutique - Agent Dashboard</h2>
            <p>Welcome, {{ auth()->user()->name }}</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <h3>My Assigned Tickets</h3>

    <table>
        <thead>
            <tr>
                <th>Ticket Number</th>
                <th>Subject</th>
                <th>Customer</th>
                <th>Category</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->ticket_number }}</td>
                    <td>{{ $ticket->subject }}</td>
                    <td>{{ $ticket->user->name }}</td>
                    <td>{{ $ticket->category->name }}</td>
                    <td class="status">{{ str_replace('_', ' ', $ticket->status) }}</td>
                    <td>{{ ucfirst($ticket->priority) }}</td>
                    <td>
                        <a href="{{ route('agent.tickets.show', $ticket) }}">
                            View Details
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No tickets assigned yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $tickets->links() }}
    </div>

</div>

</body>
</html>