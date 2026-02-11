<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify OTP - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-3">Verify OTP</h2>

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
  @endif

  @if (session('forgot_password_otp_expires_at'))
    <div class="alert alert-secondary" id="otp-timer" data-expires="{{ session('forgot_password_otp_expires_at') }}">
      OTP expires in 05:00
    </div>
  @endif

  <form method="POST" action="{{ route('verify.otp.submit') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">OTP Code</label>
      <input type="text" name="otp" class="form-control" maxlength="6" inputmode="numeric" required>
    </div>
    <button class="btn btn-primary">Verify</button>
    <a class="btn btn-secondary" href="{{ route('forgot') }}">Back</a>
  </form>
  <form method="POST" action="{{ route('verify.otp.resend') }}" class="mt-2">
    @csrf
    <button class="btn btn-outline-primary" type="submit">Resend OTP</button>
  </form>
</div>
<script>
  (function () {
    var timerEl = document.getElementById('otp-timer');
    if (!timerEl) return;
    var expiresAt = parseInt(timerEl.getAttribute('data-expires'), 10) * 1000;
    function tick() {
      var msLeft = expiresAt - Date.now();
      if (msLeft <= 0) {
        timerEl.textContent = 'OTP expired. Request a new OTP.';
        return;
      }
      var totalSeconds = Math.floor(msLeft / 1000);
      var minutes = Math.floor(totalSeconds / 60);
      var seconds = totalSeconds % 60;
      timerEl.textContent = 'OTP expires in ' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
      setTimeout(tick, 1000);
    }
    tick();
  })();
</script>
</body>
</html>
