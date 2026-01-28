<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($destinasi) ? 'Edit' : 'Tambah' ?> Destinasi Wisata</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --sidebar-bg: #0f172a;
            --sidebar-active: #2563eb;
            --text-light: #94a3b8;
            --text-white: #ffffff;
            --bg-light: #f1f5f9;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            background-color: var(--bg-light);
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: var(--text-white);
            padding: 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100%;
            z-index: 100;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand span { color: var(--primary-color); }

        .menu-label {
            color: var(--text-light);
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        
        .nav-item {
            display: block;
            padding: 12px 15px;
            color: var(--text-light);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-item:hover, .nav-item.active {
            background-color: var(--sidebar-active);
            color: white;
        }

        .nav-item i { width: 20px; }

        .user-profile {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }
         .user-avatar { width: 35px; height: 35px; background: #cbd5e1; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #333; }
        .user-info div { font-size: 12px; color: var(--text-light); }
        .user-info strong { display: block; font-size: 14px; }
        .main-content {
            flex: 1;
            padding: 20px 40px;
            margin-left: 260px;
        }

        .header {
            margin-bottom: 20px;
            font-weight: 700;
            font-size: 24px;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .back-link:hover { color: #2563eb; }

        .card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
        }
        .card-title i { color: #2563eb; }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            color: #334155;
            transition: 0.2s;
            margin-bottom: 20px;
        }
        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

      
        .image-upload-area {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            align-items: stretch;
        }

        .current-image {
            width: 180px;
            height: 120px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
        }
        .current-image img { width: 100%; height: 100%; object-fit: cover; }

        .upload-placeholder {
            flex-grow: 1;
            border: 2px dashed #e2e8f0;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            cursor: pointer;
            transition: 0.2s;
            background: #fafafa;
            position: relative;
        }
        .upload-placeholder:hover { border-color: #3b82f6; background: #eff6ff; }
        
        .upload-label { text-align: center; font-size: 12px; pointer-events: none; }

        .file-input-hidden {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            top: 0;
            left: 0;
        }

        .btn-submit {
            background: #2563eb;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            transition: 0.2s;
        }
        .btn-submit:hover { background: #1d4ed8; }

    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <div style="background:var(--primary-color); width:30px; height:30px; border-radius:8px; display:flex; align-items:center; justify-content:center; color:white;">D</div>
            DiswistAdmin
        </div>

        <div class="menu-label">Menu</div>
        <nav class="nav">
            <a href="<?= site_url('admin/dashboard') ?>" class="nav-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= site_url('admin/user') ?>" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Data User</span>
            </a>
            <a href="<?= site_url('admin/destinasi') ?>" class="nav-item active">
                <i class="fas fa-map-marked-alt"></i>
                <span>Destinasi Wisata</span>
            </a>
            <a href="<?= site_url('admin/kuliner') ?>" class="nav-item">
                <i class="fas fa-utensils"></i>
                <span>Kuliner</span>
            </a>
            <a href="<?= site_url('admin/paket') ?>" class="nav-item">
                <i class="fas fa-box"></i>
                <span>Paket Wisata</span>
            </a>
        </nav>

        <div class="user-profile">
            <div class="user-avatar">A</div>
            <div class="user-info">
                <strong>Admin Diswist</strong>
                <div>admin@diswist.com</div>
                <a href="<?= site_url('admin/login/logout') ?>" style="color: #ef4444; font-size: 11px; text-decoration: none; display: block; margin-top: 2px;">Logout</a>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <?= isset($destinasi) ? 'Edit Destinasi Wisata' : 'Tambah Destinasi Wisata' ?>
        </div>
        
        <a href="<?= site_url('admin/destinasi') ?>" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>

        <div class="card">
            <div class="card-title">
                <i class="far fa-edit"></i> 
                <?= isset($destinasi) ? 'Ubah Data Destinasi' : 'Tambah Data Destinasi' ?>
            </div>

            <?php $url = isset($destinasi) ? 'admin/destinasi/update/'.$destinasi->id_wisata : 'admin/destinasi/store'; ?>
            <form action="<?= site_url($url) ?>" method="post" enctype="multipart/form-data">
                
                <label class="form-label">Nama Destinasi</label>
                <input type="text" name="nama_wisata" class="form-control" value="<?= isset($destinasi) ? $destinasi->nama_wisata : '' ?>" placeholder="Contoh: Pantai Parangtritis" required>

                <label class="form-label">Lokasi / Alamat</label>
                <input type="text" name="lokasi" class="form-control" value="<?= isset($destinasi) ? $destinasi->lokasi : '' ?>" placeholder="Contoh: Bantul, Yogyakarta" required>

                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" placeholder="Tuliskan deskripsi singkat tentang destinasi ini..."><?= isset($destinasi) ? $destinasi->deskripsi : '' ?></textarea>
                
                <div style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <label class="form-label">Jam Operasional</label>
                        <input type="text" name="jam_op" class="form-control" value="<?= isset($destinasi) ? $destinasi->jam_op : '' ?>" placeholder="Contoh: 08.00 - 17.00 WIB" required>
                    </div>
                    <div style="flex: 1;">
                        <label class="form-label">Harga Masuk</label>
                        <input type="text" name="harga_masuk" class="form-control" value="<?= isset($destinasi) ? $destinasi->harga_masuk : '' ?>" placeholder="Contoh: 10000" required>
                    </div>
                </div>

                <label class="form-label">Foto Sampul (Hero)</label>
                
                <div class="image-upload-area">
                    <?php 
                        $img_val = isset($destinasi) ? $destinasi->gambar : ''; 
                        $img_src = '';
                        if($img_val) {
                            $img_src = filter_var($img_val, FILTER_VALIDATE_URL) ? $img_val : base_url('gambar/'.$img_val);
                        }
                    ?>
                    
                    <?php if($img_src): ?>
                    <div class="current-image">
                        <img src="<?= $img_src ?>" alt="Current">
                    </div>

                    <input type="hidden" name="old_gambar" value="<?= $img_val ?>">
                    <?php endif; ?>

                    <div class="upload-placeholder">

                       <input type="file" name="gambar_file" class="file-input-hidden" accept="image/*" onchange="updateFileName(this)">
                       
                       <div id="upload-label-container" style="text-align:center;">
                           <span class="upload-label" style="color:#64748b;">
                               <i class="fas fa-cloud-upload-alt" style="font-size:24px; display:block; margin-bottom:5px;"></i>
                               Klik atau tarik file gambar di sini
                           </span>
                           <div id="file-name-display" style="font-size:12px; color:#2563eb; margin-top:5px; font-weight:600;"></div>
                       </div>
                    </div>
                </div>



                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <script>
        function updateFileName(input) {
            const display = document.getElementById('file-name-display');
            if (input.files && input.files.length > 0) {
                display.innerText = "File terpilih: " + input.files[0].name;
            } else {
                display.innerText = "";
            }
        }
    </script>
</body>
</html>
