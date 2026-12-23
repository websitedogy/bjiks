/* ── Country list ── */

    const COUNTRIES = ["Afghanistan","Albania","Algeria","Andorra","Angola","Antigua and Barbuda","Argentina","Armenia","Australia","Austria","Azerbaijan","Bahamas","Bahrain","Bangladesh","Barbados","Belarus","Belgium","Belize","Benin","Bhutan","Bolivia","Bosnia and Herzegovina","Botswana","Brazil","Brunei","Bulgaria","Burkina Faso","Burundi","Cabo Verde","Cambodia","Cameroon","Canada","Central African Republic","Chad","Chile","China","Colombia","Comoros","Congo","Costa Rica","Croatia","Cuba","Cyprus","Czech Republic","Denmark","Djibouti","Dominica","Dominican Republic","Ecuador","Egypt","El Salvador","Equatorial Guinea","Eritrea","Estonia","Eswatini","Ethiopia","Fiji","Finland","France","Gabon","Gambia","Georgia","Germany","Ghana","Greece","Grenada","Guatemala","Guinea","Guinea-Bissau","Guyana","Haiti","Honduras","Hungary","Iceland","India","Indonesia","Iran","Iraq","Ireland","Israel","Italy","Jamaica","Japan","Jordan","Kazakhstan","Kenya","Kiribati","Kosovo","Kuwait","Kyrgyzstan","Laos","Latvia","Lebanon","Lesotho","Liberia","Libya","Liechtenstein","Lithuania","Luxembourg","Madagascar","Malawi","Malaysia","Maldives","Mali","Malta","Marshall Islands","Mauritania","Mauritius","Mexico","Micronesia","Moldova","Monaco","Mongolia","Montenegro","Morocco","Mozambique","Myanmar","Namibia","Nauru","Nepal","Netherlands","New Zealand","Nicaragua","Niger","Nigeria","North Korea","North Macedonia","Norway","Oman","Pakistan","Palau","Palestine","Panama","Papua New Guinea","Paraguay","Peru","Philippines","Poland","Portugal","Qatar","Romania","Russia","Rwanda","Saint Kitts and Nevis","Saint Lucia","Saint Vincent and the Grenadines","Samoa","San Marino","Sao Tome and Principe","Saudi Arabia","Senegal","Serbia","Seychelles","Sierra Leone","Singapore","Slovakia","Slovenia","Solomon Islands","Somalia","South Africa","South Korea","South Sudan","Spain","Sri Lanka","Sudan","Suriname","Sweden","Switzerland","Syria","Taiwan","Tajikistan","Tanzania","Thailand","Timor-Leste","Togo","Tonga","Trinidad and Tobago","Tunisia","Turkey","Turkmenistan","Tuvalu","Uganda","Ukraine","United Arab Emirates","United Kingdom","United States","Uruguay","Uzbekistan","Vanuatu","Vatican City","Venezuela","Vietnam","Yemen","Zambia","Zimbabwe"];



    function populateCountries() {

      ['author_country','reviewer_country'].forEach(id => {

        const sel = document.getElementById(id);

        COUNTRIES.forEach(c => {

          const o = document.createElement('option');

          o.value = o.textContent = c;

          sel.appendChild(o);

        });

      });

    }

    populateCountries();



    /* ── Role switching ── */

    let currentRole = '';



    function setRole(role) {

      currentRole = role;

      document.getElementById('roleInput').value = role;



      document.getElementById('btnAuthor').classList.toggle('active', role === 'author');

      document.getElementById('btnReviewer').classList.toggle('active', role === 'reviewer');



      document.getElementById('authorSection').classList.toggle('hidden-section', role !== 'author');

      document.getElementById('reviewerSection').classList.toggle('hidden-section', role !== 'reviewer');

      document.getElementById('privacyRow').classList.remove('hidden-section');

      document.getElementById('submitBtn').disabled = false;



      document.getElementById('submitBtn').innerHTML =

        role === 'author' ? '<span class="material-icons" style="vertical-align: middle; margin-right: 8px;">edit</span> Register as Author' : '<span class="material-icons" style="vertical-align: middle; margin-right: 8px;">science</span> Register as Peer Reviewer';

    }



    /* ── Password toggle ── */

    function togglePw(id, btn) {

      const inp = document.getElementById(id);

      const icon = btn.querySelector('.material-icons');

      if (inp.type === 'password') { 

        inp.type = 'text'; 

        icon.textContent = 'visibility_off';

      } else { 

        inp.type = 'password'; 

        icon.textContent = 'visibility';

      }

    }



    /* ── Client-side validation ── */

    function show(id, msg) {

      const el = document.getElementById(id);

      if (el) { el.style.display = 'block'; if (msg) el.textContent = msg; }

    }

    function hide(id) {

      const el = document.getElementById(id);

      if (el) el.style.display = 'none';

    }

    function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }

    function isValidOrcid(v) { return v === '' || /^\d{4}-\d{4}-\d{4}-\d{3}[\dX]$/.test(v); }

    function formatOrcid(value) {
      const chars = value.toUpperCase().replace(/[^0-9X]/g, '');
      let digits = '';
      for (const ch of chars) {
        if (digits.length >= 16) break;
        if (/\d/.test(ch)) digits += ch;
        else if (ch === 'X' && digits.length === 15) digits += 'X';
      }
      const parts = [];
      for (let i = 0; i < digits.length; i += 4) {
        parts.push(digits.slice(i, i + 4));
      }
      return parts.join('-');
    }

    function bindOrcidAutoFormat(input) {
      if (!input) return;
      input.addEventListener('input', function() {
        const cursor = this.selectionStart;
        const digitsBefore = this.value.slice(0, cursor).replace(/[^0-9X]/gi, '').length;
        const formatted = formatOrcid(this.value);
        this.value = formatted;
        let pos = 0;
        let count = 0;
        while (pos < formatted.length && count < digitsBefore) {
          if (/[0-9X]/.test(formatted[pos])) count++;
          pos++;
        }
        this.setSelectionRange(pos, pos);
      });
      input.addEventListener('paste', function(e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text');
        this.value = formatOrcid(pasted);
      });
    }

    bindOrcidAutoFormat(document.getElementById('orcid_id'));



    document.getElementById('regForm').addEventListener('submit', function(e) {

      e.preventDefault();

      let valid = true;



      if (!currentRole) { 

        alert('Please select Author or Peer Reviewer first.'); 

        return; 

      }



      // Clear previous error messages

      document.querySelectorAll('.err-msg').forEach(el => el.style.display = 'none');



      if (currentRole === 'author') {

        // Validate required fields
        ['given_name','family_name','author_affiliation','author_email','author_mobile','author_password','author_confirm_password'].forEach(id => {

          const val = document.getElementById(id)?.value.trim();

          if (!val) { show('err_' + id); valid = false; }

          else       { hide('err_' + id); }

        });

        

        if (!isValidEmail(document.getElementById('author_email').value)) {

          show('err_author_email'); valid = false;

        } else hide('err_author_email');



        const pw = document.getElementById('author_password').value;

        if (pw.length < 8) { show('err_author_password'); valid = false; }

        else hide('err_author_password');

        if (pw !== document.getElementById('author_confirm_password').value) {

          show('err_author_confirm_password'); valid = false;

        } else hide('err_author_confirm_password');

        const orcid = document.getElementById('orcid_id').value.trim();
        if (!isValidOrcid(orcid)) {
          show('err_orcid_id'); valid = false;
        } else hide('err_orcid_id');

      }



      if (currentRole === 'reviewer') {

        if (!isValidEmail(document.getElementById('reviewer_email').value)) {

          show('err_reviewer_email'); valid = false;

        } else hide('err_reviewer_email');



        const pw = document.getElementById('reviewer_password').value;

        if (pw.length < 8) { show('err_reviewer_password'); valid = false; }

        else hide('err_reviewer_password');

        if (pw !== document.getElementById('reviewer_confirm_password').value) {

          show('err_reviewer_confirm_password'); valid = false;

        } else hide('err_reviewer_confirm_password');

      }



      if (!document.getElementById('privacy').checked) {

        alert('Please agree to the Privacy Policy and Terms of Service.');

        valid = false;

      }



      if (valid) {

        // Show loading state

        const submitBtn = document.getElementById('submitBtn');

        const originalText = submitBtn.innerHTML;

        submitBtn.disabled = true;

        submitBtn.innerHTML = '<span class="material-icons" style="animation: spin 1s linear infinite;">refresh</span> Processing...';



        // Create form data

        const formData = new FormData(this);

        

        // Send AJAX request

        fetch('../backend/register_process.php', {

          method: 'POST',

          body: formData

        })

        .then(response => response.json())

        .then(data => {

          if (data.success) {

            // Redirect to appropriate page after successful registration
            if (data.redirect) {
              window.location.href = data.redirect;
            } else {
              // Fallback: show success message
              const banner = document.getElementById('successBanner');
              document.getElementById('successMsg').textContent = data.message;
              banner.style.display = 'flex';
              window.scrollTo({ top: 0, behavior: 'smooth' });
              
              // Reset form
              this.reset();
              setRole('');
              document.getElementById('authorSection').classList.add('hidden-section');
              document.getElementById('reviewerSection').classList.add('hidden-section');
              document.getElementById('privacyRow').classList.add('hidden-section');
              document.getElementById('submitBtn').disabled = true;
              document.getElementById('submitBtn').textContent = 'Create Account';
              document.getElementById('btnAuthor').classList.remove('active');
              document.getElementById('btnReviewer').classList.remove('active');
            }

          } else {

            // Show error message

            alert('Registration Error: ' + data.message);

          }

        })

        .catch(error => {

          console.error('Error:', error);

          alert('Registration failed. Please try again later.');

        })

        .finally(() => {

          // Restore button state

          submitBtn.disabled = false;

          submitBtn.innerHTML = originalText;

        });

      }

    });
