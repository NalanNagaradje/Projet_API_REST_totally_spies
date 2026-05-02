<?php
require_once 'config/config.php';
require_once 'services/SpyService.php';

$resultat = '';
$donnees = null;
$liste_actuelle = null;
$vue = 'accueil';

if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'accueil': //  retour accueil
            $resultat = '';
            $donnees = null;
            $vue = 'accueil';
            break;
        // ========== REQUÊTES GET ==========
        case 'liste':
            $donnees = SpyService::getAllSpies();
            $resultat = "🕵️‍♀️ Liste de toutes les espionnes WOOHP";
            $vue = 'agents';
            break;
        
        case 'missions':
            $donnees = SpyService::getAllMissions();
            $resultat = "🎯 Liste des missions WOOHP";
            $vue = 'missions';
            break;
        
        case 'detail':
            $id = $_GET['id'] ?? 1;
            $donnees = SpyService::getSpyById($id);
            $resultat = "🔍 Dossier de l'espionne ID $id";
            $vue = 'agents';
            break;

        case 'organisations':
            $donnees = SpyService::getAllOrganisations();
            $resultat = "🏢 Liste des organisations d'espionnage";
            $vue = 'organisations';
            break;

        case 'gadgets':
            $resultat = "🔧 Liste des gadgets WOOHP";
            $vue = 'gadgets';
            break;
        
        // ========== REQUÊTE POST (Ajouter agent) ==========
        case 'ajouter':
            $nom = $_GET['nom'] ?? 'Nouvelle Espionne';
            $code_name = $_GET['code_name'] ?? $nom;
            $age = $_GET['age'] ?? null;
            $specialite = $_GET['specialite'] ?? 'Espionnage';
            $organisation_id = $_GET['organisation_id'] ?? 1;
            
            // Récupération des données gadget
            $gadget_name = $_GET['gadget_name'] ?? null;
            $power_level = $_GET['power_level'] ?? 5;
            $gadget_description = $_GET['gadget_description'] ?? null;
            
            $donnees = SpyService::addSpy($nom, $specialite, $code_name, $age, $organisation_id, $gadget_name, $power_level, $gadget_description);
            $resultat = "➕ POST - Recrutement : $nom ($specialite)";
            $vue = 'agents';
            break;
        
        // ========== REQUÊTE POST (Ajouter mission) ==========
        case 'ajouter_mission':
            $titre = $_GET['titre'] ?? 'Nouvelle Mission';
            $mechant = $_GET['mechant'] ?? null;
            $danger = $_GET['danger'] ?? 5;
            $lieu = $_GET['lieu'] ?? null;
            $date = $_GET['date'] ?? null;
            
            $donnees = SpyService::addMission($titre, $mechant, $danger, $lieu, $date);
            $resultat = "➕ POST - Mission ajoutée : $titre";
            $vue = 'missions';
            break;
        
        // ========== REQUÊTE POST (Ajouter organisation) ==========
        case 'ajouter_organisation':
            $name = $_GET['name'] ?? null;
            $acronym = $_GET['acronym'] ?? null;
            $headquarters = $_GET['headquarters'] ?? null;
            
            if ($name) {
                $donnees = SpyService::addOrganisation($name, $acronym, $headquarters);
                $resultat = "➕ POST - Organisation ajoutée : $name";
            } else {
                $donnees = null;
                $resultat = "❌ Erreur - Nom d'organisation requis";
            }
            $vue = 'organisations';
            break;

        // ========== REQUÊTE POST (Affecter) ==========
        case 'affecter':
            $spy_id = $_GET['spy_id'] ?? 1;
            $mission_id = $_GET['mission_id'] ?? 1;
            $donnees = SpyService::assignSpyToMission($spy_id, $mission_id);
            $resultat = "🔗 POST - Espionne $spy_id affectée à mission $mission_id";
            $vue = 'missions';
            break;
        
        // ========== REQUÊTE DELETE (Retirer espionne d'une mission) ==========
        case 'retirer_mission':
            $spy_id = $_GET['spy_id'] ?? 1;
            $mission_id = $_GET['mission_id'] ?? 1;
            $donnees = SpyService::removeSpyFromMission($spy_id, $mission_id);
            $resultat = "🗑️ DELETE - Espionne $spy_id retirée de la mission $mission_id";
            $vue = 'missions';
            break;
        
        // ========== REQUÊTE PUT (Modifier agent) ==========
        case 'modifier':
            $id = $_GET['id'] ?? 1;
            $nom = $_GET['nom'] ?? null;
            $age = $_GET['age'] ?? null;
            $specialite = $_GET['specialite'] ?? null;
            $code_name = $_GET['code_name'] ?? null;
            
            $donnees = SpyService::updateSpy($id, $nom, $age, $specialite, $code_name);
            $resultat = "✏️ PUT - Modification ID $id";
            $vue = 'agents';
            break;
        
        // ========== REQUÊTE DELETE (Supprimer agent) ==========
        case 'supprimer':
            $id = $_GET['id'] ?? 2;
            $donnees = SpyService::deleteSpy($id);
            $resultat = "❌ DELETE - Désactivation ID $id";
            $vue = 'agents';
            break;
        
        // ========== REQUÊTE DELETE (Supprimer mission) ==========
        case 'supprimer_mission':
            $id = $_GET['id'] ?? 1;
            $donnees = SpyService::deleteMission($id);
            $resultat = "❌ DELETE - Mission ID $id supprimée";
            $vue = 'missions';
            break;
    }
}

$liste_actuelle = SpyService::getAllSpies();

if ($vue == 'missions') {
    require_once 'views/missions.php';
} elseif ($vue == 'agents') {
    require_once 'views/spies.php';
} elseif ($vue == 'gadgets') {
    require_once 'views/gadgets.php';  // ← NOUVEAU
} elseif ($vue == 'organisations') {
    require_once 'views/organisations.php';
} else {
    require_once 'views/accueil.php';
}
?>