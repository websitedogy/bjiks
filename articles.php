<?php
// BJIKS Public Articles Page
require_once 'pages/db.php';

$articles = [];
try {
    $stmt = $conn->prepare("
        SELECT id, title, slug, excerpt, author_name, category, published_at, created_at, featured_image
        FROM issues 
        WHERE status = 'published'
        ORDER BY published_at DESC
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
} catch (Exception $e) {
    $error_msg = "Error loading articles: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Current Issues — BJIKS</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
:root {
  --navy:      #002147;
  --navy-dark: #001530;   /* ✅ ADDED — used by footer.php background */
  --navy-m:    #0a2d5e;
  --navy-l:    #163a70;
  --gold:      #D4AF37;
  --gold-l:    #e8cb5e;
  --gold-d:    #b8960c;
  --cream:     #faf8f3;
  --off:       #f0ebe0;
  --mid:       #6b7a8d;
  --white:     #ffffff;
  --serif:     'Cormorant Garamond', serif;  /* ✅ ADDED — used by footer.php .footer-brand .name */
  --border:    rgba(0,33,71,.09);
  --shadow:    0 2px 16px rgba(0,33,71,.08);
  --trans:     0.24s cubic-bezier(.4,0,.2,1);
}

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--navy);min-height:100vh;}
h1,h2,h3,h4{font-family:'Cormorant Garamond',serif;}
a{text-decoration:none;color:inherit;}

/* ✅ ADDED — used by footer.php .container wrapper */
.container{max-width:1060px;margin:0 auto;padding:0 24px;}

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
.si{
  width:30px;height:30px;border-radius:50%;
  background:rgba(255,255,255,.1);
  display:flex;align-items:center;justify-content:center;
  cursor:pointer;transition:var(--trans);
}
.si:hover{background:var(--gold);transform:scale(1.1);}
.search-pill{
  display:flex;align-items:center;gap:8px;
  padding:7px 15px;background:rgba(255,255,255,.1);
  border-radius:20px;color:rgba(255,255,255,.65);
  font-size:12px;cursor:pointer;transition:var(--trans);
}
.search-pill:hover{background:rgba(255,255,255,.15);color:var(--white);}

/* ── JOURNAL BAR ── */
.journal-bar{
  background:var(--white);
  padding:18px 40px 0;
  text-align:center;
  border-bottom:1px solid var(--border);
  box-shadow:0 1px 6px rgba(0,33,71,.05);
}
.journal-title{
  font-family:'Cormorant Garamond',serif;
  font-size:19px;font-weight:700;
  color:var(--navy);letter-spacing:.2px;line-height:1.3;margin-bottom:3px;
}
.journal-meta{font-size:10px;color:var(--mid);letter-spacing:.5px;margin-bottom:10px;}
.main-nav{
  display:flex;justify-content:flex-start;align-items:center;
  gap:0;border-top:.5px solid var(--border);
  flex-wrap:wrap;padding-left:160px;
}
.nav-btn{
  padding:9px 15px;font-size:10.5px;font-weight:500;
  letter-spacing:.85px;color:var(--navy);cursor:pointer;
  border-bottom:2.5px solid transparent;
  transition:all .2s;text-transform:uppercase;
  background:none;border-left:none;border-right:none;border-top:none;
  font-family:'DM Sans',sans-serif;
  display:inline-block;
}
.nav-btn:hover{border-bottom-color:var(--gold);color:var(--gold-d);}
.nav-btn.active{border-bottom-color:var(--navy);color:var(--navy);font-weight:600;}
.nav-right{margin-left:auto;display:flex;gap:7px;align-items:center;padding:6px 0;}
.register-btn{
  background:var(--gold)!important;color:var(--navy)!important;
  border:1px solid var(--gold)!important;border-radius:3px;
  padding:6px 14px!important;font-weight:600;font-size:10.5px!important;
}
.register-btn:hover{background:var(--gold-l)!important;transform:translateY(-1px);}
.login-btn{
  background:transparent!important;color:var(--gold)!important;
  border:1px solid var(--gold)!important;border-radius:3px;
  padding:6px 14px!important;font-weight:600;font-size:10.5px!important;
}
.login-btn:hover{background:var(--gold)!important;color:var(--navy)!important;transform:translateY(-1px);}

