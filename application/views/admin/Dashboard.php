<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Diswist Admin Dashboard</title>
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

        /* Sidebar */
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

        .nav blockquote {
             margin: 0;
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

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px 40px;
            margin-left: 260px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logout-btn {
            color: #ef4444;
            text-decoration: none;
            border: 1px solid #ef4444;
            padding: 6px 16px;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }
        .logout-btn:hover { background: #ef4444; color: white; }

        /* Banner */
        .banner {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        }
        .banner h2 { font-size: 28px; margin-bottom: 10px; }
        .banner p { opacity: 0.9; }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-info span { display: block; color: var(--text-light); font-size: 14px; margin-bottom: 5px; }
        .stat-info h3 { font-size: 24px; color: #1e293b; }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .bg-blue { background: #eff6ff; color: #3b82f6; } /* Wisata */
        .bg-purple { background: #f3e8ff; color: #a855f7; } /* Admin (purple to match layout) */
        .bg-orange { background: #fff7ed; color: #f97316; } /* Admin icon usually */
        .bg-pink { background: #fdf2f8; color: #ec4899; } /* Users */
        .bg-green { background: #f0fdf4; color: #22c55e; } /* Booking */

        /* Table */
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        .table-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .table-header h3 { font-size: 18px; color: #1e293b; }
        .view-all { color: var(--primary-color); text-decoration: none; font-size: 14px; font-weight: 500; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: var(--text-light); font-weight: 500; font-size: 12px; text-transform: uppercase; padding-bottom: 15px; }
        td { padding: 15px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #334155; }
        td:last-child { border-bottom: none; }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-success { background: #f0fdf4; color: #166534; }
        .status-pending { background: #fef2f2; color: #991b1b; }
        .status-warning { background: #fffbeb; color: #92400e; }

        .customer-cell { display: flex; align-items: center; gap: 10px; }
        .initial-circle {
            width: 30px; height: 30px; background: #e2e8f0; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 12px; color: #64748b;
        }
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
            <a href="<?= site_url('admin/dashboard') ?>" class="nav-item active">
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
        <!-- Header -->
        <div class="header">
            <h3>Dashboard Overview</h3>
            <a href="<?= site_url('admin/login/logout') ?>" class="logout-btn">Logout</a>
        </div>

        <!-- Banner -->
        <div class="banner">
            <h2>Selamat Datang, <?= $admin_name ?>! 👋</h2>
            <p>Semoga hari Anda menyenangkan. Berikut adalah ringkasan performa platform Diswist hari ini.</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <span>Total Wisata</span>
                    <h3><?= $wisata ?></h3>
                </div>
                <div class="stat-icon bg-blue">🗺️</div>
            </div>
            
            <!-- Excluded Total Artikel as requested -->
            
            <div class="stat-card">
                <div class="stat-info">
                    <span>Total Admin</span>
                    <h3><?= $admin ?></h3>
                </div>
                <div class="stat-icon bg-orange">👥</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Total Pengguna</span>
                    <h3><?= $users_count ?></h3>
                </div>
                <div class="stat-icon bg-pink">👤</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Booking Masuk</span>
                    <h3><?= $bookings_count ?></h3>
                </div>
                <div class="stat-icon bg-green">🎟️</div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="table-container">
            <div class="table-header">
                <h3>Booking Terbaru</h3>
                <a href="<?= site_url('admin/transaksi') ?>" class="view-all">Lihat Semua</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>NAMA CUSTOMER</th>
                        <th>EMAIL</th>
                        <th>WAKTU</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($bookings)): ?>
                        <?php foreach(array_slice($bookings, 0, 5) as $b): ?>
                        <tr>
                            <td>
                                <div class="customer-cell">
                                    <div class="initial-circle"><?= strtoupper(substr($b->username, 0, 1)) ?></div>
                                    <span style="font-weight: 500;"><?= $b->username ?></span>
                                </div>
                            </td>
                            <td><?= $b->email ?></td>
                            <td><?= date('Y-m-d', strtotime($b->tanggal_pesan)) ?></td>
                            <td style="font-weight: bold;">Rp <?= number_format((float)$b->harga, 0, ',', '.') ?></td>
                            <?php 
                            // Force Lunas
                            $status_badge = 'status-success'; 
                            $status_text = 'Lunas';
                            ?>
                            <td><span class="status-badge <?= $status_badge ?>"><?= $status_text ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">Belum ada booking.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
