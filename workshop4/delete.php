<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/helpers.php';

$course = find_course($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM w4_courses WHERE CourseID = :id');
        $stmt->execute(['id' => $course['CourseID']]);
        delete_upload($course['CourseImage']);
        header('Location: index.php');
        exit;
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = 'This record could not be deleted.';
    }
}

page_header('Delete Course');
?>
<?php if ($error): ?>
    <p class="errors"><?= e($error) ?></p>
<?php endif; ?>
<p>Are you sure you want to delete <strong><?= e($course['CourseTitle']) ?></strong>?</p>
<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>
<?php page_footer(); ?>