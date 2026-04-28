<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login' ?> - Lokasi Kuliner</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        :root {
            --dark: #280905;
            --deep-red: #740A03;
            --red: #C3110C;
            --orange: #E6501B;
            --white: #ffffff;
            --gray: #f8f9fa;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--dark) 0%, var(--deep-red) 50%, var(--red) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(40,9,5,0.5);
            width: 100%;
            max-width: 420px;
        }
        
        .form-icon {
            text-align: center;
            margin-bottom: 5px;
        }
        
        .form-icon .material-icons {
            font-size: 56px;
            color: var(--orange);
        }
        
        h2 {
            text-align: center;
            color: var(--dark);
            margin-bottom: 5px;
            font-size: 26px;
            font-weight: 700;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 600;
            font-size: 14px;
        }
        
        label .material-icons {
            font-size: 18px;
            color: var(--orange);
        }
        
        .password-wrapper {
            position: relative;
        }
        
        input[type="email"],
        .password-wrapper input[type="password"],
        .password-wrapper input[type="text"] {
            width: 100%;
            padding: 14px 45px 14px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 14px;
            background: var(--gray);
        }
        
        input:focus {
            outline: none;
            border-color: var(--orange);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(230,80,27,0.1);
        }
        
        input.error-input {
            border-color: #dc3545 !important;
            background: #fff5f5 !important;
        }
        
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            color: #999;
            border-radius: 50%;
        }
        
        .toggle-password .material-icons { font-size: 22px; }
        
        .toggle-password:hover {
            color: var(--orange);
            background: rgba(230,80,27,0.1);
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--red) 0%, var(--orange) 100%);
            color: var(--white);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 700;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(230,80,27,0.4);
        }
        
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            border-left: 5px solid;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-error {
            background: #fff5f5;
            color: var(--red);
            border-left-color: var(--red);
            border: 1px solid #fed7d7;
        }
        
        .alert-success {
            background: #f0fff4;
            color: #276749;
            border-left-color: #48bb78;
            border: 1px solid #c6f6d5;
        }
        
        .errors-list {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 12px;
            padding: 15px 18px;
            margin-bottom: 20px;
        }
        
        .errors-list p {
            font-weight: 600;
            color: var(--red);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .errors-list ul {
            list-style: none;
            padding: 0;
        }
        
        .errors-list li {
            color: var(--deep-red);
            font-size: 13px;
            padding: 4px 0;
            padding-left: 20px;
            position: relative;
        }
        
        .errors-list li::before {
            content: "\2022";
            position: absolute;
            left: 5px;
            color: var(--orange);
        }
        
        .link {
            text-align: center;
            margin-top: 25px;
            color: #666;
            font-size: 14px;
        }
        
        .link a {
            color: var(--orange);
            text-decoration: none;
            font-weight: 700;
        }
        
        .link a:hover { color: var(--red); }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-icon">
            <span class="material-icons">ramen_dining</span>
        </div>
        <h2>Login</h2>
        <p class="subtitle">Masuk ke akun Lokasi Kuliner Anda</p>
        
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <span class="material-icons">check_circle</span>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error) && $error): ?>
            <div class="alert alert-error">
                <span class="material-icons">cancel</span>
                <?= $error ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="errors-list">
                <p><span class="material-icons">warning</span> Mohon perbaiki kesalahan berikut:</p>
                <ul>
                    <?php foreach ($errors as $field => $errorMsg): ?>
                        <li><?= $errorMsg ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form action="<?= base_url('/login') ?>" method="post" id="loginForm">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="email"><span class="material-icons">email</span> Email</label>
                <input type="email" id="email" name="email" 
                       value="<?= isset($old_email) ? $old_email : old('email') ?>" 
                       placeholder="Masukkan email Anda"
                       class="<?= (isset($error_type) && $error_type == 'email_not_found') ? 'error-input' : '' ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="password"><span class="material-icons">lock</span> Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" 
                           placeholder="Masukkan password Anda"
                           class="<?= (isset($error_type) && $error_type == 'wrong_password') ? 'error-input' : '' ?>"
                           required>
                    <button type="button" class="toggle-password" onclick="togglePassword('password', this)" title="Lihat password">
                        <span class="material-icons">visibility</span>
                    </button>
                </div>
            </div>
            
            <button type="submit" class="btn">
                <span class="material-icons">login</span>
                Masuk Sekarang
            </button>
        </form>
        
        <div class="link">
            Belum punya akun? <a href="<?= base_url('/register') ?>">Daftar disini</a>
        </div>
    </div>
    
    <script>
        function togglePassword(inputId, button) {
            var input = document.getElementById(inputId);
            var icon = button.querySelector('.material-icons');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
                button.title = 'Sembunyikan password';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
                button.title = 'Lihat password';
            }
        }
        
        document.getElementById('email').addEventListener('input', function() {
            this.classList.remove('error-input');
        });
        
        document.getElementById('password').addEventListener('input', function() {
            this.classList.remove('error-input');
        });
        
        document.getElementById('loginForm').addEventListener('submit', function() {
            var btn = this.querySelector('.btn');
            btn.style.opacity = '0.8';
            btn.style.pointerEvents = 'none';
            btn.innerHTML = '<span class="material-icons">hourglass_top</span> Memproses...';
        });
    </script>
</body>
</html>