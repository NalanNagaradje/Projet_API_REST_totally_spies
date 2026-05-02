from sqlalchemy import Column, Integer, String, Boolean, ForeignKey, Table, Date
from sqlalchemy.orm import relationship
from database import Base

# Table Many-to-Many
spy_mission = Table(
    'spy_mission',
    Base.metadata,
    Column('spy_id', Integer, ForeignKey('spies.id', ondelete='CASCADE')),
    Column('mission_id', Integer, ForeignKey('missions.id', ondelete='CASCADE'))
)

class Organisation(Base):
    __tablename__ = 'organisations'
    
    id = Column(Integer, primary_key=True, index=True)
    name = Column(String(100), nullable=False)
    acronym = Column(String(20))
    headquarters = Column(String(200))
    
    spies = relationship("Spy", back_populates="organisation")

class Spy(Base):
    __tablename__ = 'spies'
    
    id = Column(Integer, primary_key=True, index=True)
    name = Column(String(100), nullable=False)
    code_name = Column(String(50))
    age = Column(Integer)
    specialty = Column(String(100))
    organisation_id = Column(Integer, ForeignKey('organisations.id'))
    
    organisation = relationship("Organisation", back_populates="spies")
    gadget = relationship("SpyGadget", back_populates="spy", uselist=False, cascade="all, delete-orphan")
    missions = relationship("Mission", secondary=spy_mission, back_populates="spies")

class SpyGadget(Base):
    __tablename__ = 'spy_gadgets'
    
    id = Column(Integer, primary_key=True, index=True)
    spy_id = Column(Integer, ForeignKey('spies.id', ondelete='CASCADE'), unique=True)
    gadget_name = Column(String(100))
    power_level = Column(Integer)
    description = Column(String(200))
    
    spy = relationship("Spy", back_populates="gadget")

class Mission(Base):
    __tablename__ = 'missions'
    
    id = Column(Integer, primary_key=True, index=True)
    title = Column(String(200), nullable=False)
    villain = Column(String(100))
    danger_level = Column(Integer)
    location = Column(String(200))
    date = Column(Date)
    
    spies = relationship("Spy", secondary=spy_mission, back_populates="missions")