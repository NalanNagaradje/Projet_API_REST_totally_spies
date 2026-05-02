<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>WOOHP — Organisations Database</title>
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
    <a class="nav-link" href="?action=gadgets">Gadgets</a>
    <a class="nav-link" href="?action=organisations" style="background:#ff69b4;">Organisations</a>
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
    <div class="woohp-sub">WOOHP MISSION CONTROL</div>
    <div class="woohp-desc">World Organization of Human Protection · Beverly Hills, CA</div>
    <div class="scroll-hint">▼ SCROLL POUR CONTINUER ▼</div>
  </div>
</section>

<div class="section">
  <h2 class="section-title">🏢 ORGANISATIONS D'ESPIONNAGE</h2>
  
  <!-- ========== 1. AFFICHAGE DES ORGANISATIONS ========== -->
  <?php
  $orgs_json = @file_get_contents(API_BASE_URL . '/organisations');
  $all_orgs = $orgs_json ? json_decode($orgs_json, true) : [];
  ?>
  
  <?php if (!empty($all_orgs)): ?>
  <div class="result-card" style="margin-bottom: 40px;">
    <div class="result-card-header">
      <h3 style="color:white; margin:0;">🎯 LISTE DES ORGANISATIONS</h3>
    </div>
    <div class="result-card-body">
      <div class="agents-grid">
        <?php foreach ($all_orgs as $org): ?>
        <div class="agent-card" style="background: linear-gradient(135deg, #1a1a3e, #0d0d2b);">
          <div style="padding: 20px; text-align: center;">
            <div style="font-size: 4rem;">🏢</div>
            <div class="agent-name" style="color: #ff69b4;"><?= strtoupper($org['name']) ?></div>
            <div class="agent-role"><?= htmlspecialchars($org['acronym'] ?? 'Organisation') ?></div>
            <div class="agent-gadget" style="margin-top: 10px;">
              📍 Siège : <?= htmlspecialchars($org['headquarters'] ?? 'Non spécifié') ?>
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
      <h3 style="color:white; margin:0;">🎯 LISTE DES ORGANISATIONS</h3>
    </div>
    <div class="result-card-body">
      <p>Aucune organisation enregistrée pour le moment.</p>
    </div>
  </div>
  <?php endif; ?>

  <!-- ========== 2. MESSAGE DE RETOUR D'ACTION ========== -->
<?php if ($resultat && $donnees && !isset($donnees[0])): ?>
    <?php if (isset($donnees['message'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($donnees['message'] ?? $resultat) ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <?= htmlspecialchars($resultat) ?>
            <pre style="background:#1a1a3e; padding:15px; border-radius:15px; margin-top:10px;"><?php print_r($donnees) ?></pre>
        </div>
    <?php endif; ?>
<?php endif; ?>

  <!-- ========== 3. BOUTON RAFRAÎCHIR ========== -->
  <div style="display: flex; gap: 15px; justify-content: center; margin: 30px 0 30px 0; flex-wrap: wrap;">
    <a href="?action=organisations" class="execute-btn" style="background: linear-gradient(135deg, #ff69b4, #ff1493); text-decoration: none;">🏢 Rafraîchir</a>
  </div>

  <!-- ========== 4. FORMULAIRE AJOUT ORGANISATION ========== -->
  <div class="mission-panel">
    <h3>➕ AJOUTER UNE ORGANISATION</h3>
    <form method="GET" action="">
      <input type="hidden" name="action" value="ajouter_organisation">
      <div class="form-grid">
        <div class="form-group">
          <label>Nom *</label>
          <input type="text" name="name" placeholder="Ex: WOOHP" required>
        </div>
        <div class="form-group">
          <label>Acronyme</label>
          <input type="text" name="acronym" placeholder="Ex: WOOHP">
        </div>
        <div class="form-group">
          <label>Siège social</label>
          <input type="text" name="headquarters" placeholder="Ex: Beverly Hills, Californie">
        </div>
        <button type="submit" class="execute-btn" style="background: #00bcd4;">➕ AJOUTER</button>
      </div>
    </form>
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