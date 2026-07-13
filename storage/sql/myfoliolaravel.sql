-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 14 juil. 2026 à 00:26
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
-- Base de données : `myfoliolaravel`
--

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `nom`, `created_at`, `updated_at`) VALUES
(1, 'Affiches Vente en Ligne', '2026-04-21 13:08:26', '2026-04-21 13:08:26'),
(3, 'Affiches Religieuses', '2026-04-21 13:08:26', '2026-04-21 13:08:26'),
(4, 'Logos', '2026-04-21 13:08:27', '2026-04-21 13:08:27'),
(5, 'Affiches Religieuses', '2026-04-21 13:08:27', '2026-04-21 13:08:27'),
(6, 'Affiches Vente', '2026-04-21 13:08:27', '2026-04-21 23:41:40'),
(8, 'Affiches Restaurant', '2026-04-21 13:08:28', '2026-04-21 13:08:28'),
(9, 'Affiches Mariage', '2026-04-21 13:08:28', '2026-04-21 13:08:28'),
(10, 'Réparation de Sites Web', '2026-04-21 23:38:55', '2026-04-21 23:38:55'),
(11, 'Design Graphique', '2026-04-21 23:40:42', '2026-04-21 23:40:42');

-- --------------------------------------------------------

--
-- Structure de la table `competences`
--

CREATE TABLE `competences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `niveau` int(11) NOT NULL,
  `type` enum('Soft skills','Technique') NOT NULL,
  `description` text DEFAULT NULL,
  `etat` enum('Actif','Inactif') NOT NULL DEFAULT 'Actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `competences`
--

INSERT INTO `competences` (`id`, `nom`, `niveau`, `type`, `description`, `etat`, `created_at`, `updated_at`) VALUES
(7, 'Laravel', 67, 'Technique', 'Framework PHP pour développement web', 'Actif', '2026-04-21 13:16:05', '2026-04-21 13:16:05'),
(8, 'Communication', 70, 'Soft skills', 'Savoir transmettre clairement une idée', 'Actif', '2026-04-21 13:16:46', '2026-04-21 13:16:46'),
(9, 'Travail en équipe', 45, 'Soft skills', 'Collaboration efficace avec les autres', 'Actif', '2026-04-21 13:17:32', '2026-04-21 13:17:32'),
(10, 'JavaScript', 81, 'Technique', 'Langage pour le développement front-end', 'Actif', '2026-04-21 13:18:13', '2026-04-21 13:18:13'),
(11, 'PHP', 57, 'Technique', 'Langage backend principal', 'Actif', '2026-04-21 13:18:56', '2026-04-21 13:18:56'),
(12, 'MySQL', 37, 'Technique', 'Gestion des bases de données', 'Actif', '2026-04-21 13:19:31', '2026-04-21 13:19:31'),
(13, 'Gestion du temps', 74, 'Soft skills', 'Organisation et respect des délais', 'Actif', '2026-04-21 13:20:21', '2026-04-21 13:20:21'),
(14, 'Résolution de problèmes', 44, 'Soft skills', 'Analyse et correction des bugs', 'Actif', '2026-04-21 13:21:02', '2026-04-21 13:21:02');

-- --------------------------------------------------------

--
-- Structure de la table `competence_projets`
--

CREATE TABLE `competence_projets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `competence_id` bigint(20) UNSIGNED NOT NULL,
  `projet_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `competence_projets`
--

INSERT INTO `competence_projets` (`id`, `competence_id`, `projet_id`, `created_at`, `updated_at`) VALUES
(5, 8, 8, NULL, NULL),
(6, 8, 9, NULL, NULL),
(7, 13, 10, NULL, NULL),
(8, 8, 11, NULL, NULL),
(9, 10, 12, NULL, NULL),
(10, 14, 13, NULL, NULL),
(11, 11, 14, NULL, NULL),
(12, 10, 15, NULL, NULL),
(13, 7, 16, NULL, NULL),
(14, 8, 17, NULL, NULL),
(15, 11, 18, NULL, NULL),
(16, 13, 19, NULL, NULL),
(17, 13, 20, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `sujet` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `lu` tinyint(1) NOT NULL DEFAULT 0,
  `repondu` tinyint(1) NOT NULL DEFAULT 0,
  `reponse` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contacts`
