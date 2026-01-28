<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi - Admin Diswist</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --sidebar-bg: #0f172a;
            --sidebar-active: #2563eb;
            --text-light: #94a3b8;
            --text-white: #ffffff;
            --bg-light: #f1f5f9;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; background-color: var(--bg-light); min-height: 100vh; }

        /* Sidebar Styles */
        .sidebar { width: 260px; background-color: var(--sidebar-bg); color: var(--text-white); padding: 20px; display: flex; flex-direction: column; position: fixed; height: 100%; }
        .brand { font-size: 20px; font-weight: 700; margin-bottom: 40px; display: flex; align-items: center; gap: 10px; }
        .brand span { color: var(--primary-color); }
        .menu-label { color: var(--text-light); font-size: 12px; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 1px; }
        .nav-item { display: block; padding: 12px 15px; color: var(--text-light); text-decoration: none; border-radius: 8px; margin-bottom: 5px; transition: 0.3s; display: flex; align-items: center; gap: 10px; }
        .nav-item:hover, .nav-item.active { background-color: var(--sidebar-active); color: white; }
        .nav-item i { width: 20px; }
        .user-profile { margin-top: auto; display: flex; align-items: center; gap: 10px; padding: 10px; background: rgba(255,255,255,0.1); border-radius: 10px; }
        .user-avatar { width: 35px; height: 35px; background: #cbd5e1; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #333; }
        .user-info div { font-size: 12px; color: var(--text-light); }
        .user-info strong { display: block; font-size: 14px; }

        /* Main Content */
        .main-content { flex: 1; padding: 20px 40px; margin-left: 260px; }
        .header { margin-bottom: 30px; background: white; padding: 15px 20px; border-radius: 10px; display: flex; align-items: center; font-weight: 600; font-size: 18px; color: #1e293b; }
        
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
        .card-header { margin-bottom: 30px; }
        .card-header h2 { font-size: 20px; color: #1e293b; font-weight: 700; margin-bottom: 5px; }
        .card-header p { color: var(--text-light); font-size: 14px; }

        /* Table */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: var(--text-light); font-weight: 600; font-size: 12px; text-transform: uppercase; padding-bottom: 20px; letter-spacing: 0.5px; }
        td { padding: 15px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #334155; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }

        .customer-cell { display: flex; align-items: center; gap: 10px; }
        .initial-circle { width: 30px; height: 30px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #64748b; }
        .price-text { font-weight: 700; color: #1e293b; }

        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; }
        .status-success { background: #f0fdf4; color: #166534; }
        .status-pending { background: #fef2f2; color: #991b1b; }
        .status-warning { background: #fffbeb; color: #92400e; }

        .btn-view { background: #eff6ff; color: #3b82f6; padding: 6px 16px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 500; transition: 0.2s; }
        .btn-view:hover { background: #dbeafe; }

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
            <a href="<?= site_url('admin/destinasi') ?>" class="nav-item">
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

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            Riwayat Transaksi
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Booking Masuk</h2>
                <p>Pantau semua transaksi pemesanan wisata yang masuk.</p>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th width="5%">NO.</th>
                        <th width="20%">USER / EMAIL</th>
                        <th width="15%">JML TIKET</th>
                        <th width="20%">WAKTU</th>
                        <th width="20%">TOTAL</th>
                        <th width="10%">STATUS</th>
                        <th width="10%">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($transaksi as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="customer-cell">
                                <div class="initial-circle"><?= strtoupper(substr($t->username, 0, 1)) ?></div>
                                <div>
                                    <div style="font-weight:600; font-size:13px;"><?= $t->username ?></div>
                                    <div style="font-size:11px; color:#64748b;"><?= $t->email ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="text-align:center;"><?= $t->jumlah_tic ?></td>
                        <td><?= date('Y-m-d H:i', strtotime($t->tanggal_pesan)) ?></td>
                        <td class="price-text">Rp <?= number_format((float)$t->harga, 0, ',', '.') ?></td>
                        <?php 
                        /* 
                        // Logic Status Asli (Disembunyikan)
                        if ($t->status == 0) { ... } 
                        */
                        // Force Lunas
                        $status_badge = 'status-success'; 
                        $status_text = 'Lunas';
                        ?>
                        <td><span class="status-badge <?= $status_badge ?>"><?= $status_text ?></span></td>
                        <td>
                            <a href="<?= site_url('admin/transaksi/detail/'.$t->id_detail) ?>" class="btn-view">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
