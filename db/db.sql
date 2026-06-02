-- Création de la base
CREATE DATABASE IF NOT EXISTS docsalam
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
USE docsalam;

-- TABLE Utilisateurs
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','medecin','patient') DEFAULT 'patient',
    phone VARCHAR(20),
    gender ENUM('male','female') DEFAULT NULL,
    country VARCHAR(50) DEFAULT NULL,
    city VARCHAR(50) DEFAULT NULL,
    specialty VARCHAR(100) DEFAULT NULL,
    hospital VARCHAR(100) DEFAULT NULL,
    medical_license VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Patients
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    gender ENUM('male','female') NOT NULL,
    pays VARCHAR(50),
    ville VARCHAR(50),
    mot_de_passe VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Médecins
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    specialite VARCHAR(100),
    hopital VARCHAR(100),
    telephone VARCHAR(20),
    gender ENUM('male','female') DEFAULT NULL,
    licence_medicale VARCHAR(100),
    pays VARCHAR(50),
    ville VARCHAR(50),
    statut ENUM('en_attente','valide','rejete') DEFAULT 'en_attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rendez-vous
CREATE TABLE rendezvous (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medecin_id INT NOT NULL,
    patient_id INT NOT NULL,
    date_rdv DATETIME NOT NULL,
    statut ENUM('en_attente','confirme','annule') DEFAULT 'en_attente',
    notes TEXT,
    visio_lien VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medecin_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

ALTER TABLE rendezvous
ADD COLUMN heure_rdv TIME NOT NULL AFTER date_rdv;

-- Paiements
CREATE TABLE paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    methode ENUM('stripe','paypal','orange_money','mobile_money','especes') DEFAULT 'especes',
    statut ENUM('en_attente','valide','echoue') DEFAULT 'en_attente',
    reference VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Formations
CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255),
    description TEXT,
    date_debut DATE,
    date_fin DATE,
    prix DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inscriptions aux formations
CREATE TABLE inscriptions_formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    formation_id INT NOT NULL,
    user_id INT NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en_attente','valide','annule') DEFAULT 'en_attente',
    FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Disponibilités médecins
CREATE TABLE disponibilites_medecin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medecin_id INT NOT NULL,
    jour ENUM('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'),
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    FOREIGN KEY (medecin_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- Messagerie patient-médecin
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Services d'urgence
CREATE TABLE services_urgence (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_service VARCHAR(150) NOT NULL,
    type_service ENUM('pharmacie', 'clinique', 'hopital', 'ambulance', 'autre') NOT NULL,
    adresse VARCHAR(255),
    telephone VARCHAR(30),
    localisation VARCHAR(150), 
    horaires VARCHAR(100) DEFAULT '24/7',
    statut ENUM('ouvert', 'ferme') DEFAULT 'ouvert',
    site_web VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    medecin_id INT NOT NULL,
    date_consultation DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE annonces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    date_publication DATE NOT NULL,
    date_expiration DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE historique_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


-- Table des symptômes
CREATE TABLE IF NOT EXISTS symptomes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL
);

-- Quelques exemples
INSERT INTO symptomes (nom) VALUES
('Fièvre'),
('Toux'),
('Migraine'),
('Douleur abdominale'),
('Fatigue');

-- Table des spécialités médicales
CREATE TABLE IF NOT EXISTS specialites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL
);

-- Quelques exemples
INSERT INTO specialites (nom) VALUES
('Cardiologie'),
('Dermatologie'),
('Pédiatrie'),
('Neurologie'),
('Gynécologie');

-- Table des pays et villes
CREATE TABLE IF NOT EXISTS villes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pays VARCHAR(100) NOT NULL,
    ville VARCHAR(150) NOT NULL
);
INSERT INTO villes (pays, ville) VALUES
-- Guinée
('Guinée', 'Conakry'),
('Guinée', 'Labé'),
('Guinée', 'Kankan'),
('Guinée', 'Nzérékoré'),
('Guinée', 'Kindia'),
('Guinée', 'Mamou'),

-- Sénégal
('Sénégal', 'Dakar'),
('Sénégal', 'Thiès'),
('Sénégal', 'Saint-Louis'),
('Sénégal', 'Kaolack'),
('Sénégal', 'Ziguinchor'),
('Sénégal', 'Touba'),

-- Mali
('Mali', 'Bamako'),
('Mali', 'Sikasso'),
('Mali', 'Koutiala'),
('Mali', 'Kayes'),
('Mali', 'Mopti'),
('Mali', 'Gao'),

-- Côte d’Ivoire
('Côte d\'Ivoire', 'Abidjan'),
('Côte d\'Ivoire', 'Yamoussoukro'),
('Côte d\'Ivoire', 'Bouaké'),
('Côte d\'Ivoire', 'San Pedro'),
('Côte d\'Ivoire', 'Korhogo'),
('Côte d\'Ivoire', 'Daloa'),

-- Cameroun
('Cameroun', 'Yaoundé'),
('Cameroun', 'Douala'),
('Cameroun', 'Garoua'),
('Cameroun', 'Bamenda'),
('Cameroun', 'Maroua'),
('Cameroun', 'Nkongsamba'),

