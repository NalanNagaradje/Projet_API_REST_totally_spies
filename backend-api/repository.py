from sqlalchemy.orm import Session
from models import Spy, SpyGadget, Mission, Organisation
from schemas import SpyCreate
from datetime import date

# ========== SPIES ==========
def get_all_spies(db: Session):
    return db.query(Spy).all()

def get_spy_by_id(db: Session, spy_id: int):
    return db.query(Spy).filter(Spy.id == spy_id).first()

def create_spy(db: Session, spy: SpyCreate):
    db_spy = Spy(
        name=spy.name,
        code_name=spy.code_name,
        age=spy.age,
        specialty=spy.specialty,
        organisation_id=spy.organisation_id
    )
    db.add(db_spy)
    db.flush()
    
    if spy.gadget:
        db_gadget = SpyGadget(
            spy_id=db_spy.id,
            gadget_name=spy.gadget.gadget_name,
            power_level=spy.gadget.power_level,
            description=spy.gadget.description
        )
        db.add(db_gadget)
    
    db.commit()
    db.refresh(db_spy)
    return db_spy

def update_spy(db: Session, spy_id: int, name: str = None, age: int = None, 
               specialty: str = None, code_name: str = None):  # ← Ajouter code_name
    spy = db.query(Spy).filter(Spy.id == spy_id).first()
    if spy:
        if name is not None:
            spy.name = name
        if age is not None:
            spy.age = age
        if specialty is not None:
            spy.specialty = specialty
        if code_name is not None:
            spy.code_name = code_name  # ← Ajouter
        db.commit()
        db.refresh(spy)
    return spy

def delete_spy(db: Session, spy_id: int):
    spy = db.query(Spy).filter(Spy.id == spy_id).first()
    if spy:
        db.delete(spy)
        db.commit()
        return True
    return False

# ========== MISSIONS ==========
def get_all_missions(db: Session):
    return db.query(Mission).all()

def get_mission_by_id(db: Session, mission_id: int):
    return db.query(Mission).filter(Mission.id == mission_id).first()

def create_mission(db: Session, title: str, villain: str = None, danger_level: int = 5, location: str = None, date: date = None):
    mission = Mission(
        title=title, 
        villain=villain, 
        danger_level=danger_level,
        location=location,
        date=date
    )
    db.add(mission)
    db.commit()
    db.refresh(mission)
    return mission

def add_spy_to_mission(db: Session, spy_id: int, mission_id: int):
    spy = db.query(Spy).filter(Spy.id == spy_id).first()
    mission = db.query(Mission).filter(Mission.id == mission_id).first()
    if spy and mission:
        if mission not in spy.missions:
            spy.missions.append(mission)
            db.commit()
        return True
    return False

def remove_spy_from_mission(db: Session, spy_id: int, mission_id: int):
    spy = db.query(Spy).filter(Spy.id == spy_id).first()
    mission = db.query(Mission).filter(Mission.id == mission_id).first()
    if spy and mission and mission in spy.missions:
        spy.missions.remove(mission)
        db.commit()
        return True
    return False

def delete_mission(db: Session, mission_id: int):
    mission = db.query(Mission).filter(Mission.id == mission_id).first()
    if mission:
        db.delete(mission)
        db.commit()
        return True
    return False

# ========== ORGANISATIONS ==========
def get_all_organisations(db: Session):
    return db.query(Organisation).all()

def create_organisation(db: Session, name: str, acronym: str = None, headquarters: str = None):
    org = Organisation(name=name, acronym=acronym, headquarters=headquarters)
    db.add(org)
    db.commit()
    db.refresh(org)
    return org