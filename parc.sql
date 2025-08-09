-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 09 août 2025 à 10:43
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `parc`
--

-- --------------------------------------------------------

--
-- Structure de la table `activite`
--

CREATE TABLE `activite` (
  `id_act` int(11) NOT NULL,
  `prix_act` decimal(10,2) DEFAULT NULL,
  `type_act` enum('Visite','Kayak','VTT','Pêche','Astrotourisme') DEFAULT 'Visite',
  `equi_act` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `activite`
--

INSERT INTO `activite` (`id_act`, `prix_act`, `type_act`, `equi_act`) VALUES
(1, 10000.00, 'Pêche', 33),
(2, 50000.00, 'VTT', 25),
(3, 20000.00, 'Astrotourisme', 10),
(4, 20000.00, 'Kayak', 30);

-- --------------------------------------------------------

--
-- Structure de la table `agent`
--

CREATE TABLE `agent` (
  `id_age` int(11) NOT NULL,
  `nom_age` varchar(50) DEFAULT NULL,
  `prenom_age` varchar(50) DEFAULT NULL,
  `dateEmbauche_age` date DEFAULT NULL,
  `statut_age` enum('Actif','Inactif') DEFAULT NULL,
  `email_age` varchar(255) DEFAULT NULL,
  `num_age` varchar(50) DEFAULT NULL,
  `mdp_age` varchar(255) NOT NULL,
  `role` enum('admin','employe') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `agent`
--

INSERT INTO `agent` (`id_age`, `nom_age`, `prenom_age`, `dateEmbauche_age`, `statut_age`, `email_age`, `num_age`, `mdp_age`, `role`) VALUES
(1, 'Rakoto', 'Andry', '2024-10-10', '', 'rakoto@gmail.com', '0325412332', '$2y$10$1cRsUcKWaJqb/lXkCksZ/OYE9YbT/4yZfdVsRVpg6798zrNb7WU.2', 'employe'),
(2, 'Administrateur', 'Admin', '2024-10-10', 'Actif', 'admin@gmail.com', '0385869533', '$2y$10$iH8X3FkBk2uSy9Cn7Vy8heuvVx2Bnpaa7KoxjzQeGkdGtmEzLjKFa', 'admin'),
(3, 'Employe', 'Agent', '2024-10-10', 'Actif', 'employe@gamil.com', '0325412332', '$2y$10$q5.deD0lH1Y5MqcXf7tWLew7kKaf4yn4T4vOnqKX..xdZ9NNgmpYK', 'employe'),
(4, 'Razafy', 'Lova', '2024-10-10', 'Actif', 'lova@gmail.com', '0325412332', '$2y$10$sjlRK6g/hzO6jtoa8Ir1kegBqb6KY1RuEv8aOI9LrGFb7A9Nep5Ru', 'employe'),
(5, 'Ranaivo', 'Feno', '2024-10-10', '', 'feno@gmail.com', '0345465115', '$2y$10$ts6d63SQYrc./nN4iPZeauv4WPAS1RY8ICNG8nKj0aF4wa1hbUVj2', 'employe'),
(6, 'Rasolofo', 'Fitia', '2024-10-10', 'Actif', 'fitia@gmail.com', '0341455887', '$2y$10$6OUoyZc/N9rXIyd74cnRYuZjIoiOYePSyOOnFhHCWZe5rS5BlsKS.', 'employe'),
(7, 'Nirina', 'Mahefa', '2024-10-11', 'Actif', 'mahefa@gmail.com', '0342262897', '$2y$10$LK2a/UUdcY5VU.OHw2pZpOeNnhqmD7B1lyINTpRDmCqOsKZOemMyW', 'employe');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id_cli` int(11) NOT NULL,
  `nom_cli` varchar(50) DEFAULT NULL,
  `prenom_cli` varchar(50) DEFAULT NULL,
  `email_cli` varchar(255) DEFAULT NULL,
  `mdp_cli` varchar(255) NOT NULL,
  `role` enum('admin','employe','client') DEFAULT 'client',
  `num_cli` varchar(50) DEFAULT NULL,
  `dateinscrit_cli` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_cli`, `nom_cli`, `prenom_cli`, `email_cli`, `mdp_cli`, `role`, `num_cli`, `dateinscrit_cli`) VALUES
(1, 'Dupont', 'Jean', 'jean.dupont@gmail.com', 'Dupontbg', 'client', '0346518975', NULL),
(2, 'Rober', 'Jean', 'Rober@gamil.com', 'Roberbg', 'client', '0325487965', NULL),
(3, 'Luc', 'Hérvé', 'Luc.dupont@gmail.com', 'Lucbg', 'client', '0332154869', NULL),
(4, 'Mahery', 'tiana', 'mahery.tiana@gmail.com', 'maherybg', 'client', '0332154652', NULL),
(5, 'Mahery', 'tiana', 'mahery@gmail.com', 'maherybg', 'client', '0385478954', NULL),
(6, 'Tanjona', 'David', 'tanjona@gmail.com', '$2y$10$FNUmhKSigRpc81IQ9vyaNOqSnuVN4xhbSuUC57mAa9KMWCbZ9RCWe', 'client', '0321452111', NULL),
(7, 'Tanjona', 'David', 'tanjona@gmail.com', '$2y$10$RXzlfcqtvCIVZvzMrenTR.A/iH/99lINLs9RYRR1GpmbWBsKHZxYO', 'client', '0321452111', NULL),
(8, 'Rabe', 'Lita', 'lita@gmail.com', '$2y$10$kyXjSPfCNi7oL4EBvTkMJOPs0TYBTC1Ts7rOM54SsnCRiEO7oTLs6', 'client', '0375412654', '2024-10-10'),
(9, 'Rabe', 'Lita', 'mahery@gmail.com', '$2y$10$OA1jOYNhkbz0D8Do9Z1w/OOZ5NXJOexJi8xWJ88yUg62OS7DLKwD6', 'client', '0375412654', '2024-10-10'),
(10, 'azerty', 'uiop', 'azerty@gmail.com', '$2y$10$LHdcZpwMFj.M3lvL0yHjkexQcQOExTjqT0zrgHop4PtM0LnVw0FsO', 'client', '0341211111', '2024-10-10'),
(11, 'Andrianina', 'Bodo', 'bodo@gmail.com', '$2y$10$Umku5lqaU/s1Rp2eHwSUO.u/00kPH1mblgdI4ZMLZH4gzsw.SdxxC', 'client', '0329854752', '2024-10-10'),
(12, 'Andrianina', 'Bodo', 'bodo@gmail.com', '$2y$10$ou7nEjbYw0Mzf2V8I6Eky.ZWuMAcNjpw2aveWY4xgV6MnmSz84xQu', 'client', '0329854752', '2024-10-10'),
(13, 'Andrianina', 'Bodo', 'bodo@gmail.com', '$2y$10$rqg62Y4f.mRbTigcWJPKb.Fo8eOaoQCObEFhu9Yip2NVY6NJ1VCqK', 'client', '0329854752', '2024-10-10'),
(14, 'Soa', 'Tafita', 'tafita@gmail.com', '$2y$10$UfdWAmEfTeU3BGPr86MweuSjmintOpOrvMjK3v2Jc4Ucb5NPLkbp.', 'client', '0347452093', '2024-10-11'),
(15, 'Ranja', 'Harisoa', 'harisoa@gmail.com', '$2y$10$ZFsKyWFgi93ZklVcgYSAB.MXXJskV4GGO88n4GJyUhDYJ.qClJ.WK', 'client', '0337651725', '2024-10-11'),
(16, 'Mathieu', 'Lucien', 'lucien@gamil.com', '$2y$10$kyT3R8THPergfngKE3IzseMp75AairjGqU//VFot0I1XVqIss5K6S', 'client', '0341116919', '2024-10-11'),
(17, 'Rasolo', 'Narovana', 'narovana@gmail.com', '$2y$10$AcKmIod97W/uyQDd.vzE0u.xN.BzGAE3.A/ghIwnNzU.ESvIHuEFu', 'client', '0328754952', '2024-10-11'),
(18, 'Andria', 'Sahaza', 'sahaza@gamil.com', '$2y$10$upQxQ0DrOZycK6Vz3LyjJu7yVh4v4Hf4E8U5W9o7xUJYsQy48Xvdu', 'client', '0385454515', '2024-10-11'),
(19, 'Andria', 'Lamintsoa', 'lamintsoa@gmail.com', '$2y$10$flAkPmV1Wz2RfbSoZt8H2uojuRXO7Z5Esuo/S4Is6Wr/WoF76AN.O', 'client', '0321411225', '2024-10-11'),
(20, 'Randria', 'Niaina', 'niaina@gmail.com', '$2y$10$w.iigeNx4z6Vf0I9jJlEnO2C06O5gxYFA5f611NXZvo352OrXNTAC', 'client', '0375487858', '2024-10-11'),
(21, 'Feno', 'Harena', 'harena@gmail.com', '$2y$10$IyTABQwnlbAPROojrYKMy.7r3sygi2ag0A7.4idNvNofqU757H7Ji', 'client', '0325454545', '2024-10-12'),
(22, 'Rala', 'Lucas', 'lucas@gmail.com', '$2y$10$9ECBNiI4T0fMKaTYJwX3M.ZTJHgy63Rhy.l.5.AnVXyXW7tFYisb.', 'client', '0321456874', '2024-10-12'),
(23, 'Royd', 'Raza', 'royd@gmail.com', '$2y$10$CJQF.2GphLz6P.6WsV58MOA3tyfowBxSBiPhPf4Nd.i2jHZgVG8aG', 'client', '0325454545', '2024-10-14'),
(24, 'Tsuyoi', 'Aisuru', 'Mahery@gmail.com', '$2y$10$RNl85.5LNjMTSMIEkwRDmOxbZ02t1qVrMVi8BrzGbkSYKY50ADv2C', 'client', '0325454545', '2024-10-15'),
(25, 'Bob', 'Marley', 'Marley@gmail.com', '$2y$10$2e.tGd1nnyoDi16SqmteruKxezu9V0.DLdXj3L8Yp0dSyh5egv.Ea', 'client', '0345676546', '2024-10-15'),
(27, 'Bob', 'Marley', 'Marley@gmail.com', '$2y$10$yTKGqIrpGT6f7YOvAe5PH.rRyocMUqOZg6ZQzOhcYoezG4VAYZiaG', 'client', '0345676546', '2024-10-15'),
(28, 'Bob', 'Marley', 'Marley@gmail.com', '$2y$10$qNlvSsFI8AFITC2IyNXp6O3A/9A6nOkQZO5Vh3Wl1vGPMInQGFWNe', 'client', '0345676546', '2024-10-15'),
(29, 'Bob', 'Marley', 'Marley@gmail.com', '$2y$10$xg8YszocA2xf3YaeNgVyWO0sRzjM2bkR3fgWwCjECVhQAhfN7weDC', 'client', '0345676546', '2024-10-15'),
(31, 'Baba', 'Koto', 'baba@gmail.com', '$2y$10$bo.uSmv4wD7kPciATF79MOV6T0MTOsgI5DVwRdGephrn1iuosE47K', 'client', '0345678909', '2024-10-15'),
(32, 'David', 'Tanjona', 'tanjonabg@gmail.com', '$2y$10$zyvemB6engNxFIutlbujne80XAwhN9PmNkMF7KQM/swtCCPleJmy6', 'client', '0375412654', '2024-10-17'),
(33, 'Votre', 'Balou', 'votre@gmail.com', '$2y$10$gESH2dmTXEHy4VzwoXgkFerBrqVvqfCarBrprBPBIdb/I53AB9Qva', 'client', '0321456874', '2024-10-18'),
(34, 'goku', 'vegeta', 'goku@gmail.com', '$2y$10$iwTuUVW1IuXxxJ/g1l8rMOP8UHTxrJgG1eLv14QcpZ1wnja/Wg74a', 'client', '0345623212', '2024-10-18'),
(35, 'Doria', 'Rosaldo', 'doria@gmail.com', '$2y$10$g8496R342qgVWdQaY0ADi.ZmLYXIHgfuPqS6eXjnpaDvdrw0iqM0e', 'client', '0345678799', '2024-10-18'),
(36, 'Tanjona', 'David', 'tanona@gmail.com', '$2y$10$eFxsoqAyL7KXrmxwJLEEf.BXgxNfLzT/rgVamVQiUe.TTrc2/ipxW', 'client', '0321452111', '2024-10-18'),
(37, 'SON', 'Goku', 'Songoku@gmail.com', '$2y$10$UvmF7l2sEC2w01N0TqexB.tA4vcdFI0tUUcyhGYvTXGtq0EQ9Xe8a', 'client', '0327516049', '2024-10-18'),
(38, 'prince', 'vegeta', 'saiyanvegeta@gmail.com', '$2y$10$vHkFPtD/MwBxdHQaDYSfbuPfULkZ84JHseNWNOgtBVuujT9Yudfoe', 'client', '0345557677', '2024-10-18'),
(39, 'maer', 'tina', 'tina@gmail.com', '$2y$10$m30u2e/WCURtCmXpdoP1R./0ULe4EAwgAWlQbKOmZpp0BFjhmJKvW', 'client', '0345423432', '2024-10-18'),
(40, 'azert', 'azert', 'azert@gmail.com', '$2y$10$1AMJnrjIQ4k6f1jQbuZ.2u6kE1ySUOnQQehCNRXKJ0uE5qZGHQXuW', 'client', '0325454545', '2024-11-07'),
(41, 'dgdsgdg', 'dgdsgdg', 'Madgdghery@gmail.com', '$2y$10$goYS.mGE/Eepepz69QgTn.LEpPW.fcqCta13N6xlZ2YshmXgXc.Xe', 'client', '0321456874', '2024-11-07'),
(42, 'dgdsg', 'dgdsgdg', 'Madgdghhjljlery@gmail.com', '$2y$10$zii6Qdga3NmQDTI2H6lqS.AtQEPYFaf9XCeQVX6F0kQ9YM1PuRgRK', 'client', '0321456874', '2024-11-07'),
(43, 'RAKOTO', 'Mahery', 'rak@gmail.com', '$2y$10$3uetCY4zEAZ1n2rZtqBKpOlCeYAx0vzuflOFCcUWZpzJojaAUkA.a', 'client', 'ergergergder', '2025-01-19'),
(44, 'Andry', 'Rajoel', 'Rajoel@gmail.com', '$2y$10$l9EGEHnW7v/Lu7WSjw86deQfkvVKfmeuGjb15L2Txm4IxnJN0NeWC', 'client', '0321456874', '2025-02-13'),
(45, 'Maer', 'Tina', 'Maer@gmail.com', '$2y$10$lox19k6aNM9.cyTsexXCSOa5/139e41oRCni5uF9TTR.V9NKdb3H6', 'client', '0321456874', '2025-03-08'),
(46, 'odil', 'dilon', 'odilon@gmail.com', '$2y$10$D6poCtrnN52AmaZnacLiAebrlsbMo242uFOqW8mDsH4V47xuKwFlu', 'client', '0345676546', '2025-03-08');

-- --------------------------------------------------------

--
-- Structure de la table `engager`
--

CREATE TABLE `engager` (
  `id_guide` int(11) NOT NULL,
  `id_resGui` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `faire`
--

CREATE TABLE `faire` (
  `id_client` int(11) NOT NULL,
  `id_resCli` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gerer`
--

CREATE TABLE `gerer` (
  `id_agent` int(11) NOT NULL,
  `id_resAge` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `guide`
--

CREATE TABLE `guide` (
  `id_gui` int(11) NOT NULL,
  `nom_gui` varchar(50) DEFAULT NULL,
  `prenom_gui` varchar(50) DEFAULT NULL,
  `disponibilite_gui` tinyint(1) DEFAULT NULL,
  `specialite_gui` enum('Pro','Groupe','Véhicule','Special','Sans') DEFAULT 'Sans'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `guide`
--

INSERT INTO `guide` (`id_gui`, `nom_gui`, `prenom_gui`, `disponibilite_gui`, `specialite_gui`) VALUES
(1, 'Ben', 'Ten', 0, 'Véhicule'),
(2, 'Naruto', 'Uzumaki', 0, 'Pro'),
(3, 'Sakura', 'Aruno', 1, 'Groupe'),
(4, 'Kakashi', 'Hatake', 1, 'Special');

-- --------------------------------------------------------

--
-- Structure de la table `hebergement`
--

CREATE TABLE `hebergement` (
  `id_heb` int(11) NOT NULL,
  `capacite_heb` smallint(6) DEFAULT NULL,
  `prixNuitee_heb` decimal(10,2) DEFAULT NULL,
  `type_heb` enum('Camping-M','Camping-G','Camping-P','hôtel-P','hôtel-G','Glamping-M','Glamping-G','Auberge-P','Auberge-G','Sans') DEFAULT 'Sans',
  `disponible_heb` int(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `hebergement`
--

INSERT INTO `hebergement` (`id_heb`, `capacite_heb`, `prixNuitee_heb`, `type_heb`, `disponible_heb`) VALUES
(1, 4, 110000.00, 'Camping-M', 5),
(2, 5, 120000.00, 'Camping-G', 2),
(3, 2, 90000.00, 'Camping-P', 2),
(4, 8, 150000.00, 'hôtel-P', 1),
(5, 10, 180000.00, 'hôtel-G', 3),
(6, 4, 180000.00, 'Glamping-M', 3),
(7, 6, 200000.00, 'Glamping-G', 2),
(8, 3, 100000.00, 'Auberge-P', 3),
(9, 8, 160000.00, 'Auberge-G', 1);

-- --------------------------------------------------------

--
-- Structure de la table `louer`
--

CREATE TABLE `louer` (
  `id_hebergement` int(11) NOT NULL,
  `id_resHeb` int(11) NOT NULL,
  `qtt_heb` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `louer`
--

INSERT INTO `louer` (`id_hebergement`, `id_resHeb`, `qtt_heb`) VALUES
(1, 12, 1),
(1, 13, 1),
(1, 14, 1),
(1, 15, 1),
(1, 16, 1),
(1, 18, 1),
(1, 49, 1),
(1, 58, 1),
(1, 60, 8),
(1, 66, 1),
(1, 74, 1),
(1, 75, 1),
(2, 18, 1),
(2, 48, 1),
(2, 58, 1),
(2, 60, 5),
(2, 71, 1),
(3, 21, 1),
(3, 22, 1),
(3, 23, 1),
(3, 24, 1),
(3, 25, 1),
(3, 26, 1),
(3, 27, 1),
(3, 28, 1),
(3, 29, 1),
(3, 30, 1),
(3, 31, 1),
(3, 32, 1),
(3, 33, 1),
(3, 34, 1),
(3, 35, 1),
(3, 36, 1),
(3, 46, 1),
(3, 58, 1),
(3, 60, 5),
(3, 66, 5),
(3, 68, 1),
(3, 71, 2),
(3, 73, 1),
(4, 5, 1),
(4, 37, 1),
(4, 50, 1),
(4, 58, 1),
(4, 60, 4),
(4, 67, 2),
(4, 68, 5),
(4, 70, 2),
(5, 20, 1),
(5, 39, 1),
(5, 40, 1),
(5, 57, 1),
(5, 58, 1),
(5, 60, 5),
(5, 70, 1),
(5, 71, 1),
(6, 17, 1),
(6, 19, 1),
(6, 58, 1),
(6, 60, 8),
(7, 6, 1),
(7, 58, 1),
(7, 60, 5),
(8, 58, 1),
(8, 59, 1),
(8, 60, 5),
(8, 62, 1),
(8, 67, 4),
(8, 68, 1),
(9, 42, 1),
(9, 43, 1),
(9, 58, 1),
(9, 60, 5),
(9, 68, 5);

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `id_res` int(11) NOT NULL,
  `id_client` int(11) DEFAULT NULL,
  `dateVisite_res` date DEFAULT NULL,
  `nbrAdult_res` smallint(6) DEFAULT NULL,
  `nbrEnfant_res` smallint(6) DEFAULT NULL,
  `id_guide` int(11) DEFAULT NULL,
  `id_agent` int(11) DEFAULT NULL,
  `statut_res` enum('En attente','Confirmée','Annulée','Expirée') DEFAULT 'En attente',
  `date_res` date DEFAULT curdate(),
  `duree_res` int(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id_res`, `id_client`, `dateVisite_res`, `nbrAdult_res`, `nbrEnfant_res`, `id_guide`, `id_agent`, `statut_res`, `date_res`, `duree_res`) VALUES
(5, 4, '2024-10-17', 2, 2, 2, NULL, 'Confirmée', '2024-10-05', 1),
(6, 1, '2024-10-16', 2, 4, 1, NULL, 'Confirmée', '2024-10-05', 1),
(7, 3, '2024-10-19', 2, 2, 2, NULL, 'Confirmée', '2024-10-05', 1),
(8, 4, '2024-10-20', 1, 0, 2, NULL, 'Annulée', '2024-10-05', 1),
(9, 2, '2024-10-22', 2, 2, 3, NULL, 'Confirmée', '2024-10-06', 1),
(10, 2, '2023-10-22', 2, 0, 3, NULL, 'Confirmée', '2024-10-06', 1),
(11, 2, '2024-10-06', 2, 0, 3, NULL, 'En attente', '2024-10-06', 1),
(12, 5, '2024-10-10', 2, 1, NULL, NULL, 'Confirmée', '2024-10-09', 3),
(13, 5, '2024-10-10', 2, 1, NULL, NULL, 'Annulée', '2024-10-09', 3),
(14, 5, '2024-10-10', 2, 1, NULL, NULL, 'Confirmée', '2024-10-09', 3),
(15, 5, '2024-10-10', 2, 1, NULL, NULL, 'Confirmée', '2024-10-09', 3),
(16, 5, '2024-10-10', 2, 1, NULL, NULL, 'En attente', '2024-10-09', 3),
(17, 5, '2024-10-13', 6, 12, NULL, NULL, 'Confirmée', '2024-10-09', 10),
(18, 5, '2024-10-10', 6, 6, NULL, NULL, 'Confirmée', '2024-10-09', 3),
(19, 8, '2024-10-10', 1, 0, 3, NULL, 'Confirmée', '2024-10-10', 2),
(20, 11, '2024-10-10', 2, 3, 3, NULL, 'En attente', '2024-10-10', 4),
(21, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(22, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(23, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(24, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(25, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(26, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(27, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(28, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(29, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(30, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(31, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(32, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(33, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(34, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(35, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(36, 8, '2024-10-10', 2, 1, 0, NULL, 'En attente', '2024-10-10', 1),
(37, 11, '2024-10-12', 2, 0, 0, NULL, 'Confirmée', '2024-10-11', 1),
(38, 8, '2024-10-11', 8, 0, 0, NULL, 'En attente', '2024-10-11', 2),
(39, 20, '2024-10-11', 3, 2, 3, NULL, 'En attente', '2024-10-11', 4),
(40, 20, '2024-10-11', 3, 2, 3, NULL, 'En attente', '2024-10-11', 4),
(41, 20, '2024-10-12', 1, 0, 0, NULL, 'Annulée', '2024-10-11', 1),
(42, 18, '2024-10-12', 2, 2, 0, NULL, 'Annulée', '2024-10-11', 3),
(43, 18, '2024-10-20', 2, 2, 0, NULL, 'Confirmée', '2024-10-11', 1),
(44, 18, '2024-10-19', 1, 0, 2, NULL, 'Annulée', '2024-10-11', 1),
(45, 18, '2024-10-19', 1, 0, 2, NULL, 'Annulée', '2024-10-11', 1),
(46, 19, '2024-10-13', 2, 0, 3, NULL, 'Confirmée', '2024-10-12', 2),
(47, 15, '2024-10-12', 2, 4, 0, NULL, 'Confirmée', '2024-10-12', 1),
(48, 21, '2024-10-13', 2, 3, 3, NULL, 'Annulée', '2024-10-12', 2),
(49, 21, '2024-10-12', 2, 0, 0, NULL, 'Confirmée', '2024-10-12', 1),
(50, 21, '2024-10-15', 3, 2, 0, NULL, 'Confirmée', '2024-10-12', 3),
(51, 21, '2024-10-16', 1, 0, 0, NULL, 'Confirmée', '2024-10-12', 1),
(52, 21, '2024-10-16', 1, 0, 0, NULL, 'Confirmée', '2024-10-12', 1),
(53, 21, '2024-10-17', 6, 7, 0, NULL, 'Confirmée', '2024-10-12', 5),
(54, 21, '2024-10-20', 1, 0, 0, NULL, 'Confirmée', '2024-10-12', 1),
(55, 22, '2024-10-19', 1, 0, 0, NULL, 'Annulée', '2024-10-12', 1),
(56, 22, '2024-10-24', 1, 0, 0, NULL, 'Annulée', '2024-10-12', 1),
(57, 22, '2024-10-20', 2, 3, 0, NULL, 'Confirmée', '2024-10-12', 2),
(58, 8, '2024-10-19', 8, 13, 1, NULL, 'Confirmée', '2024-10-12', 11),
(59, 14, '2024-10-14', 2, 1, 0, NULL, 'En attente', '2024-10-12', 3),
(60, 8, '2024-10-17', 15, 17, 1, NULL, 'Annulée', '2024-10-14', 7),
(61, 8, '2024-10-15', 1, 0, 0, NULL, 'Confirmée', '2024-10-15', 1),
(62, 12, '2024-10-18', 1, 0, 0, NULL, 'Confirmée', '2024-10-16', 3),
(63, 14, '2024-10-19', 1, 0, 0, NULL, 'En attente', '2024-10-16', 1),
(64, 7, '2024-10-16', 1, 0, 0, NULL, 'En attente', '2024-10-16', 1),
(65, 9, '2024-10-16', 9, 0, 0, NULL, 'En attente', '2024-10-16', NULL),
(66, 33, '2024-10-19', 6, 6, 3, NULL, 'Confirmée', '2024-10-18', 11),
(67, 34, '2024-10-16', 5, 3, 1, NULL, 'En attente', '2024-10-18', 8),
(68, 35, '2024-10-19', 1, 2, 2, NULL, 'Confirmée', '2024-10-18', 2),
(69, 35, '2024-10-09', 1, 0, 0, NULL, 'En attente', '2024-10-18', 1),
(70, 38, '2024-10-26', 2, 1, 2, NULL, 'Confirmée', '2024-10-18', 5),
(71, 39, '2024-10-19', 4, 4, 3, NULL, 'Confirmée', '2024-10-18', 6),
(72, 40, '2024-11-08', 2, 2, 0, NULL, 'Annulée', '2024-11-07', 3),
(73, 43, '2025-01-05', 3, 0, 0, NULL, 'En attente', '2025-01-19', 7),
(74, 45, '2025-03-16', 1, 0, 0, NULL, 'En attente', '2025-03-08', 1),
(75, 4, '2025-05-23', 4, 0, 0, NULL, 'Confirmée', '2025-05-22', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `reserver`
--

CREATE TABLE `reserver` (
  `id_activite` int(11) NOT NULL,
  `id_resAct` int(11) NOT NULL,
  `qtt_act` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reserver`
--

INSERT INTO `reserver` (`id_activite`, `id_resAct`, `qtt_act`) VALUES
(1, 18, 2),
(1, 53, 2),
(1, 57, 2),
(1, 58, 5),
(1, 60, 8),
(1, 67, 1),
(1, 68, 4),
(1, 70, 3),
(1, 71, 1),
(1, 73, 1),
(2, 6, 2),
(2, 12, 3),
(2, 19, 1),
(2, 42, 2),
(2, 43, 2),
(2, 50, 2),
(2, 53, 6),
(2, 57, 5),
(2, 58, 5),
(2, 59, 2),
(2, 60, 6),
(2, 67, 1),
(2, 71, 4),
(2, 73, 1),
(3, 5, 1),
(3, 14, 1),
(3, 15, 1),
(3, 16, 1),
(3, 18, 2),
(3, 37, 1),
(3, 50, 1),
(3, 53, 3),
(3, 57, 1),
(3, 58, 5),
(3, 60, 7),
(3, 67, 1),
(3, 73, 1),
(4, 5, 2),
(4, 17, 10),
(4, 18, 4),
(4, 20, 3),
(4, 39, 3),
(4, 40, 3),
(4, 42, 2),
(4, 43, 2),
(4, 48, 3),
(4, 50, 2),
(4, 53, 4),
(4, 57, 4),
(4, 58, 9),
(4, 59, 2),
(4, 60, 7),
(4, 66, 9),
(4, 67, 1),
(4, 70, 1),
(4, 71, 6),
(4, 73, 1);

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `vue_reservations`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `vue_reservations` (
`id_res` int(11)
,`id_client` int(11)
,`dateVisite_res` date
,`nbrAdult_res` smallint(6)
,`nbrEnfant_res` smallint(6)
,`id_guide` int(11)
,`id_agent` int(11)
,`date_res` date
,`duree_res` int(4)
,`statut_res` varchar(10)
);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `activite`
--
ALTER TABLE `activite`
  ADD PRIMARY KEY (`id_act`);

--
-- Index pour la table `agent`
--
ALTER TABLE `agent`
  ADD PRIMARY KEY (`id_age`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_cli`);

--
-- Index pour la table `engager`
--
ALTER TABLE `engager`
  ADD PRIMARY KEY (`id_guide`,`id_resGui`),
  ADD KEY `id_resGui` (`id_resGui`);

--
-- Index pour la table `faire`
--
ALTER TABLE `faire`
  ADD PRIMARY KEY (`id_client`,`id_resCli`),
  ADD KEY `id_resCli` (`id_resCli`);

--
-- Index pour la table `gerer`
--
ALTER TABLE `gerer`
  ADD PRIMARY KEY (`id_agent`,`id_resAge`),
  ADD KEY `id_resAge` (`id_resAge`);

--
-- Index pour la table `guide`
--
ALTER TABLE `guide`
  ADD PRIMARY KEY (`id_gui`);

--
-- Index pour la table `hebergement`
--
ALTER TABLE `hebergement`
  ADD PRIMARY KEY (`id_heb`);

--
-- Index pour la table `louer`
--
ALTER TABLE `louer`
  ADD PRIMARY KEY (`id_hebergement`,`id_resHeb`),
  ADD KEY `id_resHeb` (`id_resHeb`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id_res`);

--
-- Index pour la table `reserver`
--
ALTER TABLE `reserver`
  ADD PRIMARY KEY (`id_activite`,`id_resAct`),
  ADD KEY `id_resAct` (`id_resAct`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `activite`
--
ALTER TABLE `activite`
  MODIFY `id_act` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `agent`
--
ALTER TABLE `agent`
  MODIFY `id_age` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id_cli` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT pour la table `guide`
--
ALTER TABLE `guide`
  MODIFY `id_gui` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `hebergement`
--
ALTER TABLE `hebergement`
  MODIFY `id_heb` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id_res` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

-- --------------------------------------------------------

--
-- Structure de la vue `vue_reservations`
--
DROP TABLE IF EXISTS `vue_reservations`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vue_reservations`  AS SELECT `reservation`.`id_res` AS `id_res`, `reservation`.`id_client` AS `id_client`, `reservation`.`dateVisite_res` AS `dateVisite_res`, `reservation`.`nbrAdult_res` AS `nbrAdult_res`, `reservation`.`nbrEnfant_res` AS `nbrEnfant_res`, `reservation`.`id_guide` AS `id_guide`, `reservation`.`id_agent` AS `id_agent`, `reservation`.`date_res` AS `date_res`, `reservation`.`duree_res` AS `duree_res`, CASE `statut_res` ELSE `reservation`.`statut_res` AS `end` END FROM `reservation` ;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `engager`
--
ALTER TABLE `engager`
  ADD CONSTRAINT `engager_ibfk_1` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_gui`),
  ADD CONSTRAINT `engager_ibfk_2` FOREIGN KEY (`id_resGui`) REFERENCES `reservation` (`id_res`);

--
-- Contraintes pour la table `faire`
--
ALTER TABLE `faire`
  ADD CONSTRAINT `faire_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_cli`),
  ADD CONSTRAINT `faire_ibfk_2` FOREIGN KEY (`id_resCli`) REFERENCES `reservation` (`id_res`);

--
-- Contraintes pour la table `gerer`
--
ALTER TABLE `gerer`
  ADD CONSTRAINT `gerer_ibfk_1` FOREIGN KEY (`id_agent`) REFERENCES `agent` (`id_age`),
  ADD CONSTRAINT `gerer_ibfk_2` FOREIGN KEY (`id_resAge`) REFERENCES `reservation` (`id_res`);

--
-- Contraintes pour la table `louer`
--
ALTER TABLE `louer`
  ADD CONSTRAINT `louer_ibfk_1` FOREIGN KEY (`id_hebergement`) REFERENCES `hebergement` (`id_heb`),
  ADD CONSTRAINT `louer_ibfk_2` FOREIGN KEY (`id_resHeb`) REFERENCES `reservation` (`id_res`);

--
-- Contraintes pour la table `reserver`
--
ALTER TABLE `reserver`
  ADD CONSTRAINT `reserver_ibfk_1` FOREIGN KEY (`id_activite`) REFERENCES `activite` (`id_act`),
  ADD CONSTRAINT `reserver_ibfk_2` FOREIGN KEY (`id_resAct`) REFERENCES `reservation` (`id_res`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
