# 🕵️‍♀️ Totally Spies API

> API REST de gestion des espionnes de l'organisation WOOHP (Totally Spies).

---

## ✨ Fonctionnalités

- 🕵️‍♀️ Gestion des espionnes (CRUD complet)
- 🎯 Gestion des missions (CRUD complet)
- 🔧 Gestion des gadgets
- 🏢 Gestion des organisations
- 🔗 Affectation des espionnes aux missions
- 🖥️ Interface web en PHP
- 📖 Documentation Swagger automatique

---

## 📚 Contexte académique

Ce projet s'inscrit dans le cadre de la SAE **"Développement & Déploiement d'une Application Web RESTful Conteneurisée"**.

Notre idée était de développer une API REST complète en s'inspirant de l'univers **Totally Spies** (Sam, Clover, Alex, WOOHP, missions, gadgets), permettant de mettre en œuvre toutes les opérations CRUD.
On a donc cree une application de gestion d'espionnage.

Nous avons développé une **API REST complète** permettant de :
- Gérer les agents 
- Gérer les missions avec leurs niveaux de danger 
- Affecter plusieurs agents à plusieurs missions
- Visualiser et administrer les données via une interface web PHP

Le projet suit les nombreux principes qu'on a vus en cours.

---

## 🛠️ Technologies

| Technologie | Usage |
|------------|-------|
| FastAPI | Framework API REST (Python) |
| SQLAlchemy | ORM |
| MySQL | Base de données |
| PHP | Interface frontend |
| Docker | Conteneurisation |
| Docker Compose | Orchestration |

---

## 📊 Modélisation des relations

| Relation | Type | Tables |
|----------|------|--------|
| Espionne ↔ Gadget | One-to-One | `spies` ↔ `spy_gadgets` |
| Organisation ↔ Espionnes | One-to-Many | `organisations` ↔ `spies` |
| Espionne ↔ Mission | Many-to-Many | `spies` ↔ `missions` |

---

## 🏗️ Structure du projet

```
Projet_API_REST_totally_spies/
│
├── README.md                          # Documentation du projet
├── .gitignore                         # Fichiers à ignorer
├── docker-compose.yml                 # Orchestration Docker
│
├── backend-api/                       # API FastAPI
│   ├── Dockerfile                     # Construction image Docker
│   ├── requirements.txt               # Dépendances Python
│   ├── main.py                        # Points d'entrée
│   ├── models.py                      # Modèles SQLAlchemy
│   ├── schemas.py                     # Schémas Pydantic
│   ├── repository.py                  # Couche DAO
│   └── database.py                    # Connexion MySQL
│
├── frontend-php/                      # Interface PHP
│   ├── Dockerfile                     # Construction image Docker
│   ├── index.php                      # Contrôleur principal
│   ├── config/
│   │   └── config.php                 # Configuration API
│   ├── services/
│   │   └── SpyService.php             # Appels API
│   ├── views/                         # Les différentes vues 
│   │   ├── accueil.php
│   │   ├── spies.php
│   │   ├── missions.php
│   │   ├── gadgets.php
│   │   └── organisations.php
│   └── assets/
│       ├── style.css                  # Feuille de style
│       └── images/                    # Images du site
│
└── database/                          # Pour le serveur de base de BDD
    └── 01-init.sql                    # Initialisation BDD
```

> **💾 Persistance des données** : Le volume Docker (`db_data`) est utilisé pour conserver les données de la base MySQL entre deux redémarrages.

> **🌐 Réseau Docker** : Le réseau dédié (`spies-network`) a été créé pour permettre la communication entre les trois services. Ce réseau de type `personnalisé` isole les conteneurs et assure une communication interne via les noms des services (`database`, `api`, `web`).

---

## 📦 Installation et lancement

### 🔧 Prérequis

