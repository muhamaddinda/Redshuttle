<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Font Awesome untuk icon mata -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    height: 100vh;
    width: 100%;
    background: url("{{ asset('images/login-bg.png') }}") no-repeat center center;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 8%; /* Jarak kanan tetap */
}

/* FORM CONTAINER */
.login-box {
    width: 100%;
    max-width: 520px; /* Ukuran lebih profesional */
    padding: 70px 65px;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 12px;
}

/* Title */
.login-box h2 {
    color: #d32f2f;
    font-size: 28px;
    margin-bottom: 10px;
    font-weight: 700;
}

.login-box p {
    font-size: 14px;
    color: #d32f2f;
    margin-bottom: 35px;
    line-height: 1.6;
}

/* ALERT PROFESIONAL */
.alert {
    width: 100%;
    padding: 14px 16px;
    border-radius: 8px;
    margin-bottom: 22px;
    font-size: 13px;
    line-height: 1.6;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    animation: fadeIn 0.3s ease-in-out;
}

.alert i {
    margin-top: 2px;
    font-size: 15px;
}

.alert-danger {
    background: rgba(255, 235, 238, 0.95);
    border: 1px solid rgba(211, 47, 47, 0.25);
    color: #b71c1c;
}

.alert-success {
    background: rgba(232, 245, 233, 0.95);
    border: 1px solid rgba(56, 142, 60, 0.25);
    color: #2e7d32;
}

.alert ul {
    margin: 0;
    padding-left: 18px;
}

.alert ul li {
    margin-bottom: 4px;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Form Group */
.form-group {
    margin-bottom: 24px;
}

.form-group label {
    display: block;
    font-size: 14px;
    margin-bottom: 8px;
    color: #222;
    font-weight: 500;
}

/* Input biasa */
.form-group input {
    width: 100%;
    border: none;
    border-bottom: 1px solid #888;
    background: transparent;
    padding: 10px 0;
    font-size: 14px;
    transition: 0.3s;
    color: #222;
}

.form-group input::placeholder {
    color: #777;
    font-size: 13px;
}

.form-group input:focus {
    outline: none;
    border-bottom: 2px solid #d32f2f;
}

/* ERROR INPUT TANPA UBAH TAMPILAN */
.input-error {
    border-bottom: 2px solid #d32f2f !important;
}

/* PESAN ERROR KECIL PER FIELD */
.field-error {
    margin-top: 8px;
    font-size: 12px;
    color: #c62828;
    line-height: 1.5;
}

/* PASSWORD WRAPPER */
.password-wrapper {
    position: relative;
    width: 100%;
}

.password-wrapper input {
    padding-right: 35px; /* ruang untuk icon */
}

.toggle-password {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #777;
    font-size: 16px;
    transition: 0.3s;
}

.toggle-password:hover {
    color: #d32f2f;
}

/* Button */
.login-btn {
    margin-top: 12px;
    background-color: #c62828;
    color: white;
    border: none;
    padding: 12px 42px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 4px 10px rgba(198, 40, 40, 0.25);
}

.login-btn:hover {
    background-color: #b71c1c;
    transform: translateY(-1px);
}

/* Responsive */
@media (max-width: 992px) {
    body {
        justify-content: center;
        padding-right: 0;
        padding: 20px;
    }

    .login-box {
        max-width: 480px;
        padding: 55px 40px;
    }
}

@media (max-width: 576px) {
    .login-box {
        max-width: 100%;
        padding: 40px 25px;
    }

    .login-box h2 {
        font-size: 24px;
    }

    .login-box p {
        font-size: 13px;
    }

    .login-btn {
        width: 100%;
        padding: 12px;
    }
}
</style>
</head>

<body>

<div class="login-box">

    <h2>Members Log in</h2>
    <p>Akses akun Anda dan nikmati kemudahan booking lapangan melalui RedShuttle.</p>

    {{-- ALERT ERROR LOGIN UTAMA --}}
    @if ($errors->has('email'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                <strong>Login gagal.</strong><br>
                Email atau password yang Anda masukkan tidak sesuai. Silakan periksa kembali data login Anda dan coba lagi.
            </div>
        </div>
    @endif

    {{-- ALERT VALIDASI MULTIPLE ERROR (opsional, tetap profesional) --}}
    @if ($errors->any() && !$errors->has('email'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                <strong>Terjadi kesalahan pada input.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>
                            @if ($error == 'The email field is required.')
                                Email wajib diisi sebelum melanjutkan login.
                            @elseif ($error == 'The password field is required.')
                                Password wajib diisi sebelum melanjutkan login.
                            @elseif ($error == 'The email must be a valid email address.')
                                Format email yang Anda masukkan tidak valid. Silakan gunakan format email yang benar.
                            @else
                                {{ $error }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- ALERT SUKSES (kalau ada status dari session, misal reset password / logout / dsb) --}}
    @if (session('status'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <div>
                {{ session('status') }}
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input 
                type="email" 
                name="email" 
                value="{{ old('email') }}"
                placeholder="Masukan Email" 
                class="{{ $errors->has('email') ? 'input-error' : '' }}"
                required
            >

            @if ($errors->first('email') && $errors->first('email') != 'These credentials do not match our records.')
                <div class="field-error">
                    @if ($errors->first('email') == 'The email field is required.')
                        Email wajib diisi.
                    @elseif ($errors->first('email') == 'The email must be a valid email address.')
                        Format email tidak valid. Silakan masukkan email yang benar.
                    @else
                        {{ $errors->first('email') }}
                    @endif
                </div>
            @endif
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="password-wrapper">
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="Masukan Password" 
                    class="{{ $errors->has('password') || $errors->has('email') ? 'input-error' : '' }}"
                    required
                >
                <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
            </div>

            @if ($errors->first('password'))
                <div class="field-error">
                    @if ($errors->first('password') == 'The password field is required.')
                        Password wajib diisi.
                    @else
                        {{ $errors->first('password') }}
                    @endif
                </div>
            @endif
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>