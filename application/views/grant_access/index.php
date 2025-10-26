<?php
// Flash messages
if ($this->session->flashdata('msg')) {
  echo '<div style="background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin:10px;">' . $this->session->flashdata('msg') . '</div>';
}
if ($this->session->flashdata('errmsg')) {
  echo '<div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;margin:10px;">' . $this->session->flashdata('errmsg') . '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url('assets/manage_report.css') ?>">
  <title>Lost and Found | Manage Reports</title>
</head>
<body>

<header>
  <h1>Lost and Found</h1>
  <nav class="nav-links">
    <a href="<?= site_url('dashboard') ?>">Dashboard</a>
    <a href="<?= site_url('grant_access') ?>">Report Items</a>
    <a href="#">Logout</a>
  </nav>
</header>

<div class="layout">
  <aside>
    <h2>Categories</h2>
    <ul>
      <li><a href="<?= site_url('grant_access?category=Lost') ?>">Lost Items</a></li>
      <li><a href="<?= site_url('grant_access?category=Found') ?>">Found Items</a></li>
      <li><a href="<?= site_url('grant_access?category=Claimed') ?>">Claimed Items</a></li>
    </ul>
  </aside>

  <main>
    <!-- ✅ Search Bar -->
    <form method="get" class="search-bar">
      <input type="text" name="search" placeholder="Search by title, description, or location..." value="<?= htmlspecialchars($this->input->get('search')) ?>">
      <button type="submit">Search</button>
    </form>

    <!-- ✅ Posts -->
    <?php if (!empty($reports)): ?>
      <?php foreach ($reports as $report): ?>
        <div class="post">
          <div class="post-header">
            <div class="avatar"></div>
            <div class="info">
              <strong>User <?= htmlspecialchars($report->user_id); ?></strong>
              <span><?= htmlspecialchars($report->date_happened); ?></span>
              <?php if (!empty($report->location)): ?>
                <div class="location"><?= htmlspecialchars($report->location); ?></div>
              <?php endif; ?>
            </div>
          </div>

          <div class="post-content">
            <strong><?= htmlspecialchars($report->title); ?></strong><br>
            <?= htmlspecialchars($report->description); ?>
            <?php if (!empty($report->image)): ?>
              <img src="<?= base_url('uploads/' . $report->image); ?>" alt="Item Image">
            <?php endif; ?>
          </div>

          <div class="post-footer">
            <div class="actions">
              <a href="<?= site_url('grant_access/update/' . $report->id); ?>" class="edit-btn">✏️ Edit</a>
              <a href="<?= site_url('grant_access/delete/' . $report->id); ?>" class="delete-btn" onclick="return confirm('Delete this post?');">🗑️ Delete</a>
            </div>
            <span class="status"><?= htmlspecialchars($report->status); ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center; color:#777; font-style:italic;">No posts found.</p>
    <?php endif; ?>
  </main>
</div>

<a href="<?= site_url('grant_access/add') ?>" class="report-btn">+ Report Item</a>

</body>
</html>
