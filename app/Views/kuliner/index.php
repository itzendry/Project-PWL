<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kuliner - Lokasi Kuliner</title>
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
            background: var(--gray);
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--dark) 0%, var(--deep-red) 100%);
            color: var(--white);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 700;
            text-decoration: none;
            color: var(--white);
        }
        
        .nav-links { display: flex; align-items: center; gap: 20px; }
        
        .nav-links a {
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
        }
        
        .nav-links a:hover { color: var(--orange); }
        
        .btn-logout {
            background: var(--red);
            padding: 8px 18px;
            border-radius: 20px;
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
        }
        
        .btn-logout:hover { background: var(--orange); color: var(--white); }
        
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .page-header h1 {
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
        }
        
        .btn-tambah {
            background: var(--orange);
            color: var(--white);
            padding: 12px 24px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .btn-tambah:hover {
            background: var(--red);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230,80,27,0.3);
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background: #f0fff4;
            color: #276749;
            border-left: 5px solid #48bb78;
        }
        
        .kuliner-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 20px;
        }
        
        .kuliner-card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .kuliner-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .kuliner-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(40,9,5,0.2);
        }
        
        .card-image {
            height: 180px;
            background: linear-gradient(135deg, var(--red), var(--orange));
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .card-image .material-icons {
            font-size: 80px;
            color: rgba(255,255,255,0.3);
            transition: all 0.3s ease;
        }
        
        .kuliner-card:hover .card-image .material-icons {
            transform: scale(1.1);
            color: rgba(255,255,255,0.5);
        }
        
        .card-image .category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(10px);
            color: var(--white);
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }
        
        .card-body { padding: 20px; }
        
        .card-body h3 {
            color: var(--dark);
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        .card-body p {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }
        
        .card-body p .material-icons {
            font-size: 18px;
            color: var(--orange);
            flex-shrink: 0;
        }
        
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-top: 1px solid #f0f0f0;
            font-size: 13px;
            color: #999;
        }
        
        .empty {
            text-align: center;
            padding: 80px 20px;
            color: #999;
        }
        
        .empty .material-icons {
            font-size: 100px;
            margin-bottom: 20px;
            color: #ddd;
        }
        
        .empty h3 { font-size: 20px; margin-bottom: 8px; color: #888; }
        .empty p { color: #bbb; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="<?= base_url('/') ?>" class="navbar-brand">
            <span class="material-icons">ramen_dining</span>
            Lokasi Kuliner
        </a>
        <div class="nav-links">
            <a href="<?= base_url('/kuliner') ?>">
                <span class="material-icons">restaurant</span>
                Kuliner
            </a>
            <?php if (session()->get('id_user')): ?>
                <?php if (session()->get('role') === 'admin'): ?>
                    <a href="<?= base_url('/admin/dashboard') ?>">
                        <span class="material-icons">dashboard</span>
                        Dashboard
                    </a>
                <?php endif; ?>
                <span style="font-size:14px;"><?= session()->get('nama') ?></span>
                <a href="<?= base_url('/logout') ?>" class="btn-logout">
                    <span class="material-icons">logout</span>
                </a>
            <?php else: ?>
                <a href="<?= base_url('/login') ?>">
                    <span class="material-icons">login</span>
                    Login
                </a>
            <?php endif; ?>
        </div>
    </nav>
    
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <span class="material-icons">check_circle</span>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <div class="page-header">
            <h1>
                <span class="material-icons">restaurant</span>
                Daftar Kuliner
            </h1>
            <?php if (session()->get('role') === 'admin'): ?>
                <a href="<?= base_url('/admin/kuliner/create') ?>" class="btn-tambah">
                    <span class="material-icons">add</span>
                    Tambah Kuliner
                </a>
            <?php endif; ?>
        </div>
        
        <?php if (empty($kuliner)): ?>
            <div class="empty">
                <span class="material-icons">restaurant</span>
                <h3>Belum ada data kuliner</h3>
                <p>Admin akan menambahkan kuliner segera.</p>
            </div>
        <?php else: ?>
            <div class="kuliner-grid">
                <?php foreach ($kuliner as $k): ?>
                    <a href="<?= base_url('/kuliner/' . $k['id']) ?>" class="kuliner-card-link">
                        <div class="kuliner-card">
                            <div class="card-image">
                                <span class="material-icons">
                                    <?= $k['kategori'] == 'Minuman' ? 'local_drink' : 'restaurant' ?>
                                </span>
                                <span class="category-badge"><?= $k['kategori'] ?></span>
                            </div>
                            <div class="card-body">
                                <h3><?= $k['nama'] ?></h3>
                                <p>
                                    <span class="material-icons">location_on</span>
                                    <?= $k['alamat'] ?>
                                </p>
                                <p>
                                    <span class="material-icons">person</span>
                                    Oleh: <?= $k['user_nama'] ?? 'Admin' ?>
                                </p>
                            </div>
                            <div class="card-footer">
                                <span>
                                    <span class="material-icons" style="font-size:14px;">schedule</span>
                                    <?= date('d M Y', strtotime($k['created_at'])) ?>
                                </span>
                                <span style="color:var(--orange); font-weight:600; font-size:13px;">
                                    Lihat Detail
                                    <span class="material-icons" style="font-size:16px;vertical-align:middle;">arrow_forward</span>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>