--

INSERT INTO `contacts` (`id`, `nom`, `email`, `sujet`, `message`, `lu`, `repondu`, `reponse`, `created_at`, `updated_at`) VALUES
(2, 'Jimmie Hackett', 'russel.bell@gmail.com', 'Est dignissimos iure laboriosam.', 'Voluptas voluptatem molestias sed maiores. Illo impedit voluptate ipsa qui rem. Iste quo maiores vitae earum quos ad minima. Quam quo blanditiis vel placeat non.', 1, 0, 'Blanditiis voluptates illum dolor ut quia aliquid. Facere error autem voluptas nihil consequatur. In iste magni est mollitia voluptatum nulla non. Nisi numquam dolorem possimus qui.', '2026-04-21 13:08:28', '2026-04-21 13:08:28'),
(3, 'Jovany Bernhard', 'destiney.emard@boyle.info', 'Eveniet placeat consequatur veniam et aut.', 'Ea velit cumque ipsam molestiae omnis nemo. Cupiditate rerum dolorem fuga omnis exercitationem. Ab dolor exercitationem omnis quaerat ullam animi. Neque aut distinctio fugit non tenetur expedita.', 0, 1, 'Esse unde facere repellat dignissimos quibusdam et nisi. Assumenda reprehenderit molestiae consectetur.', '2026-04-21 13:08:28', '2026-04-21 13:08:28'),
(4, 'abdou camara', 'abdou@gmail.com', 'Remplissez le formulaire ci-dessous et je vous répondrai dans les plus brefs délais.', 'N\'hésitez pas à me contacter pour discuter de vos projets ou pour toute question. Je serai ravi d\'échanger avec vous.', 0, 1, 'Merci Mon gars', '2026-04-22 00:36:49', '2026-04-22 00:38:35'),
(5, 'Alioune MBAYE', 'mbaye@gmail.com', 'j\'ai tester le site', 'Merci beacoup', 1, 0, NULL, '2026-05-06 22:22:43', '2026-05-06 22:25:33');

-- --------------------------------------------------------

--
-- Structure de la table `entreprises`
--

