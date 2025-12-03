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

.login-card {
  max-width: 450px;
  margin: 80px auto;
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
  padding: 40px 35px;
}

.login-card h3 {
  text-align: center;
  color: #00694c;
  font-weight: 700;
  margin-bottom: 25px;
}

.login-card .btn-primary {
  background-color: #00694c;
  border: none;
  font-weight: 600;
}

.login-card .btn-primary:hover {
  background-color: #005a3f;
}

.login-card .form-label {
  color: #333;
  font-weight: 600;
}

.login-card small.text-danger {
  display: block;
  margin-top: 4px;
}

.login-card .text-center p a {
  color: #00694c;
  text-decoration: none;
  font-weight: 600;
}

.login-card .text-center p a:hover {
  text-decoration: underline;
}
</style>


    <div class="login-card">
        <h3>Masuk ke Akun</h3>

        <form method="POST" action="{{ route('login.auth') }}">
            @csrf
            {{-- Notifikasi --}}
            @if (Session::get('ok'))
                <div class="alert alert-success">{{ Session::get('ok') }}</div>
            @endif

            @if (Session::get('error'))
                <div class="alert alert-danger">{{ Session::get('error') }}</div>
            @endif

            {{-- Email --}}
            <div class="form-outline mb-4">
                <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    value="{{ old('email') }}" placeholder="Masukkan email" />
                <label class="form-label" for="email">Email</label>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-outline mb-4">
                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="Masukkan password" />
                <label class="form-label" for="password">Password</label>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Remember + Forgot --}}
            <div class="d-flex justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" checked />
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <a href="#">Lupa password?</a>
            </div>

            {{-- Tombol Login --}}
            <button type="submit" class="btn btn-primary w-100 mb-3">Masuk</button>

            {{-- Login via Sosial Media --}}
            <div class="text-center">
                <p>Atau masuk dengan:</p>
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

                <p class="mt-3 mb-0">
                    Belum punya akun?
                    <a href="{{ route('signup') }}">Daftar di sini</a>
                </p>
            </div>
        </form>
    </div>
@endsection
