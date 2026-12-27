<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#0a2540">
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
  <title>Admin Login | Vishwajeet Banking Point</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
</head>
<body class="admin-login-body">
  <main class="admin-login-wrap">
    <div class="admin-login-card">
      <div class="text-center mb-4">
        <div class="admin-login-logo">
          <img src="{{ asset('images/logo.png') }}" alt="Vishwajeet Banking Point">
        </div>
        <h1 class="h4 mb-1">Admin Panel</h1>
        <p class="text-muted small mb-0">Sign in to view Contact Enquiries &amp; Team Applications</p>
      </div>

      @if(session('status'))
        <div class="alert alert-success small py-2" role="alert">
          <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-warning small py-2" role="alert">
          <i class="bi bi-shield-exclamation me-1"></i> {{ session('error') }}
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger small py-2" role="alert">
          <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label for="adminEmail" class="form-label">Admin Email</label>
          <input type="email" class="form-control" id="adminEmail" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@example.com">
        </div>
        <div class="mb-4">
          <label for="adminPassword" class="form-label">Password</label>
          <input type="password" class="form-control" id="adminPassword" name="password" required autocomplete="current-password" placeholder="Enter password">
        </div>
        <button type="submit" class="btn btn-accent w-100 py-2">
          <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
        </button>
      </form>

      <div class="text-center mt-4">
        <a href="{{ route('home') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i> Back to Website</a>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
