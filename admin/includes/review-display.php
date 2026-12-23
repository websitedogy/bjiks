<?php
/**
 * Shared peer-review display helpers — same format as reviewer evaluation form.
 */

if (!function_exists('bjiks_review_recommendation_label')) {
    function bjiks_review_recommendation_label(?string $recommendation): string
    {
        $labels = [
            'accept' => 'Accept',
            'minor'  => 'Minor Revision',
            'major'  => 'Major Revision',
            'reject' => 'Reject',
        ];
        return $labels[$recommendation] ?? ucfirst((string) $recommendation);
    }
}

if (!function_exists('bjiks_review_plain_text')) {
    /**
     * Convert WYSIWYG/HTML review comments into readable plain text.
     */
    function bjiks_review_plain_text(?string $html): string
    {
        $text = (string) $html;
        if (trim($text) === '') {
            return '';
        }

        // Decode entities first so stored &lt;p&gt; becomes tags we can strip.
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Preserve paragraph/line breaks from common block tags.
        $text = preg_replace('/<\s*br\s*\/?\s*>/i', "\n", $text) ?? $text;
        $text = preg_replace('/<\/\s*(p|div|li|h[1-6]|tr|blockquote)\s*>/i', "\n", $text) ?? $text;
        $text = preg_replace('/<\s*li[^>]*>/i', "• ", $text) ?? $text;

        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace("/[ \t]+/", ' ', $text) ?? $text;
        $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;

        return trim($text);
    }
}

if (!function_exists('bjiks_fetch_manuscript_reviews')) {
    function bjiks_fetch_manuscript_reviews(mysqli $conn, int $manuscript_db_id): array
    {
        $sql = "SELECT r.*, rev.full_name AS reviewer_name, rev.email AS reviewer_email,
                       rev.affiliation AS reviewer_affiliation, rev.user_id AS reviewer_user_id
                FROM reviews r
                LEFT JOIN reviewers rev ON r.reviewer_id = rev.id
                WHERE r.manuscript_id = ?
                ORDER BY r.review_date DESC";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('i', $manuscript_db_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }
        $stmt->close();
        return $reviews;
    }
}

