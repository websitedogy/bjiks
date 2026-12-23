<!DOCTYPE html>
<html lang="en">
<head>
<?php
require_once __DIR__ . '/../../../auth/database/db.php';
require_once __DIR__ . '/../../includes/seo-helpers.php';
$seo = bjiks_load_page_seo($conn, 'editorial');
include __DIR__ . '/../../includes/seo-head.php';
?>
<link rel="stylesheet" href="./assets/css/editorial-board.css">

</head>
<body>

<?php
$nav_base = '../../../';
include __DIR__ . '/../../../navbar.php';
?>

<!-- â•â• HERO â•â• -->
<section class="hero">
  <div class="hero-inner">
    <h1><?php echo htmlspecialchars($seo['h1_heading']); ?></h1>
    <p>Meet the distinguished scholars and experts leading BJIKS in advancing Integrated Knowledge Systems research worldwide.</p>
  </div>
</section>

<!-- â•â• MAIN CONTENT â•â• -->
<div class="main-content">
  <div class="container">

    <!-- TAB NAV -->
    <div class="tab-nav">
      <button class="tab-btn active" onclick="showTab('eic',this)">Editor's</button>
      <button class="tab-btn" onclick="showTab('board',this)">Full Board</button>
      <button class="tab-btn" onclick="showTab('advisory',this)">Advisory Panel</button>
    </div>

    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         TAB 1 â€” EDITOR'S
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <div id="eic" class="tab-content active">
      <div class="editors-layout">

        <!-- LEFT â€” Editor-in-Chief -->
        <div class="editor-column">
          <div class="eic-card">
            <div class="eic-photo">
              <img src="../../assets/images/board/Katherasala.jpeg" alt="Dr. Srinivas Katherasala">
            </div>
            <div class="eic-info">
              <div class="role-tag">Managing Editor</div>
              <div class="name">Dr. Srinivas Katherasala</div>
              <div class="deg">PhD in Social Work, Osmania University, Hyderabad</div>
              <div class="spec">Managing Director &amp; CEO,<br>REFINED-RESEARCH &amp; ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED</div>
              <div class="email"><a href="mailto:editor.bjiks@rasaedu.org">Email: editor.bjiks@rasaedu.org</a></div>
            </div>
          </div>

          <div class="content-block">
            <h2>Editor's Vision</h2>
            <p>Dr. Srinivas Katherasala leads BJIKS with a vision to bridge Integrated Knowledge Systems with contemporary academic discourse. His expertise in social work and Integrated Knowledge studies provides the foundation for rigorous scholarly evaluation of manuscripts addressing traditional wisdom and modern societal challenges.</p>

            <h3>Research Focus</h3>
            <ul>
              <li>Integrated agricultural practices and food security systems</li>
              <li>Traditional water management and environmental conservation</li>
              <li>Social philosophy and community-based governance</li>
              <li>Ethnographic research methodologies in Integrated Knowledge contexts</li>
              <li>Policy integration of traditional knowledge systems</li>
            </ul>

            <h3>Academic Contributions</h3>

            <div class="contribution-block">
              <p><span class="contribution-lead">Dr. Srinivas Katherasala is a distinguished sociologist and an expert in Integrated Knowledge Systems,</span> currently serving as a Visiting Assistant Professor at Osmania Government Nursing College and the Faculty of Medical Sociology.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">As the founder of Refined-Research &amp; Analytical Support Associates Private Limited (RASA) and Editor-in-Chief of BJIKS,</span> he is a leading voice in the transition toward sustainable, regenerative agriculture.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">His research, indexed in Scopus and Web of Science, carries immense global weight;</span> notably, his work on soil health management was cited and honored by the European Union (EU) as a foundational concern for the development of their first Soil Management Regulation Law/Policy.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">Dr. Katherasala is a prolific author with several academic volumes published by Eliva Press,</span> including <em>"The Architecture of Self: Cognitive and Personality Perspectives"</em> and <em>"Social Welfare Programmes and History of Welfare Administration in India"</em>.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">Beyond traditional journals, his expertise is frequently featured in Wikifarmer, Countercurrents, and the Kashmir Times.</span> A recipient of the National Researcher Award from the Ministry of Culture (Govt. of India) for his roadmap on inclusive development, he also holds an Appreciation Certificate for Excellence in Social Work from the Governor of Telangana.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">He is a Life Member of the Indian Sociological Society and a member of the FAO e-Agriculture Community.</span></p>
            </div>
          </div>
        </div><!-- end left column -->

        <!-- RIGHT â€” Executive Editor -->
        <div class="editor-column">
          <div class="eic-card">
            <div class="eic-photo">
              <img src="../../assets/images/board/ram.jpeg" alt="Dr. Ram Shepherd Bheenaveni">
            </div>
            <div class="eic-info">
              <div class="role-tag">Executive Editor</div>
              <div class="name">Dr. Ram Shepherd Bheenaveni</div>
              <div class="deg">Assistant Professor &amp; Chairperson Board of Studies<br>Director, Centre for Telangana Studies, OU</div>
              <div class="spec">Department of Sociology &amp; Social Work, Osmania University, Hyderabad</div>
              <div class="email"><a href="mailto:bheenaveni@osmania.ac.in">Email: bheenaveni@osmania.ac.in</a></div>
            </div>
          </div>

          <div class="content-block">
            <h2>Executive Editor's Profile</h2>
            <p>Dr. Ram Shepherd Bheenaveni brings extensive expertise in Research Methodology, Social Theory, and Integrated Community Development to the BJIKS editorial team. As Assistant Professor and Chairperson of Board of Studies at Osmania University, he plays a crucial role in shaping academic discourse and research methodologies in Integrated Knowledge Systems.</p>

            <h3>Academic Leadership</h3>
            <ul>
              <li>Chairperson of Board of Studies, Department of Sociology &amp; Social Work</li>
              <li>Expertise in social theory and Integrated Knowledgeâ€“based community development</li>
              <li>Research focus on rural sociology and social transformation</li>
              <li>Commitment to interdisciplinary research approaches</li>
              <li>Advocate for evidence-based policy development</li>
            </ul>

            <h3>Research Contributions</h3>

            <div class="contribution-block">
              <p><span class="contribution-lead">Dr. Ram Shepherd Bheenaveni is a distinguished Indian sociologist, researcher, and educator</span> who has served as an Assistant Professor at Osmania University since 2010.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">A leading academic voice in Hyderabad, he has held prestigious administrative roles</span> including Director of the Centre for Telangana Studies, Chairman of the Board of Studies in Sociology and Social Work, and Vice-Principal of the University College of Arts and Social Sciences.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">His academic excellence is highlighted by the 2015 UGC Research Award and the 2021 Dr. Ambedkar Overseas Post-Doctoral Fellowship,</span> which facilitated his advanced research at the University of Texas Rio Grande Valley. His research publications indexed in Scopus and Web of Science bridge institutional administration with high-impact global scholarship.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">His extensive research bridges traditional knowledge with modern sociology,</span> focusing on Integrated Knowledge in health and medicine, sustainable agriculture, and marginalized communities.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">Dr. Bheenaveni is notably recognized for documenting rural healthcare practices in Telangana,</span> particularly the traditional herd immunity techniques used by shepherds involving the Amma Talli plant.</p>
            </div>
            <hr class="contrib-divider">

            <div class="contribution-block">
              <p><span class="contribution-lead">He is a prolific author on sustainable farming and an expert in social statistics,</span> having written <em>Research Methods: From Tradition to Triangulation</em>. Beyond his scholarly work on caste issues and the history of wool weavers, he contributed to the creative arts as a storywriter for the 2017 film <em>Reservation</em>.</p>
            </div>
          </div>
        </div><!-- end right column -->

      </div><!-- end editors-layout -->
    </div><!-- end #eic tab -->

    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         TAB 2 â€” FULL BOARD
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <div id="board" class="tab-content">
      <div class="content-block" style="margin-bottom:28px;">
        <h2>Editorial Board</h2>
        <p>The BJIKS Editorial Board comprises distinguished scholars from premier institutions, ensuring the highest standards of peer-review and academic excellence.</p>
      </div>

      <div class="editorial-grid">

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/one.jpg" alt="Prof. Sudershan Pasupuleti"></div>
          <div class="member-info">
            <span class="member-name">Prof. Sudershan Pasupuleti</span>
            <span class="member-designation">Professor &amp; Associate Dean</span>
            <span class="member-dept">School of Social Work</span>
            <span class="member-inst">The University of Texas Rio Grande Valley, USA</span>
            <div class="member-email"><a href="mailto:sudershan.pasupuleti@utrgv.edu">sudershan.pasupuleti@utrgv.edu</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/srinivas.jpeg" alt="Prof. Gurram Srinivas"></div>
          <div class="member-info">
            <span class="member-name">Prof. Gurram Srinivas</span>
            <span class="member-designation">Professor</span>
            <span class="member-dept">CSSS, School of Social Sciences</span>
            <span class="member-inst">Jawaharlal Nehru University, New Delhi</span>
            <div class="member-email"><a href="mailto:gsrinivas@mail.jnu.ac.in">gsrinivas@mail.jnu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/Jayanti.jpeg" alt="Prof. Jayanti Dutta"></div>
          <div class="member-info">
            <span class="member-name">Prof. Jayanti Dutta</span>
            <span class="member-designation">Professor and Programme-Director</span>
            <span class="member-dept">Malviya Mission Teachers' Training Centre</span>
            <span class="member-inst">Panjab University, Chandigarh</span>
            <div class="member-email"><a href="mailto:jayanti@pu.ac.in">jayanti@pu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/Shashi_Punam.jpeg" alt="Prof. Shashi Punam"></div>
          <div class="member-info">
            <span class="member-name">Prof. Shashi Punam</span>
            <span class="member-designation">Professor</span>
            <span class="member-dept">Department of Social Work</span>
            <span class="member-inst">Central University of Himachal Pradesh, India</span>
            <div class="member-email"><a href="mailto:shashipunam@hpcu.ac.in">shashipunam@hpcu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/Birdal.jpg" alt="Prof. Birpal Singh"></div>
          <div class="member-info">
            <span class="member-name">Prof. Birpal Singh</span>
            <span class="member-designation">Professor and Chairperson</span>
            <span class="member-dept">Panchayat Administration &amp; Nyaya Panchayat</span>
            <span class="member-inst">National Law Institute University (NLIU), Bhopal</span>
            <div class="member-email"><a href="mailto:birpalsingh@nliu.ac.in">birpalsingh@nliu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/Suresh_sir.jpeg" alt="Prof. Suresh Naik"></div>
          <div class="member-info">
            <span class="member-name">Prof. Suresh Naik</span>
            <span class="member-designation">Professor</span>
            <span class="member-dept">Department of Economics</span>
            <span class="member-inst">University of Mangalore, Karnataka, India</span>
            <div class="member-email"><a href="mailto:sureshkumbhashi@mangaloreuniversity.ac.in">sureshkumbhashi@mangaloreuniversity.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/shankar.jpeg" alt="Dr. Shankar Paripally"></div>
          <div class="member-info">
            <span class="member-name">Dr. Shankar Paripally</span>
            <span class="member-designation">Associate Professor</span>
            <span class="member-dept">Department of Education Policy</span>
            <span class="member-inst">National Institute of Educational Planning and Administration (NIEPA), Ministry of Education</span>
            <div class="member-email"><a href="mailto:shankar@niepa.ac.in">shankar@niepa.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/Sucharita.jpeg" alt="Dr. Sucharita Pujari"></div>
          <div class="member-info">
            <span class="member-name">Dr. Sucharita Pujari</span>
            <span class="member-designation">Associate Professor</span>
            <span class="member-dept">Centre for PG Studies &amp; CHRD</span>
            <span class="member-inst">NIRD&amp;PR, Hyderabad, Telangana, India</span>
            <div class="member-email"><a href="mailto:sucharitapujari@nird.gov.in">sucharitapujari@nird.gov.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/jai.png" alt="Dr. Jai Singh"></div>
          <div class="member-info">
            <span class="member-name">Dr. Jai Singh</span>
            <span class="member-designation">Associate Professor</span>
            <span class="member-dept">Department of English Literature</span>
            <span class="member-inst">EFL University, Hyderabad, Telangana, India</span>
            <div class="member-email"><a href="mailto:jai@efluniversity.ac.in">jai@efluniversity.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/shankar-sharma.webp" alt="Dr. Gouri Shankar Sharma"></div>
          <div class="member-info">
            <span class="member-name">Dr. Gouri Shankar Sharma</span>
            <span class="member-designation">Dean-HR (PGDM) &amp; Associate Professor</span>
            <span class="member-dept">GNIOT Institute of Management Studies (GIMS)</span>
            <span class="member-inst">University of Jharkhand / GIMS, Uttar Pradesh, India</span>
            <div class="member-email"><a href="mailto:gourishankarsharma@gims.net.in">gourishankarsharma@gims.net.in</a></div>
          </div>
        </div>
        
         <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/aks.jpeg" alt="Dr. Anil Kumar Singh"></div>
          <div class="member-info">
            <span class="member-name">Dr. Anil Kumar Singh</span>
            <span class="member-designation">Associate Professor</span>
            <span class="member-dept">Tourism Management</span>
            <span class="member-inst">Banaras Hindu University (BHU), Uttar Pradesh, India</span>
            <div class="member-email"><a href="mailto:akstourism@bhu.ac.in">akstourism@bhu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/ram.jpeg" alt="Dr. Ram Shepherd Bheenaveni"></div>
          <div class="member-info">
            <span class="member-name">Dr. Ram Shepherd Bheenaveni</span>
            <span class="member-designation">Assistant Professor</span>
            <span class="member-dept">Department of Sociology</span>
            <span class="member-inst">Osmania University, Hyderabad, Telangana, India</span>
            <div class="member-email"><a href="mailto:bheenaveni@osmania.ac.in">bheenaveni@osmania.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/ramulu.jpeg" alt="Dr. Sreeramulu Gosikonda"></div>
          <div class="member-info">
            <span class="member-name">Dr. Sreeramulu Gosikonda</span>
            <span class="member-designation">Assistant Professor</span>
            <span class="member-dept">Department of Sociology</span>
            <span class="member-inst">Banaras Hindu University (BHU), Uttar Pradesh, India</span>
            <div class="member-email"><a href="mailto:sreeramulug@bhu.ac.in">sreeramulug@bhu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/smruti_Ranjan_Dhal.jpeg" alt="Dr. Smruti Ranjan Dhal"></div>
          <div class="member-info">
            <span class="member-name">Dr. Smruti Ranjan Dhal</span>
            <span class="member-designation">Assistant Professor</span>
            <span class="member-dept">Dept. of Gandhian Thoughts and Peace Studies</span>
            <span class="member-inst">Central University of Gujarat, India</span>
            <div class="member-email"><a href="mailto:smruti.dhal@cug.ac.in">smruti.dhal@cug.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area"><img src="../../assets/images/board/Katherasala.jpeg" alt="Dr. Srinivas Katherasala"></div>
          <div class="member-info">
            <span class="member-name">Dr. Srinivas Katherasala</span>
            <span class="member-designation">Editor &amp; Publisher</span>
            <span class="member-dept">Refined-Research &amp; Analytical Support Associates Private Limited (RASA)</span>
            <span class="member-inst">Director &amp; CEO, Refined-Research &amp; Analytical Support Associates Private Limited (RASA), Hyderabad, India</span>
            <div class="member-email"><a href="mailto:editor.bjiks@rasaedu.org">editor.bjiks@rasaedu.org</a></div>
          </div>
        </div>

      </div>
    </div><!-- end #board tab -->

    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         TAB 3 â€” ADVISORY PANEL
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <div id="advisory" class="tab-content">
      <div class="content-block">
        <h2>Advisory Panel</h2>
        <p>Our distinguished advisory panel comprises leading scholars from prestigious institutions worldwide, providing strategic guidance and ensuring the highest academic standards for BJIKS publications.</p>

        <h3>Panel Responsibilities</h3>
        <ul>
          <li><strong>International Collaboration:</strong> Experts from BHU, NIEPA, JNU, UTRGV, Osmania University, and international institutions</li>
          <li><strong>Interdisciplinary Expertise:</strong> Covering all social sciences including sociology, anthropology, economics, law, and environmental sciences</li>
          <li><strong>Integrated Knowledge Focus:</strong> Specialists in traditional knowledge systems and community-based research</li>
          <li><strong>Policy Integration:</strong> Advisors with experience in translating research into policy recommendations</li>
        </ul>

        <h3>Strategic Guidance</h3>
        <p>The advisory panel meets quarterly to review journal progress, discuss emerging trends in Integrated Knowledge research, and provide recommendations for special issues and thematic collections. Their expertise ensures that BJIKS remains at the forefront of academic publishing in this vital field.</p>

        <h3>Global Network</h3>
        <p>Through our advisory panel's extensive international network, BJIKS maintains connections with researchers and institutions across Asia, Africa, Europe, and the Americas. This global perspective enriches our publication scope and ensures diverse representation of Integrated Knowledge Systems worldwide.</p>
      </div>

      <div class="content-block">
        <h2>Join Our Editorial Team</h2>
        <p>BJIKS welcomes expressions of interest from qualified scholars who wish to contribute to our editorial mission. Ideal candidates should have:</p>
        <ul>
          <li>PhD in a relevant field with focus on Integrated Knowledge Systems</li>
          <li>Strong publication record in peer-reviewed journals</li>
          <li>Experience with academic peer review processes</li>
          <li>Commitment to ethical research practices</li>
          <li>Interest in bridging traditional knowledge with contemporary scholarship</li>
        </ul>
        <p><strong>Contact:</strong> <a href="mailto:editor.bjiks@rasaedu.org" style="color:var(--gold-d);">editor.bjiks@rasaedu.org</a> for editorial opportunities.</p>
      </div>
    </div><!-- end #advisory tab -->

  </div>
</div>

<?php include __DIR__ . '/../../../footer.php'; ?>

<script src="./assets/js/editorial-board.js"></script>
</body>
</html>
