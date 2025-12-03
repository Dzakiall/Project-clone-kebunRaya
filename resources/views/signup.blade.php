@extends('templates.layouts')

@section('content')
<style>
body {
  background: linear-gradient(135deg, #00694c, #00a86b);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.signup-card {
  max-width: 450px;
  margin: 80px auto;
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
  padding: 40px 35px;
}

.signup-card h3 {
  text-align: center;
  color: #00694c;
  font-weight: 700;
  margin-bottom: 25px;
}

.signup-card .btn-primary {
  background-color: #00694c;
  border: none;
  font-weight: 600;
}

.signup-card .btn-primary:hover {
  background-color: #005a3f;
}

.signup-card .form-label {
  color: #333;
  font-weight: 600;
}

.signup-card small.text-danger {
  display: block;
  margin-top: 4px;
}

.signup-card .text-center p a {
  color: #00694c;
  text-decoration: none;
  font-weight: 600;
}

.signup-card .text-center p a:hover {
  text-decoration: underline;
}
</style>

<div class="signup-card">
  <h3>Daftar Akun Baru</h3>
  <form method="POST" action="{{ route('signup.store')}}">
    @csrf

    {{-- Nama Depan & Belakang --}}
    <div class="row mb-3">
      <div class="col">
        <div class="form-outline">
          <input type="text" id="first_name" class="form-control @error('first_name') is-invalid @enderror"
                 name="first_name" value="{{ old('first_name') }}" placeholder="Nama depan" />
          <label class="form-label" for="first_name">Nama Depan</label>
        </div>
        @error('first_name')
        <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>
      <div class="col">
        <div class="form-outline">
          <input type="text" id="last_name" class="form-control @error('last_name') is-invalid @enderror"
                 name="last_name" value="{{ old('last_name') }}" placeholder="Nama belakang" />
          <label class="form-label" for="last_name">Nama Belakang</label>
        </div>
        @error('last_name')
        <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>
    </div>

    {{-- Email --}}
    <div class="mb-3">
      <div class="form-outline">
        <input type="email" id="email" class="form-control @error('email') is-invalid @enderror"
               name="email" value="{{ old('email') }}" placeholder="Alamat email" />
        <label class="form-label" for="email">Email</label>
      </div>
      @error('email')
      <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>

    {{-- Password --}}
    <div class="mb-3">
      <div class="form-outline">
        <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
               name="password" placeholder="Kata sandi" />
        <label class="form-label" for="password">Password</label>
      </div>
      @error('password')
      <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>

    {{-- Newsletter --}}
    <div class="form-check d-flex justify-content-center mb-4">
      <input class="form-check-input me-2" type="checkbox" id="newsletter" checked />
      <label class="form-check-label" for="newsletter">
        Berlangganan newsletter kami
      </label>
    </div>

    {{-- Tombol submit --}}
    <button type="submit" class="btn btn-primary w-100 mb-3">Daftar Sekarang</button>

    {{-- Sosial Media --}}
    <div class="text-center">
      <p>Atau daftar dengan:</p>
      <div class="d-flex justify-content-center gap-2">
        <button type="button" class="btn btn-secondary btn-floating">
          <i class="fab fa-facebook-f"></i>
        </button>
        <button type="button" class="btn btn-secondary btn-floating">
          <i class="fab fa-google"></i>
        </button>
        <button type="button" class="btn btn-secondary btn-floating">
          <i class="fab fa-twitter"></i>
        </button>
        <button type="button" class="btn btn-secondary btn-floating">
          <i class="fab fa-github"></i>
        </button>
      </div>
      <p class="mt-3 mb-0">Sudah punya akun?
        <a href="{{ route('login') }}">Masuk di sini</a>
      </p>
    </div>
  </form>
</div>
@endsection
