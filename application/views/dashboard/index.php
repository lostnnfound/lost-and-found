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
    <title>User Dashboard | Lost and Found System</title>

</head>

<body>

    <header>
        <h1>Lost and Found Management System</h1>
        <nav class="nav-links">
            <a href="<?= site_url('Dashboard') ?>">Dashboard</a>
            <a href="<?= site_url('Grant_access') ?>">Report Items</a>
            <a href="<?= site_url('auth/logout') ?>">Logout</a>
        </nav>
    </header>

    <main>
        <div class="user-info">
            Welcome back,
            <strong><?= htmlspecialchars($this->session->userdata('username') ?? 'User'); ?></strong>!
        </div>

        <h2 class="dashboard-title">Dashboard Overview</h2>

        <div class="cards">
            <div class="card">
                <h2><?= isset($lost_count) ? $lost_count : 0 ?></h2>
                <p>Lost Reports</p>
            </div>
            <div class="card">
                <h2><?= isset($found_count) ? $found_count : 0 ?></h2>
                <p>Found Reports</p>
            </div>
            <div class="card">
                <h2><?= isset($claimed_count) ? $claimed_count : 0 ?></h2>
                <p>Claimed Items</p>
            </div>
        </div>

        <h3>Quick Actions</h3>
        <div class="quick-links">
            <a href="<?= site_url('Grant_access/add') ?>">➕ Report Lost/Found Item</a>
            <a href="<?= site_url('Grant_access') ?>">📋 Manage My Reports</a>
            <a href="<?= site_url('Dashboard/statistics') ?>">📊 View Statistics</a>
        </div>

        <h3 style="margin-top:40px; color:#1e90ff;">Recent Reports</h3>
        <?php if (!empty($recent_reports)) : ?>
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Status</th>
                        <th>Date Reported</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_reports as $report): ?>
                        <tr>
                            <td><?= htmlspecialchars($report->title) ?></td>
                            <td style="text-transform:capitalize;">
                                <?= htmlspecialchars($report->status) ?>
                            </td>
                            <td><?= date('M d, Y h:i A', strtotime($report->created_at)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <div class="no-reports">No reports found yet.</div>
        <?php endif; ?>
    </main>

    <footer>
        &copy; <?= date('Y') ?> Lost and Found Management System. All Rights Reserved.
    </footer>

</body>

</html>