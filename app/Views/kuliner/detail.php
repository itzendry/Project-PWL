<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Lokasi Kuliner</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        :root {
            --dark: #280905;
            --deep-red: #740A03;
            --red: #C3110C;
            --orange: #E6501B;
            --white: #ffffff;
            --gray: #f8f9fa;
            --star: #f59e0b;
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
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .nav-links a {
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
        }
        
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
        
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--orange);
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .back-link:hover {
            color: var(--red);
        }
        
        .detail-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 25px;
        }
        
        .detail-header {
            background: linear-gradient(135deg, var(--red), var(--orange));
            padding: 50px 30px;
            text-align: center;
            color: var(--white);
        }
        
        .detail-header .material-icons {
            font-size: 80px;
            margin-bottom: 15px;
            opacity: 0.8;
        }
        
        .detail-header .category-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 15px;
            backdrop-filter: blur(10px);
        }
        
        .detail-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .detail-header .rating-big {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 18px;
        }
        
        .detail-header .rating-big .stars {
            display: flex;
            gap: 2px;
        }
        
        .detail-header .rating-big .stars .material-icons {
            font-size: 24px;
            margin: 0;
            opacity: 1;
        }
        
        .detail-body {
            padding: 30px;
        }
        
        .info-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
        }
        
        .info-row .material-icons {
            color: var(--orange);
            font-size: 22px;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            min-width: 80px;
            color: var(--dark);
        }
        
        .review-section {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 30px;
            margin-bottom: 25px;
        }
        
        .review-section h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--dark);
            margin-bottom: 25px;
            font-size: 22px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .review-form {
            background: var(--gray);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        
        .review-form h3 {
            color: var(--dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 18px;
        }
        
        .form-group label {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 600;
            font-size: 14px;
        }
        
        .star-rating {
            display: flex;
            gap: 6px;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        
        .star-rating input {
            display: none;
        }
        
        .star-rating label {
            cursor: pointer;
            font-size: 36px;
            color: #ddd;
            transition: all 0.2s ease;
        }
        
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: var(--star);
            transform: scale(1.1);
        }
        
        textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            resize: vertical;
            min-height: 100px;
            background: var(--white);
            transition: all 0.3s ease;
        }
        
        textarea:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(230,80,27,0.1);
        }
        
        .btn-submit {
            padding: 12px 28px;
            background: linear-gradient(135deg, var(--red), var(--orange));
            color: var(--white);
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230,80,27,0.4);
        }
        
        .login-prompt {
            background: var(--gray);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 25px;
        }
        
        .login-prompt .material-icons {
            font-size: 50px;
            color: #ccc;
            margin-bottom: 10px;
        }
        
        .login-prompt a {
            color: var(--orange);
            font-weight: 700;
            text-decoration: none;
        }
        
        .review-list {
            list-style: none;
            padding: 0;
        }
        
        .review-item {
            display: flex;
            gap: 15px;
            padding: 20px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .review-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        
        .review-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--orange), var(--red));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 18px;
            flex-shrink: 0;
        }
        
        .review-content {
            flex: 1;
        }
        
        .review-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }
        
        .review-user {
            font-weight: 600;
            color: var(--dark);
        }
        
        .review-stars {
            color: var(--star);
            font-size: 14px;
        }
        
        .review-text {
            color: #555;
            line-height: 1.6;
            margin-bottom: 6px;
        }
        
        .review-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #999;
        }
        
        .btn-delete-review {
            color: var(--red);
            text-decoration: none;
            font-weight: 600;
        }
        
        .btn-delete-review:hover {
            text-decoration: underline;
        }
        
        .empty-review {
            text-align: center;
            padding: 40px 20px;
        }
        
        .empty-review .material-icons {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 10px;
        }
        
        .empty-review h3 {
            color: #999;
            margin-bottom: 5px;
        }
        
        .empty-review p {
            color: #bbb;
            font-size: 14px;
        }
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
                <?php else: ?>
                    <a href="<?= base_url('/user/dashboard') ?>">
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
        <a href="<?= base_url('/kuliner') ?>" class="back-link">
            <span class="material-icons">arrow_back</span>
            Kembali ke Daftar Kuliner
        </a>
        
        <div class="detail-card">
            <div class="detail-header">
                <span class="material-icons">
                    <?= $kuliner['kategori'] == 'Minuman' ? 'local_drink' : 'restaurant' ?>
                </span>
                <div>
                    <span class="category-badge">
                        <?= $kuliner['kategori'] ?>
                    </span>
                </div>
                <h1><?= $kuliner['nama'] ?></h1>
                <div class="rating-big">
                    <div class="stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="material-icons">
                                <?= $i <= round($avgRating) ? 'star' : 'star_border' ?>
                            </span>
                        <?php endfor; ?>
                    </div>
                    <span><?= $avgRating ?> (<?= $totalReview ?> review)</span>
                </div>
            </div>
            
            <div class="detail-body">
                <div class="info-row">
                    <span class="material-icons">location_on</span>
                    <span class="info-label">Alamat</span>
                    <span><?= $kuliner['alamat'] ?></span>
                </div>
                <div class="info-row">
                    <span class="material-icons">description</span>
                    <span class="info-label">Deskripsi</span>
                    <span><?= $kuliner['deskripsi'] ?: 'Belum ada deskripsi.' ?></span>
                </div>
                <div class="info-row">
                    <span class="material-icons">schedule</span>
                    <span class="info-label">Ditambahkan</span>
                    <span><?= date('d M Y', strtotime($kuliner['created_at'])) ?></span>
                </div>
            </div>
        </div>
        
        <div class="review-section">
            <h2>
                <span class="material-icons">rate_review</span>
                Review (<?= $totalReview ?>)
            </h2>
            
            <?php if (session()->get('id_user')): ?>
                <div class="review-form">
                    <h3>
                        <span class="material-icons">edit_note</span>
                        Tulis Review Kamu
                    </h3>
                    <form action="<?= base_url('/review/store') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="kuliner_id" value="<?= $kuliner['id'] ?>">
                        
                        <div class="form-group">
                            <label>
                                <span class="material-icons" style="font-size:18px;">star</span>
                                Rating
                            </label>
                            <div class="star-rating">
                                <input type="radio" id="star5" name="rating" value="5">
                                <label for="star5" class="material-icons">star</label>
                                <input type="radio" id="star4" name="rating" value="4">
                                <label for="star4" class="material-icons">star</label>
                                <input type="radio" id="star3" name="rating" value="3">
                                <label for="star3" class="material-icons">star</label>
                                <input type="radio" id="star2" name="rating" value="2">
                                <label for="star2" class="material-icons">star</label>
                                <input type="radio" id="star1" name="rating" value="1">
                                <label for="star1" class="material-icons">star</label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <span class="material-icons" style="font-size:18px;">comment</span>
                                Komentar
                            </label>
                            <textarea name="komentar" placeholder="Ceritakan pengalamanmu dengan kuliner ini..." required></textarea>
                        </div>
                        
                        <button type="submit" class="btn-submit">
                            <span class="material-icons">send</span>
                            Kirim Review
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="login-prompt">
                    <span class="material-icons">lock</span>
                    <p>Kamu harus <a href="<?= base_url('/login') ?>">Login</a> dulu untuk menulis review.</p>
                </div>
            <?php endif; ?>
            
            <?php if (empty($reviews)): ?>
                <div class="empty-review">
                    <span class="material-icons">rate_review</span>
                    <h3>Belum ada review</h3>
                    <p>Jadilah yang pertama memberikan review!</p>
                </div>
            <?php else: ?>
                <ul class="review-list">
                    <?php foreach ($reviews as $review): ?>
                        <li class="review-item">
                            <div class="review-avatar">
                                <?= strtoupper(substr($review['user_nama'], 0, 1)) ?>
                            </div>
                            <div class="review-content">
                                <div class="review-top">
                                    <span class="review-user"><?= $review['user_nama'] ?></span>
                                    <span class="review-stars">
                                        <?= str_repeat('★', $review['rating']) ?>
                                        <?= str_repeat('☆', 5 - $review['rating']) ?>
                                    </span>
                                </div>
                                <p class="review-text"><?= $review['komentar'] ?></p>
                                <div class="review-bottom">
                                    <span><?= date('d M Y H:i', strtotime($review['created_at'])) ?></span>
                                    <?php if (session()->get('role') === 'admin' || session()->get('id_user') == $review['user_id']): ?>
                                        <a href="<?= base_url('/review/delete/' . $review['id']) ?>" 
                                           class="btn-delete-review"
                                           onclick="return confirm('Hapus review ini?')">
                                            Hapus
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>