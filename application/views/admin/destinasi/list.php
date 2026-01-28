<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Destinasi Wisata - Admin Diswist</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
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
        .user-avatar {
            width: 35px;
            height: 35px;
            background: #cbd5e1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #333;
        }
        .user-info div { font-size: 12px; color: var(--text-light); }
        .user-info strong { display: block; font-size: 14px; }


        .main-content {
            flex: 1;
            padding: 20px 40px;
            margin-left: 260px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            position: relative;
            margin-top: 20px;
        }

        .card-header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        
        .card-header-text h2 {
            font-size: 20px;
            color: #0f172a; 
            font-weight: 700;
            margin-bottom: 5px;
        }
        .card-header-text p {
            color: var(--text-light);
            font-size: 14px;
        }

        .btn-add {
            background-color: #2563eb;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: 0.2s;
        }
        .btn-add:hover { background-color: #1d4ed8; }

   
        table { width: 100%; border-collapse: collapse; }
        
        th { 
            text-align: left; 
            color: var(--text-light); 
            font-weight: 700; 
            font-size: 11px; 
            text-transform: uppercase; 
            padding-bottom: 20px; 
            letter-spacing: 0.8px; 
        }
        
        td { 
            padding: 20px 0; 
            border-bottom: 1px solid #f1f5f9; 
            font-size: 14px; 
            color: #0f172a; 
            vertical-align: middle;
            font-weight: 600; 
        }
        
        tr:last-child td { border-bottom: none; }

        .preview-img {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            background-color: #e2e8f0;
        }
        
        .destinasi-name { 
            font-weight: 700; 
            color: #0f172a; 
            font-size: 15px;
        }
        
        .location-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-weight: 400;
            font-size: 14px;
        }
        
        .time-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-weight: 400;
            font-size: 14px;
        }

       
        .action-cell {
            display: flex;
            gap: 10px;
        }
        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            text-decoration: none;
        }
        .btn-edit {
            background: #eff6ff;
            color: #3b82f6;
        }
        .btn-edit:hover { background: #dbeafe; }

        .btn-delete {
            background: #fef2f2;
            color: #ef4444;
        }
        .btn-delete:hover { background: #fee2e2; }

    </style>
</head>
<body>

    <!-- Sidebar -->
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
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <div class="card">
            <div class="card-header">
                <div class="card-header-text">
                    <h2>Daftar Destinasi</h2>
                    <p>Manajemen konten destinasi wisata nusantara.</p>
                </div>
                <a href="<?= site_url('admin/destinasi/create') ?>" class="btn-add">
                    <i class="fas fa-plus"></i> Tambah Data
                </a>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th width="5%">NO.</th>
                        <th width="15%">PREVIEW</th>
                        <th width="20%">NAMA TEMPAT</th>
                        <th width="30%">LOKASI</th>
                        <th width="20%">JAM BUKA</th>
                        <th width="10%">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($destinasi as $d): ?>
                    <tr>
                        <td style="color:#64748b; font-weight:400;"><?= $no++ ?></td>
                        <td>
                            <?php 
                                $img_src = '';
                                if ($d->gambar) {
                                    if (filter_var($d->gambar, FILTER_VALIDATE_URL)) {
                                        $img_src = $d->gambar;
                                    } else {
                                        $img_src = base_url('gambar/' . $d->gambar);
                                    }
                                }
                            ?>
                            <?php if($img_src): ?>
                                <img src="<?= $img_src ?>" alt="Preview" class="preview-img">
                            <?php else: ?>
                                <div class="preview-img" style="display:flex;align-items:center;justify-content:center;font-size:10px;color:#94a3b8;">No Image</div>
                            <?php endif; ?>
                        </td>
                        <td class="destinasi-name"><?= $d->nama_wisata ?></td>
                        <td>
                            <div class="location-info">
                                <i class="fas fa-map-marker-alt" style="color:#94a3b8;"></i>
                                <?= $d->lokasi ?>
                            </div>
                        </td>
                        <td>
                            <div class="time-info">
                                <i class="fas fa-clock" style="color:#94a3b8;"></i>
                                <?= isset($d->jam_op) ? $d->jam_op : '-' ?>
                            </div>
                        </td>
                        <td>
                            <div class="action-cell">
                                <a href="<?= site_url('admin/destinasi/edit/'.$d->id_wisata) ?>" class="btn-action btn-edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <a href="<?= site_url('admin/destinasi/delete/'.$d->id_wisata) ?>" class="btn-action btn-delete" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
