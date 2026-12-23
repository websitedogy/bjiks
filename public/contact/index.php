<?php
require_once dirname(__DIR__, 2) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 2) . '/auth/database/db.php';
require_once __DIR__ . '/../includes/seo-helpers.php';

$seo = bjiks_load_page_seo($conn ?? null, 'contact');
$nav_base = '../../';
$footer_base = '../../';

$contact_success = '';
$contact_error = '';
if (!empty($_SESSION['contact_success'])) {
    $contact_success = (string) $_SESSION['contact_success'];
    unset($_SESSION['contact_success']);
}
if (!empty($_SESSION['contact_error'])) {
    $contact_error = (string) $_SESSION['contact_error'];
    unset($_SESSION['contact_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../includes/seo-head.php'; ?>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./assets/css/contact.css">
</head>
<body>

<?php include __DIR__ . '/../../navbar.php'; ?>

<section class="page-hero">
  <div class="container">
    <h1><?php echo htmlspecialchars((string) ($seo['h1_heading'] ?? 'Contact Us'), ENT_QUOTES, 'UTF-8'); ?></h1>
    <p>Get in touch with the BJIKS editorial team for inquiries, submissions, or collaboration opportunities.</p>
  </div>
</section>

<section class="contact-section">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info">
        <h2>Get in Touch</h2>

        <div class="contact-item">
          <div class="contact-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
              <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
          </div>
          <div class="contact-details">
            <h3>Office Address</h3>
            <p>
              H No. 12-1-503/38. Laxminagar, Lalapet, Secunderabad<br>
              Hyderabad, Telangana, India<br>
              Pin Code: 500017
            </p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </div>
          <div class="contact-details">
            <h3>Email Addresses</h3>
            <p>
              <strong>Editorial Office:</strong><br>
              <a href="mailto:editor.bjiks@rasaedu.org">editor.bjiks@rasaedu.org</a><br><br>
              <strong>Submissions:</strong><br>
              <a href="mailto:editor.bjiks@rasaedu.org">editor.bjiks@rasaedu.org</a><br><br>
              <strong>General Inquiries:</strong><br>
              <a href="mailto:editor.bjiks@rasaedu.org">editor.bjiks@rasaedu.org</a>
            </p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
          </div>
          <div class="contact-details">
            <h3>Contact Information</h3>
            <p>
              <strong>Phone:</strong> +91 81211 84095<br>
              <strong>Office Hours:</strong> Monday - Saturday<br>
              9:00 AM to 7:00 PM
            </p>
          </div>
        </div>
      </div>

      <div class="contact-form">
        <h2>Send us a Message</h2>

        <?php if ($contact_success !== ''): ?>
        <div class="alert alert-success" role="alert"><?php echo htmlspecialchars($contact_success, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($contact_error !== ''): ?>
        <div class="alert alert-error" role="alert"><?php echo htmlspecialchars($contact_error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form id="contactForm" action="./backend/process.php" method="POST" novalidate>
          <div class="form-row">
            <div class="form-group">
              <label for="name">Full Name *</label>
              <input type="text" id="name" name="name" required maxlength="255" autocomplete="name">
            </div>
            <div class="form-group">
              <label for="email">Email Address *</label>
              <input type="email" id="email" name="email" required maxlength="255" autocomplete="email">
            </div>
          </div>

          <div class="form-group">
            <label for="subject">Subject *</label>
            <input type="text" id="subject" name="subject" required maxlength="255">
          </div>

          <div class="form-group">
            <label for="category">Category *</label>
            <select id="category" name="category" required>
              <option value="">Select a category</option>
              <option value="manuscript">Manuscript Submission</option>
              <option value="editorial">Editorial Inquiry</option>
              <option value="review">Peer Review</option>
              <option value="publication">Publication Process</option>
              <option value="technical">Technical Support</option>
              <option value="general">General Inquiry</option>
            </select>
          </div>

          <div class="form-group">
            <label for="message">Message *</label>
            <textarea id="message" name="message" required maxlength="5000" placeholder="Please provide detailed information about your inquiry..."></textarea>
          </div>

          <button type="submit" class="submit-btn">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="map-section">
  <div class="container">
    <h2>Find Us</h2>
    <div class="map-container">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.3839487355!2d78.4915!3d17.4485!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb99d8e5b5b5b5%3A0x8b5b5b5b5b5b5b5!2sLaxminagar%2C%20Lalapet%2C%20Secunderabad%2C%20Hyderabad%2C%20Telangana%20500017!5e0!3m2!1sen!2sin!4v1234567890"
        width="100%"
        height="450"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="BJIKS office location map">
      </iframe>
    </div>
    <p class="map-note">
      <strong>Directions:</strong> Located in Laxminagar, Lalapet, Secunderabad. Near Secunderabad Railway Station and accessible by public transport.
    </p>
  </div>
</section>

<?php include __DIR__ . '/../../footer.php'; ?>
<script src="./assets/js/contact.js"></script>
</body>
</html>
