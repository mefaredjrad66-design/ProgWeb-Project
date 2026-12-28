CREATE DATABASE IF NOT EXISTS bibliouniv;
 
 USE bibliouniv ;

 CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY , 
    nom VARCHAR(50)  ,
    prenom VARCHAR(50)  ,
    matricule VARCHAR(20) UNIQUE,
    groupe VARCHAR(10),
    email VARCHAR(100) UNIQUE,
    mot_de_passe VARCHAR(250),
    role ENUM('admin' ,'etudiant') DEFAULT 'etudiant',
    actif TINYINT(1) NOT NULL DEFAULT 1
    
 );

 CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(80) ,
    description text );

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    titre VARCHAR(150)  ,
    auteur VARCHAR(100)  ,
    editeur VARCHAR(100),
    annee INT ,
    isbn VARCHAR(20),
    resume TEXT,
    couverture  VARCHAR(255),
    nb_exemplaires INT NOT NULL DEFAULT 1,
    nb_disponibles INT NOT NULL DEFAULT 1,
    categorie_id INT ,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE reservations(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    utilisateur_id INT,
    livre_id INT,
    date_reservation DATE ,
    statut VARCHAR(20),
    FOREIGN KEY(utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY(livre_id) REFERENCES livres(id)
);

CREATE TABLE emprunts(
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT,
    livre_id INT,
    date_emprunt DATE ,
    date_retour_prevue DATE ,
    date_retour_effective DATE ,
    statut VARCHAR(20),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (livre_id) REFERENCES livres(id)
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(100),
    email VARCHAR(100),
    sujet VARCHAR(150),
    message TEXT ,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP

);







 