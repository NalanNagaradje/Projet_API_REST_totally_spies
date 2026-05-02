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

<nav class="nav-bar">
  <div class="nav-logo">⚡ WOOHP</div>
  <div class="nav-links">
    <a class="nav-link" href="?action=liste" style="background:#ff69b4;">Agents</a>
    <a class="nav-link" href="?action=missions">Missions</a> 
    <a class="nav-link" href="?action=gadgets">Gadgets</a>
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
    <div class="woohp-sub">WOOHP MISSION CONTROL</div>
    <div class="woohp-desc">World Organization of Human Protection · Beverly Hills, CA</div>
    <div class="scroll-hint">▼ SCROLL POUR CONTINUER ▼</div>
  </div>
</section>

<div class="trio-banner">
  <img class="trio-banner-bg" src="../assets/images/trio-spies.jpeg" alt="Les 3 espionnes">
  <div class="trio-banner-overlay">
    <div class="trio-text">
      <h2>LES TROIS ESPIONNES</h2>
      <p>Clover · Sam · Alex — Beverly Hills High School</p>
    </div>
  </div>
</div>

<div class="section">
  <h2 class="section-title">DOSSIERS AGENTS</h2>
  
  <div class="agents-grid">
    <?php
    $spies_json = @file_get_contents(API_BASE_URL . '/spies');
    $spies = $spies_json ? json_decode($spies_json, true) : [];
    
    $colors = [
        'Sam' => ['bg' => '#43a047', 'gradient' => 'linear-gradient(90deg, #43a047, #81c784)', 'color' => '#66bb6a'],
        'Clover' => ['bg' => '#e53935', 'gradient' => 'linear-gradient(90deg, #e53935, #ff8a80)', 'color' => '#ef5350'],
        'Alex' => ['bg' => '#1e88e5', 'gradient' => 'linear-gradient(90deg, #1e88e5, #90caf9)', 'color' => '#42a5f5']
    ];
    
    foreach ($spies as $spy):
        $name = $spy['name'];
        $color = isset($colors[$name]) ? $colors[$name] : ['gradient' => 'linear-gradient(90deg, #ff69b4, #ff1493)', 'color' => '#ff69b4'];
    ?>
    <div class="agent-card">
      <div class="agent-img-wrap">
        <img src="../assets/images/<?= strtolower($name) ?>.webp" alt="<?= $name ?>" onerror="this.src='data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20100%20100%22%3E%3Crect%20width%3D%22100%22%20height%3D%22100%22%20fill%3D%22%23ff69b4%22%2F%3E%3Ctext%20x%3D%2230%22%20y%3D%2260%22%20fill%3D%22white%22%3E🕵️‍♀️%3C%2Ftext%3E%3C%2Fsvg%3E'">
      </div>
      <div class="agent-color-bar" style="background: <?= $color['gradient'] ?>;"></div>
      <div class="agent-info">
        <div class="agent-name" style="color:<?= $color['color'] ?>;"><?= strtoupper($spy['name']) ?></div>
        <div class="agent-id" style="font-size: 0.8rem; color: #ffd700; margin-bottom: 5px;">ID: <?= $spy['id'] ?></div>
        <div class="agent-role">Agent · <?= htmlspecialchars($spy['specialty'] ?? 'Espionne') ?></div>
        <div class="agent-tags">
          <?php 
          $tags = explode(',', $spy['specialty'] ?? 'Infiltration,Combat');
          foreach($tags as $tag): ?>
          <span class="tag"><?= trim($tag) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="agent-gadget">🔧 Gadget : <?= htmlspecialchars($spy['gadget']['gadget_name'] ?? 'Aucun') ?> <?= isset($spy['gadget']['power_level']) ? '⚡'.$spy['gadget']['power_level'] : '' ?></div>
        <div style="margin-top: 12px;">
          <a href="?action=detail&id=<?= $spy['id'] ?>" class="execute-btn" style="padding: 5px 15px; font-size: 0.8rem; text-decoration: none; background: linear-gradient(135deg, #ff69b4, #ff1493);">🔍 Voir dossier</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

<?php if ($resultat): ?>
    <?php if ($donnees && !isset($donnees[0]) && isset($donnees['id'])): ?>
        <!-- Détail de l'agent -->
        <div class="detail-card">
            <h3><i class="fas fa-id-card"></i> <?= htmlspecialchars($resultat) ?></h3>
            <table class="detail-table">
                <tr><td><i class="fas fa-hashtag"></i> ID</td><td><?= $donnees['id'] ?? '-' ?></td></tr>
                <tr><td><i class="fas fa-user"></i> Nom</td><td><?= htmlspecialchars($donnees['name'] ?? '-') ?></td></tr>
                <tr><td><i class="fas fa-code"></i> Nom de code</td><td><?= htmlspecialchars($donnees['code_name'] ?? '-') ?></td></tr>
                <tr><td><i class="fas fa-calendar-alt"></i> Âge</td><td><?= $donnees['age'] ?? '-' ?></td></tr>
                <tr><td><i class="fas fa-star"></i> Spécialité</td><td><?= htmlspecialchars($donnees['specialty'] ?? '-') ?></td></tr>
                <tr><td><i class="fas fa-microchip"></i> Gadget</td><td><?= htmlspecialchars($donnees['gadget']['gadget_name'] ?? 'Aucun') ?> (niveau <?= $donnees['gadget']['power_level'] ?? '-' ?>)</td></tr>
                <tr><td><i class="fas fa-tasks"></i> Missions</td><td>
                    <?php if (!empty($donnees['missions'])): ?>
                        <ul style="margin:0; padding-left:20px;">
                            <?php foreach ($donnees['missions'] as $m): ?>
                            <li><?= htmlspecialchars($m['title'] ?? '-') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        Aucune mission
                    <?php endif; ?>
                </td></tr>
            </table>
        </div>
        
    <?php elseif ($donnees && isset($donnees['message'])): ?>
        <!-- Message de succès (ajout/modification/suppression) -->
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($donnees['message'] ?? $resultat) ?>
        </div>
        
    <?php elseif ($donnees && !isset($donnees[0]) && !isset($donnees['id']) && !isset($donnees['message'])): ?>
        <!-- Autre type de message -->
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <?= htmlspecialchars($resultat) ?>
            <pre style="background:#1a1a3e; padding:15px; border-radius:15px; margin-top:10px;"><?php print_r($donnees) ?></pre>
        </div>
    <?php endif; ?>
