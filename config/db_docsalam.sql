-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 02 sep. 2025 à 03:16
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `docsalam`
--

-- --------------------------------------------------------

--
-- Structure de la table `annonces`
--

CREATE TABLE `annonces` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `date_publication` date NOT NULL,
  `date_expiration` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `disponibilites_medecin`
--

CREATE TABLE `disponibilites_medecin` (
  `id` int(11) NOT NULL,
  `medecin_id` int(11) NOT NULL,
  `jour` enum('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche') DEFAULT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `doctors_info`
--

CREATE TABLE `doctors_info` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `specialite` varchar(100) DEFAULT NULL,
  `hopital` varchar(100) DEFAULT NULL,
  `licence_medicale` varchar(100) DEFAULT NULL,
  `statut` enum('en_attente','valide','rejete') DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `doctors_info`
--


-- --------------------------------------------------------

--
-- Structure de la table `formations`
--

CREATE TABLE `formations` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `historique_actions`
--

CREATE TABLE `historique_actions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `inscriptions_formations`
--

CREATE TABLE `inscriptions_formations` (
  `id` int(11) NOT NULL,
  `formation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut` enum('en_attente','valide','annule') DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `lu` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `lu` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiements`
--

CREATE TABLE `paiements` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `methode` enum('stripe','paypal','orange_money','mobile_money','especes') DEFAULT 'especes',
  `statut` enum('en_attente','valide','echoue') DEFAULT 'en_attente',
  `reference` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `patients_info`
--

CREATE TABLE `patients_info` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `dossier_medical` text DEFAULT NULL,
  `antecedents` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rendezvous`
--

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

-- --------------------------------------------------------

--
-- Structure de la table `services_urgence`
--

CREATE TABLE `services_urgence` (
  `id` int(11) NOT NULL,
  `nom_service` varchar(150) NOT NULL,
  `type_service` enum('pharmacie','clinique','hopital','ambulance','autre') NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `localisation` varchar(150) DEFAULT NULL,
  `horaires` varchar(100) DEFAULT '24/7',
  `statut` enum('ouvert','ferme') DEFAULT 'ouvert',
  `site_web` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `specialites`
--

CREATE TABLE `specialites` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `specialites`
--

INSERT INTO `specialites` (`id`, `nom`) VALUES
(1, 'Cardiologie'),
(2, 'Dermatologie'),
(3, 'Pédiatrie'),
(4, 'Neurologie'),
(5, 'Gynécologie'),
(6, 'Médecine générale'),
(7, 'Médecine interne'),
(8, 'Médecine d’urgence'),
(9, 'Pédiatrie & maternité'),
(10, 'Pédiatrie générale'),
(11, 'Néonatologie'),
(12, 'Gynécologie médicale'),
(13, 'Obstétrique'),
(14, 'Pneumologie'),
(15, 'Gastro-entérologie & hépatologie'),
(16, 'Néphrologie'),
(17, 'Endocrinologie – diabétologie – nutrition'),
(18, 'Rhumatologie'),
(19, 'Hématologie'),
(20, 'Infectiologie & maladies tropicales (dont VIH/SIDA, paludisme, tuberculose)'),
(21, 'Oncologie'),
(22, 'Dermatologie – vénérologie'),
(23, 'Neurologie & santé mentale'),
(24, 'Neurochirurgie'),
(25, 'Psychiatrie'),
(26, 'Psychologie médicale'),
(27, 'Chirurgie & spécialités chirurgicales'),
(28, 'Chirurgie générale'),
(29, 'Chirurgie orthopédique & traumatologique'),
(30, 'Chirurgie viscérale et digestive'),
(31, 'Chirurgie thoracique et cardiovasculaire'),
(32, 'Chirurgie plastique, reconstructrice et esthétique'),
(33, 'Chirurgie pédiatrique'),
(34, 'Chirurgie maxillo-faciale et stomatologie'),
(35, 'Urologie'),
(36, 'Sens & fonctions'),
(37, 'Ophtalmologie'),
(38, 'Oto-rhino-laryngologie (ORL)'),
(39, 'Chirurgien-dentiste'),
(40, 'Médecine technique et de soutien'),
(41, 'Anesthésie – réanimation'),
(42, 'Imagerie médicale (radiologie, échographie, scanner, IRM)'),
(43, 'Médecine de laboratoire (biologie médicale, anatomopathologie)'),
(44, 'Médecine physique et réadaptation (kinésithérapie, rééducation fonctionnelle)');


-- --------------------------------------------------------

--
-- Structure de la table `symptomes`
--

CREATE TABLE `symptomes` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `symptomes`
--

INSERT INTO `symptomes` (`id`, `nom`) VALUES
(1, 'Fièvre'),
(2, 'Toux'),
(3, 'Migraine'),
(4, 'Douleur abdominale'),
(5, 'Fatigue');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','medecin','patient') DEFAULT 'patient',
  `phone` varchar(20) DEFAULT NULL,
  `gender` enum('male','female') DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `role`, `phone`, `gender`, `country`, `city`, `created_at`) VALUES
(1, 'Admin', 'Principal', 'admin@docsalam.com', '$2y$10$vqwrrjxYuTl9CFP8l5c1A.5D2XGpVrJKOwxc2O9NI19Cnq6T7PvSW', 'admin', NULL, NULL, NULL, NULL, '2025-09-01 09:06:11');
-- --------------------------------------------------------

--
-- Structure de la table `villes`
--

CREATE TABLE `villes` (
  `id` int(11) NOT NULL,
  `pays` varchar(100) NOT NULL,
  `ville` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `villes`
--

INSERT INTO `villes` (`id`, `pays`, `ville`) VALUES
(1, 'Guinée', 'Conakry'),
(2, 'Guinée', 'Labé'),
(3, 'Guinée', 'Kankan'),
(4, 'Guinée', 'Nzérékoré'),
(5, 'Guinée', 'Kindia'),
(6, 'Guinée', 'Mamou'),
(7, 'Sénégal', 'Dakar'),
(8, 'Sénégal', 'Thiès'),
(9, 'Sénégal', 'Saint-Louis'),
(10, 'Sénégal', 'Kaolack'),
(11, 'Sénégal', 'Ziguinchor'),
(12, 'Sénégal', 'Touba'),
(13, 'Mali', 'Bamako'),
(14, 'Mali', 'Sikasso'),
(15, 'Mali', 'Koutiala'),
(16, 'Mali', 'Kayes'),
(17, 'Mali', 'Mopti'),
(18, 'Mali', 'Gao'),
(19, 'Côte d\'Ivoire', 'Abidjan'),
(20, 'Côte d\'Ivoire', 'Yamoussoukro'),
(21, 'Côte d\'Ivoire', 'Bouaké'),
(22, 'Côte d\'Ivoire', 'San Pedro'),
(23, 'Côte d\'Ivoire', 'Korhogo'),
(24, 'Côte d\'Ivoire', 'Daloa'),
(25, 'Cameroun', 'Yaoundé'),
(26, 'Cameroun', 'Douala'),
(27, 'Cameroun', 'Garoua'),
(28, 'Cameroun', 'Bamenda'),
(29, 'Cameroun', 'Maroua'),
(30, 'Cameroun', 'Nkongsamba'),
(31, 'États-Unis', 'New York'),
(32, 'États-Unis', 'Los Angeles'),
(33, 'États-Unis', 'Chicago'),
(34, 'États-Unis', 'Houston'),
(35, 'États-Unis', 'Miami'),
(36, 'États-Unis', 'San Francisco'),
(37, 'Canada', 'Toronto'),
(38, 'Canada', 'Montréal'),
(39, 'Canada', 'Vancouver'),
(40, 'Canada', 'Calgary'),
(41, 'Canada', 'Ottawa'),
(42, 'Canada', 'Edmonton'),
(43, 'France', 'Paris'),
(44, 'France', 'Marseille'),
(45, 'France', 'Lyon'),
(46, 'France', 'Toulouse'),
(47, 'France', 'Nice'),
(48, 'France', 'Nantes');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `annonces`
--
ALTER TABLE `annonces`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `disponibilites_medecin`
--
ALTER TABLE `disponibilites_medecin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medecin_id` (`medecin_id`);

--
-- Index pour la table `doctors_info`
--
ALTER TABLE `doctors_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `formations`
--
ALTER TABLE `formations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `historique_actions`
--
ALTER TABLE `historique_actions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `inscriptions_formations`
--
ALTER TABLE `inscriptions_formations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `formation_id` (`formation_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `patients_info`
--
ALTER TABLE `patients_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `rendezvous`
--
ALTER TABLE `rendezvous`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medecin_id` (`medecin_id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Index pour la table `services_urgence`
--
ALTER TABLE `services_urgence`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `specialites`
--
ALTER TABLE `specialites`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `symptomes`
--
ALTER TABLE `symptomes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `villes`
--
ALTER TABLE `villes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `annonces`
--
ALTER TABLE `annonces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `disponibilites_medecin`
--
ALTER TABLE `disponibilites_medecin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `doctors_info`
--
ALTER TABLE `doctors_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `formations`
--
ALTER TABLE `formations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `historique_actions`
--
ALTER TABLE `historique_actions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `inscriptions_formations`
--
ALTER TABLE `inscriptions_formations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `paiements`
--
ALTER TABLE `paiements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `patients_info`
--
ALTER TABLE `patients_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `rendezvous`
--
ALTER TABLE `rendezvous`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `services_urgence`
--
ALTER TABLE `services_urgence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `specialites`
--
ALTER TABLE `specialites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `symptomes`
--
ALTER TABLE `symptomes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `villes`
--
ALTER TABLE `villes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `disponibilites_medecin`
--
ALTER TABLE `disponibilites_medecin`
  ADD CONSTRAINT `disponibilites_medecin_ibfk_1` FOREIGN KEY (`medecin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `doctors_info`
--
ALTER TABLE `doctors_info`
  ADD CONSTRAINT `doctors_info_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `historique_actions`
--
ALTER TABLE `historique_actions`
  ADD CONSTRAINT `historique_actions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `inscriptions_formations`
--
ALTER TABLE `inscriptions_formations`
  ADD CONSTRAINT `inscriptions_formations_ibfk_1` FOREIGN KEY (`formation_id`) REFERENCES `formations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscriptions_formations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD CONSTRAINT `paiements_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `patients_info`
--
ALTER TABLE `patients_info`
  ADD CONSTRAINT `patients_info_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `rendezvous`
--
ALTER TABLE `rendezvous`
  ADD CONSTRAINT `rendezvous_ibfk_1` FOREIGN KEY (`medecin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rendezvous_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