/* ── PAGE HERO (slim) ── */
.page-hero{
  background:var(--navy);
  padding:36px 40px;
  text-align:center;
  position:relative;overflow:hidden;
}
.page-hero::before{
  content:'';position:absolute;inset:0;
  background:radial-gradient(ellipse at 70% 50%,rgba(212,175,55,.10) 0%,transparent 65%);
}
.page-hero-inner{position:relative;z-index:1;}
.page-hero h1{
  font-size:clamp(24px,4vw,36px);font-weight:600;
  color:var(--white);line-height:1.2;margin-bottom:8px;
}
.page-hero h1 em{font-style:italic;color:var(--gold);}
.page-hero p{
  font-size:14px;color:rgba(255,255,255,.65);
  max-width:520px;margin:0 auto;line-height:1.6;
}

/* ── MAIN CONTENT ── */
.main-content{
  max-width:1060px;margin:36px auto;padding:0 24px 60px;
}

/* ── FILTER BAR ── */
.filter-bar{
  display:flex;align-items:center;justify-content:space-between;
  margin-bottom:22px;flex-wrap:wrap;gap:12px;
}
.filter-bar h2{
  font-size:22px;font-weight:600;color:var(--navy);
  border-left:3px solid var(--gold);padding-left:12px;
}
.filter-pills{display:flex;gap:8px;flex-wrap:wrap;}
.pill{
  padding:5px 14px;border-radius:20px;font-size:11.5px;font-weight:500;
  cursor:pointer;transition:var(--trans);
  border:1.5px solid var(--border);color:var(--mid);background:var(--white);
}
.pill:hover,.pill.active{
  background:var(--navy);color:var(--white);border-color:var(--navy);
}
.result-count{
  font-size:12px;color:var(--mid);
  background:var(--white);border:1px solid var(--border);
  border-radius:20px;padding:4px 12px;
}

/* ── ARTICLES GRID ── */
.articles-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
  gap:20px;
}

/* ── ARTICLE CARD ── */
.article-card{
  background:var(--white);
  border:1px solid var(--border);
  border-radius:8px;
  padding:22px 24px 18px;
  display:flex;flex-direction:column;
  transition:var(--trans);
  cursor:pointer;
  position:relative;
  overflow:hidden;
}
.article-card::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:3px;
  background:var(--gold);
  transform:scaleX(0);
  transform-origin:left;
  transition:transform .25s ease;
}
.article-card:hover{
  box-shadow:0 6px 28px rgba(0,33,71,.12);
  transform:translateY(-3px);
  border-color:rgba(212,175,55,.35);
}
.article-card:hover::before{transform:scaleX(1);}

.card-category{
  display:inline-block;
  font-size:10px;font-weight:600;
  letter-spacing:1px;text-transform:uppercase;
  color:var(--gold-d);
  background:rgba(212,175,55,.1);
  border-radius:3px;
  padding:3px 8px;
  margin-bottom:10px;
  align-self:flex-start;
}
.card-title{
  font-size:17px;font-weight:600;color:var(--navy);
  line-height:1.35;margin-bottom:10px;
  font-family:'Cormorant Garamond',serif;
}
.card-excerpt{
  font-size:13px;color:var(--mid);line-height:1.65;
  flex:1;margin-bottom:16px;
  display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;
}
.card-footer{
  display:flex;align-items:center;justify-content:space-between;
  padding-top:13px;
  border-top:1px solid var(--border);
}
.card-meta{
  display:flex;flex-direction:column;gap:2px;
}
.card-author{
  font-size:12px;font-weight:500;color:var(--navy);
  display:flex;align-items:center;gap:5px;
}
.card-date{font-size:11px;color:var(--mid);}
.card-read{
  display:inline-flex;align-items:center;gap:4px;
  font-size:11.5px;font-weight:600;color:var(--gold-d);
  padding:6px 12px;border:1.5px solid var(--gold);
  border-radius:4px;transition:var(--trans);white-space:nowrap;
}
.card-read:hover{background:var(--gold);color:var(--navy);}
.card-read svg{width:12px;height:12px;flex-shrink:0;}

/* Avatar circle */
.avatar{
  width:28px;height:28px;border-radius:50%;
  background:var(--navy);color:var(--gold);
  font-size:11px;font-weight:700;
  display:flex;align-items:center;justify-content:center;
  flex-shrink:0;
}

/* ── EMPTY STATE ── */
.empty-state{
  text-align:center;padding:80px 20px;
  background:var(--white);border-radius:8px;
  border:1px dashed var(--border);
}
.empty-icon{
  width:64px;height:64px;margin:0 auto 20px;
  background:var(--off);border-radius:50%;
  display:flex;align-items:center;justify-content:center;
}
.empty-state h3{font-size:22px;color:var(--navy);margin-bottom:8px;}
.empty-state p{font-size:14px;color:var(--mid);line-height:1.6;}