CREATE TABLE `entreprises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `tel1` varchar(255) DEFAULT NULL,
  `tel2` varchar(255) DEFAULT NULL,
  `site` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `type` enum('Entreprise','école') NOT NULL,
  `etat` enum('Actif','Inactif') NOT NULL DEFAULT 'Actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `entreprises`
--

INSERT INTO `entreprises` (`id`, `nom`, `adresse`, `tel1`, `tel2`, `site`, `email`, `type`, `etat`, `created_at`, `updated_at`) VALUES
(1, 'Université Cheikh Ahmadou Bamba (école)', 'Dakar Fase Mbao', '+221 786665555', '+221 786326677', 'http://cremin.net/magni-cum-minima-quo-aut-sunt-earum', 'zwalker@hane.com', 'école', 'Actif', '2026-04-21 13:08:26', '2026-04-21 22:28:16'),
(2, 'School Photography ( entreprise )', '2194 Pacocha Via Apt. 360\r\nLake Jett, IA 91927', '+1.859.899.1437', '520-262-9284', 'https://robel.com/et-qui-consequatur-consequatur-quia-debitis.html', 'photo@gmail.com', 'école', 'Actif', '2026-04-21 13:08:26', '2026-04-21 22:29:05'),
(3, 'Photographe My Passion ( entreprise )', '75561 Von Shore Apt. 368\nMadelynntown, MS 49142', '(440) 455-6191', '+1 (769) 900-4463', 'http://quitzon.com/autem-magnam-dolorum-corrupti-sed-soluta-architecto-non', 'marques.volkman@zulauf.com', 'école', 'Actif', '2026-04-21 13:08:26', '2026-04-21 13:08:26'),
(4, 'Daaray Technology (entreprise )', 'Mbour', '+221 77 234 56 78', '+221 76 345 34 65', 'http://www.daaraytechnologie.com/', 'daaraytechnologie@gmail.com', 'Entreprise', 'Actif', '2026-04-21 13:08:26', '2026-04-21 22:32:08'),
(10, 'Nayobe tv', 'Louga', '+221 786665555', '786542356', 'http://localhost:8000/admin/entreprises', 'add@gmail.com', 'Entreprise', 'Actif', '2026-04-21 22:30:05', '2026-04-21 22:32:41');

-- --------------------------------------------------------

--
-- Structure de la table `experiences`
--

CREATE TABLE `experiences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `poste` varchar(255) NOT NULL,
  `duree` varchar(255) NOT NULL,
  `tache` text NOT NULL,
  `etat` enum('Actif','Inactif') NOT NULL DEFAULT 'Actif',
  `entreprise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `experiences`
--

INSERT INTO `experiences` (`id`, `poste`, `duree`, `tache`, `etat`, `entreprise_id`, `created_at`, `updated_at`) VALUES
(4, 'Bureautique', '2 ans', 'Formation en bureautique (Word, Excel, PowerPoint, gestion de documents)', 'Actif', 1, '2026-04-21 15:45:36', '2026-04-21 15:45:36'),
(5, 'Formation en photographie', '1 mois', 'Apprentissage des bases de la photographie (cadrage, lumière, prise de vue, réglages appareil)', 'Actif', 2, '2026-04-21 15:46:26', '2026-04-21 15:46:26'),
(6, 'Photographe / Vidéaste', '1 ans', 'Bases de la photographie et de la vidéographie (prise de vue, cadrage, montage basique, captation vidéo)', 'Actif', 3, '2026-04-21 15:47:16', '2026-04-21 15:47:16'),
(7, 'Développeur Web', '2 ans', 'Développement de sites web, intégration front-end, gestion backend et création d’interfaces utilisateurs', 'Actif', 4, '2026-04-21 15:47:59', '2026-04-21 15:47:59');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `formations`
--

CREATE TABLE `formations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `duree` varchar(255) NOT NULL,
  `diplome` varchar(255) NOT NULL,
  `etat` enum('Actif','Inactif') NOT NULL DEFAULT 'Actif',
  `entreprise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `formations`
--

INSERT INTO `formations` (`id`, `duree`, `diplome`, `etat`, `entreprise_id`, `created_at`, `updated_at`) VALUES
(1, '2025 - à nos jours', 'Licence en Informatique', 'Actif', NULL, '2026-04-21 13:08:27', '2026-04-21 13:08:27'),
(2, '2024 - 2025', 'BTS en Informatique', 'Actif', NULL, '2026-04-21 13:08:27', '2026-04-21 13:08:27'),
(3, '2024 - 2025', 'Certification AWS', 'Actif', NULL, '2026-04-21 13:08:27', '2026-04-21 23:13:55'),
(4, '1 mois', 'Attestation photographe', 'Actif', 2, '2026-04-21 23:14:58', '2026-04-21 23:14:58');

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_12_215540_create_entreprises_table', 1),
(5, '2026_04_12_215556_create_categories_table', 1),
(6, '2026_04_13_215513_create_competences_table', 1),
(7, '2026_04_13_215536_create_experiences_table', 1),
(8, '2026_04_13_215543_create_formations_table', 1),
(9, '2026_04_13_215546_create_projets_table', 1),
(10, '2026_04_13_215549_create_competence_projet_table', 1),
(11, '2026_04_13_215552_create_contacts_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `projets`
--

CREATE TABLE `projets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `photo1` varchar(255) DEFAULT NULL,
  `photo2` varchar(255) DEFAULT NULL,
  `photo3` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `date` date NOT NULL,
  `client` varchar(255) DEFAULT NULL,
  `type` enum('Projet','Service') NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `technologies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`technologies`)),
  `etat` enum('Actif','Inactif') NOT NULL DEFAULT 'Actif',
  `categorie_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `projets`
