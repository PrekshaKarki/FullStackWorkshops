<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/helpers.php';

$search  = trim((string) ($_GET['q'] ?? ''));
$filter  = trim((string) ($_GET['filter'] ?? ''));
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];
if ($search !== '') {
    $where[] = 'CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'CourseLevel = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM w4_courses' . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil((int) $count->fetchColumn() / $perPage));
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare('SELECT * FROM w4_courses' . $whereSql
    . ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

page_header('My Courses');
?>
<form method="get" action="index.php" class="search-form">
    <input type="search" name="q" placeholder="Search" value="<?= e($search) ?>">
    <select name="filter">
        <option value="">All levels</option>
        <?php foreach (LEVELS as $level): ?>
            <option <?= $filter === $level ? 'selected' : '' ?>><?= e($level) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>

<section class="resource-grid">
    <?php if (!$rows): ?>
        <p>No records found.</p>
    <?php endif; ?>
    <?php foreach ($rows as $row): ?>
        <article class="card">
            <?php if (!empty($row['CourseImage'])): ?>
                <img src="uploads/<?= rawurlencode($row['CourseImage']) ?>" alt="">
            <?php endif; ?>
            <h3><?= e($row['CourseTitle']) ?></h3>
            <p><?= e($row['CourseDescription']) ?></p>
            <p><strong><?= e($row['CourseLevel']) ?></strong></p>
            <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
            <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
        </article>
    <?php endforeach; ?>
</section>

<p class="pages">
<?php
for ($i = 1; $i <= $totalPages; $i++) {
    $link = ['page' => $i];
    if ($search !== '') {
        $link['q'] = $search;
    }
    if ($filter !== '') {
        $link['filter'] = $filter;
    }
    echo '<a href="' . e('index.php?' . http_build_query($link)) . '">' . $i . '</a> ';
}
?>
</p>
<?php page_footer(); ?>