<?php endif; ?>

  <div style="display: flex; gap: 15px; justify-content: center; margin: 50px 0 30px 0; flex-wrap: wrap;">
    <a href="?action=liste" class="execute-btn" style="background: linear-gradient(135deg, #ff69b4, #ff1493); text-decoration: none;">📋 Rafraîchir</a>
  </div>

  <!-- Formulaire ajout agent COMPLET -->
  <div class="mission-panel">
    <h3>➕ RECRUTER UN NOUVEL AGENT</h3>
    <form method="GET" action="">
      <input type="hidden" name="action" value="ajouter">
      <div class="form-grid">
        <div class="form-group"><label>Nom *</label><input type="text" name="nom" placeholder="Ex: Sam" required></div>
        <div class="form-group"><label>Nom de code</label><input type="text" name="code_name" placeholder="Ex: Sam"></div>
        <div class="form-group"><label>Âge</label><input type="number" name="age" placeholder="Ex: 17"></div>
        <div class="form-group"><label>Spécialité</label><input type="text" name="specialite" placeholder="Ex: Informatique"></div>
        <div class="form-group"><label>ID Organisation</label><input type="number" name="organisation_id" placeholder="1" value="1"></div>
        <div class="form-group"><label>🔧 Nom du gadget</label><input type="text" name="gadget_name" placeholder="Ex: Mini-ordinateur"></div>
        <div class="form-group"><label>⚡ Niveau power (1-10)</label><input type="number" name="power_level" min="1" max="10" value="5"></div>
        <div class="form-group"><label>📝 Description gadget</label><input type="text" name="gadget_description" placeholder="Description"></div>
        <button type="submit" class="execute-btn" style="background: #00bcd4;">➕ RECRUTER</button>
      </div>
    </form>
  </div>

  <!-- Formulaire modification agent COMPLET -->
  <div class="mission-panel">
      <h3>✏️ MODIFIER UN AGENT</h3>
      <form method="GET" action="">
          <input type="hidden" name="action" value="modifier">
          <div class="form-grid">
              <div class="form-group"><label>ID de l'agent *</label><input type="number" name="id" placeholder="ID" required></div>
              <div class="form-group"><label>Nouveau nom</label><input type="text" name="nom" placeholder="Nouveau nom"></div>
              <div class="form-group"><label>CODE NAME</label><input type="text" name="code_name" placeholder="Nouveau code"></div>
              <div class="form-group"><label>Nouvel âge</label><input type="number" name="age" placeholder="Nouvel âge"></div>
              <div class="form-group"><label>Nouvelle spécialité</label><input type="text" name="specialite" placeholder="Nouvelle spécialité"></div>
              <button type="submit" class="execute-btn" style="background: #ff9800;">✏️ MODIFIER</button>
          </div>
      </form>
  </div>

  <!-- Formulaire suppression agent -->
  <div class="mission-panel">
    <h3>❌ SUPPRIMER UN AGENT</h3>
    <form method="GET" action="" onsubmit="return confirm('Confirmer la suppression ?')">
      <input type="hidden" name="action" value="supprimer">
      <div class="form-grid">
        <div class="form-group"><label>ID de l'agent *</label><input type="number" name="id" placeholder="ID" required></div>
        <button type="submit" class="execute-btn" style="background: #f44336;">❌ SUPPRIMER</button>
      </div>
    </form>
  </div>
</div>

<div class="result-card" style="margin-top:20px;">
  <div class="result-card-header"><h3 style="color:white; margin:0;">📊 AGENTS WOOHP ACTIFS</h3></div>
  <div class="result-card-body">
    <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;">
      <?php foreach ($liste_actuelle as $s): ?>
      <div style="background: rgba(255,105,180,0.2); padding: 8px 15px; border-radius: 25px;">
        <span style="color: #ffd700;">🕵️‍♀️</span> <?= htmlspecialchars($s['name'] ?? '-') ?>
      </div>
      <?php endforeach; ?>
    </div>
    <p style="text-align: center; margin-top: 20px; color: var(--hot);">Total : <?= count($liste_actuelle) ?> agents actifs</p>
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
    const size = Math.random() * 3 + 1;
    star.style.width = size + 'px';
    star.style.height = size + 'px';
    star.style.left = Math.random() * 100 + '%';
    star.style.top = Math.random() * 100 + '%';
    star.style.setProperty('--dur', (Math.random() * 3 + 1) + 's');
    star.style.setProperty('--delay', (Math.random() * 5) + 's');
    starsContainer.appendChild(star);
  }
</script>
</body>
</html>