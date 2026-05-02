<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- ICON -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  height: 100vh;
  background: #f8fafc;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* BOX */
.login-box {
  display: flex;
  width: 850px;
  height: 500px;
  background: #fff;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 
    0 10px 30px rgba(0, 0, 0, 0.1),
    0 20px 60px rgba(0, 0, 0, 0.15);
}

/* KIRI */
.login-left {
  flex: 1;
  overflow: hidden;
}

.login-left img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* KANAN */
.login-right {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
}

.login-content {
  width: 75%;
  text-align: center;
}

.login-content img {
  width: 65px;
  margin-bottom: 20px;
}

.login-content h2 {
  font-size: 22px;
}

.login-content p {
  font-size: 13px;
  color: #777;
  margin-bottom: 25px;
}

/* INPUT */
.form-group {
  position: relative;
}

.form-control {
  width: 100%;
  padding: 14px;
  margin-bottom: 15px;
  border-radius: 10px;
  border: 1px solid #bbb;
}

.form-control:focus {
  border-color: #F4B400;
  box-shadow: 0 0 0 3px rgba(244,180,0,0.2);
  outline: none;
}

/* HILANGKAN ICON BAWAAN BROWSER */
input[type="password"]::-webkit-credentials-auto-fill-button,
input[type="password"]::-webkit-textfield-decoration-container,
input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear {
  display: none !important;
  visibility: hidden;
  pointer-events: none;
}

/* ICON PASSWORD */
.toggle-password {
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  color: #777;
  font-size: 16px;
}

.toggle-password:hover {
  color: #F4B400;
}

/* BUTTON */
.btn-login {
  width: 100%;
  padding: 14px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(135deg, #111, #444);
  color: #fff;
  cursor: pointer;
}

.btn-login:hover {
  transform: translateY(-2px);
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .login-box {
    flex-direction: column;
    width: 90%;
    height: auto;
  }

  .login-left {
    height: 200px;
  }
}
</style>
</head>

<body>

<div class="login-box">

  <div class="login-left">
    <img src="{{ asset('assets/dist/img/login.jpeg') }}">
  </div>

  <div class="login-right">
    <div class="login-content">
      <img src="{{ asset('assets/dist/img/psdmbp.png') }}">

      <h2>Sistem Informasi Layanan Publik</h2>
      <p>Silakan masuk untuk melanjutkan</p>

      <form id="loginForm" method="post" action="{{ route('actionLogin') }}">
        @csrf

        <input type="text" name="username" class="form-control" placeholder="Username">

        <div class="form-group">
          <input type="password" name="password" id="password" class="form-control" placeholder="Password">
          
          <span class="toggle-password" onclick="togglePassword()">
            <i class="fa-solid fa-eye" id="icon-eye"></i>
          </span>
        </div>

        <button type="submit" class="btn-login">Login</button>
      </form>

    </div>
  </div>

</div>

<script>
function togglePassword() {
  const password = document.getElementById('password');
  const icon = document.getElementById('icon-eye');

  if (password.type === "password") {
    password.type = "text";
    icon.classList.replace("fa-eye", "fa-eye-slash");
  } else {
    password.type = "password";
    icon.classList.replace("fa-eye-slash", "fa-eye");
  }
}

/* VALIDASI */
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("loginForm");

  form.addEventListener("submit", function (e) {
    const username = form.querySelector("input[name='username']").value.trim();
    const password = form.querySelector("input[name='password']").value.trim();

    if (username === "" || password === "") {
      e.preventDefault();
      Swal.fire({
        icon: 'error',
        title: 'Login Gagal!',
        text: 'Username dan Password tidak boleh kosong!',
        confirmButtonColor: '#0a0a0a'
      });
    }
  });

  @if(session('error'))
    Swal.fire({
      icon: 'error',
      title: 'Oops...',
      text: '{{ session('error') }}',
      confirmButtonColor: '#0a0a0a'
    });
  @endif

  @if(session('success'))
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: '{{ session('success') }}',
      confirmButtonColor: '#0a0a0a'
    });
  @endif
});
</script>

</body>
</html>