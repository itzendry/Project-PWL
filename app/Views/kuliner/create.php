<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Admin</title>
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
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
        }
        
        .header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }
        
        .header .material-icons {
            font-size: 36px;
            color: var(--orange);
        }
        
        .header h1 {
            color: var(--dark);
            font-size: 24px;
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
        
        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            background: var(--gray);
            transition: all 0.3s ease;
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--orange);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(230,80,27,0.1);
        }
        
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }
        
        .btn-save {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, var(--red), var(--orange));
            color: var(--white);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230,80,27,0.4);
        }
        
        .btn-back {
            padding: 14px 24px;
            background: #e1e5e9;
            color: var(--dark);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background: #d1d5db;
        }
        
        .errors-list {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .errors-list p {
            font-weight: 600;
            color: var(--red);
            margin-bottom: 8px;
        }
        
        .errors-list ul {
            list-style: none;
            padding: 0;
        }
        
        .errors-list li {
            color: var(--deep-red);
            font-size: 13px;
            padding: 3px 0;
            padding-left: 15px;
            position: relative;
        }
        
        .errors-list li::before {
            content: "\2022";
            position: absolute;
            left: 0;
            color: var(--orange);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="material-icons">add_circle</span>
            <h1>Tambah Kuliner Baru</h1>
        </div>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="errors-list">
                <p>Mohon perbaiki kesalahan berikut:</p>
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form action="<?= base_url('/admin/kuliner/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="nama">
                    <span class="material-icons">restaurant</span>
                    Nama Kuliner
                </label>
                <input type="text" id="nama" name="nama" 
                       value="<?= old('nama') ?>" 
                       placeholder="Contoh: Bakso Pak Kumis" required>
            </div>
            
            <div class="form-group">
                <label for="kategori">
                    <span class="material-icons">category</span>
                    Kategori
                </label>
            <select id="kategori" name="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="Makanan" <?= old('kategori') == 'Makanan' ? 'selected' : '' ?>>Makanan</option>
                <option value="Minuman" <?= old('kategori') == 'Minuman' ? 'selected' : '' ?>>Minuman</option>
             </select>
            </div>
            
            <div class="form-group">
                <label for="alamat">
                    <span class="material-icons">location_on</span>
                    Alamat
                </label>
                <input type="text" id="alamat" name="alamat" 
                       value="<?= old('alamat') ?>" 
                       placeholder="Contoh: Jl. Merdeka No. 45, Jakarta" required>
            </div>
            
            <div class="form-group">
                <label for="deskripsi">
                    <span class="material-icons">description</span>
                    Deskripsi
                </label>
                <textarea id="deskripsi" name="deskripsi" 
                          placeholder="Deskripsikan kuliner ini..."><?= old('deskripsi') ?></textarea>
            </div>
            
            <div class="btn-group">
                <a href="<?= base_url('/kuliner') ?>" class="btn-back">
                    <span class="material-icons">arrow_back</span>
                    Batal
                </a>
                <button type="submit" class="btn-save">
                    <span class="material-icons">save</span>
                    Simpan Kuliner
                </button>
            </div>
        </form>
    </div>
</body>
</html>