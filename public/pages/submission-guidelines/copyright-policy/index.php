<?php
$page_title = 'Copyright Policy — BJIKS | Bharat Journal of Integrated Knowledge Systems';
$meta_description = 'Copyright policy for authors and readers of BJIKS, published by Refined-Research & Analytical Support Associates Private Limited.';
$hero_title = 'Copyright <em>Policy</em>';
$hero_subtitle = 'Author rights, publisher responsibilities, and copyright provisions for BJIKS publications.';
$policy_active = 'copyright';
$asset_prefix = './';

ob_start();
?>
<div class="content-block">
  <h2>Copyright Policy</h2>
  <p><strong>Copyright and Author Rights Policy</strong></p>

  <h3>1. Retention of Copyright by Authors</h3>
  <p>In line with modern international open-access standards and requirements, authors publishing with Refined-Research &amp; Analytical Support Associates Private Limited journals (including all journals published by Refined-Research &amp; Analytical Support Associates Private Limited) and book projects retain full, unrestricted copyright of their work without limitations.</p>

  <h3>2. Grant of Publishing Rights</h3>
  <p>Upon signing the publication agreement, authors grant the Company a non-exclusive, permanent, irrevocable license to act as the primary publisher of record. This includes the right to:</p>
  <ul>
    <li>Publish, print, and distribute the work globally in digital (PDF, HTML, XML) and print formats.</li>
    <li>Index the metadata of the article in global bibliographic databases.</li>
    <li>Migrate the content to alternative digital formats in the future to preserve structural integrity.</li>
  </ul>

  <h3>3. Comprehensive Self-Archiving Policy (Green Open Access)</h3>
  <p>We actively encourage authors to self-archive their work to maximize scientific reach. Authors retain full, unrestricted rights to deposit all versions of their manuscript across decentralized repositories without an embargo period:</p>
  <ul>
    <li><strong>Preprint Version:</strong> The initial manuscript prior to peer review.</li>
    <li><strong>Accepted Manuscript:</strong> The peer-reviewed, accepted version before final corporate typesetting.</li>
    <li><strong>Version of Record (Publisher&rsquo;s PDF):</strong> The final, typeset HTML/LaTeX/PDF version found on our official websites.</li>
  </ul>
  <p><strong>Permitted Repositories:</strong> Authors may freely upload their work to personal web portals, institutional digital repositories, subject-specific pre-print servers, and academic networks (e.g., ResearchGate, Academia.edu, ORCID). A formal link and citation to the original source on <a href="http://www.bjiks.org" target="_blank" rel="noopener">www.bjiks.org</a> or <a href="http://www.rasaedu.org" target="_blank" rel="noopener">www.rasaedu.org</a> must be included.</p>

  <h3>4. Digital Preservation and Archiving Plan</h3>
  <p>To guarantee that all published research remains permanently readable and discoverable in perpetuity, the Company implements automated internal server backups and actively works toward integrating long-term digital preservation frameworks. All published articles and datasets are archived using <strong>Unlimited Cloud Hosting</strong> services via <strong>Hostinger</strong>, providing high-speed redundancy and 99.9% uptime.</p>
</div>
<?php
$policy_content = ob_get_clean();
include __DIR__ . '/../includes/policy-layout.php';
