CREATE DATABASE IF NOT EXISTS gestion_etudiants
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_etudiants;

CREATE TABLE IF NOT EXISTS filieres (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_filiere VARCHAR(120) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS niveaux (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_niveau VARCHAR(80) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS etudiants (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  matricule VARCHAR(30) NOT NULL,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  date_naissance DATE NOT NULL,
  email VARCHAR(254) NOT NULL,
  filiere_id INT UNSIGNED NOT NULL,
  niveau_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_etudiants_matricule (matricule),
  UNIQUE KEY uq_etudiants_email (email),
  KEY idx_etudiants_filiere (filiere_id),
  KEY idx_etudiants_niveau (niveau_id),
  CONSTRAINT fk_etudiants_filiere
    FOREIGN KEY (filiere_id) REFERENCES filieres (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_etudiants_niveau
    FOREIGN KEY (niveau_id) REFERENCES niveaux (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS administrateurs (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_utilisateur VARCHAR(100) NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_administrateurs_nom_utilisateur (nom_utilisateur)
) ENGINE=InnoDB;
