<?php
require_once __DIR__ . '/includes/content.php';
$pageTitle = "Notes | Bhavya Classes";
$metaDescription = "View all notes and study material by Bhavya Classes.";

$page = max(1, (int) ($_GET['page'] ?? 1));
$query = sanitize_text((string) ($_GET['q'] ?? ''), 80);
$data = get_notes_page($page, 12, $query);
$notes = $data['items'];

include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="section">
        <div class="container">
            <h1 class="section-title">Notes - View All</h1>
            <p class="section-subtitle">Class-wise maths notes and revision sheets.</p>
            <article class="card" style="margin-bottom: 20px;">
                <form method="get" class="grid-2" style="align-items: end;">
                    <div class="form-control" style="margin-bottom:0;"><label for="q">Search</label><input type="text" id="q" name="q" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search by class or topic"></div>
                    <div class="hero-buttons"><button class="btn btn-primary" type="submit">Search</button><a class="btn btn-outline" href="notes.php">Clear</a></div>
                </form>
            </article>
            <div class="admin-list">
                <?php foreach ($notes as $note): ?>
                    <article class="card">
                        <span class="course-tag"><?php echo htmlspecialchars((string) ($note['class_label'] ?? 'Class')); ?></span>
                        <h3><?php echo htmlspecialchars((string) ($note['title'] ?? 'Untitled Note')); ?></h3>
                        <p><?php echo htmlspecialchars((string) ($note['description'] ?? '')); ?></p>
                        <a class="btn btn-outline" href="<?php echo htmlspecialchars((string) ($note['file_url'] ?? '#')); ?>" target="_blank" rel="noopener">Open Notes</a>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="pagination" style="margin-top: 18px;">
                <?php for ($i = 1; $i <= (int) $data['total_pages']; $i++): ?>
                    <a class="page-link <?php echo $i === (int) $data['page'] ? 'active' : ''; ?>" href="?page=<?php echo $i; ?>&q=<?php echo urlencode($query); ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
