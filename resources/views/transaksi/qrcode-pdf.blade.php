<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
        }

        .card {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>Tiket Acara</h2>

        <p><strong>Event:</strong> {{ $schedule->ticket->title }}</p>
        <p><strong>Jumlah Tiket:</strong> {{ $qty }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($total, 0, ',', '.') }}</p>

    </div>

</body>

</html>
