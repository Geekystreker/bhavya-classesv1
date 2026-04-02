<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../includes/content.php';
admin_require_login();

$status = '';
$error = '';
$q = sanitize_text((string) ($_GET['q'] ?? ''), 80);
$page = max(1, (int) ($_GET['page'] ?? 1));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    if (!admin_validate_csrf($csrf)) {
        $error = 'Invalid request token.';
    } else {
        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'add') {
            $classLabel = sanitize_text((string) ($_POST['class_label'] ?? ''), 30);
            $title = sanitize_text((string) ($_POST['title'] ?? ''), 80);
            $description = sanitize_text((string) ($_POST['description'] ?? ''), 280);
            $priceText = sanitize_text((string) ($_POST['price_text'] ?? ''), 50);
            $playlistUrl = sanitize_text((string) ($_POST['playlist_url'] ?? ''), 255);
            $enquiryUrl = sanitize_text((string) ($_POST['enquiry_url'] ?? 'contact.php'), 255);
            if ($classLabel === '' || $title === '' || $description === '' || $priceText === '') {
                $error = 'All required fields must be filled.';
            } elseif (create_paid_course($classLabel, $title, $description, $priceText, $playlistUrl, $enquiryUrl)) {
                $status = 'Paid course added.';
            } else {
                $error = 'Unable to add paid course.';
            }
        } elseif ($action === 'delete') {
            if (delete_paid_course((int) ($_POST['id'] ?? 0))) {
                $status = 'Paid course deleted.';
            } else {
                $error = 'Unable to delete paid course.';
            }
        }
    }
}

$data = get_paid_courses_page($page, 12, $q);
$csrfToken = admin_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paid Courses | Bhavya Classes</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="section">
    <div class="container">
        <div class="admin-header">
            <h1 class="section-title">Admin - Paid Courses</h1>
            <div class="hero-buttons">
                <a class="btn btn-outline" href="dashboard.php">Admin Home</a>
                <a class="btn btn-accent" href="logout.php">Logout</a>
            </div>
        </div>

        <?php if ($status !== ''): ?><p class="status success"><?php echo htmlspecialchars($status); ?></p><?php endif; ?>
        <?php if ($error !== ''): ?><p class="status error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>

        <section class="grid-2" style="margin-bottom: 22px;">
            <article class="card">
                <h3>Add Paid Course</h3>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                    <input type="hidden" name="action" value="add">
                    <div class="form-control"><label>Class Label</label><input type="text" name="class_label" required></div>
                    <div class="form-control"><label>Title</label><input type="text" name="title" required></div>
                    <div class="form-control"><label>Description</label><textarea name="description" required></textarea></div>
                    <div class="form-control"><label>Price</label><input type="text" name="price_text" placeholder="Rs 1499" required></div>
                    <div class="form-control"><label>Demo URL</label><input type="url" name="playlist_url"></div>
                    <div class="form-control"><label>Enquiry URL</label><input type="text" name="enquiry_url" value="contact.php"></div>
                    <button class="btn btn-primary" type="submit">Add Course</button>
                </form>
            </article>
            <article class="card">
                <h3>Search</h3>
                <form method="get">
                    <div class="form-control"><label>Keyword</label><input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>"></div>
                    <button class="btn btn-primary" type="submit">Search</button>
                    <a class="btn btn-outline" href="paid-courses.php">Clear</a>
                </form>
            </article>
        </section>

        <div class="admin-list">
            <?php foreach ($data['items'] as $item): ?>
                <article class="card">
                    <h3><?php echo htmlspecialchars((string) $item['title']); ?> - <?php echo htmlspecialchars((string) $item['price_text']); ?></h3>
                    <p><strong><?php echo htmlspecialchars((string) $item['class_label']); ?></strong></p>
                    <p><?php echo htmlspecialchars((string) $item['description']); ?></p>
                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                        <button class="btn btn-accent" type="submit">Delete</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="pagination" style="margin-top: 18px;">
            <?php for ($i = 1; $i <= (int) $data['total_pages']; $i++): ?>
                <a class="page-link <?php echo $i === (int) $data['page'] ? 'active' : ''; ?>" href="?page=<?php echo $i; ?>&q=<?php echo urlencode($q); ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
        </div>
    </div>
</main>
</body>
</html>