- [Docker Desktop](https://www.docker.com/products/docker-desktop/)
- [Git](https://git-scm.com/)

### 🚀 Lancer le projet

```bash
git clone https://github.com/NalanNagaradje/Projet_API_REST_totally_spies.git
cd Projet_API_REST_totally_spies
docker compose up -d
```

### ⛔ Arrêter le projet

```bash
docker compose down
```

---

## 🌐 Accès aux services

| Service | URL | Description |
|---------|-----|-------------|
| 🔌 API REST | [http://localhost:5050](http://localhost:5050) | Endpoints JSON |
| 📖 Swagger UI | [http://localhost:5050/docs](http://localhost:5050/docs) | Documentation interactive |
| 🖥️ Interface PHP | [http://localhost:8080](http://localhost:8080) | Interface d'administration |

---

## 🔗 Routes API

### 🕵️ Espionnes

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| `GET` | `/spies` | Liste des espionnes |
| `GET` | `/spies/{id}` | Détail espionne |
| `POST` | `/spies` | Ajouter une espionne |
| `PUT` | `/spies/{id}` | Modifier une espionne |
| `DELETE` | `/spies/{id}` | Supprimer une espionne |

### 🎯 Missions

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| `GET` | `/missions` | Liste des missions |
| `GET` | `/missions/{id}` | Détail mission |
| `POST` | `/missions` | Ajouter une mission |
| `DELETE` | `/missions/{id}` | Supprimer une mission |
| `POST` | `/missions/{id}/spies/{spy_id}` | Affecter une espionne |
| `DELETE` | `/missions/{id}/spies/{spy_id}` | Retirer une espionne |

### 🏢 Organisations

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| `GET` | `/organisations` | Liste des organisations |
| `POST` | `/organisations` | Ajouter une organisation |

---

## 📝 Exemples de requêtes (Postman)

> 💡 Tu peux aussi tester directement via [Swagger UI](http://localhost:5050/docs)

### 🕵️ Espionnes

#### ➕ Ajouter une espionne
```
POST http://localhost:5050/spies
```
**Body (JSON) :**
```json
{
  "name": "Sam",
  "code_name": "Sam",
  "age": 17,
  "specialty": "Informatique"
}
```

#### 📋 Liste des espionnes
```
GET http://localhost:5050/spies
```

#### 🔍 Détail d'une espionne
```
GET http://localhost:5050/spies/1
```

#### ✏️ Modifier une espionne
```
PUT http://localhost:5050/spies/1
```
**Body (JSON) :**
```json
{
  "name": "Sam",
  "age": 18,
  "specialty": "Hacking"
}
```

#### ❌ Supprimer une espionne
```
DELETE http://localhost:5050/spies/1
```

---

### 🎯 Missions

#### ➕ Ajouter une mission
```
POST http://localhost:5050/missions
```
**Body (JSON) :**
```json
{
  "title": "Le mystère du laser",
  "villain": "Le Scribe",
  "danger_level": 5,
  "location": "Paris"
}
```

#### 📋 Liste des missions
```
GET http://localhost:5050/missions
```

#### 🔗 Affecter une espionne à une mission
```
POST http://localhost:5050/missions/1/spies/1
```

#### 🗑️ Retirer une espionne d'une mission
```
DELETE http://localhost:5050/missions/1/spies/1
```

#### ❌ Supprimer une mission
```
DELETE http://localhost:5050/missions/1
```

---

### 🏢 Organisations

#### ➕ Ajouter une organisation
```
POST http://localhost:5050/organisations
```
**Body (JSON) :**
```json
{
  "name": "World Organization of Human Protection",
  "acronym": "WOOHP",
  "headquarters": "Beverly Hills, Californie"
}
```

#### 📋 Liste des organisations
```
GET http://localhost:5050/organisations
```

---

## 🐳 Docker Hub

L'image Docker du backend exposant notre API est disponible sur Docker Hub : [https://hub.docker.com/r/nalannagaradje/totally-spies-api](https://hub.docker.com/r/nalannagaradje/totally-spies-api)

Commande pour récupérer l'image en local et lancer le conteneur :
```bash
docker run -p 5050:5050 nalannagaradje/totally-spies-api
```
---

## 👨‍💻 Auteurs de ce projet

| Nom | Prénom | Numéro étudiant |
|-----|--------|-----------------|
| Nagaradje | Nalan | 12103285 |
| Nagaradje | Nandan | 12101912 |

---

### ⚙️ Compétences mobilisées

- API REST avec FastAPI
- Base de données relationnelle & SQLAlchemy
- Docker & Docker Compose
- Architecture multi-services
- Structure MVC
- Frontend PHP
