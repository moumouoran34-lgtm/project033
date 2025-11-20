CREATE DATABASE livraison_oran;
USE livraison_oran;


CREATE TABLE utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100),
  motdepasse VARCHAR(255),
  type VARCHAR(10) DEFAULT 'client'
);

CREATE TABLE types_reclamation (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100)
);

CREATE TABLE regions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100)
);

CREATE TABLE statuts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50)
);

CREATE TABLE reclamations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id INT,
  type_id INT,
  region_id INT,
  description TEXT,
  urgence VARCHAR(20) DEFAULT 'Normal',
  statut_id INT,
  date_creation DATETIME,
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
  FOREIGN KEY (type_id) REFERENCES types_reclamation(id),
  FOREIGN KEY (region_id) REFERENCES regions(id),
  FOREIGN KEY (statut_id) REFERENCES statuts(id)
);

INSERT INTO types_reclamation (nom) VALUES ('Colis perdu'), ('Retard livraison'), ('Colis abimé'), ('Erreur adresse');
INSERT INTO regions (nom) VALUES ('Oran Centre'), ('Bir El Djir'), ('Es Senia'), ('Ain Turck');
INSERT INTO statuts (nom) VALUES ('En attente'), ('En cours'), ('Résolu'), ('Refusé');
ALTER TABLE reclamations ADD COLUMN urgence ENUM('Normal','Urgent') NOT NULL DEFAULT 'Normal' AFTER description;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id INT NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  sent TINYINT(1) DEFAULT 0,
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);