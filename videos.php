<?php
require_once __DIR__ . '/includes/content.php';
$pageTitle = "YouTube Videos | Bhavya Classes";
$metaDescription = "View all YouTube videos from Bhavya Classes.";

$page = max(1, (int) ($_GET['page'] ?? 1));
$query = sanitize_text((string) ($_GET['q'] ?? ''), 80);
$data = get_videos_page($page, 12, $query);
$videos = $data['items'];

include 'includes/header.php';
include 'includes/navbar.php';
?>
<main>
    <section class="section">
        <div class="container">
            <h1 class="section-title">YouTube Videos - View All</h1>
            <p class="section-subtitle">Latest maths lectures and topic explainers.</p>
            <article class="card" style="margin-bottom: 20px;">
                <form method="get" class="grid-2" style="align-items: end;">
                    <div class="form-control" style="margin-bottom:0;"><label for="q">Search</label><input type="text" id="q" name="q" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search by title"></div>
                    <div class="hero-buttons"><button class="btn btn-primary" type="submit">Search</button><a class="btn btn-outline" href="videos.php">Clear</a></div>
                </form>
            </article>
            <div class="video-grid">
                <?php foreach ($videos as $video): ?>
                    <?php $embedUrl = youtube_embed_url((string) ($video['url'] ?? '')); ?>
                    <?php if ($embedUrl !== ''): ?>
                        <div class="video-box">
                            <iframe src="<?php echo htmlspecialchars($embedUrl); ?>" title="<?php echo htmlspecialchars((string) ($video['title'] ?? 'YouTube Video')); ?>" loading="lazy" allowfullscreen></iframe>
                        </div>
                    <?php endif; ?>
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
