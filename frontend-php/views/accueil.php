<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>WOOHP — Totally Spies Database</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="https://fonts.googleapis.com/css2?family=Bangers&family=Nunito:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- NAV -->
<nav class="nav-bar">
  <div class="nav-logo">⚡ WOOHP</div>
  <div class="nav-links">
    <a class="nav-link" href="?action=liste">Agents</a>
    <a class="nav-link" href="?action=missions">Missions</a> 
    <a class="nav-link" href="?action=gadgets">Gadgets</a>
    <a class="nav-link" href="?action=organisations">Organisations</a>
    <span class="topsecret">🔴 TOP SECRET</span>
  </div>
</nav>

<!-- HERO PLEIN ÉCRAN -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="stars" id="stars"></div>
  <div class="hero-content">
    <a href="?action=accueil" style="text-decoration: none;">
        <img class="logo-img" src="../assets/images/woohp-logo.webp" alt="Totally Spies Logo" style="transition: transform 0.3s ease-in-out;">
    </a>
    <div class="woohp-sub">WOOHP MISSION CONTROL</div>
    <div class="woohp-desc">World Organization of Human Protection · Beverly Hills, CA</div>
    
    <!-- Boutons d'accès rapides -->
    <div style="display: flex; gap: 20px; justify-content: center; margin-top: 40px; flex-wrap: wrap;">
      <a href="?action=liste" class="execute-btn" style="text-decoration: none; padding: 15px 35px; font-size: 1.2rem;">
        🕵️‍♀️ VOIR LES AGENTS
      </a>
      <a href="?action=missions" class="execute-btn" style="text-decoration: none; padding: 15px 35px; font-size: 1.2rem; background: linear-gradient(135deg, #ff9800, #f57c00);">
        🎯 VOIR LES MISSIONS
      </a>
    </div>
    
    <div class="scroll-hint" style="margin-top: 60px;">▼ SCROLL POUR DÉCOUVRIR ▼</div>
  </div>
</section>

<!-- PETITE SECTION D'INFORMATION -->
<div class="versailles-block" style="padding: 60px 20px;">
  <div class="versailles-img">
    <img src="../assets/images/versailles-totally.webp" alt="Château de Versailles">
  </div>
  <div class="versailles-text">
    <h2>📍 BIENVENUE DANS <span style="color:var(--gold)">WOOHP</span></h2>
    <p>Base de données classifiée des espionnes de l'organisation WOOHP. Accédez aux dossiers des agents, consultez les missions et découvrez les gadgets ultrasecrets.</p>
    <div class="badge-row">
      <span class="badge badge-gold">🕵️‍♀️ 3 Espionnes actives</span>
      <span class="badge badge-pink">🔮 Accès niveau 3</span>
      <span class="badge badge-gold">🏰 Missions TOP SECRET</span>
    </div>
  </div>
</div>

<footer>
  <p>WOOHP — Organisation Mondiale de Protection Humaine · <span>⚡ TOTALLY SPIES DATABASE</span> ⚡</p>
</footer>

<script>
  const starsContainer = document.getElementById('stars');
  for (let i = 0; i < 180; i++) {
    const star = document.createElement('div');
    star.classList.add('star');
    star.style.width = (Math.random() * 3 + 1) + 'px';
    star.style.height = star.style.width;
    star.style.left = Math.random() * 100 + '%';
    star.style.top = Math.random() * 100 + '%';
    star.style.setProperty('--dur', (Math.random() * 3 + 1) + 's');
    star.style.setProperty('--delay', (Math.random() * 5) + 's');
    starsContainer.appendChild(star);
  }
</script>
</body>
</html>