-- Types de matériel
CREATE TABLE IF NOT EXISTS type (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL
);

-- Modèles de matériel
CREATE TABLE IF NOT EXISTS model (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(60) NOT NULL,
    life_time INT NULL,
    ce BOOLEAN DEFAULT FALSE,
    manufacturer_id INT NULL,
    type_id INT NULL,
    FOREIGN KEY (manufacturer_id) REFERENCES manufacturer(id),
    FOREIGN KEY (type_id) REFERENCES type(id)
);

-- Utilisateurs
CREATE TABLE IF NOT EXISTS `user` (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(40),
    last_name VARCHAR(40),
    login VARCHAR(40) UNIQUE,
    password VARCHAR(255)
);

-- Matériels
CREATE TABLE IF NOT EXISTS material (
    id INT PRIMARY KEY AUTO_INCREMENT,
    `date` DATE NULL,
    marking VARCHAR(40) NOT NULL,
    distinctive_sign VARCHAR(40) NULL,
    service_date DATE NULL,
    acquisition_date DATE NULL,
    group_number INT DEFAULT 0,
    is_lost BOOLEAN DEFAULT FALSE,
    is_reformed BOOLEAN DEFAULT FALSE,
    model_id INT NULL,
    user_id INT NULL,
    FOREIGN KEY (model_id) REFERENCES model(id),
    FOREIGN KEY (user_id) REFERENCES `user`(id)
);

-- Contrôles (clé primaire composite)
CREATE TABLE IF NOT EXISTS control (
    user_id INT NOT NULL,
    material_id INT NOT NULL,
    `date` DATE NOT NULL,
    rapport TEXT,
    is_exceptional BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (user_id, material_id, `date`),
    FOREIGN KEY (user_id) REFERENCES `user`(id),
    FOREIGN KEY (material_id) REFERENCES material(id)
);