<?php
// Contact Page for BJIKS Website
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - BJIKS</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>
  :root {
    --navy:      #002147;
    --navy-dark: #001530;
    --navy-m:    #0a2d5e;
    --navy-l:    #163a70;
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
  body{font-family:var(--sans);background:var(--cream);color:var(--navy);min-height:100vh;}
  a{text-decoration:none;color:inherit;}

  .container{max-width:1060px;margin:0 auto;padding:0 24px;}

  /* Page Hero */
  .page-hero{
    background:linear-gradient(135deg,var(--navy) 0%,var(--navy-m) 100%);
    color:var(--white);
    padding:80px 0;text-align:center;
    position:relative;overflow:hidden;
  }
  .page-hero::before{
    content:'';position:absolute;top:0;left:0;right:0;bottom:0;
    background:url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity:0.5;
  }
  .page-hero h1{font-size:42px;font-weight:700;margin-bottom:16px;font-family:var(--serif);position:relative;z-index:1;}
  .page-hero p{font-size:18px;opacity:0.9;max-width:600px;margin:0 auto;position:relative;z-index:1;}

  /* Contact Section */
  .contact-section{
    padding:80px 0;background:var(--white);
  }
  .contact-grid{
    display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start;
  }
  .contact-info{padding:40px;background:var(--off);border-radius:12px;border:1px solid var(--border);}
  .contact-info h2{font-size:28px;color:var(--navy);margin-bottom:24px;font-family:var(--serif);}
  .contact-item{
    display:flex;align-items:flex-start;gap:16px;margin-bottom:24px;
  }
  .contact-icon{
    width:48px;height:48px;background:var(--navy);border-radius:50%;
    display:flex;align-items:center;justify-content:center;flex-shrink:0;
  }
  .contact-icon svg{width:24px;height:24px;color:var(--gold);}
  .contact-details h3{font-size:18px;color:var(--navy);margin-bottom:8px;font-weight:600;}
  .contact-details p{font-size:15px;color:var(--mid);line-height:1.6;}
  .contact-details a{color:var(--navy);font-weight:500;}
  .contact-details a:hover{color:var(--gold);}

  /* Contact Form */
  .contact-form{padding:40px;background:var(--white);border-radius:12px;border:1px solid var(--border);}
  .contact-form h2{font-size:28px;color:var(--navy);margin-bottom:24px;font-family:var(--serif);}
  .form-group{margin-bottom:20px;}
  .form-group label{display:block;font-size:14px;font-weight:500;color:var(--navy);margin-bottom:8px;}
  .form-group input,
  .form-group textarea,
  .form-group select{
    width:100%;padding:12px 16px;border:1px solid var(--border);border-radius:8px;
    font-size:15px;font-family:var(--sans);background:var(--white);
    transition:border-color var(--trans);
  }
  .form-group input:focus,
  .form-group textarea:focus,
  .form-group select:focus{
    outline:none;border-color:var(--navy);box-shadow:0 0 0 3px rgba(0,33,71,0.1);
  }
  .form-group textarea{resize:vertical;min-height:120px;}
  .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
  .submit-btn{
    background:var(--navy);color:var(--white);padding:14px 32px;border:none;
    border-radius:8px;font-size:16px;font-weight:600;cursor:pointer;
    transition:all var(--trans);display:inline-block;
  }
  .submit-btn:hover{background:var(--navy-m);transform:translateY(-2px);}

  /* Map Section */
  .map-section{
    padding:60px 0;background:var(--cream);
  }
  .map-container{
    background:var(--white);border-radius:12px;overflow:hidden;
    border:1px solid var(--border);height:400px;
    display:flex;align-items:center;justify-content:center;
    color:var(--mid);font-size:16px;
  }

  /* Responsive */
  @media(max-width:768px){
    .page-hero{padding:60px 0;}
    .page-hero h1{font-size:32px;}
    .page-hero p{font-size:16px;}
    .contact-section{padding:60px 0;}
    .contact-grid{grid-template-columns:1fr;gap:40px;}
    .form-row{grid-template-columns:1fr;}
    .contact-info,.contact-form{padding:30px;}
  }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <h1>Contact <em>Us</em></h1>
    <p>Get in touch with the BJIKS editorial team for inquiries, submissions, or collaboration opportunities.</p>
  </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
  <div class="container">
    <div class="contact-grid">
      <!-- Contact Information -->
      <div class="contact-info">
        <h2>Get in Touch</h2>
        
        <div class="contact-item">
          <div class="contact-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
              <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
          </div>
          <div class="contact-details">
            <h3>Office Address</h3>
            <p>
              Refined-Research & Analytical Support Associates (RASA) Private Limited<br>
              Hyderabad, Telangana, India<br>
              Pin Code: 500001
            </p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </div>
          <div class="contact-details">
            <h3>Email Addresses</h3>
            <p>
              <strong>Editorial Office:</strong><br>
              <a href="mailto:editor.bjiks@rasa.org.in">editor.bjiks@rasa.org.in</a><br><br>
              <strong>Submissions:</strong><br>
              <a href="mailto:submissions.bjiks@rasa.org.in">submissions.bjiks@rasa.org.in</a><br><br>
              <strong>General Inquiries:</strong><br>
              <a href="mailto:info@bjiks.rasa.org.in">info@bjiks.rasa.org.in</a>
            </p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
          </div>
          <div class="contact-details">
            <h3>Phone Numbers</h3>
            <p>
              <strong>Office:</strong> +91 81211 84095<br>
              <strong>Mobile:</strong> +91 93472 84095<br>
              <strong>WhatsApp:</strong> +91 93472 84095
            </p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/>
              <polyline points="12 6 12 12 16 14"/>
            </svg>
          </div>
          <div class="contact-details">
            <h3>Office Hours</h3>
            <p>
              Monday - Friday: 9:00 AM - 6:00 PM<br>
              Saturday: 10:00 AM - 2:00 PM<br>
              Sunday: Closed
            </p>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="contact-form">
        <h2>Send us a Message</h2>
        <form action="#" method="POST">
          <div class="form-row">
            <div class="form-group">
              <label for="name">Full Name *</label>
              <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
              <label for="email">Email Address *</label>
              <input type="email" id="email" name="email" required>
            </div>
          </div>
          
          <div class="form-group">
            <label for="subject">Subject *</label>
            <input type="text" id="subject" name="subject" required>
          </div>
          
          <div class="form-group">
            <label for="category">Category *</label>
            <select id="category" name="category" required>
              <option value="">Select a category</option>
              <option value="manuscript">Manuscript Submission</option>
              <option value="editorial">Editorial Inquiry</option>
              <option value="review">Peer Review</option>
              <option value="publication">Publication Process</option>
              <option value="technical">Technical Support</option>
              <option value="general">General Inquiry</option>
            </select>
          </div>
          
          <div class="form-group">
            <label for="message">Message *</label>
            <textarea id="message" name="message" required placeholder="Please provide detailed information about your inquiry..."></textarea>
          </div>
          
          <button type="submit" class="submit-btn">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- MAP SECTION -->
<section class="map-section">
  <div class="container">
    <div class="map-container">
      <p>Interactive map will be displayed here showing Hyderabad, India location</p>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>
