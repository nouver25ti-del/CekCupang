@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<main class="formpage">
  <a class="authlogo" href="{{ route('katalog.index') }}">@include('partials.logo')</a>
  <h1>Masuk</h1>
  <p class="hint">Masuk untuk memasukkan ikan ke keranjang.</p>

  <form method="POST" action="{{ route('login') }}">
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

  <p class="authlinks">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
  <p class="authlinks">Owner, penjual, atau peternak? <a href="{{ route('staff.login') }}">Login staf</a></p>
</main>
@endsection
