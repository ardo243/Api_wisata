<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
</head>
<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <section class="content p-4">
        <h1>Dashboard Admin</h1>
        <hr>

        <p>Selamat datang, <b><?= $admin_name ?></b></p>

        <ul>
            <li>Total Wisata: <?= $wisata ?></li>
            <li>Total Admin: <?= $admin ?></li>
            <li>Total User: <?= $users_count ?></li>
            <li>Total Booking: <?= $bookings_count ?></li>
        </ul>
    </section>

</div>

</body>
</html>
