<?php
require_once __DIR__ . '/includes/content.php';
$pageTitle = "Bhavya Classes | Class 6 to 10 Maths Coaching in Jodhpur";
$metaDescription = "Join Bhavya Classes in Jodhpur for expert Mathematics coaching from Class 6 to 10 with concept clarity and regular tests.";
$courses = get_courses_page(1, 8)['items'];
$videos = get_videos_page(1, 3)['items'];
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <section class="hero" id="home">
        <div class="container hero-grid">
            <div>
                <h1>Bhavya Classes - Strong Foundation for Class 6 to 10</h1>
                <p>Expert Coaching for Mathematics in Jodhpur. Build confidence with concept-focused classes, personal attention, and regular assessment.</p>
                <div class="hero-buttons">
                    <a class="btn btn-primary" href="tel:+919999999999"><i class="fa-solid fa-phone"></i> Call Now</a>
                    <a class="btn btn-accent" href="https://wa.me/919999999999" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp Enquiry</a>
                    <a class="btn btn-outline" href="#youtube"><i class="fa-brands fa-youtube"></i> Watch Free Classes</a>
                </div>
            </div>
            <div class="hero-card">
                <img class="channel-banner" src="images/channels4_banner.jpg" alt="Bhavya Classes Jodhpur YouTube Channel Banner">
                <div class="channel-owner">
                    <img class="channel-owner-photo" src="images/channels4_profile.jpg" alt="Bhavya Classes Mentor">
                    <div>
                        <h3>Admissions Open 2026-27</h3>
                        <p>Limited seats with small batch model to ensure every student receives individual support and guidance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="about">
        <div class="container grid-2">
            <div>
                <h2 class="section-title">About Bhavya Classes</h2>
                <p class="section-subtitle">Focused academic support for school students in Mathematics.</p>
                <p>Bhavya Classes is a student-first coaching institute in Jodhpur designed for Classes 6 to 10. We keep batches small so each learner gets personal guidance and concept-level understanding.</p>
                <p>Our structured approach includes chapter-wise clarity, regular tests, and strategic board exam preparation to improve both marks and confidence.</p>
            </div>
            <div class="card">
                <h3>What Students Get</h3>
                <p><i class="fa-solid fa-check"></i> Small batch sizes for better interaction</p>
                <p><i class="fa-solid fa-check"></i> Concept clarity with simple teaching methods</p>
                <p><i class="fa-solid fa-check"></i> Weekly and monthly tests with analysis</p>
                <p><i class="fa-solid fa-check"></i> Strong board exam preparation support</p>
            </div>
        </div>
    </section>

    <section class="section" id="courses">
        <div class="container">
            <h2 class="section-title">Courses We Offer</h2>
            <p class="section-subtitle">Mathematics-focused learning tracks for middle and secondary school students.</p>
            <div class="hero-buttons" style="margin-bottom: 18px;">
                <a class="btn btn-outline" href="free-courses.php">View All Free</a>
                <a class="btn btn-primary" href="paid-courses.php">View All Paid</a>
                <a class="btn btn-outline" href="notes.php">View All Notes</a>
            </div>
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
                                <a href="<?php echo htmlspecialchars((string) $course['playlist_url']); ?>" class="btn btn-outline" target="_blank" rel="noopener">View Playlist</a>
                            <?php else: ?>
                                <span class="btn btn-outline btn-disabled">Playlist Soon</span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" id="faculty">
        <div class="container">
            <h2 class="section-title">Meet Your Mentor</h2>
            <div class="card faculty">
                <div class="faculty-image">
                    <img class="mentor-photo" src="images/sir%20ki%20photo.jpg" alt="Bharat Sir">
                </div>
                <div>
                    <h3>Bharat Sir</h3>
                    <p>Experienced Mathematics educator dedicated to helping students build a strong conceptual base. Teaching style focuses on step-by-step explanation, doubt support, and regular progress tracking.</p>
                    <p>Students receive classroom discipline, motivation, and exam-oriented guidance for consistent academic performance.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="why-us">
        <div class="container">
            <h2 class="section-title">Why Choose Us</h2>
            <div class="feature-grid">
                <div class="feature-item"><i class="fa-solid fa-users"></i><h4>Small Batch Size</h4></div>
                <div class="feature-item"><i class="fa-solid fa-clipboard-check"></i><h4>Weekly Tests</h4></div>
                <div class="feature-item"><i class="fa-solid fa-book-open-reader"></i><h4>NCERT Focused</h4></div>
                <div class="feature-item"><i class="fa-solid fa-user-graduate"></i><h4>Personal Attention</h4></div>
                <div class="feature-item"><i class="fa-solid fa-medal"></i><h4>Board Exam Prep</h4></div>
            </div>
        </div>
    </section>

    <section class="section" id="youtube">
        <div class="container">
            <h2 class="section-title">Free YouTube Classes</h2>
            <p class="section-subtitle">Watch sample lessons and understand our teaching style.</p>
            <div class="hero-buttons" style="margin-bottom: 18px;">
                <a class="btn btn-outline" href="videos.php">View All Videos</a>
            </div>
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
        </div>
    </section>

    <section class="section" id="testimonials">
        <div class="container">
            <h2 class="section-title">Student Testimonials</h2>
            <div class="testimonial-grid">
                <article class="card testimonial">
                    <p>"I improved my Maths marks from 62 to 88 in one session. The weekly tests helped a lot."</p>
                    <h4>- Riya, Class 10</h4>
                </article>
                <article class="card testimonial">
                    <p>"Maths concepts are now easy for me. Doubt sessions are very useful and regular."</p>
                    <h4>- Aarav, Class 9</h4>
                </article>
                <article class="card testimonial">
                    <p>"Small batch means teacher gives personal attention. I feel much more confident in school."</p>
                    <h4>- Kavya, Class 8</h4>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="contact-short">
        <div class="container">
            <h2 class="section-title">Get in Touch</h2>
            <p class="section-subtitle">Call us, WhatsApp us, or submit an enquiry form.</p>
            <a class="btn btn-primary" href="contact.php">Open Contact Page</a>
        </div>
    </section>
</main>

<div class="floating-menu" id="floatingMenu">
    <div class="floating-panel" id="floatingPanel" aria-hidden="true">
        <a href="https://wa.me/919999999999" target="_blank" rel="noopener" class="floating-item wa" aria-label="WhatsApp">
            <img src="https://cdn.simpleicons.org/whatsapp/FFFFFF" alt="WhatsApp">
        </a>
        <a href="https://t.me/" target="_blank" rel="noopener" class="floating-item tg" aria-label="Telegram">
            <img src="https://cdn.simpleicons.org/telegram/FFFFFF" alt="Telegram">
        </a>
        <a href="#" target="_blank" rel="noopener" class="floating-item ig" aria-label="Instagram">
            <img src="https://cdn.simpleicons.org/instagram/FFFFFF" alt="Instagram">
        </a>
        <a href="#" target="_blank" rel="noopener" class="floating-item yt" aria-label="YouTube">
            <img src="https://cdn.simpleicons.org/youtube/FFFFFF" alt="YouTube">
        </a>
    </div>
    <button class="floating-toggle" id="floatingToggle" aria-label="Open social menu" aria-expanded="false">
        +
    </button>
</div>

<?php include 'includes/footer.php'; ?>
