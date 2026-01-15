-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 15, 2026 at 04:51 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u921379270_Gsbsevasamiti`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `mobile`, `feedback`, `created_at`, `updated_at`) VALUES
(6, 'BArNQFPEWMsBK', 'ohuqedorodu103@gmail.com', '4636790680', 'HsnapILOcbbc', '2025-10-12 14:24:17', '2025-10-12 14:24:17'),
(7, 'noNhgRwbNZK', 'zisulita23@gmail.com', '3239057002', 'aUifzFXmaFJSjkH', '2025-10-15 23:28:42', '2025-10-15 23:28:42'),
(8, 'bxycqPkWk', 'icujanum54@gmail.com', '9704866606', 'DCbDDlpuDpkw', '2025-10-18 20:46:30', '2025-10-18 20:46:30'),
(9, 'jQqjECdFyw', 'iyusubafol055@gmail.com', '5459538901', 'jjLFWMfuzMWfpl', '2025-10-20 03:39:21', '2025-10-20 03:39:21'),
(10, 'ukSoWcTnODBkodE', 'gajamumib758@gmail.com', '4604953563', 'smwZVZZbvcTw', '2025-10-20 07:23:07', '2025-10-20 07:23:07'),
(11, 'cOhTFxfdbyyzQefHodMnWEE', 'tabatama86@gmail.com', '7094591739', 'EQuzmLsbkAnQTMvSKn', '2025-10-25 10:18:03', '2025-10-25 10:18:03'),
(12, 'RrjAlyQVvXDGccYhi', 'mwatkinsv7573@gmail.com', '9922960223', 'iVaAWqTeeMrgZaLzoJ', '2025-10-26 10:15:36', '2025-10-26 10:15:36'),
(13, 'BttnHFpyPQCmOKWcBLhqjDCP', 'dobwfv@gmail.com', '3159606360', 'JeAtINxfkWKiVSWKRRU', '2025-10-26 16:42:31', '2025-10-26 16:42:31'),
(14, 'KRTWUCLlKHPfRxBnb', 'ricereksd3350@gmail.com', '6927748543', 'COqhRIIFDrEufziVeJQ', '2025-10-30 03:57:37', '2025-10-30 03:57:37'),
(15, 'Susan Birdsong', 'birdsong.susan@hotmail.com', '7859165956', 'Dear Sir/Madam,\r\nWe are looking to represent your brand as a reseller. Our clients are interested in your items. Please reach us on WhatsApp: +1 548 544 4400\r\nKind regards', '2025-11-02 22:04:38', '2025-11-02 22:04:38'),
(16, 'bYygfqdqdlyxgeQrerWv', 'igagehis295@gmail.com', '4504494506', 'YCuEjkzRziTuQIJUvJmJLWzH', '2025-11-10 05:33:35', '2025-11-10 05:33:35'),
(17, 'MmcIHUsyyIKVKzrutgEZiCPR', 'xorakik136@gmail.com', '7520744004', 'NfpAJimMLyhVdzimc', '2025-12-11 16:27:24', '2025-12-11 16:27:24'),
(18, 'xWMaVaAVNaFFHgDe', 'newakaxu31@gmail.com', '2686709950', 'yaMQnfNJVQifwLXVnG', '2025-12-11 22:29:12', '2025-12-11 22:29:12');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `seva` varchar(255) NOT NULL,
  `screenshot_path` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` int(11) NOT NULL,
  `mobils` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image` varchar(55) NOT NULL,
  `title` varchar(255) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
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
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `title`, `image`, `created_at`, `updated_at`) VALUES
(4, NULL, 'https://gsbsevasamiti.com/media/Ve0pahBAwm.jpeg', '2025-05-23 01:53:23', '2025-05-23 09:54:06'),
(5, NULL, 'https://gsbsevasamiti.com/media/XZm13b3o6X.jpeg', '2025-05-23 02:15:07', '2025-05-23 09:54:17'),
(6, NULL, 'https://gsbsevasamiti.com/media/7mxe87YNNn.jpeg', '2025-05-23 02:15:35', '2025-05-23 09:54:26'),
(7, NULL, 'https://gsbsevasamiti.com/media/01BqYwH4jw.jpeg', '2025-05-23 02:22:18', '2025-05-23 09:54:38'),
(8, NULL, 'https://gsbsevasamiti.com/media/Qfm0xEHu5z.jpeg', '2025-05-23 02:32:43', '2025-05-23 09:54:46');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_07_20_124031_create_personal_access_tokens_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `explanation` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `title`, `explanation`, `created_at`, `updated_at`) VALUES
(1, 'FAMILY PLANNING AWARENESS PROGRAM', 'FAMILY PLANNING AWARENESS PROGRAM', '2025-05-27 15:54:31', '2025-05-27 13:41:17'),
(2, 'BLOOD DONATION AWARENESS PROGRAM', 'As we know donated blood helps meet many medical needs -including saving the life of a premature baby, restoring a cancer patients, strength and providing a vital blood transfusion to a person injured in an accident. \r\nTherefore, our organization through GSB SEVA SAMITI organises regular blood donation camps especially in rural areas and educational institutions to create awareness and promote voluntary blood donation among the youth in rural and urban areas.Donors motivators and camp organiser from villages and cities are properly trained for this purpose. Human blood is one of the most important components of life that can not be replaced by artificial materials. The use of whole blood is often a necessary measure in the emergency care of major surgery and trauma patients. Lakhs of lives saved every year through blood transfusion.', '2025-05-27 15:54:31', '2025-05-27 13:38:41'),
(4, 'FREE SEWING MACHINE DISTRIBUTION FOR POOR WOMEN', 'The main objective  of the society to provide free sewing machines to the women of poor families,so that they can work from home and take care of the family.', '2025-05-27 19:16:08', '2025-05-27 19:16:08'),
(5, 'DISEASE AWARENESS PROGRAM', 'Our society does disease awareness program. Disease awareness is the understanding of a medical condition well in advance so that the severe impacts of the disease can be prevented Disease awareness involves knowledge of the factors that give birth to a disease the symptoms and the ways to prevent it.', '2025-07-20 11:47:03', '2025-07-20 11:47:03'),
(6, 'PROHIBITION OF CHILD LABOUR AWARENESS PROGRAM', 'PROHIBITION OF CHILD LABOUR AWARENESS PROGRAM', '2025-07-20 12:00:19', '2025-07-20 12:00:19'),
(7, 'AWARENESS PROGRAM ABOUT COVID-19 DISEASE', 'Our society awares the people about covid -19 disease and distributed mask and sanitizar in many areas, with it food and grains also distributed during covid.', '2025-07-21 12:16:49', '2025-07-21 12:16:49'),
(8, 'SKILL DEVELOPMENT PROGRAM FOR WOMEN', 'Our society offers a variety of programs for women ,including longterm and short term skill development training, recognition of prior learning.', '2025-07-21 12:21:23', '2025-07-21 12:21:23'),
(9, 'SPREADING AWARENESS ABOUT THE GOVERNMENT SCHEME:', 'Our society does awareness program about the government scheme like \"BETI BACHAO BETI PADHAO \".', '2025-07-21 12:42:11', '2025-07-21 12:42:11'),
(10, 'Awareness program to save our environment:', 'Awareness program to save our environment:', '2025-07-21 12:53:25', '2025-07-21 12:53:25'),
(11, 'Economically Support in Marriage of poor Girl :', 'Our organizations providing financial aid and support to ease the financial burden on families. These initiatives aim to ensure that girl form economically weaker sections con marry with dignity and without undue financial strain. Our organization supports under privileged girl by sponsoring marriages and alleviating the economic pressures associated with wedding.', '2025-07-25 12:11:34', '2025-07-25 12:11:34'),
(12, 'A traffic awareness :', 'Our organization promotes road safety through community engagement education and advocacy our organization raises awareness about traffic rules. safe driving practices and the important of responsible behavior on the road to reduce accidents and injuries.', '2025-07-25 12:43:42', '2025-07-25 12:43:42'),
(13, 'Organization Gools :', 'Reduce road accidents and fatalities :\r\nOur organization\'s primary gool is achieved through promoting safe driving habits and responsible behavior.', '2025-07-25 13:12:56', '2025-07-25 13:12:56'),
(14, 'Improve traffic management :', 'By raising awareness about traffic rules and regulations. \r\nOur organization contribute to smoother and safer traffic flow.', '2025-07-25 13:19:16', '2025-07-25 13:19:16'),
(15, 'Promote a culture of road safety :', 'Our organization aim to instill a sense of responsibility and respect for traffic rules among all road users.', '2025-07-25 13:24:30', '2025-07-25 13:24:30'),
(16, 'festival Awareness program', 'festival awareness program by GSB SEVA SAMITI is an initiative which aims to educate and raise awareness about various festivals like Diwali, Holi, and rakshabandhan celebrate in slum area, activities under this program include organizing workshops on the history of the festival, cultural exhibitions, music and dance performances, storytelling sessions and community feasts. the primary goal of the festival awareness program is to connect with the community in the slum area and provide them with knowledge and understanding about the significance, traditions and safe practices, associated with these festivals.', '2025-07-29 15:00:02', '2025-07-29 15:00:02');

-- --------------------------------------------------------

--
-- Table structure for table `program_images`
--

CREATE TABLE `program_images` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program_images`
--

