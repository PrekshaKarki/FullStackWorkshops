<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/helpers.php';

$course = find_course($pdo);
$values = [
    'title'       => $course['CourseTitle'],
    'description' => (string) $course['CourseDescription'],
    'level'       => $course['CourseLevel'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = read_course_form();
    $image = save_upload($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE w4_courses
                 SET CourseTitle = :title, CourseDescription = :description,
                     CourseLevel = :level, CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute($values + ['image' => $image, 'id' => $course['CourseID']]);
            if ($image !== null) {
                delete_upload($course['CourseImage']);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            delete_upload($image);
            error_log($ex->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

page_header('Edit Course');
course_form($values, $errors, 'Save changes');
page_footer();