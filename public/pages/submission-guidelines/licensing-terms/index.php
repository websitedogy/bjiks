<?php
$page_title = 'Open Access Licensing — BJIKS | Bharat Journal of Integrated Knowledge Systems';
$meta_description = 'Open Access Licensing and Principles for BJIKS and RASA publications under the Creative Commons Attribution 4.0 International License (CC BY 4.0).';
$hero_title = 'Open Access <em>Licensing</em>';
$hero_subtitle = 'Licensing principles and Creative Commons terms for unrestricted global dissemination of scholarly knowledge.';
$policy_active = 'licensing';
$asset_prefix = './';

ob_start();
?>
<div class="content-block">
  <h2>Open Access Licensing and Principles</h2>

  <h3>1. Open Access Statement</h3>
  <p>Refined-Research &amp; Analytical Support Associates Private Limited is committed to the immediate, free, and unrestricted global dissemination of scholarly knowledge.</p>
  <ul>
    <li>All articles published by Refined-Research &amp; Analytical Support Associates Private Limited, including <strong>Bharat Journal of Integrated Knowledge Systems</strong> and associated open-access edited volumes, are accessible online immediately upon publication.</li>
    <li>There are no registration walls, paywalls, or embargo periods for readers or institutional subscribers.</li>
  </ul>

  <h3>2. Creative Commons Attribution 4.0 International License (CC BY 4.0)</h3>
  <p>To facilitate maximum reuse, adaptation, and citation while safeguarding the credit due to original authors, all our open-access literature is published under the <strong>Creative Commons Attribution 4.0 International License (CC BY 4.0)</strong>.</p>
  <p>Under the provisions of the CC BY 4.0 License, anyone is permitted to:</p>
  <ul>
    <li><strong>Share:</strong> Copy, distribute, and redistribute the material in any medium, format, or channel.</li>
    <li><strong>Adapt:</strong> Remix, transform, translate, and build upon the material for any purpose, including commercial applications.</li>
  </ul>

  <h3>3. Terms of Implementation</h3>
  <p>The public, educational institutions, and commercial entities utilizing or redistributing our open-access works must strictly adhere to the following conditions:</p>
  <ul>
    <li><strong>Attribution:</strong> You must provide appropriate credit, include a clear link to the original publication URL, cite the original author(s), and indicate explicitly if any changes or adaptations were made to the text or data.</li>
    <li><strong>No Additional Restrictions:</strong> You may not apply legal terms or technological parameters (such as Digital Rights Management or proprietary paywalls) that legally or digitally restrict others from doing anything this license permits.</li>
  </ul>
</div>
<?php
$policy_content = ob_get_clean();
include __DIR__ . '/../includes/policy-layout.php';
