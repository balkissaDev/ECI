<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - ECI</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<header class="topbar">
    <button id="toggleSidebar" class="toggle-btn">☰</button>
    <h1>✨ Tableau de bord ECI ✨</h1>
    <div class="user-info">
        <!-- Image admin -->
        <img src="{{ asset('images/admin.png') }}" alt="Admin" class="admin-avatar" id="adminAvatar">
        <span class="admin-name">Belkis</span>

        <!-- Menu déroulant -->
        <div class="dropdown" id="dropdownMenu">
            <ul>
                <li><a href="#">⚙ Paramètres</a></li>
                <li><a href="#">🔒 Déconnexion</a></li>
            </ul>
        </div>
    </div>
</header>

    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="logo">🌍 <h2>ECI Admin</h2></div>
            <ul class="menu">
                <li><a href="{{ route('admin.dashboard') }}">📊 Dashboard</a></li>
                <li><a href="{{ route('admin.inscriptions') }}">📝 Inscriptions</a></li>
                <li><a href="#">👥 Utilisateurs</a></li>
                <li><a href="#">⚙ Paramètres</a></li>
            </ul>
        </aside>

        <!-- Main content -->
        <main class="main-content">


            <section class="content">
                @yield('content')
            </section>

            <footer class="footer">
                <p>&copy; 2026 ECI - Admin Panel 🚀</p>
            </footer>
        </main>
    </div>

    <script>
        // Toggle sidebar
        document.getElementById('toggleSidebar').addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('hidden');
        });

        // Toggle dark mode
        const darkBtn = document.getElementById('toggleDarkMode');
        darkBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            darkBtn.textContent = document.body.classList.contains('dark-mode') ? "☀️" : "🌙";
        });
    </script>
</body>
</html>
