<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi - Admin Diswist</title>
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

        /* Sidebar Styles (Consistent) */
        .sidebar { width: 260px; background-color: var(--sidebar-bg); color: var(--text-white); padding: 20px; display: flex; flex-direction: column; position: fixed; height: 100%; z-index: 100; }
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

        .main-content { flex: 1; padding: 20px 40px; margin-left: 260px; }
        .header { margin-bottom: 20px; font-weight: 700; font-size: 24px; color: #1e293b; display: flex; align-items: center; gap: 10px; }
        .back-link { display: inline-flex; align-items: center; gap: 8px; color: #64748b; text-decoration: none; font-size: 14px; margin-bottom: 20px; font-weight: 500; }
        .back-link:hover { color: #2563eb; }
        
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .card-title { font-size: 16px; font-weight: 600; color: #0f172a; margin-bottom: 30px; display: flex; align-items: center; gap: 8px; padding-bottom: 20px; border-bottom: 1px solid #f1f5f9; }
        
        .detail-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { width: 200px; color: #64748b; font-weight: 500; font-size: 14px; }
        .detail-value { flex: 1; color: #1e293b; font-weight: 600; font-size: 14px; }
        
        .status-badge {
            padding: 5px 12px; border-radius: 20px; font-size: 12px; display: inline-block;
        }
        .status-success { background: #f0fdf4; color: #166534; }
        .status-pending { background: #fef2f2; color: #991b1b; }
        .status-warning { background: #fffbeb; color: #92400e; }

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
            <div class="user-info"><strong>Admin Diswist</strong><div>admin@diswist.com</div></div>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            Detail Transaksi
        </div>
        
        <a href="<?= site_url('admin/transaksi') ?>" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
        </a>

        <div class="card">
            <?php if($transaksi): ?>
                <div class="card-title">
                    <i class="far fa-file-alt"></i> 
                    ID Transaksi: #<?= $transaksi->id_detail ?>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Email User</div>
                    <div class="detail-value"><?= $transaksi->email ?></div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Tanggal Pesanan</div>
                    <div class="detail-value"><?= date('d F Y, H:i', strtotime($transaksi->tanggal_pesan)) ?> WIB</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Jumlah Tiket</div>
                    <div class="detail-value"><?= $transaksi->jumlah_tic ?> Tiket</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Total Pembayaran</div>
                    <div class="detail-value" style="font-size: 18px; color: #2563eb;">
                        Rp <?= number_format((float)$transaksi->harga, 0, ',', '.') ?>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <?php 
                        // Force Lunas
                        $status_badge = 'status-success'; 
                        $status_text = 'Lunas';
                        ?>
                        <span class="status-badge <?= $status_badge ?>"><?= $status_text ?></span>


                    </div>
                </div>
            
            <?php else: ?>
                <div style="text-align:center; padding: 40px; color: #64748b;">
                    <i class="fas fa-search" style="font-size: 40px; margin-bottom: 20px; opacity: 0.5;"></i>
                    <p>Data transaksi tidak ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
