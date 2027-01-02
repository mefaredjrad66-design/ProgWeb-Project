CREATE DATABASE IF NOT EXISTS bibliouniv;
 
 USE bibliouniv ;

 CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY , 
    nom VARCHAR(50)  ,
    prenom VARCHAR(50)  ,
    matricule VARCHAR(20) UNIQUE,
    groupe VARCHAR(10),
    email VARCHAR(100) UNIQUE,
    mot_de_passe VARCHAR(255),
    role ENUM('admin' ,'etudiant') DEFAULT 'etudiant',
    actif TINYINT(1) NOT NULL DEFAULT 1,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    
 )ENGINE=InnoDB;

 CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(80) ,
    description text )ENGINE=InnoDB;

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
)ENGINE=InnoDB;

CREATE TABLE reservations(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    utilisateur_id INT,
    livre_id INT,
    date_reservation DATE ,
    statut ENUM('en_attente', 'validee', 'refusee', 'annulee') DEFAULT 'en_attente',
    FOREIGN KEY(utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY(livre_id) REFERENCES livres(id)
)ENGINE=InnoDB;

CREATE TABLE emprunts(
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT,
    livre_id INT,
    date_emprunt DATE ,
    date_retour_prevue DATE ,
    date_retour_effective DATE ,
    statut ENUM('en_cours', 'rendu', 'en_retard') DEFAULT 'en_cours',
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (livre_id) REFERENCES livres(id)
)ENGINE=InnoDB;

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(100),
    email VARCHAR(100),
    sujet VARCHAR(150),
    message TEXT ,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    lu TINYINT(1) NOT NULL DEFAULT 0

)ENGINE=InnoDB;
INSERT INTO utilisateurs
(nom, prenom, matricule, groupe, email, mot_de_passe, role, actif)
VALUES
('Admin', 'Biblio', 'ADMIN001', 'ADMIN',
 'admin@bibliouniv.dz',
 '$2y$10$UJoN59EYe54j.8TeByp4y.EF2GkfcKbKzDhfJvqR3myQpptlZuYai',
 'admin', 1);

 INSERT INTO utilisateurs
(nom, prenom, matricule, groupe, email, mot_de_passe, role, actif)
VALUES
('Boumous', 'Sohaib', '2026001', 'G5', 'student1@bibliouniv.dz', '$2y$10$cxNHXxVqCeXOyyF9HQvABOIvl6s2gkRb2UR0oTXoQfZdL5VbP3DqG', 'etudiant', 1),
('Mefaredj', 'Radhi', '2026002', 'G5', 'student2@bibliouniv.dz', '$2y$10$cxNHXxVqCeXOyyF9HQvABOIvl6s2gkRb2UR0oTXoQfZdL5VbP3DqG', 'etudiant', 1),
('Metallaoui', 'Nazim', '2026003', 'G5', 'student3@bibliouniv.dz', '$2y$10$cxNHXxVqCeXOyyF9HQvABOIvl6s2gkRb2UR0oTXoQfZdL5VbP3DqG', 'etudiant', 1),
('Djouada', 'Moncef', '2026004', 'G5', 'student4@bibliouniv.dz', '$2y$10$cxNHXxVqCeXOyyF9HQvABOIvl6s2gkRb2UR0oTXoQfZdL5VbP3DqG', 'etudiant', 1),
('Redjil', 'Abderrehman', '2026005', 'G3', 'student5@bibliouniv.dz', '$2y$10$cxNHXxVqCeXOyyF9HQvABOIvl6s2gkRb2UR0oTXoQfZdL5VbP3DqG', 'etudiant', 1);

INSERT INTO categories (nom, description)
VALUES
('Informatique', 'Livres de programmation et informatique'),
('Mathematiques', 'Livres de mathematiques'),
('Reseaux', 'Livres sur les reseaux informatiques'),
('Bases de donnees', 'Livres sur les bases de donnees'),
('Developpement Web', 'Livres HTML, CSS, PHP et JavaScript');

INSERT INTO livres
(titre, auteur, editeur, annee, isbn, resume, couverture,
 nb_exemplaires, nb_disponibles, categorie_id)
VALUES
('Introduction a PHP', 'Jean Dupont', 'TechBooks', 2022, '9780000000001', 'Introduction au langage PHP', 'php.jpg', 3, 2, 1),

('Apprendre Java', 'Pierre Martin', 'InfoPress', 2021, '9780000000002', 'Les bases du langage Java', 'java.jpg', 2, 1, 1),

('HTML et CSS', 'Ahmed Ali', 'WebEdit', 2023, '9780000000003', 'Creation de pages web', 'html.jpg', 3, 2, 5),

