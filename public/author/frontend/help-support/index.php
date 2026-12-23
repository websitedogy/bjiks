<?php
require_once __DIR__ . '/../../includes/author-auth.php';

$help_success = '';
$help_error = '';
if (!empty($_SESSION['help_success'])) {
    $help_success = $_SESSION['help_success'];
    unset($_SESSION['help_success']);
}
if (!empty($_SESSION['help_error'])) {
    $help_error = $_SESSION['help_error'];
    unset($_SESSION['help_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help &amp; Support – BJIKS Author</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/help-support.css">
</head>
<body>
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php $page_title = 'Help & Support'; include __DIR__ . '/../../includes/navbar.php'; ?>

        <div class="content-container">
            <div class="page-intro">
                <h2>Help &amp; Support</h2>
                <p>Get assistance with submissions, revisions, technical issues, or general author inquiries. Our editorial team typically responds within 2–3 business days.</p>
            </div>

            <?php if ($help_success !== ''): ?>
            <div class="alert alert-success" role="status">
                <span class="material-icons" aria-hidden="true">check_circle</span>
                <span><?php echo htmlspecialchars($help_success); ?></span>
            </div>
            <?php endif; ?>

            <?php if ($help_error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <span class="material-icons" aria-hidden="true">error_outline</span>
                <span><?php echo htmlspecialchars($help_error); ?></span>
            </div>
            <?php endif; ?>

            <div class="help-grid">
                <div>
                    <div class="card" style="margin-bottom: 24px;">
                        <h3>Contact Editorial Office</h3>
                        <div class="contact-list">
                            <div class="contact-item">
                                <span class="material-icons" aria-hidden="true">email</span>
                                <div>
                                    <strong>Email</strong>
                                    <a href="mailto:editor.bjiks@rasaedu.org">editor.bjiks@rasaedu.org</a>
                                </div>
                            </div>
                            <div class="contact-item">
                                <span class="material-icons" aria-hidden="true">phone</span>
                                <div>
                                    <strong>Phone</strong>
                                    <p><a href="tel:+918121184095">+91 81211 84095</a></p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <span class="material-icons" aria-hidden="true">schedule</span>
                                <div>
                                    <strong>Office Hours</strong>
                                    <p>Monday – Saturday, 9:00 AM – 7:00 PM (IST)</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <span class="material-icons" aria-hidden="true">location_on</span>
                                <div>
                                    <strong>Address</strong>
                                    <p>H No. 12-1-503/38, Laxminagar, Lalapet, Secunderabad, Hyderabad, Telangana 500017</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <h3>Frequently Asked Questions</h3>
                        <div class="faq-list">
                            <details class="faq-item">
                                <summary>How do I track my manuscript status?</summary>
                                <p>Open <strong>My Submissions</strong> from the sidebar. Each manuscript shows its current review status. Click <strong>View Details</strong> for full timeline and reviewer feedback when available.</p>
                            </details>
                            <details class="faq-item">
                                <summary>How do I submit a revision?</summary>
                                <p>When status is <strong>Revision Required</strong>, open the manuscript details page and use <strong>Edit Manuscript</strong> to upload the revised files and resubmit.</p>
                            </details>
                            <details class="faq-item">
                                <summary>What file formats are accepted?</summary>
                                <p>Manuscripts should be submitted in Microsoft Word (.doc/.docx) or PDF as per the submission guidelines. Title page and supplementary files may be uploaded separately during submission.</p>
                            </details>
                            <details class="faq-item">
                                <summary>Who do I contact for APC or publication queries?</summary>
                                <p>Use the support form and select <strong>Publication &amp; APC</strong>, or email the editorial office directly at editor.bjiks@rasaedu.org.</p>
                            </details>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3>Send a Support Request</h3>
                    <form method="POST" action="../../backend/help-support/process.php" novalidate>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="author_name">Your Name</label>
                                <input type="text" id="author_name" value="<?php echo htmlspecialchars($author_name); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="author_email">Your Email</label>
                                <input type="email" id="author_email" value="<?php echo htmlspecialchars($author_email); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select a category</option>
                                <option value="submission">Manuscript Submission</option>
                                <option value="revision">Revision / Resubmission</option>
                                <option value="status">Submission Status</option>
                                <option value="technical">Technical Issue</option>
                                <option value="publication">Publication &amp; APC</option>
                                <option value="general">General Inquiry</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" maxlength="255" placeholder="Brief summary of your issue" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" maxlength="5000" placeholder="Describe your question or issue in detail. Include manuscript ID if applicable." required></textarea>
                        </div>

                        <button type="submit" class="btn-submit">
                            <span class="material-icons" aria-hidden="true">send</span>
                            Submit Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="./assets/js/help-support.js"></script>
</body>
</html>