--

INSERT INTO `projets` (`id`, `nom`, `photo1`, `photo2`, `photo3`, `description`, `date`, `client`, `type`, `url`, `technologies`, `etat`, `categorie_id`, `created_at`, `updated_at`) VALUES
(8, 'Mariage & Ceremonie', 'projets/93DFx9jdLdFN09jv3l5Nu3AfXbp7uEWbsEfDsmzL.jpg', 'projets/wXb1GfIU8Mpk0bINzyXMawko3p9uKm2Ra36nVy3h.jpg', 'projets/IDRsNlC9yzkcbXQB1P8oFLZLY1P4cdKp9SlqS6LC.jpg', 'Affiche élégante conçue pour célébrer un événement unique, avec une mise en page harmonieuse, des couleurs raffinées et une typographie moderne adaptée à l’occasion.', '2026-04-21', 'Abdou Khadar', 'Projet', 'http://localhost:8000/admin/projets', NULL, 'Actif', 9, '2026-04-21 14:11:12', '2026-04-21 14:11:12'),
(9, 'Logo', NULL, NULL, NULL, 'Création d’un logo professionnel reflétant l’identité et les valeurs de la marque, avec un design unique, simple et mémorable.', '2026-04-08', 'Badiabe kante', 'Projet', 'http://localhost:8000/admin/projets', NULL, 'Actif', 4, '2026-04-21 14:18:53', '2026-04-21 14:18:53'),
(10, 'Livraison', 'projets/J3rmrWSe9AscFfTPU8h5uALGztkIgubGbC9aGe21.jpg', 'projets/b0FzttzGWU84PgGFqa1Oyw87m53meKurif5xQjMc.jpg', NULL, 'Affiche dynamique destinée à promouvoir un service de livraison, mettant en avant la rapidité, la fiabilité et les contacts essentiels.', '2026-04-12', 'Ameth Ndiaye', 'Projet', NULL, NULL, 'Actif', 6, '2026-04-21 14:20:50', '2026-04-21 14:20:50'),
(11, 'Religieux', 'projets/d3FHMWEFp9Vqh3FfdFRqCFpyDAb1SVbiqbAfGs9s.jpg', 'projets/VWX778LIZb1GbcfSCEFtvyIA5HihPeLfCQ6a9kLg.jpg', 'projets/oUvQbsDP91ZnaodZdGYxk3QzczND7uSuoybSagK8.jpg', 'Conception d’une affiche spirituelle respectant les valeurs religieuses, avec un design sobre, lisible et inspirant.', '2024-03-26', 'Oustaz Fall', 'Projet', 'http://localhost:8000/admin/projets', NULL, 'Actif', 3, '2026-04-21 14:40:07', '2026-04-21 14:40:07'),
(12, 'Vente en Ligne', 'projets/Ez4tdkE0TgY2jXI1xCWnHaZrEdRavSwrvK7lAOIw.jpg', NULL, NULL, 'Affiche marketing conçue pour attirer l’attention sur des produits en ligne, avec une mise en avant claire des offres et promotions.', '2026-04-24', 'Anta Kara', 'Projet', NULL, NULL, 'Actif', 1, '2026-04-21 14:43:21', '2026-04-21 14:43:21'),
(13, 'Restaurant', 'projets/98qGBQ6GzXgUvBhx4bQbG3n9lIo9V1dQp6tnK18H.jpg', 'projets/TSVH4xQTNoxypygKpTKd1mJDMSMhZmlY5txaroA8.jpg', NULL, 'Design appétissant mettant en valeur les plats et les offres du restaurant, avec des couleurs attractives et une composition moderne.', '2022-02-10', 'Fatou', 'Projet', 'http://localhost:8000/admin/pr', NULL, 'Actif', 8, '2026-04-21 14:45:08', '2026-04-21 14:45:08'),
(14, 'Beauté & Makeup', 'projets/AzndoAZkJH2yzizkecSKKhFvOLAdZwhhr1pKUYoS.jpg', NULL, NULL, 'Affiche esthétique et féminine pour promouvoir les services de beauté, avec un style élégant et des visuels attractifs.', '2026-04-04', 'Dada', 'Projet', NULL, NULL, 'Actif', 6, '2026-04-21 14:46:28', '2026-04-21 14:46:28'),
(15, 'Digital Marketing', 'projets/sLYAWudfCQfxVpHJDAXtLx26iUXhqlI8H4wqQdzt.png', NULL, NULL, 'Gestion et optimisation de la présence en ligne des entreprises à travers les réseaux sociaux, la publicité digitale et le référencement pour augmenter la visibilité et les ventes.', '2026-04-10', 'Ibrahima', 'Service', 'http://localhost:8000/admin/j', NULL, 'Actif', 4, '2026-04-21 16:08:31', '2026-04-21 16:08:31'),
(16, 'Développement Web', 'projets/FUUV0eYKQAL8Aqu3vBN32WG54hwO8oRgUlSSjjga.png', NULL, NULL, 'Création de sites web modernes, rapides et responsives (vitrine, portfolio, e-commerce) avec des technologies adaptées aux besoins du client.', '2026-04-30', 'Talla sarr', 'Service', 'http://localhost:8000/admin/projets', NULL, 'Actif', 3, '2026-04-21 16:10:14', '2026-04-21 16:10:14'),
(17, 'Design Graphique', 'projets/vYyEc8m1bWJbLOoBvSitrAhqMO0glr3Ub1v65TZM.png', NULL, NULL, 'Conception d’identités visuelles professionnelles (logos, affiches, flyers, bannières) pour donner une image forte et cohérente à une marque.', '2026-04-12', 'Dame', 'Service', 'http://localhost:8000/admin/pr', NULL, 'Actif', 8, '2026-04-21 16:13:29', '2026-04-21 16:13:29'),
(18, 'Programmation', 'projets/t5zfxM7FY06yyePkrQHLVgjT84iEIumpee3A5n0T.png', NULL, NULL, 'Développement de solutions logicielles et applications avec différents langages (PHP, JavaScript, Python…) pour répondre à des besoins spécifiques', '2026-04-13', 'Abdou Khadar', 'Service', NULL, NULL, 'Actif', 6, '2026-04-21 16:14:30', '2026-04-21 16:14:30'),
(19, 'Photographie', 'projets/IaiMykB9xuVxOVhBTbQPlOJ1FI27d97FrOBiws1U.png', NULL, NULL, 'Réalisation de photos professionnelles (événements, portraits, produits) avec un travail de cadrage, lumière et retouche pour un rendu de qualité.', '2026-04-04', 'Fatou', 'Service', 'http://localhost:8000/admin/projets', NULL, 'Actif', 8, '2026-04-21 16:15:30', '2026-04-21 16:15:30'),
(20, 'Réparation de Sites Web', 'projets/a4ZMe3xdFXD1GtslW2k6s9V0rD88zJzC5lH0lwIF.png', NULL, NULL, 'Correction des bugs, optimisation des performances, mise à jour et sécurisation des sites web pour garantir leur bon fonctionnement', '2026-04-12', 'Daouda', 'Service', 'http://localhost:8000/admin/projets', NULL, 'Actif', 5, '2026-04-21 16:17:40', '2026-04-21 16:17:40');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('FxORqKx7toC3TGPZlmRg0TSnWOVfaZtrnofUXSOD', NULL, '192.168.1.6', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.7.5 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMWo3VmtQRDdIdkhvMnF4MktiOFBWakM5aEc5bUtFdFJzb1o2SVFFWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTQ6Imh0dHA6Ly8xOTIuMTY4LjEuNjYvQm9vdGNhbXBMYXJhdmVsL015Rm9saW9MYXJhL3B1YmxpYyI7czo1OiJyb3V0ZSI7czo3OiJ2aXRyaW5lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1778894721),
('PoSn9wsDOWY7OQbDJUBnFVA4RkHp93ToEofHIPB0', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiM0Z1YW91c3RBNElpMlpZVDNHdUJCNTJFVVBmZEhFQkl5T1Nxb3hLYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9jb250YWN0cyI7czo1OiJyb3V0ZSI7czoxNDoiY29udGFjdHMubGlzdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1778106344);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `slogan` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `tel1` varchar(255) DEFAULT NULL,
  `tel2` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `poste` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `slogan`, `description`, `photo`, `tel1`, `tel2`, `email`, `password`, `adresse`, `poste`, `link`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'AG GRAPHISTE', '“Je transforme les idées en réalité.”', 'Développeur web et graphiste passionné, je conçois des solutions numériques modernes, fonctionnelles et esthétiques. J’ai une bonne maîtrise des technologies comme Laravel, PHP, JavaScript et MySQL, ainsi que des outils de design graphique', 'ass.jpg', '765337247', '787183527', 'ass@gmail.com', '$2y$12$m6T/kGDl4BecAQ.E/7vL9OC.llPzQDUuIA39fgmVLKY6wsIaI2x0m', 'Nayobe, Louga, Sénégal', 'Cardiovascular Technologist', 'http://www.ass.com', '2026-04-21 13:08:26', 'OMn1S80IzM3tpzaUKiiw6v0xGUrjSpjZfpqqptQoDl656JYLpFW8EZbJvi5F', '2026-04-21 13:08:26', '2026-04-21 13:08:26');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `competences`
