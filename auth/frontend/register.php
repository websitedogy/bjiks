    <?php
    // register.php - BJIKS Author & Peer Reviewer Registration
    // Include DB connection: require_once 'db.php';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Register – BJIKS Portal | RASA</title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
      <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
            <link rel="stylesheet" href="./assets/css/register.css">
    </head>

    <body>

    <?php
    define('BJIKS_SKIP_PAGE_LOADER', true);
    $nav_base = '../../';
    $footer_base = '../../';
    include __DIR__ . '/../../navbar.php';
    ?>

    <!-- Main Content -->

    <div class="main-content">

      <div class="registration-container">



        <div class="registration-header">

          <h1 class="registration-title">Create Your Account</h1>

          <p class="registration-subtitle">Select your role below to register as an Author or Peer Reviewer</p>

        </div>



        <!-- Success Banner -->

        <div class="success-banner" id="successBanner">

          <span id="successMsg">Registration successful! A confirmation email has been sent.</span>

        </div>



        <form id="regForm" method="POST" action="../backend/register_process.php" novalidate>



        <!-- ── Role Selector ── -->

        <input type="hidden" name="role" id="roleInput" value="">

        <div class="role-selector">

          <button type="button" class="role-btn" id="btnAuthor" onclick="setRole('author')">

            <span class="material-icons role-icon">edit</span>

            <span class="role-label">Author</span>

            <span class="role-desc">Submit manuscripts</span>

          </button>

          <button type="button" class="role-btn" id="btnReviewer" onclick="setRole('reviewer')">

            <span class="material-icons role-icon">science</span>

            <span class="role-label">Peer Reviewer</span>

            <span class="role-desc">Review submissions</span>

          </button>

        </div>



        <!-- ══════════ AUTHOR SECTION ══════════ -->

        <div class="form-section hidden-section" id="authorSection">



          <div class="section-label">Personal &amp; Contact Details</div>

          <div class="form-grid">



            <div class="field">

              <label>Prefix <span class="req">*</span></label>

              <select name="author_prefix" id="author_prefix">

                <option value="">— Select —</option>

                <option>Mr.</option><option>Mrs.</option>

                <option>Dr.</option><option>Prof.</option>

              </select>

              <span class="err-msg" id="err_author_prefix">Please select a prefix.</span>

            </div>
            <div class="field">

              <label>Given Name <span class="req">*</span></label>

              <input type="text" name="given_name" id="given_name" placeholder="First name">

              <span class="err-msg" id="err_given_name">Required.</span>
            </div>
            <div class="field">

              <label>Family Name <span class="req">*</span></label>

              <input type="text" name="family_name" id="family_name" placeholder="Last name / Surname">

              <span class="err-msg" id="err_family_name">Required.</span>

            </div>



            <div class="field">

              <label>Designation <span class="req">*</span></label>

              <input type="text" name="author_designation" placeholder="e.g. Assistant Professor">

            </div>



            <div class="field span-full">

              <label>Affiliation <span class="req">*</span></label>

              <input type="text" name="author_affiliation" id="author_affiliation" placeholder="University / Institution / Organisation">

              <span class="err-msg" id="err_author_affiliation">Required.</span>

            </div>



            <div class="field">

              <label>Email Address <span class="req">*</span></label>

              <input type="email" name="author_email" id="author_email" placeholder="academic@institution.edu">

              <span class="err-msg" id="err_author_email">Enter a valid email.</span>

            </div>



            <div class="field">

              <label>Mobile Number <span class="req">*</span></label>

              <input type="tel" name="author_mobile" id="author_mobile" placeholder="+91 XXXXXXXXXX">

              <span class="hint">Include country code (e.g. +91)</span>

              <span class="err-msg" id="err_author_mobile">Required.</span>

            </div>



            <div class="field">

              <label>Country <span class="req">*</span></label>

              <select name="author_country" id="author_country">

                <option value="">— Select Country —</option>

              </select>

            </div>



            <div class="field">

              <label>ORCID ID</label>

              <input type="text" name="orcid_id" id="orcid_id" placeholder="0000-0000-0000-0000" maxlength="19" autocomplete="off" spellcheck="false">

              <span class="hint">Type digits only — formats automatically as 0000-0000-0000-0000</span>

              <span class="err-msg" id="err_orcid_id">Format: 0000-0000-0000-0000</span>

            </div>



          </div>



          <div class="section-label">Login Credentials</div>

          <div class="form-grid">

            <div class="field">

              <label>Password <span class="req">*</span></label>

              <div class="pw-wrap">

                <input type="password" name="author_password" id="author_password" placeholder="Min. 8 characters">

                <button type="button" class="pw-toggle" onclick="togglePw('author_password',this)"><span class="material-icons">visibility</span></button>
              </div>
              <span class="err-msg" id="err_author_password">Min. 8 characters required.</span>
            </div>

            <div class="field">

              <label>Confirm Password <span class="req">*</span></label>

              <div class="pw-wrap">

                <input type="password" name="author_confirm_password" id="author_confirm_password" placeholder="Repeat password">

                <button type="button" class="pw-toggle" onclick="togglePw('author_confirm_password',this)"><span class="material-icons">visibility</span></button>

              </div>

              <span class="err-msg" id="err_author_confirm_password">Passwords do not match.</span>

            </div>



          </div>

        </div>

        <!-- ══ END AUTHOR ══ -->





        <!-- ══════════ REVIEWER SECTION ══════════ -->

        <div class="form-section hidden-section" id="reviewerSection">



          <div class="section-label">A — Identity</div>

          <div class="form-grid">



            <div class="field">

              <label>Prefix <span class="req">*</span></label>

              <select name="reviewer_prefix">

                <option value="">— Select —</option>

                <option>Mr.</option><option>Mrs.</option>

                <option>Dr.</option><option>Prof.</option>

              </select>

            </div>



            <div class="field">

              <label>Full Name <span class="req">*</span></label>

              <input type="text" name="reviewer_fullname" placeholder="Given Name + Family Name">

            </div>



            <div class="field">

              <label>Designation <span class="req">*</span></label>

              <input type="text" name="reviewer_designation" placeholder="e.g. Associate Professor">

            </div>



            <div class="field">

              <label>Academic Qualifications <span class="req">*</span></label>

              <input type="text" name="reviewer_qualification" placeholder="e.g. PhD, D.Litt, Post-Doc">

            </div>



            <div class="field span-full">

              <label>Affiliation <span class="req">*</span></label>

              <input type="text" name="reviewer_affiliation" placeholder="Department, University / Institution">

            </div>



          </div>



          <div class="section-label">B — Expertise</div>

          <div class="form-grid">



            <div class="field">

              <label>Area of Specialization <span class="req">*</span></label>

              <input type="text" name="specialization" placeholder="e.g. Sociology, Environmental Science">

            </div>



            <div class="field">

              <label>Key Research Interests <span class="req">*</span></label>

              <input type="text" name="research_interests" placeholder="Comma-separated keywords">

              <span class="hint">e.g. OBC Studies, Soil Health</span>

            </div>



            <div class="field">

              <label>Research Experience (Years) <span class="req">*</span></label>

              <input type="number" name="research_experience" min="0" max="60" placeholder="e.g. 12">

            </div>



            <div class="field">

              <label>ORCD link <span class="req">*</span></label>

              <input type="url" name="scholar_profile" placeholder="https://scholar.google.com/...">

              <span class="hint">Scopus or Google Scholar URL</span>

            </div>



          </div>



          <div class="section-label">C — Credentials</div>

          <div class="form-grid">



            <div class="field">

              <label>Email Address <span class="req">*</span></label>

              <input type="email" name="reviewer_email" id="reviewer_email" placeholder="professional@institution.edu">

              <span class="err-msg" id="err_reviewer_email">Enter a valid email.</span>

            </div>



            <div class="field">

              <label>Mobile Number <span class="req">*</span></label>

              <input type="tel" name="reviewer_mobile" placeholder="+91 XXXXXXXXXX">

              <span class="hint">Include country code</span>

            </div>



            <div class="field">

              <label>Country <span class="req">*</span></label>

              <select name="reviewer_country" id="reviewer_country">

                <option value="">— Select Country —</option>

              </select>

            </div>



            <div class="field">

              <label>Password <span class="req">*</span></label>

              <div class="pw-wrap">

                <input type="password" name="reviewer_password" id="reviewer_password" placeholder="Secure password">

                <button type="button" class="pw-toggle" onclick="togglePw('reviewer_password',this)"><span class="material-icons">visibility</span></button>

              </div>

              <span class="err-msg" id="err_reviewer_password">Min. 8 characters required.</span>

            </div>



            <div class="field">

              <label>Confirm Password <span class="req">*</span></label>

              <div class="pw-wrap">

                <input type="password" name="reviewer_confirm_password" id="reviewer_confirm_password" placeholder="Repeat password">

                <button type="button" class="pw-toggle" onclick="togglePw('reviewer_confirm_password',this)"><span class="material-icons">visibility</span></button>

              </div>

              <span class="err-msg" id="err_reviewer_confirm_password">Passwords do not match.</span>

            </div>



          </div>

        </div>

        <!-- ══ END REVIEWER ══ -->





        <!-- Privacy Checkbox (shared) -->

        <div class="privacy-row hidden-section" id="privacyRow">

          <input type="checkbox" id="privacy" name="privacy" value="1">

          <label for="privacy">

            I agree to the <a href="privacy-policy.php" target="_blank">Privacy Policy</a> and

            <a href="terms.php" target="_blank">Terms of Service</a> of

            Refined-Research &amp; Analytical Support Associates Private Limited (RASA).

          </label>

        </div>



        <!-- Submit -->

        <button type="submit" class="btn-submit" id="submitBtn" disabled>

          Create Account

        </button>

      </form>

      </div>

    </div>

    <?php include __DIR__ . '/../../footer.php'; ?>

        <script src="./assets/js/register.js"></script>
    </body>

    </html>