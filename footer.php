<?php
// Footer Component for BJIKS Website
?>
<style>
/* Footer Styles */
.footer{background:var(--navy);padding:24px 0 0;}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:24px;padding-bottom:20px;border-bottom:.5px solid rgba(212,175,55,.15);}
.footer-brand .name{font-family:var(--serif);font-size:18px;color:var(--gold);margin-bottom:8px;}
.footer-brand .tagline{font-size:12px;color:rgba(255,255,255,.45);line-height:1.7;max-width:260px;}
.footer-col h5{font-size:11px;font-weight:500;letter-spacing:1.2px;text-transform:uppercase;color:var(--gold);margin-bottom:14px;}
.footer-col a{display:block;font-size:13px;color:rgba(255,255,255,.5);margin-bottom:8px;cursor:pointer;transition:color .15s;text-decoration:none;}
.footer-col a:hover{color:var(--gold);}
.footer-bottom{padding:14px 0;display:flex;align-items:center;justify-content:space-between;gap:16px;}
.footer-copy{font-size:11px;color:rgba(255,255,255,.3);line-height:1.7;}
.cc-badge{display:flex;align-items:center;gap:6px;font-size:11px;color:rgba(255,255,255,.3);}

/* Responsive Footer */
@media(max-width:768px){
  .footer{padding:20px 0 0;}
  .footer-grid{grid-template-columns:1fr 1fr;gap:20px;padding-bottom:16px;}
}
@media(max-width:600px){
  .footer{padding:16px 0 0;}
  .footer-grid{grid-template-columns:1fr;gap:16px;padding-bottom:12px;}
  .footer-bottom{padding:10px 0;}
}
</style>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="name">BJIKS</div>
        <div class="tagline">Bharat Journal of Indigenous Knowledge Systems — A "Refined" peer-reviewed open access journal published by RASA Private Limited, Hyderabad, India.</div>
        <div style="margin-top:16px;display:flex;gap:10px;">
          <div class="si">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="#D4AF37">
              <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
            </svg>
          </div>
          <div class="si">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="#D4AF37">
              <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/>
              <circle cx="4" cy="4" r="2" fill="#D4AF37"/>
            </svg>
          </div>
        </div>
      </div>
      <div class="footer-col">
        <h5>Journal</h5>
        <a href="about.php">About BJIKS</a>
        <a href="editorial.php">Editorial Board</a>
        <a href="articles.php">Current Issue</a>
        <a href="articles.php">All Issues / Archive</a>
      </div>
      <div class="footer-col">
        <h5>Authors</h5>
        <a href="submit.php">Submit Manuscript</a>
        <a href="guidelines.php">Author Guidelines</a>
        <a href="guidelines.php">APC Information</a>
        <a href="guidelines.php">Ethics Policy</a>
        <a href="reviewer.php">Peer Review Process</a>
      </div>
      <div class="footer-col">
        <h5>Resources</h5>
        <a href="guidelines.php">LaTeX Template</a>
        <a href="guidelines.php">Word Template</a>
        <a href="guidelines.php">SPSS Support</a>
        <a href="articles.php">Call for Papers</a>
        <a href="contact.php">Contact Us</a>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="footer-copy">
        © 2026 BJIKS. Published by Refined-Research &amp; Analytical Support Associates (RASA) Private Limited.<br/>
        All articles are published under the Creative Commons Attribution 4.0 International License (CC BY 4.0). · Hyderabad, Telangana, India.
      </div>
      <div class="cc-badge">
        <span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--gold)">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
          </svg> CC BY 4.0
        </span>
      </div>
    </div>
  </div>
</footer>
