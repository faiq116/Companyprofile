<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../admin.tamplate/img/SMK logo.png" rel="icon">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .register-container {
            max-width: 400px;
            width: 100%;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .form-icon {
            color: #0d6efd;
            background-color: #e7f1ff;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: none;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
</head>

<body>
    <div class="container d-flex justify-content-center">
        <div class="register-container">
            <div class="text-center mb-4">
                <h3 class="text-primary">Buat Akun Baru</h3>
                <p class="text-muted">Isi data diri Anda</p>
            </div>

            <form action="../../actions/auth/register.php" method="POST" id="registerForm">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text form-icon">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" class="form-control" id="name" name="username" placeholder="Nama Anda" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text form-icon">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" required>
                    </div>
                    <div class="invalid-feedback" id="emailFeedback">
                        Format email tidak valid
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text form-icon">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Buat password" required minlength="6">
                    </div>
                    <div class="invalid-feedback" id="passwordFeedback">
                        Password minimal 6 karakter
                    </div>
                </div>

                <div class="mb-3">
                    <label for="confirmPassword" class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text form-icon">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" class="form-control" id="confirmPassword" placeholder="Ulangi password" required>
                    </div>
                    <div class="invalid-feedback" id="confirmPasswordFeedback">
                        Password tidak cocok
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">
                    <i class="fas fa-user-plus me-2"></i> Daftar
                </button>

                <p class="text-center text-muted">Sudah punya akun?
                    <a href="./login.php" class="text-info text-decoration-none">Login disini</a>
                </p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirmPassword');

            // Validasi email format
            emailInput.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(this.value)) {
                    this.classList.add('is-invalid');
                    document.getElementById('emailFeedback').style.display = 'block';
                } else {
                    this.classList.remove('is-invalid');
                    document.getElementById('emailFeedback').style.display = 'none';
                }
            });

            // Validasi password length
            passwordInput.addEventListener('blur', function() {
                if (this.value.length < 6) {
                    this.classList.add('is-invalid');
                    document.getElementById('passwordFeedback').style.display = 'block';
                } else {
                    this.classList.remove('is-invalid');
                    document.getElementById('passwordFeedback').style.display = 'none';
                }
            });

            // Validasi konfirmasi password
            confirmPasswordInput.addEventListener('blur', function() {
                if (this.value !== passwordInput.value) {
                    this.classList.add('is-invalid');
                    document.getElementById('confirmPasswordFeedback').style.display = 'block';
                } else {
                    this.classList.remove('is-invalid');
                    document.getElementById('confirmPasswordFeedback').style.display = 'none';
                }
            });

            // Validasi form sebelum submit
            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Validasi email
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailInput.value)) {
                    emailInput.classList.add('is-invalid');
                    document.getElementById('emailFeedback').style.display = 'block';
                    isValid = false;
                }

                // Validasi password
                if (passwordInput.value.length < 6) {
                    passwordInput.classList.add('is-invalid');
                    document.getElementById('passwordFeedback').style.display = 'block';
                    isValid = false;
                }

                // Validasi konfirmasi password
                if (confirmPasswordInput.value !== passwordInput.value) {
                    confirmPasswordInput.classList.add('is-invalid');
                    document.getElementById('confirmPasswordFeedback').style.display = 'block';
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>

</html>