<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logout - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-3">Logout</h2>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="btn btn-danger">Confirm Logout</button>
    <a class="btn btn-secondary" href="{{ route('dashboard') }}">Cancel</a>
  </form>
</div>
</body>
</html>
