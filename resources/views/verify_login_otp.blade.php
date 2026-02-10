<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify Login OTP - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-3">Verify Login OTP</h2>

  @if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
  @endif
  @if (app()->environment('local') && session('login_otp_code'))
    <div class="alert alert-warning">Dev OTP: {{ session('login_otp_code') }}</div>
  @endif

  <form method="POST" action="{{ route('verify.login.otp.submit') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">OTP Code</label>
      <input type="text" name="otp" class="form-control" required>
    </div>
    <button class="btn btn-primary">Verify</button>
  </form>
</div>
</body>
</html>
