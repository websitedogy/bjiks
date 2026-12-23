<?php
$page_title = 'APA 7th Edition Reference Guide — BJIKS | Bharat Journal of Integrated Knowledge Systems';
$meta_description = 'BJIKS APA 7th Edition citation and referencing guide: in-text citations, reference list formats, DOI rules, and recommended reference management tools.';
$hero_title = 'APA 7th Edition <em>Reference Guide</em>';
$hero_subtitle = 'Citation and referencing standards for manuscripts submitted to the Bharat Journal of Integrated Knowledge Systems.';
$policy_active = 'apa';
$asset_prefix = './';

ob_start();
?>
<div class="content-block">
  <h2>APA 7th Edition Reference Guide</h2>
  <p><strong>BJIKS APA 7th Edition Citation &amp; Referencing Guide</strong></p>
  <p>To maintain international scholarly standards and ensure flawless indexing compatibility, the Bharat Journal of Integrated Knowledge Systems (BJIKS) requires all manuscripts to strictly adhere to the APA (American Psychological Association) 7th Edition formatting style.</p>

  <h3>1. Core Principles of APA 7th Edition</h3>
  <ul>
    <li><strong>Author-Date System:</strong> In-text citations must include the author&rsquo;s surname and the year of publication.</li>
    <li><strong>Alphabetical Order:</strong> The reference list at the end of the manuscript must be arranged alphabetically by the primary author&rsquo;s last name.</li>
    <li><strong>DOI Integration:</strong> You must include active, clickable Digital Object Identifier (DOI) URLs (e.g., <a href="https://doi.org/10.xxxx/xxxxx" target="_blank" rel="noopener">https://doi.org/10.xxxx/xxxxx</a>) for all journal articles and digital resources where available.</li>
  </ul>

  <h3>2. In-Text Citation Formats</h3>
  <p>Use the following formatting rules depending on the number of authors assigned to the cited work:</p>
  <div class="policy-table-wrap">
    <table class="policy-table">
      <thead>
        <tr>
          <th>Author Type</th>
          <th>Parenthetical Citation (At the end of a sentence)</th>
          <th>Narrative Citation (Embedded within a sentence)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>One Author</td>
          <td>Recent trends show critical shifts in soil health (Katherasala, 2026).</td>
          <td>Katherasala (2026) argued that synthetic inputs damage soil architecture.</td>
        </tr>
        <tr>
          <td>Two Authors</td>
          <td>Academic support systems improve research outcomes (Suresh &amp; Rajesh, 2026).</td>
          <td>According to Suresh and Rajesh (2026), institutional frameworks are evolving.</td>
        </tr>
        <tr>
          <td>Three or More Authors</td>
          <td>Multi-centric data confirms these sociology dynamics (Suresh et al., 2026).</td>
          <td>Suresh et al. (2026) demonstrated that integrated knowledge systems are essential.</td>
        </tr>
        <tr>
          <td>Organization / Corporate</td>
          <td>Food security depends directly on localized agricultural policy (World Bank, 2025).</td>
          <td>The World Bank (2025) reported substantial growth in sustainable farming practices.</td>
        </tr>
      </tbody>
    </table>
  </div>
  <p><strong>Important Rule for Multiple Works:</strong> If you are citing more than one source inside the same set of parentheses, separate them using a semi-colon and list them alphabetically by the first author&rsquo;s surname: (Katherasala, 2026; Suresh &amp; Rajesh, 2026).</p>

  <h3>3. Reference List Examples (End-Matter)</h3>
  <p>Your final <strong>REFERENCES</strong> list should include the complete metadata for your citations. Use these exact structural templates based on the source type:</p>

  <h4>A. Journal Articles (With and Without DOIs)</h4>
  <ul>
    <li><strong>Template:</strong> Author, A. A., Author, B. B., &amp; Author, C. C. (Year). Title of the article. <em>Title of the Periodical</em>, <em>Volume</em>(Issue), Page numbers. URL/DOI</li>
  </ul>
  <p><strong>Example (With DOI):</strong></p>
  <div class="example">Katherasala, S., &amp; Bheenaveni, R. S. (2026). Sustainable agriculture and the political economy of soil health management in Telangana. <em>Bharat Journal of Integrated Knowledge Systems</em>, 1(1), 15&ndash;28. <a href="https://doi.org/10.xxxx/bjiks.2026.0101" target="_blank" rel="noopener">https://doi.org/10.xxxx/bjiks.2026.0101</a></div>
  <p><strong>Example (Without DOI):</strong></p>
  <div class="example">Rajesh, K. (2024). Qualitative and quantitative paradigms in modern medical sociology. <em>Indian Journal of Social Sciences</em>, 12(3), 115&ndash;123.</div>

  <h4>B. Books (Print and Digital)</h4>
  <ul>
    <li><strong>Template:</strong> Author, A. A. (Year). <em>Title of the book</em>. Publisher. DOI/URL (if applicable)</li>
  </ul>
  <p><strong>Example:</strong></p>
  <div class="example">Katherasala, S. (2025). <em>Social welfare programmes and history of welfare administration in India</em>. Eliva Press.</div>

  <h4>C. Book Chapters (In Edited Volumes)</h4>
  <ul>
    <li><strong>Template:</strong> Author, A. A. (Year). Title of the chapter. In E. E. Editor (Ed.), <em>Title of the book</em> (pp. xx&ndash;xx). Publisher.</li>
  </ul>
  <p><strong>Example:</strong></p>
  <div class="example">Suresh, M., &amp; Rajesh, L. (2026). Statistical tools in sociological modeling: An SPSS approach. In S. Katherasala (Ed.), <em>Advanced Research &amp; Analytical Frameworks</em> (pp. 45&ndash;68). RASA Publications Private Limited.</div>

  <h4>D. Online Reports, Datasets, and Websites</h4>
  <ul>
    <li><strong>Template:</strong> Organization or Author. (Year, Month Day). <em>Title of the work</em>. Website Name. URL</li>
  </ul>
  <p><strong>Example:</strong></p>
  <div class="example">Ministry of Agriculture and Farmers Welfare. (2025). <em>National report on organic farming and soil rejuvenation protocols</em>. Government of India. <a href="https://agricoop.nic.in/reports/soil-health-2025" target="_blank" rel="noopener">https://agricoop.nic.in/reports/soil-health-2025</a></div>

  <h3>4. Reference Management Tools (Highly Recommended)</h3>
  <p>To eliminate manual formatting errors, BJIKS highly encourages authors to utilize automated reference management software during manuscript draft preparation. These applications generate flawless APA 7th metadata that compiles perfectly into our systems:</p>
  <ul>
    <li><strong>Mendeley</strong> (Free reference manager and academic network)</li>
    <li><strong>EndNote</strong> (Professional research styling tool)</li>
    <li><strong>Zotero</strong> (Open-source, easy-to-use research browser extension)</li>
  </ul>
</div>
<?php
$policy_content = ob_get_clean();
include __DIR__ . '/../includes/policy-layout.php';
