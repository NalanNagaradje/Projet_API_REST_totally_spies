from pydantic import BaseModel
from typing import Optional, List
from datetime import date as dated

# ========== GADGET SCHEMAS ==========
class SpyGadgetBase(BaseModel):
    gadget_name: Optional[str] = None
    power_level: Optional[int] = None
    description: Optional[str] = None

class SpyGadgetCreate(SpyGadgetBase):
    pass

class SpyGadgetResponse(SpyGadgetBase):
    id: int
    spy_id: int
    
    class Config:
        from_attributes = True

# ========== ORGANISATION SCHEMAS ==========
class OrganisationBase(BaseModel):
    name: str
    acronym: Optional[str] = None
    headquarters: Optional[str] = None

class OrganisationCreate(OrganisationBase):
    pass

class OrganisationResponse(OrganisationBase):
    id: int
    
    class Config:
        from_attributes = True

# ========== MISSION SCHEMAS ==========
class MissionBase(BaseModel):
    title: str
    villain: Optional[str] = None
    danger_level: Optional[int] = 5
    location: Optional[str] = None
    date: Optional[dated] = None

class MissionCreate(MissionBase):
    pass

class MissionResponse(MissionBase):
    id: int
    
    class Config:
        from_attributes = True

# ========== SPY SCHEMAS ==========
class SpyBase(BaseModel):
    name: str
    code_name: Optional[str] = None
    age: Optional[int] = None
    specialty: Optional[str] = None
    organisation_id: Optional[int] = None

class SpyCreate(SpyBase):
    gadget: Optional[SpyGadgetCreate] = None

class SpyResponse(SpyBase):
    id: int
    gadget: Optional[SpyGadgetResponse] = None
    missions: Optional[List[MissionResponse]] = None
    
    class Config:
        from_attributes = True

class SpyUpdate(BaseModel):
    name: Optional[str] = None
    code_name: Optional[str] = None  
    age: Optional[int] = None
    specialty: Optional[str] = None