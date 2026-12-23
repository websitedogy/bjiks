<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login/');
    exit;
}

require_once __DIR__ . '/../../includes/db.php';
require_once dirname(__DIR__, 3) . '/public/includes/indexing-partners.php';

if (!$conn) {
    die('Database connection failed.');
}

bjiks_ensure_indexing_partners_table($conn);

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$partner_id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['partner_id']) ? (int) $_POST['partner_id'] : 0);

function redirect_indexing(string $query = ''): void {
    header('Location: ../indexing/' . ($query !== '' ? '?' . $query : ''));
    exit;
}

function get_partner_by_id(mysqli $conn, int $id): ?array {
    $stmt = $conn->prepare('SELECT * FROM indexing_partners WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'add':
            $name = sanitize_input($_POST['name'] ?? '');
            $description = trim(strip_tags((string) ($_POST['description'] ?? '')));
            $url = trim((string) ($_POST['url'] ?? ''));
            $sort_order = (int) ($_POST['sort_order'] ?? 0);
            $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

            if ($name === '' || $url === '') {
                $_SESSION['admin_error'] = 'Partner name and website URL are required.';
                redirect_indexing('add=1');
            }
            if (!bjiks_validate_indexing_url($url)) {
                $_SESSION['admin_error'] = 'Please enter a valid website URL (include https://).';
                redirect_indexing('add=1');
            }
            if (empty($_FILES['image_file']) || ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                $_SESSION['admin_error'] = 'Partner logo image is required.';
                redirect_indexing('add=1');
            }

            $upload = bjiks_handle_indexing_image_upload($_FILES['image_file']);
            if (!$upload['ok']) {
                $_SESSION['admin_error'] = $upload['error'];
                redirect_indexing('add=1');
            }

            $stmt = $conn->prepare('INSERT INTO indexing_partners (name, description, image_file, url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssis', $name, $description, $upload['path'], $url, $sort_order, $status);
            $stmt->execute();
            $stmt->close();

            $_SESSION['admin_success'] = 'Indexing partner added successfully.';
            redirect_indexing();
            break;

        case 'edit':
            if ($partner_id <= 0) {
                $_SESSION['admin_error'] = 'Invalid partner.';
                redirect_indexing();
            }

            $existing = get_partner_by_id($conn, $partner_id);
            if (!$existing) {
                $_SESSION['admin_error'] = 'Partner not found.';
                redirect_indexing();
            }

            $name = sanitize_input($_POST['name'] ?? '');
            $description = trim(strip_tags((string) ($_POST['description'] ?? '')));
            $url = trim((string) ($_POST['url'] ?? ''));
            $sort_order = (int) ($_POST['sort_order'] ?? 0);
            $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
            $image_file = $existing['image_file'];

            if ($name === '' || $url === '') {
                $_SESSION['admin_error'] = 'Partner name and website URL are required.';
                redirect_indexing('edit=' . $partner_id);
            }
            if (!bjiks_validate_indexing_url($url)) {
                $_SESSION['admin_error'] = 'Please enter a valid website URL (include https://).';
                redirect_indexing('edit=' . $partner_id);
            }

            if (!empty($_FILES['image_file']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $upload = bjiks_handle_indexing_image_upload($_FILES['image_file']);
                if (!$upload['ok']) {
                    $_SESSION['admin_error'] = $upload['error'];
                    redirect_indexing('edit=' . $partner_id);
                }
                bjiks_delete_indexing_image_file($image_file);
                $image_file = $upload['path'];
            }

            $stmt = $conn->prepare('UPDATE indexing_partners SET name = ?, description = ?, image_file = ?, url = ?, sort_order = ?, status = ? WHERE id = ?');
            $stmt->bind_param('ssssisi', $name, $description, $image_file, $url, $sort_order, $status, $partner_id);
            $stmt->execute();
            $stmt->close();

            $_SESSION['admin_success'] = 'Indexing partner updated successfully.';
            redirect_indexing();
            break;
    }
}

if ($action === 'delete' && $partner_id > 0) {
    $existing = get_partner_by_id($conn, $partner_id);
    if ($existing) {
        bjiks_delete_indexing_image_file($existing['image_file']);
        $stmt = $conn->prepare('DELETE FROM indexing_partners WHERE id = ?');
        $stmt->bind_param('i', $partner_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['admin_success'] = 'Indexing partner deleted.';
    } else {
        $_SESSION['admin_error'] = 'Partner not found.';
    }
    redirect_indexing();
}

$partners = bjiks_get_indexing_partners($conn, false);
$edit_id = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$edit_partner = $edit_id > 0 ? get_partner_by_id($conn, $edit_id) : null;
$show_add = isset($_GET['add']) && $_GET['add'] === '1';
$show_form = $show_add || $edit_partner;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indexing Partners — BJIKS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    

<link rel="stylesheet" href="./assets/css/indexing.css">
</head>
<body>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<div class="main-wrapper">
    <main class="main-content">
        <div class="page-header">
            <div>
                <h1 class="page-title">
                    <span class="material-icons">hub</span>
                    Indexing Partners
                </h1>
                <p class="page-sub">Manage logos and links shown on the public <a href="../public/pages/indexing/" target="_blank" rel="noopener">Indexing page</a>.</p>
            </div>
            <?php if (!$show_form): ?>
            <a href="../indexing/?add=1" class="btn btn-primary">
                <span class="material-icons" style="font-size:18px;">add</span>
                Add Partner
            </a>
            <?php endif; ?>
        </div>

        <?php if (!empty($_SESSION['admin_success'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['admin_success']); unset($_SESSION['admin_success']); ?></div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['admin_error'])): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?></div>
        <?php endif; ?>

        <?php if ($show_form):
            $form = $edit_partner ?: [
                'name' => '', 'description' => '', 'url' => '', 'sort_order' => 0, 'status' => 'active', 'image_file' => '',
            ];
            $is_edit = (bool) $edit_partner;
        ?>
        <div class="card form-card">
            <div class="card-header"><?php echo $is_edit ? 'Edit Partner' : 'Add New Partner'; ?></div>
            <form method="POST" enctype="multipart/form-data" action="../indexing/">
                <input type="hidden" name="action" value="<?php echo $is_edit ? 'edit' : 'add'; ?>">
                <?php if ($is_edit): ?>
                <input type="hidden" name="partner_id" value="<?php echo (int) $edit_partner['id']; ?>">
                <?php endif; ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Partner Name *</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($form['name']); ?>" placeholder="e.g. Crossref">
                    </div>
                    <div class="form-group">
                        <label for="url">Website URL *</label>
                        <input type="url" id="url" name="url" required value="<?php echo htmlspecialchars($form['url']); ?>" placeholder="https://www.example.org/">
                    </div>
                    <div class="form-group full">
                        <label for="description">Short Description</label>
                        <textarea id="description" name="description" placeholder="Brief description shown on the indexing page."><?php echo htmlspecialchars($form['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="sort_order">Display Order</label>
                        <input type="number" id="sort_order" name="sort_order" min="0" value="<?php echo (int) ($form['sort_order'] ?? 0); ?>">
                        <p class="form-hint">Lower numbers appear first.</p>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="active" <?php echo ($form['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($form['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label for="image_file">Partner Logo <?php echo $is_edit ? '' : '*'; ?></label>
                        <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/gif,image/webp" <?php echo $is_edit ? '' : 'required'; ?>>
                        <p class="form-hint">PNG or JPG recommended. Max 3MB. Transparent background works best.</p>
                        <?php
                        $preview = bjiks_indexing_image_href($form['image_file'] ?? '', '../');
                        if ($preview !== ''):
                        ?>
                        <div class="preview-box">
                            <img src="<?php echo htmlspecialchars($preview); ?>" alt="Current logo">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons" style="font-size:18px;">save</span>
                        <?php echo $is_edit ? 'Update Partner' : 'Save Partner'; ?>
                    </button>
                    <a href="../indexing/" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">All Partners (<?php echo count($partners); ?>)</div>
            <?php if (count($partners) === 0): ?>
            <div class="empty-state">
                <p>No indexing partners yet. Click <strong>Add Partner</strong> to upload a logo and link.</p>
            </div>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Link</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($partners as $partner):
                            $thumb = bjiks_indexing_image_href($partner['image_file'], '../');
                        ?>
                        <tr>
                            <td>
                                <?php if ($thumb !== ''): ?>
                                <img src="<?php echo htmlspecialchars($thumb); ?>" alt="" class="partner-thumb">
                                <?php else: ?>
                                <span style="font-size:12px;color:#999;">Missing</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="partner-name"><?php echo htmlspecialchars($partner['name']); ?></div>
                            </td>
                            <td>
                                <div class="partner-url">
                                    <a href="<?php echo htmlspecialchars($partner['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($partner['url']); ?></a>
                                </div>
                            </td>
                            <td><?php echo (int) $partner['sort_order']; ?></td>
                            <td>
                                <span class="status-badge <?php echo $partner['status'] === 'active' ? 'active' : 'inactive'; ?>">
                                    <?php echo ucfirst($partner['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="../indexing/?edit=<?php echo (int) $partner['id']; ?>" class="btn-sm">
                                        <span class="material-icons" style="font-size:14px;">edit</span> Edit
                                    </a>
                                    <a href="../indexing/?action=delete&id=<?php echo (int) $partner['id']; ?>"
                                       class="btn-sm delete"
                                       onclick="return confirm('Delete this indexing partner?');">
                                        <span class="material-icons" style="font-size:14px;">delete</span> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
