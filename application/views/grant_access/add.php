<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url('assets/add.css') ?>">
  <title>Report Lost or Found</title>
</head>

<body>
  <?php
  if (validation_errors()) {
    echo validation_errors();
  }
  ?>

  <div class="overlay">
    <h2>Report Lost or Found Item</h2>
    <form method="post" action="<?= site_url('grant_access/add') ?>" enctype="multipart/form-data">
      <label>Item Name</label>
      <input type="text" name="item_name" required>

      <label>Type</label>
      <select name="type" required>
        <option value="Lost">Lost</option>
        <option value="Found">Found</option>
      </select>

      <label>Date</label>
      <input type="date" name="date" required>

      <label>Location</label>
      <input type="text" name="location" required>

      <label>Description</label>
      <textarea name="description" rows="3" required></textarea>

      <label>Attach Image</label>
      <input type="file" name="image" accept="image/*">

      <button type="submit">Submit Report</button>
    </form>
    <a href="<?= site_url('grant_access') ?>">← Back to list</a>
  </div>

</body>

</html>