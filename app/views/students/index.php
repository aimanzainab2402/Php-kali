<?php
$pageTitle = 'All Students';
require __DIR__ . '/../layout/header.php';
$messages = [
    'added' => 'Student added successfully.',
    'updated' => 'Student updated successfully.',
    'deleted' => 'Student deleted successfully.'
];
$success = $_GET['success'] ?? '';
?>
<section class="heading-row">
    <div>
        <h1>Students</h1>
        <p class="muted">Add, view, update and delete student records.</p>
    </div>
    <a class="button" href="index.php?action=create">+ Add Student</a>
</section>

<?php if (isset($messages[$success])): ?>
    <div class="notice"><?= htmlspecialchars($messages[$success]) ?></div>
<?php endif; ?>

<div class="panel">
<?php if (!$students): ?>
    <p>No student records yet. Select <strong>Add Student</strong> to create the first record.</p>
<?php else: ?>
<table>
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($students as $student): ?>
        <tr>
            <td><?= (int)$student['id'] ?></td>
            <td><?= htmlspecialchars($student['name']) ?></td>
            <td><?= htmlspecialchars($student['email']) ?></td>
            <td><?= htmlspecialchars($student['phone'] ?? '') ?></td>
            <td><?= htmlspecialchars($student['course']) ?></td>
            <td class="actions">
                <a class="small-button" href="index.php?action=edit&id=<?= (int)$student['id'] ?>">Edit</a>
                <form method="post" action="index.php?action=delete" onsubmit="return confirm('Delete this student?');">
                    <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
                    <button class="small-button danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
