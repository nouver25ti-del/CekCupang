<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'CekCupang')</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&display=swap">
<link rel="stylesheet" href="{{ asset('css/toko.css') }}">
</head>
<body>
@yield('content')

<footer id="kontak">
  <div class="w">CekCupang · Cupang pilihan peternak, dikemas aman dan dikirim ke seluruh Indonesia. · Pekanbaru, Riau</div>
</footer>

@if (session('status'))
  <div class="toast on" id="toast" role="status">{{ session('status') }}</div>
  <script>setTimeout(function(){document.getElementById('toast').classList.remove('on')},2800)</script>
@endif
</body>
</html>