if (!function_exists('bjiks_review_display_styles')) {
    function bjiks_review_display_styles(): void
    {
        static $printed = false;
        if ($printed) {
            return;
        }
        $printed = true;
        ?>
<style>
.peer-reviews-wrap { margin-top: 8px; }
.peer-reviews-wrap > h3 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px;
    color: #002147;
    margin-bottom: 16px;
    font-weight: 600;
}
.peer-review-card {
    background: #fff;
    border: 1px solid #e4dfc8;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 4px 20px rgba(0, 33, 71, 0.06);
}
.peer-review-card:last-child { margin-bottom: 0; }
.peer-review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e4dfc8;
}
.peer-review-header h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px;
    color: #002147;
    margin-bottom: 6px;
}
.peer-review-meta {
    font-size: 13px;
    color: #555;
    line-height: 1.55;
}
.peer-rec-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}
.peer-rec-badge.accept { background: #e8f5e9; color: #2e7d32; }
.peer-rec-badge.minor { background: #e3f2fd; color: #1565c0; }
.peer-rec-badge.major { background: #fff3e0; color: #e65100; }
.peer-rec-badge.reject { background: #ffebee; color: #c62828; }
.feedback-group { margin-bottom: 22px; }
.feedback-group:last-child { margin-bottom: 0; }
.feedback-label {
    font-size: 14px;
    font-weight: 600;
    color: #002147;
    margin-bottom: 4px;
    display: block;
}
.feedback-hint {
    font-size: 12px;
    color: #888;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 4px;
}
.feedback-hint .material-icons { font-size: 14px; }
.feedback-display {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #e4dfc8;
    border-radius: 8px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    line-height: 1.65;
    min-height: 120px;
    background: #faf8f3;
    color: #1a1a1a;
    white-space: pre-wrap;
    word-break: break-word;
}
.feedback-display.empty {
    color: #888;
    font-style: italic;
}
.feedback-display.editor-board {
    background: #fff;
    border-color: rgba(0, 33, 71, 0.15);
    border-left: 4px solid #D4AF37;
}
.ethics-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 4px;
}
.ethics-tag {
    font-size: 11px;
    padding: 4px 10px;
    background: #e8f5e9;
    color: #2e7d32;
    border-radius: 12px;
    font-weight: 600;
}
.peer-reviews-empty {
    color: #555;
    font-size: 14px;
    font-style: italic;
    padding: 8px 0;
}
@media (max-width: 768px) {
    .peer-review-header { flex-direction: column; }
}
</style>
        <?php
    }
}

if (!function_exists('bjiks_render_peer_reviews')) {
  /**
   * @param array<int, array<string, mixed>> $reviews
   * @param 'admin'|'author' $audience
   */
    function bjiks_render_peer_reviews(array $reviews, string $audience = 'admin'): void
    {
        $audience = $audience === 'author' ? 'author' : 'admin';
        $title = $audience === 'admin'
            ? 'Editorial Board — Peer Review Reports'
            : 'Peer Review Feedback';

        echo '<div class="peer-reviews-wrap">';
        echo '<h3>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h3>';

        if (empty($reviews)) {
            echo '<p class="peer-reviews-empty">No peer reviews submitted yet.</p>';
            echo '</div>';
            return;
        }

        foreach ($reviews as $index => $review) {
            $rec = $review['recommendation'] ?? '';
            $editor_comments = bjiks_review_plain_text($review['editor_comments'] ?? '');
            $author_comments = bjiks_review_plain_text($review['author_comments'] ?? '');
            $is_editorial = false;
            if (function_exists('bjiks_is_editorial_board_reviewer')) {
                $is_editorial = bjiks_is_editorial_board_reviewer($review);
            } else {
                $email = strtolower(trim((string) ($review['reviewer_email'] ?? '')));
                $is_editorial = $email === 'editorial.board@bjiks.system'
                    || strtoupper(trim((string) ($review['reviewer_user_id'] ?? ''))) === 'BJIKS-EDITORIAL';
            }
            ?>
            <div class="peer-review-card">
                <div class="peer-review-header">
                    <div>
                        <?php if ($audience === 'admin'): ?>
                        <h4><?php echo e($is_editorial ? 'Editorial Board (Admin)' : ($review['reviewer_name'] ?? 'Reviewer')); ?></h4>
                        <div class="peer-review-meta">
                            Review ID: <?php echo e($review['review_id'] ?? ''); ?><br>
                            <?php if ($is_editorial): ?>
                            Submitted by admin via Editorial Evaluation
                            <?php else: ?>
                            <?php echo e($review['reviewer_email'] ?? ''); ?>
                            <?php if (!empty($review['reviewer_affiliation'])): ?>
                            <br><?php echo e($review['reviewer_affiliation']); ?>
                            <?php endif; ?>
                            <?php endif; ?>
                            <?php if (!empty($review['review_date'])): ?>
                            <br>Submitted: <?php echo e(date('F d, Y \a\t H:i', strtotime($review['review_date']))); ?>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <h4><?php echo $is_editorial ? 'Editorial Board' : ('Peer Reviewer ' . ((int) $index + 1)); ?></h4>
                        <p class="feedback-hint">
                            <span class="material-icons">person_off</span>
                            Blinded — reviewer identity is not disclosed
                        </p>
                        <?php endif; ?>
                    </div>
                    <?php if ($rec !== ''): ?>
                    <span class="peer-rec-badge <?php echo e($rec); ?>">
                        <?php echo e(bjiks_review_recommendation_label($rec)); ?>
                    </span>
                    <?php endif; ?>
                </div>

                <?php if ($audience === 'admin'): ?>
                <div class="feedback-group">
                    <label class="feedback-label">Editor Board Comments</label>
                    <p class="feedback-hint">
                        <span class="material-icons">lock</span>
                        Private — visible only to the Editorial Board
                    </p>
                    <div class="feedback-display editor-board<?php echo $editor_comments === '' ? ' empty' : ''; ?>">
                        <?php echo $editor_comments !== '' ? e($editor_comments) : 'No comments provided.'; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="feedback-group">
                    <label class="feedback-label">Comments for the Author</label>
                    <?php if ($audience === 'admin'): ?>
                    <p class="feedback-hint">
                        <span class="material-icons">person_off</span>
                        Blinded — shared with the author without reviewer identity
                    </p>
                    <?php else: ?>
                    <p class="feedback-hint">
                        <span class="material-icons">rate_review</span>
                        Constructive feedback from the peer review process
                    </p>
                    <?php endif; ?>
                    <div class="feedback-display<?php echo $author_comments === '' ? ' empty' : ''; ?>">
                        <?php echo $author_comments !== '' ? e($author_comments) : 'No comments provided.'; ?>
                    </div>
                </div>

                <?php if ($audience === 'admin'): ?>
                <div class="feedback-group">
                    <label class="feedback-label">Ethics Declarations</label>
                    <div class="ethics-tags">
                        <?php if (!empty($review['ethics_conflict'])): ?><span class="ethics-tag">No Conflict</span><?php endif; ?>
                        <?php if (!empty($review['ethics_expertise'])): ?><span class="ethics-tag">Expertise Confirmed</span><?php endif; ?>
                        <?php if (!empty($review['ethics_confidentiality'])): ?><span class="ethics-tag">Confidentiality</span><?php endif; ?>
                        <?php if (!empty($review['ethics_objectivity'])): ?><span class="ethics-tag">Objectivity</span><?php endif; ?>
                        <?php if (!empty($review['ethics_timeliness'])): ?><span class="ethics-tag">Timeliness</span><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php
        }

        echo '</div>';
    }
}
