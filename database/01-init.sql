-- ========== FORCER L'ENCODAGE UTF-8 ==========
SET NAMES 'utf8mb4';
SET CHARACTER SET utf8mb4;

-- Création de la base de données AVEC le bon encodage
CREATE DATABASE IF NOT EXISTS totally_spies_db 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE totally_spies_db;

-- ========== TABLES ==========

-- Organisations (One-to-Many avec spies)
CREATE TABLE IF NOT EXISTS organisations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    acronym VARCHAR(20),
    headquarters VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Spies
CREATE TABLE IF NOT EXISTS spies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    code_name VARCHAR(50),
    age INT,
    specialty VARCHAR(100),
    organisation_id INT,
    FOREIGN KEY (organisation_id) REFERENCES organisations(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Gadgets (One-to-One avec spies)
CREATE TABLE IF NOT EXISTS spy_gadgets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    spy_id INT UNIQUE,
    gadget_name VARCHAR(100),
    power_level INT,
    description TEXT,
    FOREIGN KEY (spy_id) REFERENCES spies(id) ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Missions
CREATE TABLE IF NOT EXISTS missions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    villain VARCHAR(100),
    danger_level INT,
    location VARCHAR(200),
    date DATE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Table Many-to-Many (Spy - Mission)
CREATE TABLE IF NOT EXISTS spy_mission (
    spy_id INT,
    mission_id INT,
    role VARCHAR(100),
    success BOOLEAN DEFAULT TRUE,
    PRIMARY KEY (spy_id, mission_id),
    FOREIGN KEY (spy_id) REFERENCES spies(id) ON DELETE CASCADE,
    FOREIGN KEY (mission_id) REFERENCES missions(id) ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ========== DONNÉES DE TEST ==========

-- Organisations
INSERT INTO organisations (name, acronym, headquarters) VALUES 
    ('World Organization of Human Protection', 'WOOHP', 'Beverly Hills, Californie');

-- Espionnes
INSERT INTO spies (name, code_name, age, specialty, organisation_id) VALUES 
    ('Sam', 'Sam', 17, 'Informatique', 1),
    ('Clover', 'Clover', 17, 'Mode & Infiltration', 1),
    ('Alex', 'Alex', 17, 'Sports & Acrobaties', 1);

-- Gadgets (One-to-One)
INSERT INTO spy_gadgets (spy_id, gadget_name, power_level, description) VALUES 
    (1, 'Mini-ordinateur holographique', 8, 'Ordinateur portable avec projection holographique'),
    (2, 'Compacts de combat', 9, 'Téléphones équipés de lasers et gadgets'),
    (3, 'Bracelets sports', 7, 'Augmente les capacités physiques');

-- Missions
INSERT INTO missions (title, villain, danger_level, location) VALUES 
    ('Le mystère du laser', 'Le Scribe', 5, 'Paris'),
    ('La menace du miroir', 'Mirror Mister', 4, 'Tokyo'),
    ('Le virus informatique', 'Tim Scam', 8, 'New York');

-- Affectations (Many-to-Many)
INSERT INTO spy_mission (spy_id, mission_id, role, success) VALUES 
    (1, 1, 'Technique', TRUE),
    (2, 1, 'Infiltration', TRUE),
    (3, 2, 'Action', TRUE),
    (1, 3, 'Hacking', TRUE);