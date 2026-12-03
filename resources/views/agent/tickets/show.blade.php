
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Details - Aanchal Boutique</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 22px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        label {
            display: block;
            margin: 12px 0 6px;
        }

        select, textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        button {
            background: #8b4560;
            color: white;
            padding: 10px 18px;
            border: none;
            cursor: pointer;
            margin-top: 12px;
        }

        a {
            color: #8b4560;
            text-decoration: none;
        }

        .note {
            background: #f8f0f3;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
        }

        .success {
            color: green;
        }

        .error {
            color: #c0392b;
        }
    </style>
</head>
<body>

<div class="container">

    <p><a href="{{ route('agent.tickets.index') }}">← Back to Dashboard</a></p>

    <div class="card">
        <h2>Ticket Details</h2>

        <p><strong>Ticket Number:</strong> {{ $ticket->ticket_number }}</p>
        <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
        <p><strong>Description:</strong> {{ $ticket->description }}</p>
        <p><strong>Customer:</strong> {{ $ticket->user->name }}</p>
        <p><strong>Email:</strong> {{ $ticket->user->email }}</p>
        <p><strong>Category:</strong> {{ $ticket->category->name }}</p>
        <p><strong>Priority:</strong> {{ ucfirst($ticket->priority) }}</p>
        <p><strong>Current Status:</strong>
            {{ str_replace('_', ' ', $ticket->status) }}
        </p>
    </div>

    <div class="card">
        <h3>Update Ticket Status</h3>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('agent.tickets.update', $ticket) }}">
            @csrf
            @method('PUT')

            <label for="status">Select Status</label>

            <select name="status" id="status" required>
                @foreach ([
                    'open',
                    'in_progress',
                    'waiting_for_customer',
                    'resolved',
                    'closed'
                ] as $status)
                    <option value="{{ $status }}"
                        @selected($ticket->status === $status)>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Update Status</button>
        </form>
    </div>

   

      <div class="card">
    <h3>Internal Notes</h3>

    @forelse ($notes as $note)
        <div class="note">
            <p>{{ $note->note }}</p>
            <small>
                Added by {{ $note->user->name }}
                ({{ $note->created_at->format('d M Y, h:i A') }})
            </small>
        </div>
    @empty
        <p>No internal notes available.</p>
    @endforelse

    <hr>

    <h4>Add Internal Note</h4>

    <form method="POST"
          action="{{ route('agent.tickets.notes.store', $ticket) }}">
        @csrf

        <label for="note">Write your note</label>

        <textarea
            name="note"
            id="note"
            rows="4"
            maxlength="2000"
            required
        >{{ old('note') }}</textarea>

        <button type="submit">Add Note</button>
    </form>

    <p><em>Internal notes are visible only to agents.</em></p>
</div>
<div class="card">
    <h3>Status Change History</h3>

    @forelse ($ticket->statusHistories->sortByDesc('created_at') as $history)
        <div class="note">
            <p>
                <strong>{{ ucfirst(str_replace('_', ' ', $history->old_status ?? 'New')) }}</strong>
                →
                <strong>{{ ucfirst(str_replace('_', ' ', $history->new_status)) }}</strong>
            </p>

            <small>
                Changed by: {{ $history->user->name }}
                <br>
                Date: {{ $history->created_at->format('d M Y, h:i A') }}
            </small>
        </div>
    @empty
        <p>No status changes recorded yet.</p>
    @endforelse
</div>

</body>
</html>