('JavaScript pour debutants', 'Sara Benali', 'WebEdit', 2022, '9780000000004', 'Apprendre JavaScript', 'js.jpg', 2, 1, 5),

('Python pratique', 'Marc Petit', 'TechBooks', 2020, '9780000000005', 'Introduction a Python', 'python.jpg', 3, 3, 1),

('MySQL et bases de donnees', 'Karim Said', 'InfoPress', 2023, '9780000000006', 'Apprendre MySQL', 'mysql.jpg', 2, 2, 4),

('Algorithmique', 'Nadia Karim', 'EduBooks', 2021, '9780000000007', 'Notions fondamentales des algorithmes', 'algo.jpg', 2, 2, 2),

('Mathematiques discretes', 'Paul Robert', 'EduBooks', 2020, '9780000000008', 'Mathematiques pour informaticiens', 'math.jpg', 2, 2, 2),

('Reseaux informatiques', 'Ali Mansour', 'TechBooks', 2022, '9780000000009', 'Introduction aux reseaux', 'reseaux.jpg', 3, 3, 3),

('Securite des reseaux', 'Samir Haddad', 'InfoPress', 2023, '9780000000010', 'Principes de securite reseau', 'securite.jpg', 2, 2, 3),

('Programmation C', 'Jean Pierre', 'TechBooks', 2019, '9780000000011', 'Apprendre le langage C', 'c.jpg', 2, 2, 1),

('Programmation C++', 'Ahmed Karim', 'TechBooks', 2021, '9780000000012', 'Les bases du C++', 'cpp.jpg', 2, 2, 1),

('Conception UML', 'Sonia Amrani', 'EduBooks', 2022, '9780000000013', 'Modelisation avec UML', 'uml.jpg', 2, 2, 1),

('Systemes dexploitation', 'Paul Martin', 'InfoPress', 2020, '9780000000014', 'Introduction aux systemes', 'os.jpg', 2, 2, 1),

('Administration MySQL', 'Karim Benali', 'TechBooks', 2024, '9780000000015', 'Gestion des bases MySQL', 'admin-mysql.jpg', 2, 2, 4),

('SQL avance', 'Nadia Ali', 'InfoPress', 2023, '9780000000016', 'Requetes SQL avancees', 'sql.jpg', 2, 2, 4),

('Developpement Web moderne', 'Sara Martin', 'WebEdit', 2024, '9780000000017', 'Technologies modernes du web', 'web.jpg', 2, 2, 5),

('Bootstrap pratique', 'Marc Ali', 'WebEdit', 2022, '9780000000018', 'Creer des interfaces avec Bootstrap', 'bootstrap.jpg', 2, 2, 5),

('Probabilites', 'Pierre Karim', 'EduBooks', 2021, '9780000000019', 'Introduction aux probabilites', 'proba.jpg', 2, 2, 2),

('Architecture des ordinateurs', 'Ahmed Mansour', 'TechBooks', 2020, '9780000000020', 'Comprendre larchitecture des ordinateurs', 'architecture.jpg', 2, 2, 1);

INSERT INTO emprunts
(utilisateur_id, livre_id, date_emprunt,
 date_retour_prevue, date_retour_effective, statut)
VALUES
(2, 1, '2026-10-01', '2026-10-15', NULL, 'en_retard'),
(3, 2, '2026-10-05', '2026-10-19', NULL, 'en_retard'),
(4, 3, '2026-12-01', '2027-01-05', NULL, 'en_cours'),
(5, 4, '2026-12-10', '2027-01-10', NULL, 'en_cours'),
(6, 5, '2026-11-01', '2026-11-15', '2026-11-14', 'rendu');
INSERT INTO reservations
(utilisateur_id, livre_id, date_reservation, statut)
VALUES
(2, 6, '2026-12-20', 'en_attente'),
(3, 7, '2026-12-21', 'en_attente'),
(4, 8, '2026-12-22', 'refusee'),
(5, 9, '2026-12-23', 'annulee');
INSERT INTO messages
(nom, email, sujet, message, lu)
VALUES
('Sohaib Boumous', 'sohaib@gmail.com',
 'Demande information',
 'Je voudrais connaitre les horaires de la bibliotheque.', 0),

('Nazim Metallaoui', 'nazim@gmail.com',
 'Probleme reservation',
 'Je rencontre un probleme lors de ma reservation.', 0),

('Moncef Djouada', 'amine@gmail.com',
 'Suggestion',
 'Je propose dajouter des livres de programmation.', 1);







 