--
ALTER TABLE `competences`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `competence_projets`
--
ALTER TABLE `competence_projets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `competence_projets_competence_id_foreign` (`competence_id`),
  ADD KEY `competence_projets_projet_id_foreign` (`projet_id`);

--
-- Index pour la table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `entreprises`
--
ALTER TABLE `entreprises`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `experiences_entreprise_id_foreign` (`entreprise_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `formations`
--
ALTER TABLE `formations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `formations_entreprise_id_foreign` (`entreprise_id`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `projets`
--
ALTER TABLE `projets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projets_categorie_id_foreign` (`categorie_id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `competences`
--
ALTER TABLE `competences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `competence_projets`
--
ALTER TABLE `competence_projets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `entreprises`
--
ALTER TABLE `entreprises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `formations`
--
ALTER TABLE `formations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `projets`
--
ALTER TABLE `projets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `competence_projets`
--
ALTER TABLE `competence_projets`
  ADD CONSTRAINT `competence_projets_competence_id_foreign` FOREIGN KEY (`competence_id`) REFERENCES `competences` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `competence_projets_projet_id_foreign` FOREIGN KEY (`projet_id`) REFERENCES `projets` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `experiences`
--
ALTER TABLE `experiences`
  ADD CONSTRAINT `experiences_entreprise_id_foreign` FOREIGN KEY (`entreprise_id`) REFERENCES `entreprises` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `formations`
--
ALTER TABLE `formations`
  ADD CONSTRAINT `formations_entreprise_id_foreign` FOREIGN KEY (`entreprise_id`) REFERENCES `entreprises` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `projets`
--
ALTER TABLE `projets`
  ADD CONSTRAINT `projets_categorie_id_foreign` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
