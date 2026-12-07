<?php require __DIR__ . '/../layout/header.php'; ?>
<h1><?= htmlspecialchars($pageTitle) ?></h1>
<p class="muted">Complete the fields below, then select Save Student.</p>

<?php if ($errors): ?>
    <div class="error"><strong>Please fix the following:</strong>
        <ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form class="panel form-panel" method="post">
    <label>Student name <span>*</span>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name'] ?? '') ?>" required>
    </label>
    <label>Email address <span>*</span>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email'] ?? '') ?>" required>
    </label>
    <label>Phone number
        <input type="text" name="phone" value="<?= htmlspecialchars($student['phone'] ?? '') ?>">
    </label>
    <label>Course / Department <span>*</span>
        <input type="text" name="course" placeholder="e.g. BS Information Technology" value="<?= htmlspecialchars($student['course'] ?? '') ?>" required>
    </label>
    <div class="form-actions">
        <button class="button" type="submit">Save Student</button>
        <a class="cancel" href="index.php">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>
