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
  @if (session('login_otp_expires_at'))
    <div class="alert alert-secondary" id="otp-timer" data-expires="{{ session('login_otp_expires_at') }}">
      OTP expires in 03:00

  {{-- 3 minutes default, but can be changed in the controller --}}
  
    </div>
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
<script>
  (function () {
    var timerEl = document.getElementById('otp-timer');
    if (!timerEl) return;
    var expiresAt = parseInt(timerEl.getAttribute('data-expires'), 10) * 1000;
    function tick() {
      var msLeft = expiresAt - Date.now();
      if (msLeft <= 0) {
        timerEl.textContent = 'OTP expired. Please login again.';
        return;
      }
      var totalSeconds = Math.floor(msLeft / 1000);
      var minutes = Math.floor(totalSeconds / 60);
      var seconds = totalSeconds % 60;
      var mm = String(minutes).padStart(2, '0');
      var ss = String(seconds).padStart(2, '0');
      timerEl.textContent = 'OTP expires in ' + mm + ':' + ss;
      setTimeout(tick, 1000);
    }
    tick();
  })();
</script>
</body>
</html>
