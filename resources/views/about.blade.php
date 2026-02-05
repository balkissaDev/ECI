<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>À propos - ECI</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
  <link rel="stylesheet" href="{{ asset('css/about.css') }}">
  <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
  <link rel="stylesheet" href="{{ asset('css/inscription.css') }}">
  <link rel="stylesheet" href="{{ asset('css/programs.css') }}">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <!-- Header -->
  <header>
    <div class="container header-container">
      <!-- Logo -->
      <a href="index.html" class="logo">
        <img src="Images/logoECI.png" alt="Logo ECI">
      </a>

      <!-- Barre de recherche -->
      <div class="search-bar">
        <input type="text" placeholder="Rechercher..." id="searchInput">
        <button type="button" id="searchBtn">🔍</button>
      </div>

      <!-- Navigation -->
      <nav class="nav">
      <ul class="nav-links">
    <li><a href="{{ url('/') }}" class="nav-link">Accueil</a></li>
    <li><a href="{{ url('/about') }}" class="nav-link">À propos</a></li>
    <li><a href="{{ url('/programs') }}" class="nav-link">Programmes</a></li>
    <li><a href="{{ url('/inscription') }}" class="nav-link">Inscription</a></li>
    <li><a href="{{ url('/contact') }}" class="nav-link">Contact</a></li>
</ul>
      </nav>

      <!-- Burger menu mobile -->
      <div class="burger">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </header>


  <!-- Section À propos -->
  <section class="about container">
    <h2>À propos de l’ECI</h2>
    <p>L’École de la Citoyenneté Malienne (ECI) est dédiée à la formation de jeunes citoyens responsables, engagés et solidaires. Notre mission est de développer le sens de l’éthique, de la responsabilité sociale et de l’engagement civique.</p>
    <p>Nous proposons des programmes éducatifs, des ateliers pratiques et des activités citoyennes pour permettre aux jeunes de devenir des acteurs positifs dans leur communauté.</p>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-container container">
      <!-- À propos -->
      <div class="footer-about">
        <h3>École de la Citoyenneté - ECI</h3>
        <p>Promouvoir la citoyenneté et l’éducation civique au Mali. Apprendre, partager et construire ensemble un avenir meilleur.</p>
      </div>

      <!-- Liens utiles -->
      <div class="footer-links">
        <h4>Liens rapides</h4>
        <ul class="nav-links">
    <li><a href="{{ url('/') }}" class="nav-link">Accueil</a></li>
    <li><a href="{{ url('/about') }}" class="nav-link">À propos</a></li>
    <li><a href="{{ url('/programs') }}" class="nav-link">Programmes</a></li>
    <li><a href="{{ url('/inscription') }}" class="nav-link">Inscription</a></li>
    <li><a href="{{ url('/contact') }}" class="nav-link">Contact</a></li>
</ul>
      </div>

      <!-- Contact & réseaux sociaux -->
      <div class="footer-contact">
        <h4>Contactez-nous</h4>
        <p><i class="fas fa-envelope"></i> <a href="mailto:contact@eci-mali.org">contact@eci-mali.org</a></p>
        <p><i class="fas fa-phone"></i> +223 00 00 00 00</p>
        <div class="social-icons">
          <a href="https://www.facebook.com/eci" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/eci" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="https://www.linkedin.com/company/eci" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2025 ECI - Tous droits réservés</p>
    </div>
  </footer>


  <script src="js/main.js"></script>
</body>
</html>
