
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Ticket Status - Aanchal Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-xl rounded-lg shadow-md p-8">

        <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">
            Aanchal Boutique
        </h1>

        <p class="text-center text-gray-500 mb-6">
            Check Your Support Ticket Status
        </p>

        <form method="POST" action="{{ route('ticket.status.search') }}">
            @csrf

            <label for="token" class="block text-sm font-medium text-gray-700 mb-2">
                Enter Your Ticket Token
            </label>

            <input
                type="text"
                name="token"
                id="token"
                value="{{ old('token') }}"
                maxlength="40"
                required
                class="w-full border border-gray-300 rounded-md p-3 mb-3"
                placeholder="Enter your 40-character token"
            >

            @error('token')
                <p class="text-red-600 text-sm mb-3">{{ $message }}</p>
            @enderror

            <button type="submit"
                class="w-full bg-pink-600 text-white py-3 rounded-md hover:bg-pink-700">
                Check Status
            </button>
        </form>

        @isset($ticket)
            <div class="mt-8 border-t pt-6">
                <h2 class="text-lg font-semibold mb-4">Ticket Information</h2>

                <p class="mb-2">
                    <strong>Ticket Number:</strong>
                    {{ $ticket->ticket_number }}
                </p>

                <p class="mb-2">
                    <strong>Subject:</strong>
                    {{ $ticket->subject }}
                </p>

                <p class="mb-2">
                    <strong>Current Status:</strong>
                    {{ ucfirst($ticket->status) }}
                </p>

                <p class="mb-2">
                    <strong>Last Updated:</strong>
                    {{ $ticket->updated_at->format('d M Y, h:i A') }}
                </p>

                <p class="mb-2">
                    <strong>Expected Resolution:</strong>
                    {{ $ticket->sla_deadline?->format('d M Y, h:i A') ?? 'Not available' }}
                </p>
            </div>
        @endisset

    </div>

</body>
</html>
