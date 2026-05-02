<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>WOOHP — Missions Database</title>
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
    <a class="nav-link" href="?action=missions" style="background:#ff69b4;">Missions</a> 
    <a class="nav-link" href="?action=gadgets">Gadgets</a>
    <a class="nav-link" href="?action=organisations">Organisations</a>
    <span class="topsecret">🔴 TOP SECRET</span>
  </div>
</nav>

<!-- HERO -->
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

<!-- MISSIONS SECTION -->
<div class="section">
  <h2 class="section-title">📋 MISSIONS WOOHP</h2>
  
  <!-- ========== 1. AFFICHAGE DES MISSIONS (EN PREMIER) ========== -->
  <?php
  $missions_json = @file_get_contents(API_BASE_URL . '/missions');
  $all_missions = $missions_json ? json_decode($missions_json, true) : [];
  ?>
  
  <?php if (!empty($all_missions)): ?>
  <div class="result-card" style="margin-bottom: 40px;">
    <div class="result-card-header">
      <h3 style="color:white; margin:0;">🎯 LISTE DES MISSIONS</h3>
    </div>
    <div class="result-card-body">
      <table class="data-table">
        <thead>
          <tr><th>ID</th><th>Mission</th><th>Méchant</th><th>Danger</th><th>Lieu</th></tr>
        </thead>
        <tbody>
          <?php foreach ($all_missions as $m): ?>
          <tr class="danger-<?= $m['danger_level'] ?? 3 ?>">
            <td>#<?= $m['id'] ?? '-' ?></td>
            <td><?= htmlspecialchars($m['title'] ?? '-') ?></td>
            <td><?= htmlspecialchars($m['villain'] ?? '-') ?></td>
            <td>
              <div class="danger-bar">
                <div class="danger-fill" style="width: <?= ($m['danger_level'] ?? 5) * 10 ?>%"></div>
                <span><?= $m['danger_level'] ?? 5 ?>/10</span>
              </div>
            </td>
            <td><?= htmlspecialchars($m['location'] ?? '-') ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php else: ?>
  <div class="result-card" style="margin-bottom: 40px;">
    <div class="result-card-header">
      <h3 style="color:white; margin:0;">🎯 LISTE DES MISSIONS</h3>
    </div>
    <div class="result-card-body">
      <p>Aucune mission enregistrée pour le moment.</p>
    </div>
  </div>
  <?php endif; ?>

  <!-- ========== 2. MESSAGE DE RETOUR D'ACTION ========== -->
<?php if ($resultat && $donnees && !isset($donnees[0]) && !isset($donnees['title'])): ?>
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

  <!-- ========== 3. BOUTON RAFRAÎCHIR SEULEMENT ========== -->
  <div style="display: flex; gap: 15px; justify-content: center; margin: 30px 0 30px 0; flex-wrap: wrap;">
    <a href="?action=missions" class="execute-btn" style="background: linear-gradient(135deg, #ff69b4, #ff1493); text-decoration: none;">🎯 Rafraîchir</a>
  </div>

  <!-- ========== 4. FORMULAIRES ========== -->

  <!-- Formulaire ajout mission avec DATE -->
  <div class="mission-panel">
    <h3>➕ AJOUTER UNE MISSION</h3>
    <form method="GET" action="">
      <input type="hidden" name="action" value="ajouter_mission">
      <div class="form-grid">
        <div class="form-group">
          <label>Titre *</label>
          <input type="text" name="titre" placeholder="Nom de la mission" required>
        </div>
        <div class="form-group">
          <label>Méchant</label>
          <input type="text" name="mechant" placeholder="Nom du méchant">
        </div>
        <div class="form-group">
          <label>Danger (1-10)</label>
          <input type="number" name="danger" min="1" max="10" value="5">
        </div>
        <div class="form-group">
          <label>Lieu</label>
          <input type="text" name="lieu" placeholder="Lieu">
        </div>
        <div class="form-group">
          <label>Date</label>
          <input type="date" name="date">
        </div>
        <button type="submit" class="execute-btn" style="background: #00bcd4;">➕ AJOUTER</button>
      </div>
    </form>
  </div>

  <!-- Formulaire suppression -->
  <div class="mission-panel">
    <h3>❌ SUPPRIMER UNE MISSION</h3>
    <form method="GET" action="" onsubmit="return confirm('Confirmer la suppression ?')">
      <input type="hidden" name="action" value="supprimer_mission">
      <div class="form-grid">
        <div class="form-group">
          <label>ID de la mission</label>
          <input type="number" name="id" placeholder="ID mission" required>
        </div>
        <button type="submit" class="execute-btn" style="background: #f44336;">❌ SUPPRIMER</button>
      </div>
    </form>
  </div>

  <!-- Formulaire affectation -->
  <div class="mission-panel">
    <h3>🔗 AFFECTER UNE ESPIONNE</h3>
    <form method="GET" action="">
      <input type="hidden" name="action" value="affecter">
      <div class="form-grid">
        <div class="form-group">
          <label>ID Espionne</label>
          <input type="number" name="spy_id" placeholder="ID espionne" required>
        </div>
        <div class="form-group">
          <label>ID Mission</label>
          <input type="number" name="mission_id" placeholder="ID mission" required>
        </div>
        <button type="submit" class="execute-btn" style="background: #ff9800;">🔗 AFFECTER</button>
      </div>
    </form>
  </div>

  <!-- Formulaire pour RETIRER une espionne d'une mission -->
  <div class="mission-panel">
    <h3>🗑️ RETIRER UNE ESPIONNE D'UNE MISSION</h3>
    <form method="GET" action="" onsubmit="return confirm('Confirmer le retrait ?')">
      <input type="hidden" name="action" value="retirer_mission">
      <div class="form-grid">
        <div class="form-group">
          <label>ID Espionne</label>
          <input type="number" name="spy_id" placeholder="ID espionne" required>
        </div>
        <div class="form-group">
          <label>ID Mission</label>
          <input type="number" name="mission_id" placeholder="ID mission" required>
        </div>
        <button type="submit" class="execute-btn" style="background: #9c27b0;">🗑️ RETIRER</button>
      </div>
    </form>
  </div>
</div>

<!-- STATISTIQUES -->
<div class="result-card" style="margin: 0 20px 30px 20px;">
  <div class="result-card-header">
    <h3 style="color:white; margin:0;">📊 STATISTIQUES MISSIONS</h3>
  </div>
  <div class="result-card-body">
    <p>Total : <?= count($all_missions) ?> missions enregistrées</p>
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