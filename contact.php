<?php
$pageTitle = "Contact Us | Bhavya Classes Jodhpur";
$metaDescription = "Contact Bhavya Classes in Mahamandir, Jodhpur for admissions and enquiry for Class 6 to 10 Maths coaching.";
include 'includes/header.php';
include 'includes/navbar.php';

$status = $_GET['status'] ?? '';
?>

<main>
    <section class="section">
        <div class="container">
            <h1 class="section-title">Contact Bhavya Classes</h1>
            <p class="section-subtitle">Visit our institute in Mahamandir, Jodhpur or send your enquiry online.</p>

            <div class="contact-grid">
                <article class="card">
                    <?php if ($status === 'success'): ?>
                        <p class="status success">Thank you! Your enquiry has been submitted successfully.</p>
                    <?php elseif ($status === 'error'): ?>
                        <p class="status error">Unable to submit enquiry right now. Please try again.</p>
                    <?php elseif ($status === 'invalid'): ?>
                        <p class="status error">Please fill all required fields correctly.</p>
                    <?php endif; ?>

                    <form action="php/send_enquiry.php" method="post">
                        <div class="form-control">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-control">
                            <label for="student_class">Class</label>
                            <select id="student_class" name="student_class" required>
                                <option value="">Select Class</option>
                                <option value="6">Class 6</option>
                                <option value="7">Class 7</option>
                                <option value="8">Class 8</option>
                                <option value="9">Class 9</option>
                                <option value="10">Class 10</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" maxlength="10" required>
                        </div>

                        <div class="form-control">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" placeholder="Tell us your requirement"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit Enquiry</button>
                    </form>
                </article>

                <article class="card">
                    <h3>Reach Us</h3>
                    <p><i class="fa-solid fa-location-dot"></i> Mahamandir, Jodhpur, Rajasthan</p>
                    <p><i class="fa-solid fa-phone"></i> <a href="tel:+919999999999">+91 99999 99999</a></p>
                    <p><i class="fa-brands fa-whatsapp"></i> <a href="https://wa.me/919999999999" target="_blank" rel="noopener">WhatsApp Enquiry</a></p>
                    <div class="map-wrap" style="margin-top: 14px;">
                        <iframe src="https://www.google.com/maps?q=Mahamandir%20Jodhpur&output=embed" loading="lazy" allowfullscreen title="Bhavya Classes Location"></iframe>
                    </div>
                </article>
            </div>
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
