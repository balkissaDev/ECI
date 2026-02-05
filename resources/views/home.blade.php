<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ECI - Accueil</title>

  <!-- CSS globaux -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
  <link rel="stylesheet" href="{{ asset('css/about.css') }}">


  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="icon" href="Images/logoECI.png" type="image/png">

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

  <section class="valeurs-section">
    <div class="container valeurs-container">
      <!-- Colonne texte -->
      <div class="valeurs-texte">
        <h2>Former. Inspirer. Transformer.</h2>
        <p>
          À l’École de la Citoyenneté (ECI), nous croyons que chaque jeune détient le pouvoir de construire un Mali plus juste, plus fort et plus uni.
          Ensemble avec l’AES, nous menons des programmes d’éducation civique, de leadership et de citoyenneté active
          pour éveiller la conscience sociale et renforcer l’engagement communautaire.
        </p>
        <p>
          Nous formons des jeunes passionnés, des leaders engagés et des citoyens responsables à travers des ateliers,
          des formations pratiques et des projets concrets sur le terrain.
        </p>

        <div class="valeurs-btns">
          <a href="{{ url('/programs') }}" class="btn-primary">Découvrir nos programmes</a>
          <a href="{{ url('/inscription') }}" class="btn-secondary">Rejoindre l’aventure</a>
        </div>
      </div>

      <!-- Colonne image -->
      <div class="valeurs-image">
        <img src="Images\eciim.jpg" alt="Formation des jeunes citoyens au Mali">
      </div>
    </div>


  </section>

   <!-- Présentation rapide -->
   <section class="presentation container">
    <h3>Qui sommes-nous ?</h3>
    <p>L’École de la Citoyenneté Malienne forme les jeunes à devenir des citoyens actifs, responsables et engagés.</p>
  </section>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content container">
      <h2>Former des citoyens responsables</h2>
      <p>L’ECI est un espace d’apprentissage et d’engagement citoyen pour bâtir un Mali fort et uni.</p>
      <a href="programs.html" class="btn">Découvrir nos programmes</a>
    </div>
  </section>



  <!-- Valeurs citoyennes -->
  <section class="values container">
    <h3>Nos valeurs</h3>
    <div class="values-cards">
      <div class="card">
        <h4>Responsabilité</h4>
        <p>Agir avec conscience et intégrité dans toutes les actions.</p>
      </div>
      <div class="card">
        <h4>Engagement</h4>
        <p>Participer activement au développement de notre communauté.</p>
      </div>
      <div class="card">
        <h4>Solidarité</h4>
        <p>Construire des liens forts et soutenir les autres citoyens.</p>
      </div>
    </div>
  </section>

 <!-- Bloc de motivation dynamique -->
 <div class="motivation-section">
  <h3>🌍 Ensemble, chaque action compte</h3>
  <p>
    “Notre mission est simple : transformer les idées en actions, et les jeunes en acteurs du changement.”
    <br><strong>Rejoignez le mouvement ECI & AS — unis pour une citoyenneté active au Mali !</strong>
  </p>
</div>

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
        <ul>
          <li><a href="index.html">Accueil</a></li>
          <li><a href="about.html">À propos</a></li>
          <li><a href="programs.html">Programmes</a></li>
          <li><a href="inscription.html">Inscription</a></li>
          <li><a href="contact.html">Contact</a></li>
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
      <p>&copy; 2026 ECI - Tous droits réservés</p>
    </div>
  </footer>



  <!-- JS -->
  <script src="js/main.js"></script>
</body>
</html>
