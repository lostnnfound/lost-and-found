<?php
// Flash messages
if ($this->session->flashdata('msg')) {
    echo '<div style="padding:10px; background:#d4edda; color:#155724; border-radius:5px; margin:10px;">'
        . $this->session->flashdata('msg') . '</div>';
}
if ($this->session->flashdata('errmsg')) {
    echo '<div style="padding:10px; background:#f8d7da; color:#721c24; border-radius:5px; margin:10px;">'
        . $this->session->flashdata('errmsg') . '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="<?= base_url('assets/index.css') ?>">
    <title>Admin Dashboard | Lost and Found System</title>
</head>

<body>

    <header>
        <h1>Admin Dashboard</h1>
        <nav class="nav-links">
            <a href="<?= site_url('AdminDashboard') ?>">Dashboard</a>
            <a href="<?= site_url('AdminDashboard/manage_users') ?>">Manage Users</a>
            <a href="<?= site_url('AdminDashboard/manage_reports') ?>">Manage Reports</a>
            <a href="<?= site_url('auth/logout') ?>">Logout</a>
        </nav>
    </header>

    <main>
        <div class="user-info">
            Logged in as: <strong><?= htmlspecialchars($this->session->userdata('username')) ?></strong> (Admin)
        </div>

        <h2 class="dashboard-title">System Overview</h2>

        <div class="cards">
            <div class="card">
                <h2><?= isset($user_count) ? $user_count : 0 ?></h2>
                <p>Total Users</p>
            </div>
            <div class="card">
                <h2><?= isset($report_count) ? $report_count : 0 ?></h2>
                <p>Total Reports</p>
            </div>
            <div class="card">
                <h2><?= isset($claimed_count) ? $claimed_count : 0 ?></h2>
                <p>Claimed Items</p>
            </div>
        </div>

        <h3 style="margin-top:40px; color:#1e90ff;">Pending Reports</h3>
        <?php if (!empty($pending_reports)) : ?>
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Reported By</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending_reports as $report): ?>
                        <tr>
                            <td><?= htmlspecialchars($report->title) ?></td>
                            <td><?= htmlspecialchars($report->username) ?></td>
                            <td><?= htmlspecialchars($report->status) ?></td>
                            <td>
                                <a href="<?= site_url('AdminDashboard/update_status/' . $report->id . '/claimed') ?>">Mark as Claimed</a> |
                                <a href="<?= site_url('AdminDashboard/update_status/' . $report->id . '/lost') ?>">Mark as Lost</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <div class="no-reports">No pending reports.</div>
        <?php endif; ?>
    </main>

    <footer>
        &copy; <?= date('Y') ?> Lost and Found Management System. Admin Panel.
    </footer>

</body>

</html>
