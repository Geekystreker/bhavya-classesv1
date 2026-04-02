<?php
require_once __DIR__ . '/includes/content.php';
$pageTitle = "Free Courses | Bhavya Classes";
$metaDescription = "View all free mathematics courses by Bhavya Classes.";

$page = max(1, (int) ($_GET['page'] ?? 1));
$query = sanitize_text((string) ($_GET['q'] ?? ''), 80);
$data = get_free_courses_page($page, 12, $query);
$courses = $data['items'];

include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="section">
        <div class="container">
            <h1 class="section-title">Free Courses - View All</h1>
            <p class="section-subtitle">All free maths courses in one place.</p>
            <article class="card" style="margin-bottom: 20px;">
                <form method="get" class="grid-2" style="align-items: end;">
                    <div class="form-control" style="margin-bottom:0;">
                        <label for="q">Search</label>
                        <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search by class or title">
                    </div>
                    <div class="hero-buttons">
                        <button class="btn btn-primary" type="submit">Search</button>
                        <a class="btn btn-outline" href="free-courses.php">Clear</a>
                    </div>
                </form>
            </article>
            <div class="course-grid">
                <?php foreach ($courses as $course): ?>
                    <article class="card course-card">
                        <span class="course-tag"><?php echo htmlspecialchars((string) ($course['class_label'] ?? 'Course')); ?></span>
                        <h3><?php echo htmlspecialchars((string) ($course['title'] ?? 'Untitled Course')); ?></h3>
                        <?php $thumbUrl = youtube_thumbnail_url((string) ($course['playlist_url'] ?? '')); ?>
                        <?php if ($thumbUrl !== ''): ?>
                            <img class="course-thumb" src="<?php echo htmlspecialchars($thumbUrl); ?>" alt="<?php echo htmlspecialchars((string) ($course['title'] ?? 'Course Thumbnail')); ?>">
                        <?php endif; ?>
                        <p class="course-mini">Concepts • Practice • Tests</p>
                        <div class="actions">
                            <?php if (!empty($course['playlist_url'])): ?>
                                <a class="btn btn-outline" href="<?php echo htmlspecialchars((string) $course['playlist_url']); ?>" target="_blank" rel="noopener">View Playlist</a>
                            <?php else: ?>
                                <span class="btn btn-outline btn-disabled">Playlist Soon</span>
                            <?php endif; ?>
                        </div>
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
