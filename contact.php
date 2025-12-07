<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | Digital Money</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top glass-nav">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.html">Digital Money</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <i class="bi bi-list fs-1"></i>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto text-center">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="index.html#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="index.html#services">Services</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contact Header -->
  <section class="hero-sm d-flex align-items-center text-center text-white">
    <div class="container">
      <h1 class="fw-bold display-5 mb-3">Contact Us</h1>
      <p class="lead">We’d love to hear from you. Reach out anytime!</p>
    </div>
  </section>

  <!-- Contact Form -->
  <section class="py-5 text-white">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <form action="mailer.php" method="POST" class="glass-form p-4 rounded" id="contactForm">
            <div class="mb-3">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
              <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            </div>
            <div class="mb-3">
              <textarea name="message" rows="4" class="form-control" placeholder="Your Message" required></textarea>
            </div>

            <!-- reCAPTCHA -->
            <div class="mb-3 text-start">
              <div class="g-recaptcha" data-sitekey="YOUR_RECAPTCHA_SITE_KEY"></div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Send Message</button>
          </form>
        </div>

        <div class="col-md-5 mt-5 mt-md-0 text-start">
          <h4 class="fw-bold mb-3 text-gradient">Office Location</h4>
          <p><i class="bi bi-geo-alt-fill text-info"></i> Plot 13B Parliamentary Avenue, Kampala, Uganda</p>
          <p><i class="bi bi-envelope-fill text-info"></i> info@digitalmoney.co.ug</p>
          <p><i class="bi bi-telephone-fill text-info"></i> +256 700 123 456</p>

          <h4 class="fw-bold mt-4 mb-3 text-gradient">Working Hours</h4>
          <p>Mon – Fri: 8:00am – 6:00pm<br>Sat: 9:00am – 2:00pm<br>Sun: Closed</p>

          <div class="mt-4">
            <iframe
              src="https://www.google.com/maps?q=Plot%2013B%20Parliamentary%20Avenue,%20Kampala,%20Uganda&output=embed"
              width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Floating WhatsApp Button -->
  <a href="https://wa.me/256700123456?text=Hello%20Digital%20Money%2C%20I%27d%20like%20to%20inquire%20about%20your%20services." 
     class="whatsapp-float" target="_blank" aria-label="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>

  <footer class="py-3 text-center text-light bg-black">
    <p>© <span id="year"></span> Digital Currency Limited | All Rights Reserved</p>
  </footer>

  <script>
    document.getElementById("year").textContent = new Date().getFullYear();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
