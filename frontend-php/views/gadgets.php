<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>WOOHP — Gadgets Database</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="https://fonts.googleapis.com/css2?family=Bangers&family=Nunito:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="nav-bar">
  <div class="nav-logo">⚡ WOOHP</div>
  <div class="nav-links">
    <a class="nav-link" href="?action=liste">Agents</a>
    <a class="nav-link" href="?action=missions">Missions</a>
    <a class="nav-link" href="?action=gadgets" style="background:#ff69b4;">Gadgets</a>
    <a class="nav-link" href="?action=organisations">Organisations</a>
    <span class="topsecret">🔴 TOP SECRET</span>
  </div>
</nav>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="stars" id="stars"></div>
  <div class="hero-content">
    <a href="?action=accueil" style="text-decoration: none;">
        <img class="logo-img" src="../assets/images/woohp-logo.webp" alt="Totally Spies Logo" style="transition: transform 0.3s ease-in-out;">
    </a>
    <div class="woohp-sub">WOOHP GADGET DATABASE</div>
    <div class="woohp-desc">Inventaire des équipements ultra-secrets</div>
    <div class="scroll-hint">▼ SCROLL POUR CONTINUER ▼</div>  
  </div>
</section>

<div class="section">
  <h2 class="section-title">🔧 GADGETS ULTRA-SECRETS</h2>
  
  <!-- ========== AFFICHAGE DES GADGETS ========== -->
  <?php
  // Récupérer tous les espions avec leurs gadgets
  $spies_json = @file_get_contents(API_BASE_URL . '/spies');
  $all_spies = $spies_json ? json_decode($spies_json, true) : [];
  
  // Filtrer pour n'afficher que les espions qui ont un gadget
  $spies_with_gadgets = array_filter($all_spies, function($spy) {
      return isset($spy['gadget']) && !is_null($spy['gadget']);
  });
  ?>
  
  <?php if (!empty($spies_with_gadgets)): ?>
  <div class="result-card" style="margin-bottom: 40px;">
    <div class="result-card-header">
      <h3 style="color:white; margin:0;">🎯 LISTE DES GADGETS</h3>
    </div>
    <div class="result-card-body">
      <div class="agents-grid">
        <?php foreach ($spies_with_gadgets as $spy): ?>
        <div class="agent-card" style="background: linear-gradient(135deg, #1a1a3e, #0d0d2b);">
          <div style="padding: 20px;">
            <div style="font-size: 3rem; text-align: center;">🔧</div>
            <div class="agent-name" style="color: #ff69b4; text-align: center;"><?= strtoupper(htmlspecialchars($spy['gadget']['gadget_name'] ?? '-')) ?></div>
            <div class="agent-role" style="text-align: center;">Propriétaire : <?= htmlspecialchars($spy['name'] ?? '-') ?></div>
            <div class="agent-gadget" style="margin-top: 10px;">
              ⚡ Niveau power : <?= $spy['gadget']['power_level'] ?? '?' ?>/10
            </div>
            <div class="agent-gadget" style="margin-top: 5px;">
              📝 Description : <?= htmlspecialchars($spy['gadget']['description'] ?? 'Aucune description') ?>
            </div>
            <div style="margin-top: 12px; text-align: center;">
              <span class="badge badge-pink">ID Agent: <?= $spy['id'] ?? '-' ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php else: ?>
  <div class="result-card" style="margin-bottom: 40px;">
    <div class="result-card-header">
      <h3 style="color:white; margin:0;">🎯 LISTE DES GADGETS</h3>
    </div>
    <div class="result-card-body">
      <p>Aucun gadget enregistré pour le moment.</p>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- STATISTIQUES -->
<div class="result-card" style="margin: 0 20px 30px 20px;">
  <div class="result-card-header">
    <h3 style="color:white; margin:0;">📊 STATISTIQUES GADGETS</h3>
  </div>
  <div class="result-card-body">
    <p>Total : <?= count($spies_with_gadgets) ?> gadgets enregistrés</p>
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