-- Nigéria
('Nigéria', 'Lagos'),
('Nigéria', 'Abuja'),
('Nigéria', 'Kano'),
('Nigéria', 'Ibadan'),
('Nigéria', 'Port Harcourt'),
('Nigéria', 'Benin City'),

-- Afrique du Sud
('Afrique du Sud', 'Johannesburg'),
('Afrique du Sud', 'Cape Town'),
('Afrique du Sud', 'Durban'),
('Afrique du Sud', 'Pretoria'),
('Afrique du Sud', 'Port Elizabeth'),
('Afrique du Sud', 'Bloemfontein'),

-- France
('France', 'Paris'),
('France', 'Lyon'),
('France', 'Marseille'),
('France', 'Toulouse'),
('France', 'Nice'),
('France', 'Bordeaux'),

-- Allemagne
('Allemagne', 'Berlin'),
('Allemagne', 'Hambourg'),
('Allemagne', 'Munich'),
('Allemagne', 'Cologne'),
('Allemagne', 'Francfort'),
('Allemagne', 'Stuttgart'),

-- Royaume-Uni
('Royaume-Uni', 'Londres'),
('Royaume-Uni', 'Manchester'),
('Royaume-Uni', 'Birmingham'),
('Royaume-Uni', 'Glasgow'),
('Royaume-Uni', 'Liverpool'),
('Royaume-Uni', 'Bristol'),

-- États-Unis
('États-Unis', 'New York'),
('États-Unis', 'Los Angeles'),
('États-Unis', 'Chicago'),
('États-Unis', 'Houston'),
('États-Unis', 'Miami'),
('États-Unis', 'San Francisco'),

-- Canada
('Canada', 'Toronto'),
('Canada', 'Montréal'),
('Canada', 'Vancouver'),
('Canada', 'Calgary'),
('Canada', 'Ottawa'),
('Canada', 'Edmonton'),

-- Brésil
('Brésil', 'São Paulo'),
('Brésil', 'Rio de Janeiro'),
('Brésil', 'Brasília'),
('Brésil', 'Salvador'),
('Brésil', 'Fortaleza'),
('Brésil', 'Belo Horizonte'),

-- Inde
('Inde', 'Mumbai'),
('Inde', 'Delhi'),
('Inde', 'Bangalore'),
('Inde', 'Hyderabad'),
('Inde', 'Ahmedabad'),
('Inde', 'Chennai'),

-- Chine
('Chine', 'Shanghai'),
('Chine', 'Beijing'),
('Chine', 'Chengdu'),
('Chine', 'Shenzhen'),
('Chine', 'Guangzhou'),
('Chine', 'Chongqing'),

-- Japon
('Japon', 'Tokyo'),
('Japon', 'Osaka'),
('Japon', 'Nagoya'),
('Japon', 'Sapporo'),
('Japon', 'Fukuoka'),
('Japon', 'Kobe'),

-- Corée du Sud
('Corée du Sud', 'Séoul'),
('Corée du Sud', 'Busan'),
('Corée du Sud', 'Incheon'),
('Corée du Sud', 'Daegu'),
('Corée du Sud', 'Daejeon'),
('Corée du Sud', 'Gwangju'),

-- Singapour
('Singapour', 'Singapour'),

-- Émirats Arabes Unis
('Émirats Arabes Unis', 'Abu Dhabi'),
('Émirats Arabes Unis', 'Dubaï'),
('Émirats Arabes Unis', 'Sharjah'),
('Émirats Arabes Unis', 'Al Ain'),
('Émirats Arabes Unis', 'Ajman'),
('Émirats Arabes Unis', 'Fujairah'),

-- Thaïlande
('Thaïlande', 'Bangkok'),
('Thaïlande', 'Chiang Mai'),
('Thaïlande', 'Phuket'),
('Thaïlande', 'Pattaya'),
('Thaïlande', 'Hat Yai'),
('Thaïlande', 'Nakhon Ratchasima'),

-- Vietnam
('Vietnam', 'Hanoï'),
('Vietnam', 'Ho Chi Minh'),
('Vietnam', 'Da Nang'),
('Vietnam', 'Haiphong'),
('Vietnam', 'Can Tho'),
('Vietnam', 'Nha Trang'),

-- Indonésie
('Indonésie', 'Jakarta'),
('Indonésie', 'Surabaya'),
('Indonésie', 'Bandung'),
('Indonésie', 'Medan'),
('Indonésie', 'Bekasi'),
('Indonésie', 'Semarang'),

-- Australie
('Australie', 'Sydney'),
('Australie', 'Melbourne'),
('Australie', 'Brisbane'),
('Australie', 'Perth'),
('Australie', 'Adelaide'),
('Australie', 'Gold Coast'),

-- Nouvelle-Zélande
('Nouvelle-Zélande', 'Auckland'),
('Nouvelle-Zélande', 'Wellington'),
('Nouvelle-Zélande', 'Christchurch'),
('Nouvelle-Zélande', 'Hamilton'),
('Nouvelle-Zélande', 'Tauranga'),
('Nouvelle-Zélande', 'Dunedin'),

-- Fidji
('Fidji', 'Suva'),
('Fidji', 'Nadi'),
('Fidji', 'Lautoka'),
('Fidji', 'Labasa'),
('Fidji', 'Ba'),
('Fidji', 'Levuka');
