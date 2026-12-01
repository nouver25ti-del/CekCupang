@csrf
<label for="name">Nama</label>
<input id="name" name="name" value="{{ old('name', $pengguna->name) }}" required>
@error('name')<p class="err">{{ $message }}</p>@enderror

<label for="email">Email</label>
<input id="email" name="email" type="email" value="{{ old('email', $pengguna->email) }}" required>
@error('email')<p class="err">{{ $message }}</p>@enderror

<div class="two">
  <div>
    <label for="role">Peran</label>
    <select id="role" name="role">
      @foreach (\App\Models\User::ROLES as $r)<option @selected(old('role', $pengguna->role) === $r)>{{ $r }}</option>@endforeach
    </select>
    @error('role')<p class="err">{{ $message }}</p>@enderror
  </div>
  <div>
    <label for="status">Status</label>
    <select id="status" name="status">
      @foreach (\App\Models\User::STATUSES as $s)<option @selected(old('status', $pengguna->status) === $s)>{{ $s }}</option>@endforeach
    </select>
    @error('status')<p class="err">{{ $message }}</p>@enderror
  </div>
</div>

<label for="password">Kata sandi @if ($pengguna->exists)<span class="meta">(kosongkan jika tidak diubah)</span>@endif</label>
<input id="password" name="password" type="password" autocomplete="new-password" @if (! $pengguna->exists) required @endif>
@error('password')<p class="err">{{ $message }}</p>@enderror
