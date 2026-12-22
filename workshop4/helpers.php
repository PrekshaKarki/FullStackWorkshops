<?php
const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function page_header(string $title): void
{
    ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="crud.css">
</head>
<body>
<header>
    <nav>
        <ul>
            <li><a href="index.php">Courses</a></li>
            <li><a href="add.php">Add Course</a></li>
        </ul>
    </nav>
</header>
<main class="crud">
    <h1><?= e($title) ?></h1>
<?php
}

function page_footer(): void
{
    echo "</main>\n<footer><p>My Courses</p></footer>\n</body>\n</html>\n";
}

// Returns [$values, $errors] from the submitted form.
function read_course_form(): array
{
    $v = [
        'title'       => trim((string) ($_POST['title'] ?? '')),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'level'       => (string) ($_POST['level'] ?? ''),
    ];
    $errors = [];
    // An upload larger than the server's post limit arrives with an empty $_POST.
    if (!$_POST) {
        $errors[] = 'The upload was too large (maximum 2 MB).';
        return [$v, $errors];
    }
    if ($v['title'] === '' || mb_strlen($v['title']) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if (mb_strlen($v['description']) > 500) {
        $errors[] = 'Description can be at most 500 characters.';
    }
    if (!in_array($v['level'], LEVELS, true)) {
        $errors[] = 'Please choose a level.';
    }
    return [$v, $errors];
}

// Returns the new file name, or null if no file was saved.
function save_upload(array &$errors): ?string
{
    $file = $_FILES['file'] ?? null;
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
        || $file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }
    if ($errors) {
        return null;   // other fields are invalid, so don't keep the file
    }
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }
    return $name;
}

function delete_upload(?string $name): void
{
    if ($name) {
        $path = __DIR__ . '/uploads/' . basename($name);
        if (is_file($path)) {
            unlink($path);
        }
    }
}

function course_form(array $v, array $errors, string $button): void
{
    if ($errors) {
        echo '<ul class="errors">';
        foreach ($errors as $error) {
            echo '<li>' . e($error) . '</li>';
        }
        echo '</ul>';
    }
    ?>
    <form method="post" enctype="multipart/form-data" class="course-form">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= e($v['title']) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= e($v['description']) ?></textarea>

        <label for="level">Level</label>
        <select id="level" name="level">
            <?php foreach (LEVELS as $level): ?>
                <option <?= $v['level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

        <button type="submit"><?= e($button) ?></button>
    </form>
    <?php
}

// Loads the course named by ?id= or stops.
function find_course(PDO $pdo): array
{
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        header('Location: index.php');
        exit;
    }
    $stmt = $pdo->prepare('SELECT * FROM w4_courses WHERE CourseID = :id');
    $stmt->execute(['id' => $id]);
    $course = $stmt->fetch();
    if (!$course) {
        exit('Record not found.');
    }
    return $course;
}