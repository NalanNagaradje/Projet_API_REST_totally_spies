from fastapi import FastAPI, Depends, HTTPException, status
from fastapi.middleware.cors import CORSMiddleware
from sqlalchemy.orm import Session
from typing import List
import models
from database import engine, get_db
from repository import (
    get_all_spies, get_spy_by_id, create_spy, update_spy, delete_spy,
    get_all_missions, get_mission_by_id, create_mission, add_spy_to_mission, remove_spy_from_mission as remove_spy_from_mission_rp,  delete_mission as repo_delete_mission,
    get_all_organisations, create_organisation
)
from schemas import (
    SpyCreate, SpyResponse, SpyUpdate,
    MissionCreate, MissionResponse,
    OrganisationCreate, OrganisationResponse
)

# Créer les tables au démarrage
models.Base.metadata.create_all(bind=engine)

# Créer l'application FastAPI
app = FastAPI(
    title="Totally Spies API",
    description="""
    🕵️‍♀️ **WOOHP Mission Control**
    
    API de gestion des espionnes de Totally Spies.
    
    ## Fonctionnalités :
    - Gestion des espionnes (CRUD complet)
    - Gestion des missions
    - Gestion des gadgets (One-to-One)
    - Affectation des espionnes aux missions (Many-to-Many)
    - Gestion des organisations (One-to-Many)
    
    ## Relations :
    - **One-to-One** : Espionne → Gadget
    - **One-to-Many** : Organisation → Espionnes
    - **Many-to-Many** : Espionne ↔ Missions
    """,
    version="2.0.0",
    contact={
        "name": "WOOHP Technical Support",
        "email": "woohp@totallyspies.com",
    },
)

# Ajouter CORS pour permettre les requêtes du frontend PHP
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# ========== ROUTES RACINE ==========
@app.get("/", tags=["Home"])
async def home():
    """
    Point d'entrée de l'API WOOHP
    """
    return {
        "message": "🕵️‍♀️ Totally Spies API - WOOHP Mission Control",
        "version": "2.0.0",
        "documentation": "/docs",
        "endpoints": {
            "spies": "/spies",
            "missions": "/missions",
            "organisations": "/organisations"
        }
    }

# ========== SPIES ENDPOINTS ==========
@app.get("/spies", response_model=List[SpyResponse], tags=["Spies"])
async def get_spies(db: Session = Depends(get_db)):
    """
    Récupère la liste de toutes les espionnes WOOHP.
    
    - **Retourne** : Une liste d'espionnes avec leurs informations de base
    """
    return get_all_spies(db)

@app.get("/spies/{spy_id}", response_model=SpyResponse, tags=["Spies"])
async def get_spy(spy_id: int, db: Session = Depends(get_db)):
    """
    Récupère le dossier complet d'une espionne.
    
    - **spy_id** : L'identifiant unique de l'espionne
    - **Retourne** : Toutes les informations de l'espionne (gadget, missions)
    """
    spy = get_spy_by_id(db, spy_id)
    if not spy:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail=f"Spy with id {spy_id} not found in WOOHP database"
        )
    return spy
@app.post("/spies", response_model=SpyResponse, status_code=status.HTTP_201_CREATED, tags=["Spies"])
async def add_spy(spy: SpyCreate, db: Session = Depends(get_db)):
    """
    Recrute une nouvelle espionne dans WOOHP.
    
    - **name** : Nom de l'espionne (obligatoire)
    - **code_name** : Nom de code
    - **age** : Âge
    - **specialty** : Spécialité (technique, infiltration, etc.)
    - **organisation_id** : Organisation WOOHP
    - **gadget** : Gadget associé (optionnel)
    
    Exemple de requête :
    ```json
    {
        "name": "Sam",
        "code_name": "Sam",
        "age": 17,
        "specialty": "Informatique",
        "gadget": {
            "gadget_name": "Mini-ordinateur",
            "power_level": 8
        }
    }
    """
    return create_spy(db, spy)

@app.put("/spies/{spy_id}", response_model=SpyResponse, tags=["Spies"])
async def update_spy_route(spy_id: int, spy_update: SpyUpdate, db: Session = Depends(get_db)):
    """
    Modifie les informations d'une espionne.
    
    - **spy_id** : Identifiant de l'espionne
    - **name** : Nouveau nom (optionnel)
    - **age** : Nouvel âge (optionnel)
    - **specialty** : Nouvelle spécialité (optionnel)
    """
    spy = update_spy(db, spy_id, spy_update.name, spy_update.age,spy_update.specialty, spy_update.code_name)
    if not spy:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail=f"Spy with id {spy_id} not found"
        )
    return spy

