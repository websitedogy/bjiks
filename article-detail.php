<?php
require_once 'pages/db.php';

$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$article = null;
try {
    $stmt = $conn->prepare("
        SELECT id, title, slug, content, excerpt, author_name, category, published_at, created_at, updated_at, featured_image, view_count
        FROM issues 
        WHERE id = ? AND status = 'published'
    ");
    $stmt->bind_param("i", $article_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result->fetch_assoc();

    if ($article) {
        $update_stmt = $conn->prepare("UPDATE issues SET view_count = view_count + 1 WHERE id = ?");
        $update_stmt->bind_param("i", $article_id);
        $update_stmt->execute();
    }
} catch (Exception $e) {
    $error_msg = "Error loading article: " . $e->getMessage();
}

if (!$article) {
    header('Location: articles.php');
    exit();
}

$initials    = strtoupper(substr($article['author_name'] ?? 'A', 0, 2));
$pub_date    = date('F j, Y', strtotime($article['published_at'] ?? $article['created_at']));
$received    = date('M j, Y', strtotime($article['created_at']));
$accepted    = date('M j, Y', strtotime($article['published_at'] ?? $article['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?php echo htmlspecialchars($article['title']); ?> — BJIKS</title>
<meta name="description" content="<?php echo htmlspecialchars($article['excerpt'] ?? substr(strip_tags($article['content']), 0, 160)); ?>">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet"/>
<style>
:root{
  --navy:      #002147;
  --navy-dark: #001530;
  --navy-m:    #0a2d5e;
  --gold:      #D4AF37;
  --gold-l:    #e8cb5e;
  --gold-d:    #b8960c;
  --cream:     #faf8f3;
  --off:       #f0ebe0;
  --mid:       #6b7a8d;
  --white:     #ffffff;
  --serif:     'Cormorant Garamond', serif;
  --sans:      'DM Sans', sans-serif;
  --border:    rgba(0,33,71,.09);
  --shadow:    0 2px 16px rgba(0,33,71,.08);
  --trans:     0.24s cubic-bezier(.4,0,.2,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--navy);min-height:100vh;}
h1,h2,h3,h4,h5{font-family:'Cormorant Garamond',serif;}
a{text-decoration:none;color:inherit;}

/* ── TOP BAR ── */
.top-bar{
  background:var(--navy);
  padding:11px 40px;
  display:flex;align-items:center;justify-content:space-between;
  border-bottom:3px solid var(--gold);
  box-shadow:0 2px 20px rgba(0,0,0,.30);
}
.brand-left{display:flex;align-items:center;gap:13px;}
.owl-wrap{width:38px;height:38px;flex-shrink:0;}
.owl-wrap img{border-radius:3px;width:100%;height:100%;object-fit:cover;}
.org-name{font-size:11px;color:var(--gold);letter-spacing:.3px;line-height:1.5;}
.org-name strong{font-size:12.5px;letter-spacing:1.4px;font-weight:500;display:block;color:#E8C84A;}
.top-right{display:flex;align-items:center;gap:13px;}
.social-row{display:flex;gap:9px;}
.si{width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:var(--trans);}
.si:hover{background:var(--gold);transform:scale(1.1);}
.search-pill{display:flex;align-items:center;gap:8px;padding:7px 15px;background:rgba(255,255,255,.1);border-radius:20px;color:rgba(255,255,255,.65);font-size:12px;cursor:pointer;transition:var(--trans);}
.search-pill:hover{background:rgba(255,255,255,.15);color:var(--white);}

/* ── JOURNAL BAR ── */
.journal-bar{background:var(--white);padding:18px 40px 0;text-align:center;border-bottom:1px solid var(--border);box-shadow:0 1px 6px rgba(0,33,71,.05);}
.journal-title{font-family:'Cormorant Garamond',serif;font-size:19px;font-weight:700;color:var(--navy);letter-spacing:.2px;line-height:1.3;margin-bottom:3px;}
.journal-meta{font-size:10px;color:var(--mid);letter-spacing:.5px;margin-bottom:10px;}
.main-nav{display:flex;justify-content:flex-start;align-items:center;gap:0;border-top:.5px solid var(--border);flex-wrap:wrap;padding-left:160px;}
.nav-btn{padding:9px 15px;font-size:10.5px;font-weight:500;letter-spacing:.85px;color:var(--navy);cursor:pointer;border-bottom:2.5px solid transparent;transition:all .2s;text-transform:uppercase;background:none;border-left:none;border-right:none;border-top:none;font-family:'DM Sans',sans-serif;display:inline-block;}
.nav-btn:hover{border-bottom-color:var(--gold);color:var(--gold-d);}
.nav-btn.active{border-bottom-color:var(--navy);color:var(--navy);font-weight:600;}
.nav-right{margin-left:auto;display:flex;gap:7px;align-items:center;padding:6px 0;}
.register-btn{background:var(--gold)!important;color:var(--navy)!important;border:1px solid var(--gold)!important;border-radius:3px;padding:6px 14px!important;font-weight:600;font-size:10.5px!important;}
.register-btn:hover{background:var(--gold-l)!important;transform:translateY(-1px);}
.login-btn{background:transparent!important;color:var(--gold)!important;border:1px solid var(--gold)!important;border-radius:3px;padding:6px 14px!important;font-weight:600;font-size:10.5px!important;}
.login-btn:hover{background:var(--gold)!important;color:var(--navy)!important;transform:translateY(-1px);}

/* ── ARTICLE BANNER ── */
.article-banner{
  background:var(--navy);
  padding:40px 10%;
  text-align:center;
}
.article-banner .category-badge{
  display:inline-block;
  font-size:10.5px;font-weight:600;letter-spacing:1.2px;text-transform:uppercase;
  color:var(--gold);border:1px solid rgba(212,175,55,.45);
  border-radius:3px;padding:4px 12px;margin-bottom:18px;
}
.article-banner h1{
  font-family:'Cormorant Garamond',serif;
  font-size:clamp(22px,3.5vw,32px);font-weight:700;
  color:var(--white);line-height:1.3;
  max-width:820px;margin:0 auto 20px;
}
.banner-author{
  font-size:15px;font-weight:600;color:var(--white);letter-spacing:.5px;margin-bottom:6px;
}
.banner-affil{
  font-size:12px;color:rgba(255,255,255,.75);font-style:italic;margin-bottom:14px;
}
.banner-meta{
  font-size:11.5px;color:rgba(255,255,255,.6);letter-spacing:.5px;
  font-family:'DM Sans',sans-serif;
}

/* ── PAGE LAYOUT ── */
.page-wrap{
  display:grid;
  grid-template-columns:240px 1fr;
  gap:32px;
  max-width:1200px;margin:0 auto;padding:40px 24px;
}
.container{max-width:1060px;margin:0 auto;padding:0 24px;}
  align-items:start;
}

/* ── SIDEBAR ── */
.sidebar{
  font-family:'DM Sans',sans-serif;
  font-size:12.5px;
  position:sticky;
  top:16px;
}
.sidebar-card{
  background:var(--white);
  border:1px solid var(--border);
  border-radius:8px;
  padding:22px;
  margin-bottom:16px;
  box-shadow:var(--shadow);
}
.side-label{
  font-size:9.5px;font-weight:700;letter-spacing:1.2px;
  text-transform:uppercase;color:var(--mid);
  display:block;margin-bottom:4px;
}
.side-value{
  font-size:12.5px;color:var(--navy);font-weight:500;
  display:block;margin-bottom:14px;line-height:1.4;
}
.side-value:last-child{margin-bottom:0;}
.side-value a{color:var(--navy-m);}
.side-value a:hover{color:var(--gold-d);text-decoration:underline;}
.side-divider{border:none;border-top:1px solid var(--border);margin:14px 0;}

/* Timeline dates */
.date-row{display:flex;justify-content:space-between;margin-bottom:8px;}
.date-label{font-size:11px;color:var(--mid);}
.date-val{font-size:11px;color:var(--navy);font-weight:500;}

/* Download button */
.btn-download{
  display:flex;align-items:center;justify-content:center;gap:8px;
  background:var(--gold);color:var(--navy);
  padding:11px 14px;border-radius:5px;
  font-size:11.5px;font-weight:700;font-family:'DM Sans',sans-serif;
  letter-spacing:.6px;text-transform:uppercase;
  transition:var(--trans);border:1px solid var(--gold);
  margin-bottom:8px;
}
.btn-download:hover{background:var(--navy);color:var(--white);border-color:var(--navy);}
.oa-badge{
  text-align:center;font-size:10.5px;color:var(--gold-d);font-weight:600;
  letter-spacing:.5px;
}

/* ── MAIN ARTICLE ── */
.article-main{
  background:var(--white);
  border:1px solid var(--border);
  border-radius:8px;
  box-shadow:var(--shadow);
  padding:40px 44px;
}

/* Abstract */
.abstract-box{
  background:#fffdf5;
  border-left:4px solid var(--gold);
  padding:22px 26px;
  border-radius:0 6px 6px 0;
  margin-bottom:36px;
}
.abstract-box h2{
  font-size:18px;font-weight:700;color:var(--navy);
  border-bottom:1.5px solid var(--gold);
  display:inline-block;padding-bottom:4px;
  margin-bottom:12px;
}
.abstract-box p{
  font-family:'Libre Baskerville',serif;
  font-size:14px;line-height:1.85;color:#2c3e50;
  text-align:justify;
}
.keywords{
  margin-top:14px;font-size:13px;
  font-family:'DM Sans',sans-serif;
  color:var(--mid);
}
.keywords strong{color:var(--navy);}

/* Article body content */
.article-body{
  font-family:'Libre Baskerville',serif;
  font-size:15px;line-height:1.85;
  color:#2c3e50;text-align:justify;
}
.article-body h2{
  font-family:'Cormorant Garamond',serif;
  font-size:22px;font-weight:700;color:var(--navy);
  border-bottom:2px solid var(--gold);
  display:inline-block;padding-bottom:4px;
  margin:36px 0 14px;
}
.article-body h3{
  font-family:'Cormorant Garamond',serif;
  font-size:18px;font-weight:700;color:var(--navy);
  border-left:3px solid var(--gold);padding-left:10px;
  margin:26px 0 10px;
}
.article-body h4{
  font-family:'DM Sans',sans-serif;
  font-size:14px;font-weight:700;color:var(--navy);
  margin:18px 0 6px;
}
.article-body p{margin-bottom:16px;}
.article-body ul,.article-body ol{
  margin:12px 0 16px 24px;
}
.article-body li{margin-bottom:8px;}
.article-body a{
  color:#0056b3;font-weight:500;
  transition:color .2s;
}
.article-body a:hover{color:var(--gold-d);text-decoration:underline;}

/* Tables inside article body */
.article-body .table-wrap{
  margin:28px 0;
  border:1.5px solid var(--navy);
  border-radius:7px;
  overflow:hidden;
  box-shadow:0 4px 10px rgba(0,0,0,.09);
  font-family:'DM Sans',sans-serif;
}
.article-body .table-wrap .tbl-head{
  background:var(--navy);color:var(--white);
  text-align:center;padding:12px 16px;
  font-size:13px;font-weight:600;letter-spacing:.4px;
}
.article-body .table-wrap table{
  width:100%;border-collapse:collapse;background:var(--white);font-size:13px;
}
.article-body .table-wrap thead tr{background:#f2f2f2;color:var(--navy);}
.article-body .table-wrap th,.article-body .table-wrap td{
  padding:10px 12px;border:1px solid #ddd;
}
.article-body .table-wrap th{font-weight:700;font-size:12px;}
.article-body .table-wrap tbody tr:nth-child(even){background:#f9f9f9;}
.article-body .table-wrap .tbl-source{
  padding:8px 14px;background:#f8f9fa;
  font-size:12px;font-style:italic;color:#555;
  border-top:1px solid var(--navy);
}

/* References section */
.references-section{
  margin-top:40px;border-top:2px solid var(--navy);
  padding-top:28px;
}
.references-section h2{
  font-family:'Cormorant Garamond',serif;
  font-size:22px;font-weight:700;color:var(--navy);
  text-transform:uppercase;letter-spacing:.8px;margin-bottom:20px;
  border-bottom:none;display:block;
}
.references-section .refs-list{
  font-family:'Libre Baskerville',serif;
  font-size:13.5px;line-height:2;
  color:#2c3e50;text-align:justify;
}
.references-section .refs-list p{
  padding-left:32px;text-indent:-32px;
  margin-bottom:10px;
}
.references-section .refs-list p:target{
  background:#fffde7;
  border-left:3px solid var(--gold);
  padding-left:8px;margin-left:-3px;
}

/* Cite + conflict boxes */
.cite-box{
  background:var(--off);border-radius:6px;
  padding:14px 18px;font-size:12.5px;
  font-family:'DM Sans',sans-serif;
  color:var(--navy);margin-top:28px;
  border:1px solid var(--border);
  line-height:1.65;
}
.cite-box strong{display:block;margin-bottom:4px;color:var(--navy);}
.license-box{
  font-size:11.5px;color:var(--mid);
  border-top:1px solid var(--border);
  padding-top:14px;margin-top:14px;
  font-family:'DM Sans',sans-serif;
  line-height:1.6;
}
.license-box a{color:var(--gold-d);}

/* Action bar */
.action-bar{
  display:flex;gap:12px;justify-content:center;
  margin-top:32px;padding-top:24px;
  border-top:1px solid var(--border);
  flex-wrap:wrap;
}
.action-btn{
  display:inline-flex;align-items:center;gap:7px;
  padding:9px 20px;border-radius:5px;
  font-size:13px;font-weight:500;
  font-family:'DM Sans',sans-serif;
  transition:var(--trans);cursor:pointer;
}
.btn-back{
  background:var(--off);color:var(--navy);
  border:1px solid var(--border);
}
.btn-back:hover{background:var(--cream);border-color:var(--gold);}
.btn-print{
  background:var(--gold);color:var(--navy);
  border:1px solid var(--gold);
}
.btn-print:hover{background:var(--gold-d);color:var(--white);}

/* Views badge */
.views-badge{
  display:inline-flex;align-items:center;gap:5px;
  font-size:11px;color:var(--mid);
  background:var(--off);border-radius:20px;
  padding:4px 10px;margin-top:6px;
}

/* Footer styles moved to footer.php */

/* ── RESPONSIVE ── */
@media(max-width:900px){
  .page-wrap{grid-template-columns:1fr;}
  .sidebar{position:static;}
}
@media(max-width:768px){
  .top-bar{padding:10px 20px;}
  .main-nav{padding-left:10px!important;}
  .journal-bar{padding:14px 20px 0;}
  .article-banner{padding:32px 20px;}
  .page-wrap{padding:0 16px 48px;margin-top:24px;}
  .article-main{padding:24px 20px;}
  }
@media(max-width:480px){
  .nav-btn{padding:8px 9px;font-size:9.5px;}
  .article-body h2{font-size:19px;}
  .article-body{font-size:14px;}
}

/* Print */
@media print{
  .top-bar,.journal-bar,.sidebar,.action-bar,.footer{display:none;}
  .page-wrap{grid-template-columns:1fr;margin:0;padding:0;}
  .article-main{box-shadow:none;border:none;padding:20px 0;}
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- ARTICLE BANNER -->
<div class="article-banner">
  <?php if (!empty($article['category'])): ?>
    <div class="category-badge"><?php echo htmlspecialchars($article['category']); ?></div>
  <?php endif; ?>
  <h1><?php echo htmlspecialchars($article['title']); ?></h1>
  <div class="banner-author"><?php echo htmlspecialchars($article['author_name']); ?></div>
  <div class="banner-meta">
    Volume 1 &nbsp;|&nbsp; Issue 1 &nbsp;|&nbsp; <?php echo date('F Y', strtotime($article['published_at'] ?? $article['created_at'])); ?>
  </div>
</div>

<!-- PAGE WRAP -->
<div class="page-wrap">

  <!-- SIDEBAR -->
  <aside class="sidebar">

    <!-- Peer Review Info -->
    <div class="sidebar-card">
      <span class="side-label">Category</span>
      <span class="side-value"><?php echo htmlspecialchars($article['category'] ?? 'Research Article'); ?></span>

      <hr class="side-divider">

      <span class="side-label">Author</span>
      <span class="side-value"><?php echo htmlspecialchars($article['author_name']); ?></span>

      <hr class="side-divider">

      <div class="date-row"><span class="date-label">Received</span><span class="date-val"><?php echo $received; ?></span></div>
      <div class="date-row"><span class="date-label">Accepted</span><span class="date-val"><?php echo $accepted; ?></span></div>
      <div class="date-row"><span class="date-label">Published</span><span class="date-val"><?php echo $pub_date; ?></span></div>

      <hr class="side-divider">

      <div class="views-badge">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        <?php echo number_format($article['view_count'] ?? 0); ?> views
      </div>
    </div>

    <!-- Download -->
    <div class="sidebar-card">
      <a href="generate-pdf.php?id=<?php echo $article_id; ?>" class="btn-download" download>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/></svg>
        Download Full PDF
      </a>
      <div class="oa-badge">🔓 Open Access</div>
    </div>

    <!-- How to Cite -->
    <div class="sidebar-card">
      <span class="side-label">How to Cite (APA)</span>
      <span class="side-value" style="font-size:11.5px;color:var(--mid);line-height:1.6;">
        <?php echo htmlspecialchars($article['author_name']); ?>. (<?php echo date('Y', strtotime($article['published_at'] ?? $article['created_at'])); ?>).
        <?php echo htmlspecialchars($article['title']); ?>.
        <em>Bharat Journal of Indigenous Knowledge Systems</em>, 1(1).
      </span>
    </div>

  </aside>

  <!-- MAIN ARTICLE CONTENT -->
  <main class="article-main">

    <!-- Abstract (if excerpt exists) -->
    <?php if (!empty($article['excerpt'])): ?>
    <div class="abstract-box">
      <h2>Abstract</h2>
      <p><?php echo htmlspecialchars($article['excerpt']); ?></p>
    </div>
    <?php endif; ?>

    <!-- Article Body -->
    <div class="article-body">
      <?php echo $article['content']; ?>
    </div>

    <!-- Cite + License -->
    <div class="cite-box">
      <strong>How to Cite (APA):</strong>
      <?php echo htmlspecialchars($article['author_name']); ?>.
      (<?php echo date('Y', strtotime($article['published_at'] ?? $article['created_at'])); ?>).
      <?php echo htmlspecialchars($article['title']); ?>.
      <em>Bharat Journal of Indigenous Knowledge Systems</em>, 1(1).
    </div>

    <div class="license-box">
      © <?php echo date('Y'); ?> The Author(s). Published by RASA.
      This is an open access article under the <a href="#">CC BY 4.0</a> license.
    </div>

    <!-- Action Bar -->
    <div class="action-bar">
      <a href="articles.php" class="action-btn btn-back">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Back to Articles
      </a>
      <button class="action-btn btn-print" onclick="window.print()">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
        Print Article
      </button>
    </div>

  </main>
</div>

<?php include 'footer.php'; ?>

</body>
</html>