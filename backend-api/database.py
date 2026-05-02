from sqlalchemy import create_engine
from sqlalchemy.ext.declarative import declarative_base
from sqlalchemy.orm import sessionmaker
from sqlalchemy.exc import OperationalError
import os
import time

DB_HOST = os.getenv('DB_HOST', 'database')
DB_USER = os.getenv('DB_USER', 'root')
DB_PASSWORD = os.getenv('DB_PASSWORD', 'root')
DB_NAME = os.getenv('DB_NAME', 'totally_spies_db')

DATABASE_URL = f"mysql+pymysql://{DB_USER}:{DB_PASSWORD}@{DB_HOST}/{DB_NAME}"

def create_engine_with_retry(url, retries=10, delay=3):
    for attempt in range(1, retries + 1):
        try:
            print(f"[DB] Tentative de connexion {attempt}/{retries}...")
            engine = create_engine(url, pool_pre_ping=True)
            # Test réel de connexion
            with engine.connect() as conn:
                pass
            print("[DB] ✅ Connexion réussie !")
            return engine
        except OperationalError as e:
            print(f"[DB] ❌ MySQL pas prêt, attente {delay}s...")
            time.sleep(delay)
    raise Exception("❌ Impossible de se connecter à MySQL après plusieurs tentatives")

engine = create_engine_with_retry(DATABASE_URL)
SessionLocal = sessionmaker(autocommit=False, autoflush=False, bind=engine)
Base = declarative_base()

def get_db():
    db = SessionLocal()
    try:
        yield db
    finally:
        db.close()