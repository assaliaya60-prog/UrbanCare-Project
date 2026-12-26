CREATE DATABASE IF NOT EXISTS urbancare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE urbancare;

CREATE TABLE IF NOT EXISTS utilisateurs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nom VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 telephone VARCHAR(30) NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('declarant','agent','admin') NOT NULL DEFAULT 'declarant',
 actif TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nom VARCHAR(120) NOT NULL UNIQUE,
 description TEXT NULL,
 actif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS signalements (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 titre VARCHAR(150) NOT NULL,
 categorie VARCHAR(80) NOT NULL,
 description TEXT NOT NULL,
 quartier VARCHAR(120) NOT NULL,
 latitude DECIMAL(10,7) NULL,
 longitude DECIMAL(10,7) NULL,
 photo VARCHAR(255) NULL,
 photo_resolution VARCHAR(255) NULL,
 statut ENUM('recu','valide','en_cours','resolu','rejete') NOT NULL DEFAULT 'recu',
 motif_rejet TEXT NULL,
 service_id INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_signalement_user FOREIGN KEY(user_id) REFERENCES utilisateurs(id),
 CONSTRAINT fk_signalement_service FOREIGN KEY(service_id) REFERENCES services(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS commentaires (
 id INT AUTO_INCREMENT PRIMARY KEY,
 signalement_id INT NOT NULL,
 user_id INT NOT NULL,
 contenu TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(signalement_id) REFERENCES signalements(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES utilisateurs(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 message TEXT NOT NULL,
 lu TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO services(nom,description) VALUES
('Voirie','Réparation des routes et trottoirs'),
('Éclairage public','Maintenance des lampadaires'),
('Propreté','Nettoyage et collecte des déchets'),
('Espaces verts','Entretien des jardins et espaces verts');
