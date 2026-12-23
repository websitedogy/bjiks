<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';

$active_nav = 'help';
$breadcrumb_items = [
    ['label' => 'Dashboard', 'url' => $frontend_base . 'dashboard/'],
    ['label' => 'Help & Support', 'url' => ''],
];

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
    <title>Help &amp; Support – BJIKS Reviewer</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../../includes/assets/css/reviewer-layout.css">
    <link rel="stylesheet" href="./assets/css/help-support.css">
    
</head>
<body>
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include __DIR__ . '/../../includes/navbar.php'; ?>

        <div class="content-container">
            <div class="welcome-section">
                <h2>Help &amp; Support</h2>
                <p>Contact the editorial office about review assignments, deadlines, technical issues, or confidentiality concerns. We typically respond within 2–3 business days.</p>
            </div>

            <?php if ($help_success !== ''): ?>
            <div class="alert alert-success" role="status">
                <span class="material-icons" aria-hidden="true">check_circle</span>
                <span><?php echo e($help_success); ?></span>
            </div>
            <?php endif; ?>

            <?php if ($help_error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <span class="material-icons" aria-hidden="true">error_outline</span>
                <span><?php echo e($help_error); ?></span>
            </div>
            <?php endif; ?>

            <div class="help-grid">
                <div>
                    <div class="help-card" style="margin-bottom: 24px;">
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

                    <div class="help-card">
                        <h3>Frequently Asked Questions</h3>
                        <div class="faq-list">
                            <details class="faq-item">
                                <summary>Where do I see my assigned manuscripts?</summary>
                                <p>Open <strong>Dashboard</strong> from the sidebar. Only manuscripts assigned to you by the editorial office appear in the list.</p>
                            </details>
                            <details class="faq-item">
                                <summary>How do I submit my peer review?</summary>
                                <p>Click <strong>Start Review</strong> on an assigned manuscript, complete the ethics declarations and evaluation form, then submit your recommendation.</p>
                            </details>
                            <details class="faq-item">
                                <summary>Can I request a deadline extension?</summary>
                                <p>Yes. Use the support form below and select <strong>Deadline Extension</strong>. Include the manuscript ID and your requested new date.</p>
                            </details>
                            <details class="faq-item">
                                <summary>Who can see my review comments?</summary>
                                <p>Comments for the author are shared in blinded form. Editor-only comments remain confidential to the editorial board.</p>
                            </details>
                        </div>
                    </div>
                </div>

                <div class="help-card">
                    <h3>Send a Support Request</h3>
                    <form method="POST" action="<?php echo e($backend_base); ?>help-support/process.php" novalidate>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="reviewer_name">Your Name</label>
                                <input type="text" id="reviewer_name" value="<?php echo e($reviewer_name); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="reviewer_email">Your Email</label>
                                <input type="email" id="reviewer_email" value="<?php echo e($reviewer_email); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select a category</option>
                                <option value="assignment">Review Assignment</option>
                                <option value="evaluation">Evaluation Form / Submission</option>
                                <option value="deadline">Deadline Extension</option>
                                <option value="technical">Technical Issue</option>
                                <option value="confidentiality">Confidentiality / Ethics</option>
                                <option value="general">General Inquiry</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" maxlength="255" placeholder="Brief summary of your issue" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" maxlength="5000" placeholder="Describe your question in detail. Include manuscript ID if applicable." required></textarea>
                        </div>

                        <button type="submit" class="btn-submit-help">
                            <span class="material-icons" aria-hidden="true">send</span>
                            Submit Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="../../includes/assets/js/reviewer-layout.js"></script>
</body>
</html>
