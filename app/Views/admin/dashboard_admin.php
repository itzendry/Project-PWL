<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Admin Panel</title>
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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--gray);
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--dark) 0%, var(--deep-red) 100%);
            color: var(--white);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(40,9,5,0.3);
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: 700;
        }
        
        .navbar-brand .material-icons {
            font-size: 30px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .badge-admin {
            background: var(--orange);
            color: var(--white);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .badge-admin .material-icons {
            font-size: 14px;
        }
        
        .btn-logout {
            background: var(--red);
            color: var(--white);
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-logout .material-icons {
            font-size: 18px;
        }
        
        .btn-logout:hover {
            background: var(--orange);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230,80,27,0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .dashboard-header {
            background: var(--white);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            border-left: 5px solid var(--orange);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .dashboard-header .material-icons {
            font-size: 40px;
            color: var(--orange);
        }
        
        .dashboard-header-content h2 {
            color: var(--dark);
            margin-bottom: 5px;
        }
        
        .dashboard-header-content p {
            color: #666;
        }
        
        .alert-success {
            background: #f0fff4;
            color: #276749;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 5px solid #48bb78;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success .material-icons {
            font-size: 22px;
        }
        
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }
        
        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            display: block;
            color: inherit;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--red), var(--orange));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(40,9,5,0.15);
        }
        
        .card:hover::before {
            transform: scaleX(1);
        }
        
        .card-icon {
            margin-bottom: 15px;
        }
        
        .card-icon .material-icons {
            font-size: 40px;
            color: var(--orange);
        }
        
        .card h3 {
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 18px;
        }
        
        .card p {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <span class="material-icons">ramen_dining</span>
            Lokasi Kuliner - Admin
        </div>
        <div class="user-info">
            <span>Halo, <?= $user['nama'] ?>!</span>
            <span class="badge-admin">
                <span class="material-icons">shield</span>
                <?= strtoupper($user['role']) ?>
            </span>
            <a href="<?= base_url('/logout') ?>" class="btn-logout">
                <span class="material-icons">logout</span>
                Logout
            </a>
        </div>
    </nav>
    
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-success">
                <span class="material-icons">check_circle</span>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <div class="dashboard-header">
            <span class="material-icons">dashboard</span>
            <div class="dashboard-header-content">
                <h2>Dashboard Admin</h2>
                <p>Selamat datang di panel admin. Anda memiliki akses penuh.</p>
            </div>
        </div>
        
        <div class="cards">
            <a href="<?= base_url('/kuliner') ?>" class="card">
                <div class="card-icon">
                    <span class="material-icons">restaurant</span>
                </div>
                <h3>Data Kuliner</h3>
                <p>Lihat dan kelola semua data kuliner</p>
            </a>
            
            <a href="<?= base_url('/admin/kuliner/create') ?>" class="card">
                <div class="card-icon">
                    <span class="material-icons">add_circle</span>
                </div>
                <h3>Tambah Kuliner</h3>
                <p>Tambah data kuliner baru</p>
            </a>
            
            <div class="card">
                <div class="card-icon">
                    <span class="material-icons">group</span>
                </div>
                <h3>Manajemen User</h3>
                <p>Kelola data pengguna aplikasi</p>
            </div>
            
            <div class="card">
                <div class="card-icon">
                    <span class="material-icons">star</span>
                </div>
                <h3>Manajemen Review</h3>
                <p>Moderasi review dari user</p>
            </div>
        </div>
    </div>
</body>
</html>