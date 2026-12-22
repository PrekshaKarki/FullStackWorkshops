<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/helpers.php';

$values = ['title' => '', 'description' => '', 'level' => 'Beginner'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = read_course_form();
    $image = save_upload($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO w4_courses (CourseTitle, CourseDescription, CourseLevel, CourseImage)
                 VALUES (:title, :description, :level, :image)'
            );
            $stmt->execute($values + ['image' => $image]);
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            delete_upload($image);
            error_log($ex->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

page_header('Add Course');
course_form($values, $errors, 'Add');
page_footer();