@app.delete("/spies/{spy_id}", tags=["Spies"])
async def delete_spy_route(spy_id: int, db: Session = Depends(get_db)):
    """
    Désactive une espionne (retraite WOOHP).
    
    - **spy_id** : Identifiant de l'espionne à désactiver
    """
    result = delete_spy(db, spy_id)
    if not result:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail=f"Spy with id {spy_id} not found"
        )
    return {"message": f"Spy {spy_id} successfully retired from WOOHP"}

# ========== MISSIONS ENDPOINTS ==========

@app.get("/missions", response_model=List[MissionResponse], tags=["Missions"])
async def get_missions(db: Session = Depends(get_db)):
    """
    Récupère la liste de toutes les missions WOOHP.
    
    - **Retourne** : Liste des missions avec titre, méchant, niveau de danger
    """
    return get_all_missions(db)

@app.get("/missions/{mission_id}", response_model=MissionResponse, tags=["Missions"])
async def get_mission(mission_id: int, db: Session = Depends(get_db)):
    """
    Récupère le détail d'une mission.
    
    - **mission_id** : Identifiant de la mission
    """
    mission = get_mission_by_id(db, mission_id)
    if not mission:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail=f"Mission with id {mission_id} not found"
        )
    return mission

@app.post("/missions", response_model=MissionResponse, status_code=status.HTTP_201_CREATED, tags=["Missions"])
async def add_mission(mission: MissionCreate, db: Session = Depends(get_db)):
    """
    Crée une nouvelle mission WOOHP.
    
    - **title** : Titre de la mission (obligatoire)
    - **villain** : Nom du méchant
    - **danger_level** : Niveau de danger (1-10)
    - **location** : Lieu de la mission
    - **date** : Date de la mission
    """
    
    return create_mission(
        db, 
        mission.title, 
        mission.villain, 
        mission.danger_level,
        mission.location,
        mission.date
    )

@app.post("/missions/{mission_id}/spies/{spy_id}", tags=["Missions"])
async def assign_spy_to_mission(mission_id: int, spy_id: int, db: Session = Depends(get_db)):
    """
    Affecte une espionne à une mission (Many-to-Many).
    
    - **mission_id** : Identifiant de la mission
    - **spy_id** : Identifiant de l'espionne
    """
    result = add_spy_to_mission(db, spy_id, mission_id)
    if not result:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail="Spy or mission not found"
        )
    return {"message": f"Spy {spy_id} assigned to mission {mission_id}"}

@app.delete("/missions/{mission_id}/spies/{spy_id}", tags=["Missions"])
async def remove_spy_from_mission(mission_id: int, spy_id: int, db: Session = Depends(get_db)):
    """
    Retire une espionne d'une mission.
    
    - **mission_id** : Identifiant de la mission
    - **spy_id** : Identifiant de l'espionne
    """
    result = remove_spy_from_mission_rp(db, spy_id, mission_id)
    if not result:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail="Spy or mission not found, or spy not assigned to this mission"
        )
    return {"message": f"Spy {spy_id} removed from mission {mission_id}"}

# ========== DELETE MISSION ==========
@app.delete("/missions/{mission_id}", tags=["Missions"])
async def delete_mission(mission_id: int, db: Session = Depends(get_db)):
    """
    Supprime une mission existante.

    - **mission_id** : Identifiant unique de la mission à supprimer
    """
    result = repo_delete_mission(db, mission_id)
    if not result:
        raise HTTPException(status_code=404, detail="Mission not found")
    return {"message": f"Mission {mission_id} successfully deleted"}

# ========== ORGANISATIONS ENDPOINTS ==========

@app.get("/organisations", response_model=List[OrganisationResponse], tags=["Organisations"])
async def get_organisations(db: Session = Depends(get_db)):
    """
    Récupère la liste de toutes les organisations d'espionnage.
    """
    return get_all_organisations(db)

@app.post("/organisations", response_model=OrganisationResponse, status_code=status.HTTP_201_CREATED, tags=["Organisations"])
async def add_organisation(organisation: OrganisationCreate, db: Session = Depends(get_db)):
    """
    Crée une nouvelle organisation d'espionnage.
    
    - **name** : Nom de l'organisation (ex: WOOHP)
    - **acronym** : Acronyme
    - **headquarters** : Siège social
    """
    return create_organisation(db, organisation.name, organisation.acronym, organisation.headquarters)

# Point d'entrée pour uvicorn
if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=5000)