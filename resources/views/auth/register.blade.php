@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<main class="formpage">
  <a class="authlogo" href="{{ route('katalog.index') }}">@include('partials.logo')</a>
  <h1>Buat akun</h1>
  <p class="hint">Penjual dan peternak aktif setelah diverifikasi owner.</p>

  <form method="POST" action="{{ route('register') }}">
    @csrf
    <label for="sebagai">Daftar sebagai</label>
    <select id="sebagai" name="sebagai">
      @foreach (['customer' => 'Pembeli', 'penjual' => 'Penjual', 'peternak' => 'Peternak'] as $v => $t)
        <option value="{{ $v }}" @selected(old('sebagai', 'customer') === $v)>{{ $t }}</option>
      @endforeach
    </select>
    @error('sebagai')<p class="err">{{ $message }}</p>@enderror

    <label for="name">Nama lengkap</label>
    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
    @error('name')<p class="err">{{ $message }}</p>@enderror

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
    @error('email')<p class="err">{{ $message }}</p>@enderror

    <label for="password">Kata sandi</label>
    <input id="password" name="password" type="password" autocomplete="new-password" required>
    @error('password')<p class="err">{{ $message }}</p>@enderror

    <label for="password_confirmation">Ulangi kata sandi</label>
    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>

    <div class="row"><button class="primary">Daftar</button></div>
  </form>

  <p class="authlinks">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</main>
@endsection
