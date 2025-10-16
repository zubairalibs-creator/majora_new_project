<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Failed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-danger text-white">
    <div class="container text-center">
        <h1>❌ Payment Failed!</h1>
        <p>Payment ID: {{ $data['id'] ?? 'UNKNOWN' }}</p>
        <a href="{{ route('nomod.form') }}" class="btn btn-light mt-3">Try Again</a>
    </div>
</body>
</html>
