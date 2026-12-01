@extends('layouts.app')

@section('title', 'Login staf')

@section('content')
<main class="formpage">
  <a class="authlogo" href="{{ route('katalog.index') }}">@include('partials.logo')</a>
  <span class="eyebrow tag">Owner · Penjual · Peternak</span>
  <h1>Login staf</h1>
  <p class="hint">Halaman ini untuk pengelola toko. Pelanggan masuk lewat halaman login biasa.</p>

  <form method="POST" action="{{ route('staff.login') }}">
    @csrf
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
    @error('email')<p class="err">{{ $message }}</p>@enderror

    <label for="password">Kata sandi</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    @error('password')<p class="err">{{ $message }}</p>@enderror

    <label class="cek"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
    <div class="row"><button class="primary">Masuk</button></div>
  </form>

  <p class="authlinks">Ingin berjualan atau beternak? <a href="{{ route('register') }}">Daftar</a> lalu tunggu verifikasi owner.</p>
  <p class="authlinks"><a href="{{ route('login') }}">Login pelanggan</a></p>
</main>
@endsection
