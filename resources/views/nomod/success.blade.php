<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-success text-white">
    <div class="container text-center">
        <h1>✅ Payment Successful!</h1>
        <p>Payment ID: {{ $data['id'] ?? 'FAKE123' }}</p>
        <a href="{{ route('nomod.form') }}" class="btn btn-light mt-3">Back to Form</a>
    </div>
</body>
</html>