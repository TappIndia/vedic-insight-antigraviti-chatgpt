<?php
$userName = $user['name'] ?? 'User';
$roleName = $role['name'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | VedicInsight</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f5f1;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #28231f;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 16px;
        }

        .brand {
            color: #e7ad60;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #d8d1c8;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #493a2c;
            color: #fff;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: #fff;
            border-radius: 12px;
            padding: 18px 22px;
            margin-bottom: 28px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .dashboard-card {
            background: #fff;
            border: 0;
            border-radius: 12px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card-label {
            color: #777;
            font-size: 14px;
        }

        .card-value {
            font-size: 27px;
            font-weight: 700;
            color: #9a5b16;
        }

        .section-card {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .btn-logout {
            background: #9a5b16;
            color: #fff;
            border: 0;
        }

        .btn-logout:hover {
            background: #78440f;
            color: #fff;
        }

        @media (max-width: 767px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }

            .brand {
                margin-bottom: 15px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">VedicInsight</div>

    <nav>
        <a href="<?= site_url('dashboard') ?>" class="active">Dashboard</a>
        <?php if ((new \App\Libraries\AuthService())->hasPermission('View Users')): ?>
            <a href="<?= site_url('users') ?>">User Management</a>
        <?php endif; ?>
        <a href="#">Services</a>
        <a href="#">Bookings</a>
        <a href="#">Customers</a>
        <a href="#">Astrologers</a>
        <a href="#">Payments</a>
        <a href="#">Reports</a>
        <a href="#">Settings</a>
    </nav>

    <hr class="border-secondary">

    <div class="small text-secondary mb-2">ACCOUNT</div>
    <div class="text-white fw-semibold"><?= esc($userName) ?></div>
    <div class="small text-secondary mb-3"><?= esc($roleName) ?></div>

    <form action="<?= site_url('logout') ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-logout btn-sm w-100">
            Logout
        </button>
    </form>
</aside>

<main class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="mb-1">Dashboard</h5>
            <small class="text-muted">Welcome to your VedicInsight control panel.</small>
        </div>

        <div class="text-end">
            <div class="fw-semibold"><?= esc($userName) ?></div>
            <small class="text-muted"><?= esc($roleName) ?></small>
        </div>
    </div>

    <div class="mb-4">
        <h4>Welcome, <?= esc($userName) ?>!</h4>
        <p class="text-muted">Here's an overview of your platform.</p>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-card">
                <div class="card-label">Total Customers</div>
                <div class="card-value">—</div>
                <small class="text-muted">Coming soon</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-card">
                <div class="card-label">Total Bookings</div>
                <div class="card-value">—</div>
                <small class="text-muted">Coming soon</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-card">
                <div class="card-label">Total Revenue</div>
                <div class="card-value">—</div>
                <small class="text-muted">Coming soon</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-card">
                <div class="card-label">Active Services</div>
                <div class="card-value">—</div>
                <small class="text-muted">Coming soon</small>
            </div>
        </div>

    </div>

    <div class="section-card">
        <h5 class="mb-3">Recent Activity</h5>
        <div class="text-center py-5">
            <h6 class="text-muted">No activity to display yet</h6>
            <p class="text-muted small mb-0">
                Customer bookings, payments and other activities will appear here.
            </p>
        </div>
    </div>

    <footer class="text-center text-muted small mt-4">
        &copy; <?= date('Y') ?> VedicInsight. All rights reserved.
    </footer>

</main>

</body>
</html>