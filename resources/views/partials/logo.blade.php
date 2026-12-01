{{-- Logo otomatis ganti: versi putih untuk mode gelap, versi navy untuk mode terang. --}}
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="{{ asset('images/logo-dark.png') }}">
  <img src="{{ asset('images/logo.png') }}" alt="CekCupang">
</picture>
