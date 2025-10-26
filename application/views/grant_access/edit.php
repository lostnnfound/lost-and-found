<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/edit.css') ?>">
    <title>Edit Report</title>
</head>

<body>
    <?php if (validation_errors()): ?>
        <div style="color:red;"><?= validation_errors(); ?></div>
    <?php endif; ?>

    <div class="overlay">
        <h2>Edit Report</h2>

        <form method="post" action="<?= site_url('grant_access/update/' . $report->id) ?>" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $report->id ?>">

            <label>Item Name</label>
            <input type="text" name="item_name" value="<?= $report->title ?>" required>

            <label>Type</label>
            <select name="type" required>
                <option value="Lost" <?= ($report->status == 'lost') ? 'selected' : '' ?>>Lost</option>
                <option value="Found" <?= ($report->status == 'found') ? 'selected' : '' ?>>Found</option>
            </select>

            <label>Date</label>
            <input type="date" name="date" value="<?= $report->date_happened ?>" required>

            <label>Location</label>
            <input type="text" name="location" value="<?= $report->location ?>" required>

            <label>Description</label>
            <textarea name="description" rows="3" required><?= $report->description ?></textarea>

            <label>Current Image</label><br>
            <?php if (!empty($report->image)): ?>
                <img src="<?= base_url('uploads/' . $report->image) ?>" alt="Current Image" width="100">
            <?php else: ?>
                <p>No image uploaded.</p>
            <?php endif; ?>

            <label>Attach New Image (optional)</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit">Update Report</button>
        </form>

        <a href="<?= site_url('grant_access') ?>">← Back to list</a>
    </div>
</body>

</html>