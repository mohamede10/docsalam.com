-- =====================
-- Table des utilisateurs
-- =====================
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Infos spécifiques Patients
-- =====================
CREATE TABLE patients_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dossier_medical TEXT,
    antecedents TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================
-- Infos spécifiques Médecins
-- =====================
CREATE TABLE doctors_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    specialite VARCHAR(100),
    hopital VARCHAR(100),
    licence_medicale VARCHAR(100),
    statut ENUM('en_attente','valide','rejete') DEFAULT 'en_attente',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================
-- Infos spécifiques Patients
-- =====================
CREATE TABLE patients_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dossier_medical TEXT,
    antecedents TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================
-- Rendez-vous
-- =====================
CREATE TABLE `rendezvous` (
  `id` int(11) NOT NULL,
  `medecin_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `date_rdv` date NOT NULL,
  `heure_rdv` time NOT NULL,
  `statut` enum('en_attente','confirme','rejete','annule','termine') DEFAULT 'en_attente',
  `notes` text DEFAULT NULL,
  `visio_lien` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- =====================
-- Paiements
-- =====================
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

-- =====================
-- Formations
-- =====================
CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255),
    description TEXT,
    date_debut DATE,
    date_fin DATE,
    prix DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Inscriptions aux formations
-- =====================
CREATE TABLE inscriptions_formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    formation_id INT NOT NULL,
    user_id INT NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en_attente','valide','annule') DEFAULT 'en_attente',
    FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================
-- Disponibilités Médecins
-- =====================
CREATE TABLE disponibilites_medecin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medecin_id INT NOT NULL,
    jour ENUM('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'),
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    FOREIGN KEY (medecin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================
-- Messagerie
-- =====================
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

-- =====================
-- Services d'urgence
-- =====================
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

-- =====================
-- Annonces
-- =====================
CREATE TABLE annonces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    date_publication DATE NOT NULL,
    date_expiration DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Historique des actions
-- =====================
CREATE TABLE historique_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================
-- Notifications
-- =====================
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================
-- Symptômes
-- =====================
CREATE TABLE symptomes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL
);

-- Insertion des symptômes
INSERT INTO symptomes (nom) VALUES
('Fièvre'),
('Toux'),
('Migraine'),
('Douleur abdominale'),
('Fatigue');

-- Insertion des spécialités médicales
INSERT INTO specialites (nom) VALUES
('Médecine générale'),
('Médecine interne'),
('Médecine d’urgence'),
('Pédiatrie & maternité'),
('Pédiatrie générale'),
('Néonatologie'),
('Gynécologie médicale'),
('Obstétrique'),
('Cardiologie'),
('Pneumologie'),
('Gastro-entérologie & hépatologie'),
('Néphrologie'),
('Endocrinologie – diabétologie – nutrition'),
('Rhumatologie'),
('Hématologie'),
('Infectiologie & maladies tropicales (dont VIH/SIDA, paludisme, tuberculose)'),
('Oncologie'),
('Dermatologie – vénérologie'),
('Neurologie & santé mentale'),
('Neurologie'),
('Neurochirurgie'),
('Psychiatrie'),
('Psychologie médicale'),
('Chirurgie générale'),
('Chirurgie orthopédique & traumatologique'),
('Chirurgie viscérale et digestive'),
('Chirurgie thoracique et cardiovasculaire'),
('Chirurgie plastique, reconstructrice et esthétique'),
('Chirurgie pédiatrique'),
('Chirurgie maxillo-faciale et stomatologie'),
('Urologie'),
('Ophtalmologie'),
('Oto-rhino-laryngologie (ORL)'),
('Chirurgien-dentiste'),
('Anesthésie – réanimation'),
('Imagerie médicale (radiologie, échographie, scanner, IRM)'),
('Médecine de laboratoire (biologie médicale, anatomopathologie)'),
('Médecine physique et réadaptation (kinésithérapie, rééducation fonctionnelle)');

-- =====================
-- Spécialités médicales
-- =====================
CREATE TABLE specialites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL
);

INSERT INTO specialites (nom) VALUES
('Cardiologie'),
('Dermatologie'),
('Pédiatrie'),
('Neurologie'),
('Gynécologie');

-- =====================
-- Pays et Villes
-- =====================
CREATE TABLE villes (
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
-- France
('France', 'Paris'),
('France', 'Marseille'),
('France', 'Lyon'),
('France', 'Toulouse'),
('France', 'Nice'),
('France', 'Nantes');

-- Ajout de l’administrateur
INSERT INTO users (first_name, last_name, email, password, role)
VALUES (
    'Admin',
    'Principal',
    'admin@docsalam.com',
    '$2y$10$vqwrrjxYuTl9CFP8l5c1A.5D2XGpVrJKOwxc2O9NI19Cnq6T7PvSW',
    'admin'
);