/* ── ERROR STATE ── */
.error-state{
  background:var(--white);border-radius:8px;
  border:1px solid #fcd;padding:24px;
  color:#c0392b;font-size:14px;
}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  .top-bar{padding:10px 20px;}
  .main-nav{padding-left:10px!important;}
  .journal-bar{padding:14px 20px 0;}
  .page-hero{padding:28px 20px;}
  .main-content{padding:0 16px 48px;margin-top:24px;}
  .articles-grid{grid-template-columns:1fr;}
  .filter-bar{flex-direction:column;align-items:flex-start;}
  .container{padding:0 16px;}
}
@media(max-width:480px){
  .nav-btn{padding:8px 10px;font-size:9.5px;}
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- PAGE HERO (slim) -->
<section class="page-hero">
  <div class="page-hero-inner">
    <h1>Current <em>Issues</em></h1>
    <p>Browse peer-reviewed research on indigenous knowledge systems published by BJIKS.</p>
  </div>
</section>

<!-- MAIN CONTENT -->
<div class="main-content">

  <!-- Filter Bar -->
  <div class="filter-bar">
    <h2>Current Issues</h2>
    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
      <div class="filter-pills">
        <span class="pill active" onclick="filterCards(this,'all')">All</span>
        <span class="pill" onclick="filterCards(this,'ecology')">Ecology</span>
        <span class="pill" onclick="filterCards(this,'medicine')">Medicine</span>
        <span class="pill" onclick="filterCards(this,'language')">Language</span>
        <span class="pill" onclick="filterCards(this,'policy')">Policy</span>
      </div>
      <span class="result-count" id="resultCount">
        <?php echo count($articles); ?> article<?php echo count($articles) !== 1 ? 's' : ''; ?>
      </span>
    </div>
  </div>

  <!-- Articles -->
  <?php if (isset($error_msg)): ?>
    <div class="error-state">⚠ <?php echo htmlspecialchars($error_msg); ?></div>

  <?php elseif (!empty($articles)): ?>
    <div class="articles-grid" id="articlesGrid">
      <?php foreach ($articles as $article):
        $initials = strtoupper(substr($article['author_name'] ?? 'A', 0, 1));
        $cat = strtolower(trim($article['category'] ?? ''));
        $date = date('d M Y', strtotime($article['published_at'] ?? $article['created_at']));
        $excerpt = htmlspecialchars($article['excerpt'] ?? substr(strip_tags($article['content'] ?? ''), 0, 180) . '…');
      ?>
      <div class="article-card" data-cat="<?php echo htmlspecialchars($cat); ?>"
           onclick="location.href='article-detail.php?id=<?php echo $article['id']; ?>'">

        <?php if (!empty($article['category'])): ?>
          <span class="card-category"><?php echo htmlspecialchars($article['category']); ?></span>
        <?php endif; ?>

        <h3 class="card-title"><?php echo htmlspecialchars($article['title']); ?></h3>
        <p class="card-excerpt"><?php echo $excerpt; ?></p>

        <div class="card-footer">
          <div style="display:flex;align-items:center;gap:9px;">
            <div class="avatar"><?php echo $initials; ?></div>
            <div class="card-meta">
              <div class="card-author"><?php echo htmlspecialchars($article['author_name'] ?? '—'); ?></div>
              <div class="card-date"><?php echo $date; ?></div>
            </div>
          </div>
          <a class="card-read" href="article-detail.php?id=<?php echo $article['id']; ?>"
             onclick="event.stopPropagation()">
            Read
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  <?php else: ?>
    <div class="empty-state">
      <div class="empty-icon">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#6b7a8d" stroke-width="1.5">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
          <line x1="16" y1="13" x2="8" y2="13"/>
          <line x1="16" y1="17" x2="8" y2="17"/>
          <polyline points="10 9 9 9 8 9"/>
        </svg>
      </div>
      <h3>No Articles Published Yet</h3>
      <p>Our editorial team is reviewing manuscripts.<br>Check back soon for new research.</p>
    </div>
  <?php endif; ?>

</div>

<?php include 'footer.php'; ?>

<script>
function filterCards(el, cat) {
  document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
  el.classList.add('active');

  const cards = document.querySelectorAll('.article-card');
  let count = 0;
  cards.forEach(card => {
    const match = cat === 'all' || card.dataset.cat.includes(cat);
    card.style.display = match ? '' : 'none';
    if (match) count++;
  });

  const rc = document.getElementById('resultCount');
  if (rc) rc.textContent = count + ' article' + (count !== 1 ? 's' : '');
}
</script>
</body>
</html>