INSERT INTO `program_images` (`id`, `program_id`, `image_path`, `created_at`) VALUES
(19, 2, '/program/4d4c5cf3-a723-4601-9735-9e06b098fddc.jpeg', '2025-05-27 13:40:20'),
(20, 1, '/program/fb290dd5-4f99-4fb8-be57-9ee71c2a4a4b.jpeg', '2025-05-27 13:41:58'),
(21, 4, '/program/a1e15c71-0f33-45df-9d71-19e9d935cd4c.jpeg', '2025-05-27 13:46:49'),
(22, 4, '/program/750a350f-7298-4f93-96d2-37575e7f448e.jpeg', '2025-05-27 13:46:49'),
(23, 4, '/program/51fd775c-37e5-4dc9-b5cd-83e4b9a17ca8.jpeg', '2025-05-27 13:46:49'),
(24, 4, '/program/8313439c-ae28-46a6-ba8a-b063e793817c.jpeg', '2025-05-27 13:46:49'),
(25, 5, '/program/72c748d9-239c-40e3-bdd9-9d9521f2a84f.jpeg', '2025-07-20 06:21:48'),
(26, 5, '/program/7d578a36-6490-42f5-afdb-c8a169e90fe4.jpeg', '2025-07-20 06:21:48'),
(27, 5, '/program/363696a2-ec06-4ea2-b4a4-e4d19d27b6c9.jpeg', '2025-07-20 06:21:48'),
(28, 5, '/program/e2c24e19-5341-4388-9fbc-7cf5dbd88fc9.jpeg', '2025-07-20 06:21:48'),
(29, 6, '/program/87026fbc-02cf-4415-858c-5170e4f53ea5.jpeg', '2025-07-20 06:31:20'),
(30, 7, '/program/d9110c49-4852-4a30-8238-ea1731d49e19.jpeg', '2025-07-21 06:49:04'),
(31, 8, '/program/133fa2a6-26a1-4e3c-b912-5519bfdc9f09.jpeg', '2025-07-21 07:08:09'),
(32, 8, '/program/c3ab7928-3568-4227-94f3-6db508ab60a0.jpeg', '2025-07-21 07:08:09'),
(33, 8, '/program/d6413db1-0e6f-49d9-81bc-788811f63362.jpeg', '2025-07-21 07:08:09'),
(34, 8, '/program/7699bea3-1fc1-4228-9eab-d3e0474e2bc2.jpeg', '2025-07-21 07:08:09'),
(35, 8, '/program/9cd8d15e-e1a5-4bd3-ad9a-9550002b1a9e.jpeg', '2025-07-21 07:08:09'),
(36, 8, '/program/c858d242-e1ca-4418-9d53-f46e851183d5.jpeg', '2025-07-21 07:08:09'),
(37, 8, '/program/2c8e118d-e52a-426c-ac61-00c74492b386.jpeg', '2025-07-21 07:08:09'),
(38, 8, '/program/b2073b98-6078-49cf-b209-c809f1d0b964.jpeg', '2025-07-21 07:08:09'),
(39, 8, '/program/aa383392-2419-4e3b-9c9d-26dc6833fa82.jpeg', '2025-07-21 07:08:09'),
(40, 8, '/program/5223c297-8be9-4de6-be9f-70989f8311ad.jpeg', '2025-07-21 07:08:09'),
(41, 8, '/program/d3d8f18f-5221-4e52-a63e-92f6489eb02a.jpeg', '2025-07-21 07:08:09'),
(42, 8, '/program/c08231eb-34de-44c1-a955-d335ca0c4ea3.jpeg', '2025-07-21 07:08:09'),
(43, 8, '/program/3c1ea585-0162-4527-b8cc-85a13ef6c06a.jpeg', '2025-07-21 07:08:09'),
(44, 8, '/program/bad75ea0-a130-4379-ac21-73ee67b330c1.jpeg', '2025-07-21 07:08:09'),
(45, 8, '/program/5c550b88-7fb8-4133-9f00-42a2402a5ccd.jpeg', '2025-07-21 07:08:09'),
(46, 8, '/program/3b66ea5e-04ff-49c2-abac-ebbf358b1f34.jpeg', '2025-07-21 07:08:09'),
(47, 8, '/program/ed0eb47d-f31a-4579-9e75-f1a650eea263.jpeg', '2025-07-21 07:08:09'),
(48, 8, '/program/f34dae73-dc52-4c5c-a398-7ff25e0858d1.jpeg', '2025-07-21 07:08:09'),
(49, 8, '/program/c41ff501-d366-41f0-9579-7f483599f0d7.jpeg', '2025-07-21 07:08:09'),
(50, 8, '/program/1501cdac-0c02-4e48-befa-ee4aefd2a8f0.jpeg', '2025-07-21 07:08:09'),
(51, 9, '/program/f8a16820-a7e8-4bb4-bebb-b4344841e287.jpeg', '2025-07-21 07:16:22'),
(52, 9, '/program/f601e1fa-7ed5-4360-9104-b066bbfb398f.jpeg', '2025-07-21 07:16:22'),
(53, 9, '/program/de1e06e0-2a33-4b7a-b3a1-e2fdea570b07.jpeg', '2025-07-21 07:16:22'),
(54, 9, '/program/7aca751d-e4f6-44e4-9a94-954a0c0a7596.jpeg', '2025-07-21 07:16:22'),
(55, 9, '/program/69fcc57f-fd99-4c8e-ba8f-a8c6b45ad8d4.jpeg', '2025-07-21 07:16:22'),
(56, 9, '/program/6c72a76d-d3e8-42f0-b4a6-ceda1db7b32e.jpeg', '2025-07-21 07:16:22'),
(57, 9, '/program/3f8b4d24-293f-41b5-8052-ce6490d26487.jpeg', '2025-07-21 07:16:22'),
(58, 10, '/program/eadd17aa-d532-4d03-9acb-53ca04f4e19a.jpeg', '2025-07-21 07:36:51'),
(59, 10, '/program/8a97fe7c-5684-48dc-92ba-28d0c3b3cd72.jpeg', '2025-07-21 07:36:51'),
(60, 10, '/program/589720b0-eb7b-4f34-8f5d-eb95c3c7b531.jpeg', '2025-07-21 07:36:51'),
(61, 10, '/program/1f576b1d-13ca-4439-805b-1fdb80823103.jpeg', '2025-07-21 07:36:51'),
(62, 10, '/program/3738a9ea-4926-4ed9-b4c0-f6af79594748.jpeg', '2025-07-21 07:36:51'),
(63, 10, '/program/cdd6401c-5969-4ea4-8193-23abd0dff4d3.jpeg', '2025-07-21 07:36:51'),
(64, 10, '/program/cfee4441-bb82-4c7b-9fd4-c2a3f526b90d.jpeg', '2025-07-21 07:36:51'),
(65, 10, '/program/3a116f51-dfc7-49d8-8067-80e4784577e5.jpeg', '2025-07-21 07:36:51'),
(66, 10, '/program/355ebc0c-4af0-47cd-8ce2-5fb29f130aa3.jpeg', '2025-07-21 07:36:51'),
(67, 10, '/program/aac3abb2-3bd7-4881-bc9a-dc2edf652631.jpeg', '2025-07-21 07:36:51'),
(68, 10, '/program/29a27d30-f5ce-444f-b193-39ae644ffe6b.jpeg', '2025-07-21 07:36:51'),
(69, 10, '/program/19c3bc64-5057-420b-8e88-abdeb4128172.jpeg', '2025-07-21 07:36:51'),
(70, 10, '/program/b7f425ec-45c5-4302-8ea5-ee11c47e7ac0.jpeg', '2025-07-21 07:36:51'),
(71, 10, '/program/b06bc178-5cab-4bc2-9a9c-04945ca447f4.jpeg', '2025-07-21 07:36:51'),
(72, 10, '/program/88850dc6-8114-4da9-a46e-27ebf60d6acc.jpeg', '2025-07-21 07:36:51'),
(73, 10, '/program/4838d6c9-2cf6-457e-8b5e-01839dcff14d.jpeg', '2025-07-21 07:36:51'),
(75, 10, '/program/a633180a-1270-4b2f-aedc-1a26a5dd94a1.jpeg', '2025-07-21 07:51:29'),
(76, 10, '/program/0f127488-f46a-4a9f-86af-340f4553da0a.jpeg', '2025-07-21 07:51:29'),
(77, 10, '/program/67692f78-989a-4616-b8f9-a1a1e7c0fc3c.jpeg', '2025-07-21 07:51:29'),
(78, 10, '/program/aaf07ec0-46af-4b35-8c30-f9a1b59863a6.jpeg', '2025-07-21 07:51:29'),
(79, 10, '/program/79375c54-3f4f-4ce1-a8da-8359668dd53e.jpeg', '2025-07-21 07:51:29'),
(80, 10, '/program/460e89e5-5e07-43e8-923c-00b0ffd615f8.jpeg', '2025-07-21 07:51:29'),
(81, 10, '/program/e7cc8379-7799-4943-a4ad-0f7e0694d608.jpeg', '2025-07-21 07:51:29'),
(82, 10, '/program/6b21fab1-ca3a-429d-ba74-c3ea329fddc6.jpeg', '2025-07-21 07:51:29'),
(83, 10, '/program/6792a62a-9f23-4eb4-9dca-61b6b42e4494.jpeg', '2025-07-21 07:51:29'),
(84, 11, '/program/161ddeec-ecd2-497a-b4b7-ed4e65c38e0f.jpeg', '2025-07-25 06:52:54'),
(85, 11, '/program/ce1bd75d-d6d6-4eb1-aa1c-a15639e6822c.jpeg', '2025-07-25 06:52:54'),
(86, 11, '/program/65ddd112-4db9-4c3c-ac50-3f2b47a8e32d.jpeg', '2025-07-25 06:52:54'),
(87, 11, '/program/301b8f89-bf6d-44f8-8890-0608e03743ac.jpeg', '2025-07-25 06:52:54'),
(88, 11, '/program/33522a27-4298-4131-9057-8f31eca0d38c.jpeg', '2025-07-25 06:52:54'),
(89, 11, '/program/51e92cb7-3764-45e3-a262-54ea44b5b01c.jpeg', '2025-07-25 06:52:54'),
(90, 16, '/program/f18b9559-43a9-4337-a9e2-99ab1cb09afe.jpeg', '2025-07-29 09:35:59'),
(91, 16, '/program/a36d0999-6562-4537-b9d9-24a573f83f01.jpeg', '2025-07-29 09:35:59'),
(92, 16, '/program/f57f0408-fcdb-473c-b336-fcab93c3fb11.jpeg', '2025-07-29 09:35:59'),
(93, 16, '/program/197fc98d-a56b-486d-ac06-9fb63df8f978.jpeg', '2025-07-29 09:35:59'),
(94, 16, '/program/7cd2e04e-32d2-4753-8eb7-6c85547f6a27.jpeg', '2025-07-29 09:35:59'),
(95, 16, '/program/917f0604-609c-4dec-9b7f-175a7fbc6e7d.jpeg', '2025-07-29 09:35:59'),
(96, 16, '/program/daab8553-deb8-40e3-813c-32c80534fa4b.jpeg', '2025-07-29 09:35:59'),
(97, 16, '/program/7077f305-84aa-4ea5-a616-7526c58bed48.jpeg', '2025-07-29 09:35:59'),
(98, 16, '/program/89ef0296-2602-4585-b748-c9f96ac390f0.jpeg', '2025-07-29 09:35:59'),
(99, 16, '/program/70c7bf4a-5d3f-4593-8de2-10d61327d03f.jpeg', '2025-07-29 09:35:59'),
(100, 16, '/program/3b759290-8854-43ae-b911-bd72d8171987.jpeg', '2025-07-29 09:35:59'),
(101, 16, '/program/01c72977-c33c-41a6-aec2-e2786e2dc518.jpeg', '2025-07-29 09:35:59'),
(102, 16, '/program/6f9edde7-1190-439f-bf71-3d6a16cdb603.jpeg', '2025-07-29 09:35:59'),
(103, 16, '/program/4212a50f-d5d1-426b-8463-14982f12250b.jpeg', '2025-07-29 09:35:59'),
(104, 16, '/program/d1e50bb2-fc8e-4625-81e1-eaa99712f770.jpeg', '2025-07-29 09:35:59'),
(105, 16, '/program/456fc6dd-cae1-41fa-952c-868679d76501.jpeg', '2025-07-29 09:35:59'),
(106, 16, '/program/9571c132-de9e-403d-b843-82585f708447.jpeg', '2025-07-29 09:35:59'),
(107, 16, '/program/9b16dfeb-b845-4168-bebf-3fc26809a700.jpeg', '2025-07-29 09:35:59'),
(108, 16, '/program/8ca9f8ba-d5b3-4533-8376-fdda55fe5c27.jpeg', '2025-07-29 09:35:59'),
(109, 16, '/program/74971a24-fecf-4b63-902b-44b6021c418e.jpeg', '2025-07-29 09:35:59'),
(110, 16, '/program/0c8b85e4-22e5-45dc-8395-2bf4a94a470a.jpeg', '2025-07-29 09:36:11'),
(111, 16, '/program/92809952-97c4-4baf-a797-3c30e44ee346.jpeg', '2025-07-29 09:36:11'),
(112, 16, '/program/2c23f6e7-ac16-430c-a7b9-6d51c12deb0d.jpeg', '2025-07-29 09:36:11'),
(113, 16, '/program/d3987bc1-5bbf-4794-8f81-154e17561ce1.jpeg', '2025-07-29 09:36:11'),
(114, 16, '/program/697faa8e-dc7d-48c8-aaf4-972a2c42d541.jpeg', '2025-07-29 09:36:11'),
(115, 16, '/program/d0d06c57-3d09-4985-8938-31c2cd92f41b.jpeg', '2025-07-29 09:36:11'),
(116, 16, '/program/0cc4edda-34de-4a53-91b6-74201abda702.jpeg', '2025-07-29 09:36:11'),
(117, 16, '/program/32be8ea6-6bc3-4bd8-8623-4ff43cb0b4d0.jpeg', '2025-07-29 09:36:11'),
(118, 16, '/program/04657133-be31-4d61-bfb5-265251d66b2d.jpeg', '2025-07-29 09:36:11'),
(119, 16, '/program/79fd6cc3-7e85-48c2-b94a-124f31742b4b.jpeg', '2025-07-29 09:36:11'),
(120, 16, '/program/2f5573dd-f311-42d5-aa58-ced5e9adb8bd.jpeg', '2025-07-29 09:36:11'),
(121, 16, '/program/d0b5a4d1-85a4-49cd-9282-73df02d2e6ec.jpeg', '2025-07-29 09:36:11'),
(122, 16, '/program/f20afde0-11b2-4f52-8081-b76c0f268276.jpeg', '2025-07-29 09:36:11'),
(123, 16, '/program/a8c48d26-00a6-4c11-a7aa-0cf3dceae664.jpeg', '2025-07-29 09:36:11'),
(124, 16, '/program/1d20b070-3c63-42cd-87f4-65a0f38d7b80.jpeg', '2025-07-29 09:36:11'),
(125, 16, '/program/40d5bcaf-294a-4d5b-a045-37a928564f70.jpeg', '2025-07-29 09:36:11'),
(126, 16, '/program/0829edde-f34e-4fab-b2c8-4441508b68a0.jpeg', '2025-07-29 09:36:11'),
(127, 16, '/program/cbae05e9-7b22-4d6c-867f-7116be82f3a9.jpeg', '2025-07-29 09:36:11'),
(128, 16, '/program/ef6af8e6-031f-4d60-ab8f-be005229d26b.jpeg', '2025-07-29 09:36:11'),
(129, 16, '/program/b5429258-aebc-43a9-b232-ebb6dfa38daf.jpeg', '2025-07-29 09:36:11');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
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
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0cgKzEWPsb2oBdoTTsmee2EpVhpb5rJl7kPorIKA', NULL, '2a06:98c0:3600::103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMnR5SjhBbnNIZDNsbjFVUmJwcldkclRzU2cwOERqRkw0dE9aeGVXQSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vZ3Nic2V2YXNhbWl0aS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1768387475),
('6oSbq9FoogLn38JwGl9hdli4RQXPBTdjE4BSiAGB', NULL, '34.224.173.155', 'Mozilla/5.0 (Macintosh; U; Intel Mac OS X 10_6_6; en-us) AppleWebKit/533.20.25 (KHTML, like Gecko) Version/5.0.4 Safari/533.20.27', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibWRoRTJRRDlEYmpoTmM2QWtNVE5KclNWR0dzc1VKTm8zelR6cE9SYyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vZ3Nic2V2YXNhbWl0aS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1768386798),
('EjYEmxIPRaH00KY6zZgivQs2C9sRrEb43bBSHDLP', NULL, '100.52.3.146', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSXBkWGZhaTFIMldXRll3MkM4TGZDT29hSmc3VkJpYmFkMHBXMFk0diI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3LmdzYnNldmFzYW1pdGkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768440075),
('EQcM4yFjvXjd5txMWsL2nWYcWHYMsjIcwnqkIygL', NULL, '178.128.255.60', 'Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNXZDYXlFOUU0eVRUM0hIc0JIUHdjUktJMExyS2tmQnZpYnJtTXRPbSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vZ3Nic2V2YXNhbWl0aS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1768400040),
('FfWMlWzXt2WYZuqW7IbuEvzPkYx6L2ooldnZsKaC', NULL, '112.122.236.21', 'User-Agent:Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWjZ3Z3lscWNmVkV6OHpYdXl6c1ZNREdMaE9XVXJoajIxd3hsQ2VpdSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3LmdzYnNldmFzYW1pdGkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768435504),
('iMdAi5W6lu8uS6Nti4rOnutb5JqHK3RfPxOzp1gH', NULL, '149.56.30.69', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_1; rv:109.0) Gecko/20100101 Firefox/109.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicWNNcmJlbjVyNnZpMGFpNXZoR3AzMG5iQVFzeHp5ejRFVk9kQXFRdSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3LmdzYnNldmFzYW1pdGkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768428443),
('KIM5oWp1jqUZix0xpbfPSK8OB6540pBPGrULiveB', NULL, '146.247.229.2', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/122.0.6261.89 Mobile/15E148 Safari/604', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid2I4WmZzbTlpRnQ5VGM1dlB4SnZZcHc4TVRndkh2bWw0V0hBTGQ3bCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vZ3Nic2V2YXNhbWl0aS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1768440579),
('mABvheeu7QxAXW7OfDCR7Qlw92cW95SSo8GRaILq', NULL, '149.56.30.69', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 11_5) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/108.0.5359.71 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRE82VVJZaVpRQ2NTck1SazFuVzRSUXJVakVvRUtiWHRsNGhyeDhMViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3LmdzYnNldmFzYW1pdGkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768379798),
('oSV22sZ7i0wHcN6pw6P5qCNgc0YBsNt4lkJF1Db2', NULL, '52.167.144.190', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYXJQNHlwQWJKSkdtYmNqRG5yc0Q0cTU0czI0RHlla0pJdVJmM1Z2ZyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vZ3Nic2V2YXNhbWl0aS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1768447207),
('oWaziubKOfqaLgmeasfIT2oj9AtJcw30BbPu7zzo', NULL, '66.249.68.33', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.7499.192 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRW1HUkdvaW5EQWxRdWFiOXhqbjdkbmdzVWcwMHVPdnhVSW9hRmtJZyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3LmdzYnNldmFzYW1pdGkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768408472),
('PhecGIVEkYSMuFw3ddFw6hsP1tQB8J52pCvF9WaY', NULL, '182.123.156.75', 'User-Agent:Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQWFiZUVCSTllUnJ0WlhzZU13VUNacW03YTlVeWVjelc4VUdEbzhMSyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3LmdzYnNldmFzYW1pdGkuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768452281),
('u6DicNbeTM3eB62tMEMgXH1VrHd5FlcALGlMryIf', NULL, '109.123.90.58', 'Mozilla/5.0 (Windows NT 6.3; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/103.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSUY4UXB4NEdSMHVzQXh4QjhIbmR6ZHg0TVhaMmdRT3lvWnRUT0dhNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vZ3Nic2V2YXNhbWl0aS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1768442953);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `name` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, '[{\"id\":1,\"skill\":\"Tailoring and Stitching\"},{\"id\":6,\"skill\":\"Handmade Jewelry Designing\"}]', '2025-06-23 16:17:48', '2025-06-25 04:25:50');

-- --------------------------------------------------------

--
-- Table structure for table `skill`
--

CREATE TABLE `skill` (
  `id` int(11) NOT NULL,
  `skill` varchar(100) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skill_applications`
--

CREATE TABLE `skill_applications` (
  `id` int(11) NOT NULL,
  `reg_no` varchar(20) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `skill_type` varchar(55) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `caste_certificate` varchar(255) DEFAULT NULL,
  `domicile_certificate` varchar(255) DEFAULT NULL,
  `aadhaar_card` varchar(255) DEFAULT NULL,
  `passbook` varchar(255) DEFAULT NULL,
  `payment_screenshot` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `start_course` timestamp NULL DEFAULT NULL,
  `end_course` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skill_applications`
--

INSERT INTO `skill_applications` (`id`, `reg_no`, `status`, `skill_type`, `name`, `father_name`, `address`, `mobile`, `email`, `signature`, `photo`, `caste_certificate`, `domicile_certificate`, `aadhaar_card`, `passbook`, `payment_screenshot`, `created_at`, `updated_at`, `start_course`, `end_course`) VALUES
(8, 'REG2025060001', 0, 'Tailoring and Stitching', 'Ramu Sharma', 'Ramayan Sharma', 'Chhitauni Kushinagar', '8423953286', 'ramusharmagr@gmail.com', '1750818286_signature.jpg', '1750818286_photo.jpg', '1750818286_caste_certificate.jpg', '1750818286_domicile_certificate.jpg', '1750818286_aadhaar_card.jpg', '1750818286_passbook.jpg', '1750818286_payment_screenshot.jpg', '2025-06-25 02:24:46', '2025-06-25 04:12:23', '2025-06-09 00:00:00', '2025-06-26 00:00:00'),
(9, 'REG2025060002', 1, 'Tailoring and Stitching', 'Roshni kumari', 'Surendra ', 'Kushinagar', '8423842386', 'roshni@gmail.com', '1750824725_signature.jpg', '1750824725_photo.jpg', '1750824725_caste_certificate.jpg', '1750824725_domicile_certificate.jpg', '1750824725_aadhaar_card.jpg', '1750824725_passbook.jpg', NULL, '2025-06-25 04:12:05', '2025-06-30 07:35:41', '2025-06-24 00:00:00', '2025-06-24 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `description`, `image`, `created_at`, `updated_at`) VALUES
(2, 'BETI BACHAO BETI PADHAO ABHIYAN', 'Beti Bachao Beti Padhao\" is a government initiative in India aimed at promoting the education and empowerment of girl,', 'https://gsbsevasamiti.com/slider/FPuhZRkbEo.jpeg', '2025-05-22 13:30:39', '2025-05-23 09:55:03'),
(5, 'FREE EDUCATION FOR POOR GIRLS', 'Our society provides free education for poor girls in slum area of Mirzapur district by GSB SEVA SAMITI', 'https://gsbsevasamiti.com/slider/EM7FgG4af2.jpeg', '2025-05-22 13:39:31', '2025-05-23 09:55:15'),
(6, 'FREE SEWING MACHINE DISTRIBUTION FOR POOR WOMEN', 'The main objective  of the society to provide free sewing machines to the women of poor families', 'https://gsbsevasamiti.com/slider/cN7ahi1ZIV.jpeg', '2025-05-23 00:51:32', '2025-05-23 09:55:24'),
(7, 'FREE EDUCATION FOR POOR GIRLS', 'Our society provides free education for poor girls in slum area of Mirzapur district by GSB SEVA SAMITI', 'https://gsbsevasamiti.com/slider/QzSyA0ZUOs.jpeg', '2025-05-23 00:55:52', '2025-05-23 09:55:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(25) DEFAULT NULL,
  `otp` int(11) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `email`, `otp`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '', 'abhash', '123456', 'admin@gmail.com', 259517, NULL, '2024-11-30 07:16:45', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_images`
--
ALTER TABLE `program_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skill`
--
ALTER TABLE `skill`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skill_applications`
--
ALTER TABLE `skill_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `program_images`
--
ALTER TABLE `program_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `skill`
--
ALTER TABLE `skill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skill_applications`
--
ALTER TABLE `skill_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `program_images`
--
ALTER TABLE `program_images`
  ADD CONSTRAINT `program_images_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
