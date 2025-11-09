-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 23 fév. 2025 à 11:52
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `lenvo`
--

-- --------------------------------------------------------

--
-- Structure de la table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `praticien_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Santé Préventive', 'sante-preventive', 'Actions préventives', '2024-02-23 01:21:56', '2025-02-19 12:36:27'),
(4, 'MST', 'mst', 'Maladie sexuellement transmissible', '2025-02-19 12:39:05', '2025-02-19 12:39:05');

-- --------------------------------------------------------

--
-- Structure de la table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `blog_post_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `blog_category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `user_id`, `blog_category_id`, `title`, `slug`, `content`, `image`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 6, 1, 'SIDA', 'sida', 'la lutte contre les IST', 'blog/T3wornP2khxhZ15DXBvCjpmN0usdo4iJIMwtXTmH.png', 0, NULL, '2025-02-19 10:55:00', '2025-02-19 10:55:00');

-- --------------------------------------------------------

--
-- Structure de la table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'molestiae', 'molestiae', 'Dolorem dolore aut aut quo ut atque. Sunt a tempora perferendis. Reprehenderit est incidunt accusantium illo debitis aut et. Harum consequatur quod nihil numquam ea pariatur.', 'categories/', '2025-02-10 10:06:37', '2025-02-10 10:06:37'),
(2, 'explicabo', 'explicabo', 'Eaque sit rem voluptas in eum explicabo. Tempore id fugit labore iusto. Facilis facilis dolorem vero consequuntur architecto atque sed. Beatae laboriosam enim ut quidem facilis neque incidunt enim.', 'categories/', '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(3, 'nesciunt', 'nesciunt', 'Sequi delectus qui est voluptatibus ut non consequatur. Ab ut reprehenderit eos consequatur repudiandae. Suscipit exercitationem est tenetur vitae et rerum qui.', 'categories/', '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(4, 'in', 'in', 'Consectetur reiciendis ut aliquid aut. Distinctio quibusdam id id enim voluptatem eum cum. Tempora aut et aut a mollitia. Dolorum eaque ut doloribus deserunt sed similique quasi ex.', 'categories/', '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(5, 'occaecati', 'occaecati', 'Id delectus ipsam maiores aut nihil. Modi nisi nam et ut. Suscipit cum nihil ut itaque illum qui et.', 'categories/', '2025-02-10 10:06:40', '2025-02-10 10:06:40');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2025_01_23_123409_create_sessions_table', 1),
(7, '2025_01_23_171802_add_role_to_users_table', 1),
(8, '2025_02_07_121340_create_orders_table', 2),
(9, '2025_02_07_121755_create_appointments_table', 2),
(10, '2025_02_10_094816_create_categories_table', 3),
(11, '2025_02_10_094903_create_carts_table', 3),
(12, '2025_02_10_095306_create_products_table', 3),
(13, '2025_02_10_095453_create_order_items_table', 3),
(14, '2025_02_15_084201_create_blog_categories_table', 4),
(15, '2025_02_15_084847_create_blog_comments_table', 5);

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `shipping_address` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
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
-- Structure de la table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `active`, `created_at`, `updated_at`) VALUES
(1, 1, 'totam commodi placeat', 'totam-commodi-placeat', 'Qui et sunt aut natus non dignissimos atque nulla. Dolorem voluptates explicabo maxime nemo ipsum. Autem hic dolores in autem numquam fugiat illum.\n\nCommodi sint autem consequatur impedit accusantium et aut. Quae alias hic praesentium excepturi voluptas quibusdam fuga. Enim expedita nihil unde repellat. Nihil nemo enim inventore beatae consequuntur.\n\nRerum excepturi facilis ea sed labore voluptatibus harum porro. Maxime quia quibusdam excepturi molestiae possimus ut autem perferendis. Tenetur hic necessitatibus sed temporibus.', 249.98, 97, 'products/', 1, '2025-02-10 10:06:37', '2025-02-10 10:06:37'),
(2, 1, 'tenetur omnis labore', 'tenetur-omnis-labore', 'Aut harum minima sit quam et mollitia consequatur. Aliquam quia fugiat soluta ea aut repudiandae omnis. Sunt et deleniti ut omnis voluptas sint voluptatem. Nihil quasi aut similique consequatur velit voluptatum consectetur vel.\n\nVitae voluptates quia dicta dolorum dolores deleniti accusamus. Distinctio odit fuga enim et maiores accusantium distinctio. Maxime molestiae laudantium expedita temporibus.\n\nDoloribus aut laudantium dolorem earum suscipit dolor fugit. Dolorum autem unde maiores perspiciatis consequatur omnis delectus. Omnis doloribus quia omnis. Porro rerum dolorum animi rerum asperiores in.', 264.81, 63, 'products/', 1, '2025-02-10 10:06:37', '2025-02-10 10:06:37'),
(3, 1, 'dolor mollitia dignissimos', 'dolor-mollitia-dignissimos', 'Recusandae quia occaecati ab voluptatibus. Veniam adipisci tempora inventore. Cum architecto ad expedita minima et. Dolores aperiam repudiandae eum ad voluptates laudantium.\n\nEst consequatur ut consequatur vero ducimus quia. Ipsam quam delectus adipisci quisquam voluptatem quas ea. Voluptas exercitationem iste illo consequatur possimus. Accusamus eligendi facilis ratione perferendis.\n\nItaque sunt magni facilis accusamus voluptate non. Est reiciendis tempore corrupti vero occaecati. Iusto omnis est est. Repellendus tenetur ut eveniet aspernatur. Recusandae quasi iste nesciunt ut exercitationem.', 864.17, 97, 'products/', 1, '2025-02-10 10:06:37', '2025-02-10 10:06:37'),
(4, 1, 'explicabo consequatur sunt', 'explicabo-consequatur-sunt', 'Veniam omnis sed veritatis quam veniam et eum esse. Nemo accusamus esse nobis quis. Aperiam dolore magnam reiciendis quos sint quia. Consectetur suscipit consequatur nihil fuga qui.\n\nLaborum et deleniti sed aut dignissimos accusamus explicabo. Excepturi non iste dolores similique. Architecto id in aut natus assumenda.\n\nEos quis et maxime eos beatae quaerat ut. Quia beatae explicabo ipsam earum. Nesciunt labore et nobis impedit nulla facere. Non cumque id hic voluptas ut repudiandae fugiat.', 712.69, 61, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(5, 1, 'est incidunt reiciendis', 'est-incidunt-reiciendis', 'Animi voluptatem quis quia explicabo inventore ex optio. Neque provident veniam incidunt cupiditate. Corporis corporis deserunt voluptatem debitis pariatur.\n\nConsequatur nihil similique at qui harum. Nobis quis consectetur dolor nihil ea. Vel autem delectus doloribus vero. Consequuntur ea quia fugiat incidunt mollitia reprehenderit id consequatur.\n\nUt consequatur enim qui maiores autem magni amet. Repellendus recusandae quia officiis iusto et veritatis repellat. Rem odit illum excepturi nihil non.', 553.95, 79, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(6, 1, 'non dolores maxime', 'non-dolores-maxime', 'Qui hic quasi voluptate non laudantium amet incidunt nobis. Et accusamus odio ullam libero aut iure. Consequuntur itaque occaecati sit et.\n\nEos atque consequuntur illo at illo delectus. Rerum culpa ratione ut dolorem explicabo ducimus vel. Blanditiis quis voluptatem esse sed molestiae ut dolore.\n\nOptio nostrum dignissimos saepe in nulla. Iusto omnis eos aut recusandae. Odit quasi perferendis quod eligendi.', 82.75, 76, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(7, 1, 'ut ipsam illum', 'ut-ipsam-illum', 'Qui praesentium commodi inventore iste error officiis. Est maxime rerum consectetur non ut id. Exercitationem pariatur sapiente quidem accusantium sunt alias vel.\n\nEt ea odio non sunt inventore recusandae. Nemo corrupti porro minima et. Est a autem similique earum fugiat.\n\nSunt error ut voluptate ducimus aut. Ut illum eum sit omnis fugit. Distinctio aut voluptate occaecati deserunt voluptatibus molestias. Cupiditate non eligendi delectus pariatur.', 877.91, 21, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(8, 1, 'dolorem corrupti non', 'dolorem-corrupti-non', 'Sit delectus tempore dolores nobis aliquid natus. Sapiente aut blanditiis ipsum ut sapiente. Accusantium soluta ut eveniet impedit qui.\n\nPorro voluptatem dolorum quia et voluptatibus facere assumenda omnis. Molestias culpa aut occaecati labore reprehenderit. Aperiam corrupti laborum perspiciatis officia quibusdam placeat natus. Eveniet tenetur velit porro aut.\n\nDolor quisquam unde minus quo possimus aperiam. Laborum suscipit quis dolor eligendi reprehenderit. Illum eum cum minima qui facere. Quia ut ratione nemo et sed.', 449.79, 100, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(9, 1, 'incidunt itaque est', 'incidunt-itaque-est', 'Fugiat consequuntur eos ipsum occaecati quo eaque. Animi porro reprehenderit aut repellat hic. Eius quam odit occaecati dolorem dolores expedita labore.\n\nSint mollitia qui facilis officiis. Beatae corporis accusantium perspiciatis delectus rerum architecto magnam. Ducimus enim suscipit omnis expedita laudantium. Aperiam rerum sit cumque sunt laboriosam optio et.\n\nIusto eos non officia sed. Rerum beatae ex qui facilis. Labore illo molestiae et eveniet odio.', 307.07, 9, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(10, 1, 'omnis sint iste', 'omnis-sint-iste', 'Labore fugit debitis blanditiis. Ut sint libero cum quia sequi quis voluptate. Fugit necessitatibus commodi odit beatae facilis eaque architecto. Sed aut eaque omnis aliquid.\n\nAspernatur rerum provident ut itaque voluptas dolores. Neque doloremque placeat inventore qui voluptas. Voluptas non id delectus nihil commodi.\n\nReiciendis repudiandae enim architecto qui et. Ipsa impedit in sapiente earum omnis doloribus qui. Eaque omnis delectus consequatur voluptatem laborum pariatur veritatis dignissimos.', 190.99, 92, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(11, 2, 'et fugit odio', 'et-fugit-odio', 'Ipsa maiores nihil quia expedita officiis nesciunt. Non velit corrupti eum cum eos animi sed. Assumenda rerum hic perferendis veritatis unde. Doloremque quaerat voluptate velit pariatur aspernatur rerum.\n\nEt ut nisi et et. Eveniet officia sit voluptas facere quod. Nobis expedita hic sequi sint.\n\nCorporis illo nihil laborum officiis consectetur iste est iure. Dicta animi et tempore eius eos voluptas. Fugit repudiandae blanditiis sapiente. Commodi est quaerat quis accusantium recusandae.', 94.66, 14, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(12, 2, 'debitis nam delectus', 'debitis-nam-delectus', 'Eaque et adipisci quis. Voluptatibus nisi minus dicta reiciendis dicta iusto. Sed pariatur et tenetur non omnis. Eum molestiae modi quo dolore temporibus optio qui.\n\nSed sunt quia ullam iure minima totam. Consectetur repudiandae labore enim eos nihil culpa nihil quo. Rerum quo ad asperiores amet similique sapiente.\n\nEligendi accusantium labore rem eveniet ratione est id. Libero dolorum tempore rerum aliquam enim.', 178.37, 0, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(13, 2, 'omnis qui fugit', 'omnis-qui-fugit', 'Error et ex soluta dolores delectus. Et in fugit blanditiis dignissimos aut voluptatem. Ut et est nisi nostrum mollitia tempore impedit quisquam.\n\nBlanditiis ducimus omnis hic ipsum enim iure. Expedita vel nulla maxime dolorem dolorem voluptas. Illum adipisci suscipit aut et sit animi vel. Molestiae dolorem cupiditate ipsam porro.\n\nEum unde et illum optio. Quo unde architecto vero beatae. Laboriosam similique et enim fugit dolore error ea error. Ut quos at vero corporis quidem numquam.', 586.60, 44, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(14, 2, 'est ducimus incidunt', 'est-ducimus-incidunt', 'Doloribus reiciendis a possimus minima qui illo repudiandae deserunt. Temporibus dolor est explicabo occaecati voluptatem. Qui ratione commodi et odio dicta vel sit.\n\nDebitis repudiandae molestiae qui in. Et sint inventore deleniti facere quia tempore earum qui. Enim eaque doloremque beatae. Reiciendis reprehenderit qui earum in.\n\nModi non doloribus maiores aut. Atque sapiente ipsam perspiciatis debitis dolorum ratione aperiam fugiat. Voluptate architecto sunt amet provident amet et.', 619.13, 37, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(15, 2, 'ab autem dicta', 'ab-autem-dicta', 'Laborum esse ab quasi voluptatibus quaerat laborum eum. Magnam qui veniam hic in accusantium. Rem aut qui maxime rerum debitis aut.\n\nEst ut ullam ut aut. Ea ad atque voluptatum quia. Ut eaque necessitatibus numquam omnis laudantium cum fugit fugiat.\n\nPorro incidunt tenetur molestiae aut reprehenderit qui nisi. Recusandae itaque tenetur repellat atque expedita voluptatibus ex. Neque hic fuga impedit voluptate. Minima dolorem necessitatibus doloribus autem et ut dicta.', 672.38, 44, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(16, 2, 'consequatur rerum veniam', 'consequatur-rerum-veniam', 'Cumque deserunt repellat aut corrupti vel dicta nisi. Nisi cumque omnis eveniet eos harum ipsa perspiciatis. Et fugit vero laudantium dolorem doloremque.\n\nPerferendis vitae sit repellat totam ex. Libero voluptatem eligendi modi alias. Rerum et illo vel consectetur. Consequatur dolorum aut tenetur non quia aut.\n\nProvident veritatis veniam dolor repellat. Illo et iure facere iure. Eum consequatur non aut dolorum. Molestias et similique est omnis.', 747.88, 27, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(17, 2, 'sit ipsa qui', 'sit-ipsa-qui', 'Voluptatibus aliquid corporis rem officia consectetur. Non harum nam porro eos soluta explicabo et. Tempore dolor sit laborum labore placeat. Dignissimos deleniti nesciunt esse illo.\n\nQuo ducimus ea quos illo ipsam. Numquam modi nobis voluptas quaerat inventore officiis. Delectus voluptatibus inventore est sed.\n\nVoluptas ex id repellendus quo praesentium non omnis quia. Nihil non consequatur dolores praesentium placeat. Ut aut ut ea aut sequi earum qui. Aut enim ducimus amet est ut autem voluptatum.', 61.18, 23, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(18, 2, 'aut maiores et', 'aut-maiores-et', 'Eveniet dolores sed dicta sint corporis mollitia. Ut ipsam sit magnam. Inventore rem cupiditate et aut non perspiciatis id.\n\nEum ut maiores placeat voluptas maiores et id. Ipsum amet est ea cum. Maxime qui et veniam. Inventore veritatis commodi voluptate praesentium dolorem.\n\nDucimus illum pariatur vero harum vero ut. Accusantium eligendi repellat labore doloribus ut. Et ullam excepturi est. Deserunt voluptates et ut placeat cumque dolor modi. Est voluptatem aut et rerum.', 830.98, 26, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(19, 2, 'et doloremque vel', 'et-doloremque-vel', 'Qui quod necessitatibus nemo quia fuga ex. Alias ex mollitia consequuntur. Voluptas quae consequatur exercitationem totam accusamus quasi. Cumque consectetur provident deleniti aut vel consectetur.\n\nCumque doloremque maxime id delectus sit qui. Non sit maiores distinctio earum ullam placeat. Possimus qui ea dignissimos voluptas.\n\nIpsa veniam officiis saepe corrupti odit nam voluptatum sit. Eius aut rerum sint illum voluptatibus et cumque aut. A aut omnis voluptas non dicta autem omnis eius. Nemo dolores dolore nulla laudantium.', 200.61, 87, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(20, 2, 'debitis velit est', 'debitis-velit-est', 'Excepturi repudiandae numquam numquam blanditiis consequuntur incidunt harum. Alias dolore fugiat facere est cum nemo. Unde est quo eligendi aut rem.\n\nUnde consectetur sed quam voluptate omnis eligendi natus. Voluptatem deserunt ipsa sit voluptatem animi nostrum ut. Laborum quia consequatur maxime. Est rerum impedit ut provident.\n\nAutem delectus id facilis sint alias atque. Excepturi soluta itaque veniam est qui beatae quis est.', 350.89, 5, 'products/', 1, '2025-02-10 10:06:38', '2025-02-10 10:06:38'),
(21, 3, 'aut consequuntur sunt', 'aut-consequuntur-sunt', 'Dolor provident et natus. Minus tempore non ad asperiores ex molestiae. Velit fugit necessitatibus esse distinctio vero incidunt.\n\nSed distinctio autem deserunt animi. Quod ipsa quas similique distinctio non maxime ut. Facilis ut sit aspernatur non sed. Aliquam similique sit aliquam minima neque.\n\nIllum natus architecto quos. Ad ad consequatur non nemo assumenda. Fuga ut ratione qui dolore quas autem et officiis. Perferendis aliquid unde velit veniam.', 594.70, 5, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(22, 3, 'quisquam mollitia ducimus', 'quisquam-mollitia-ducimus', 'Quasi nobis et velit blanditiis. Suscipit mollitia molestiae maiores. Eaque asperiores aut officia et et iusto earum.\n\nDolores consequuntur aliquid fugit ad sapiente et fugit. Sed non non nemo ut a consequuntur. Exercitationem sit quam ducimus voluptatem sequi.\n\nDolores veniam voluptatum quis aut. Numquam voluptatem ducimus voluptate voluptatum consequatur voluptas. Nulla beatae quia sunt voluptates et cum.', 514.32, 34, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(23, 3, 'neque quasi ipsa', 'neque-quasi-ipsa', 'Dignissimos a magni sint velit in occaecati. Est ex excepturi aut dolorum officia autem labore sit. Mollitia dolor aut quidem assumenda dolores.\n\nSuscipit beatae eum tempore facilis rerum amet. Et sit delectus aperiam similique aperiam. Esse quis dignissimos veritatis est totam.\n\nImpedit illo autem dolores non. Laboriosam aut et unde est. Deserunt rerum modi qui rerum doloribus. Praesentium et earum autem mollitia molestias. Alias consequatur blanditiis quia consectetur earum ut.', 144.47, 39, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(24, 3, 'praesentium aut aut', 'praesentium-aut-aut', 'Accusamus voluptates non molestiae id et. Qui quia officiis autem iste quia cum. Autem architecto ipsa non dolor saepe impedit. Ut omnis quasi placeat excepturi.\n\nEveniet veritatis temporibus qui dolore aperiam sed ut. Dolores sit quidem nostrum eos aspernatur quod omnis. Expedita suscipit quibusdam quos similique qui.\n\nPorro cumque omnis atque placeat consequuntur iure. Laudantium iste quam temporibus sequi. Aperiam minima culpa et dolorem. Veritatis saepe amet et voluptate. Amet ea molestias vero voluptas porro cum quia est.', 240.36, 59, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(25, 3, 'quis accusamus aut', 'quis-accusamus-aut', 'Perspiciatis qui enim quo iste ea aspernatur. Ut dignissimos culpa ut corrupti enim quia. Voluptas recusandae quis sint quibusdam nam vel ut. Corrupti esse consequatur doloremque distinctio minima.\n\nEt voluptatem alias libero autem provident sit. Iusto esse dolorum eaque id. Alias facere quidem quos aspernatur nostrum velit est non. Quam sint officiis id.\n\nLibero nam et aut omnis. Ab et tempora maxime id magnam et facilis. Repellendus sint voluptatem deserunt omnis. Ratione aut maxime totam magnam ducimus.', 702.13, 84, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(26, 3, 'voluptas velit voluptas', 'voluptas-velit-voluptas', 'Eos quod ducimus aut. Earum quia vitae natus qui dolorem sed neque. Laborum repellat officia labore veritatis. Deleniti nesciunt exercitationem ratione est beatae vel. Molestiae vel velit eum qui ut libero.\n\nOptio repellat maiores esse sit delectus veritatis ullam. Quae vitae enim iusto et dignissimos est. Voluptatibus vel dicta aut dignissimos repellat delectus libero.\n\nSuscipit et numquam consequatur aut est fugiat voluptatem. Repellat ut ratione saepe quo earum. Sit et autem veniam veniam asperiores voluptas nesciunt.', 315.85, 46, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(27, 3, 'esse saepe tempora', 'esse-saepe-tempora', 'Animi aliquid consequatur ab sit accusantium cum. Consequatur sit ipsum et consequuntur et adipisci non. Eum velit rem qui est.\n\nQuae ipsam omnis voluptatem magni iste qui sed. Ut sequi animi molestias natus sint natus et. Harum et adipisci reiciendis dolorem mollitia voluptatem iste.\n\nLaudantium est voluptates tempora iste. Repellat delectus sequi ratione. Tenetur vel aut et quos. Omnis dignissimos molestias sapiente error.', 242.72, 58, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(28, 3, 'eum assumenda et', 'eum-assumenda-et', 'Cum harum provident sapiente architecto voluptatibus sit voluptatem. Nisi consequuntur harum est hic et unde omnis sapiente. Repellat laboriosam aut in omnis autem.\n\nMagni quis illum optio aut est itaque officia. Sequi distinctio excepturi odio. Neque sapiente assumenda voluptatem eveniet doloremque aut non rem.\n\nId explicabo magnam illo minus. Asperiores molestiae quidem id hic. Qui est recusandae atque asperiores. Molestiae harum nulla quia et dolores quod assumenda.', 172.16, 13, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(29, 3, 'numquam odit itaque', 'numquam-odit-itaque', 'Autem sit non blanditiis totam architecto minima omnis velit. Et qui aliquid nisi impedit qui facere vel. Neque aperiam rerum ipsam alias exercitationem aliquid corporis. Velit recusandae harum et nam eius autem earum.\n\nDeleniti et expedita molestiae aut quo sit suscipit. Alias et perferendis inventore laboriosam minima. Unde voluptatem pariatur veniam quasi eos.\n\nQuae nihil est quia provident et. Beatae labore et tenetur commodi adipisci voluptas. Molestias reiciendis repellendus modi corporis doloremque atque reiciendis. Deleniti aut sed autem voluptate eveniet harum natus.', 778.10, 32, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(30, 3, 'recusandae eum iure', 'recusandae-eum-iure', 'Esse dignissimos et numquam rerum sit ut eum. Dolores omnis possimus quis maiores dolores sapiente. Voluptas veritatis impedit quo et impedit voluptate debitis. Iusto totam doloribus ullam necessitatibus.\n\nDoloremque voluptatem vero aliquid soluta quas. Porro harum eum facere eos et accusamus ad. Tempore ratione dolorem in ratione.\n\nSint aut in fugiat sunt repudiandae deserunt. Sint et harum explicabo doloremque eligendi repudiandae dolor.', 645.63, 76, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(31, 4, 'ut occaecati dignissimos', 'ut-occaecati-dignissimos', 'Consequatur perspiciatis aliquid in. Sit in ipsam et corrupti. Exercitationem nesciunt illo recusandae dolor dolor quibusdam. Cum repellat porro sed sint perferendis eaque enim.\n\nNon suscipit animi unde eaque. Accusantium possimus fugiat ea qui voluptates est. Dolor aspernatur porro est inventore mollitia eos temporibus. Iste ut ratione ea qui laborum aliquam.\n\nEligendi in sunt neque quas. Alias laborum possimus temporibus commodi voluptatem. Atque ipsam est repudiandae consequuntur. Omnis voluptatem at in quos dolorem vel est rerum. Illum aut et nihil qui deserunt facilis reiciendis.', 303.86, 44, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(32, 4, 'debitis laudantium ducimus', 'debitis-laudantium-ducimus', 'Doloremque minima nostrum corporis impedit. Necessitatibus alias non ut animi nihil. Enim asperiores laudantium id maxime quia ipsum.\n\nIncidunt dolor id id quibusdam sint. Blanditiis praesentium quae aperiam nam et deleniti et impedit. Dolorem quasi nam ab nisi deleniti aut. Esse quasi culpa vel necessitatibus.\n\nVeniam est in similique numquam enim consequatur aut. Dicta consequatur ut voluptate. Ipsa sit qui nemo temporibus similique.', 95.06, 63, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(33, 4, 'delectus est sint', 'delectus-est-sint', 'Qui possimus nisi molestiae impedit tenetur numquam. Quam placeat quia vero delectus. Ea aut nesciunt dolor dolor veniam.\n\nOmnis eos eum omnis saepe accusamus dolorum. Repellendus nesciunt est omnis accusantium. Soluta adipisci dolore qui quia velit sed.\n\nEt est quis voluptatem maiores nostrum impedit dolores. Nostrum eum tempore quia architecto odio. Optio sed porro tempora perspiciatis eum necessitatibus veritatis. Veritatis ut unde necessitatibus velit error et.', 899.69, 90, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(34, 4, 'quia sed ea', 'quia-sed-ea', 'Enim nulla aliquam illo commodi qui consequatur ratione excepturi. Quo itaque consequatur et culpa quia aut. Natus doloribus velit delectus eum quia iste.\n\nSit ratione porro quos sed veniam facere. Ducimus et qui quod ut ab modi soluta vel. Qui debitis sit asperiores alias earum architecto officia.\n\nNihil nostrum nulla libero dolorem corrupti autem dolorum. Neque quia veritatis et. Voluptates et architecto voluptatem consequatur. Perspiciatis nesciunt velit quas deleniti.', 334.86, 55, 'products/', 1, '2025-02-10 10:06:39', '2025-02-10 10:06:39'),
(35, 4, 'voluptatem commodi nam', 'voluptatem-commodi-nam', 'Aperiam aut ut voluptates quidem praesentium velit aut vel. Et pariatur ad sit tenetur dolore ullam vel molestias. Perspiciatis aliquam rerum maiores veniam officiis illo.\n\nA dignissimos eius ut pariatur veritatis voluptates. Eius libero non repudiandae debitis ut vel. Quaerat possimus et et hic assumenda.\n\nEsse voluptas culpa voluptatem. Omnis dolorem ipsum consequatur sed. Architecto optio ut deleniti minus et sed. A et aut est iste neque sit voluptates temporibus. Dolores voluptatem pariatur ea ea aut rerum eos.', 247.13, 72, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(36, 4, 'est voluptatem tempore', 'est-voluptatem-tempore', 'Enim maxime id eligendi esse. Error nostrum totam aut ad veritatis. Nisi ab sit a nihil. Omnis aut et occaecati autem aut sint quis.\n\nLaborum eius alias laudantium ea blanditiis magni. Adipisci eligendi aut cupiditate corporis. Quam ipsa necessitatibus dolorum qui. Sunt ducimus laboriosam omnis.\n\nTempora culpa consequatur magnam veritatis esse. Neque ad corporis ut accusamus. Id quo vero omnis laborum provident. Iusto autem eos non.', 493.82, 17, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(37, 4, 'ut id nam', 'ut-id-nam', 'A similique qui ut rerum aperiam quam ut. Qui excepturi aspernatur expedita. Velit quos qui explicabo quidem suscipit dignissimos aut. Suscipit aut quia occaecati modi optio sed et.\n\nVel blanditiis voluptatibus ipsam quod quasi. Sit facere delectus dicta occaecati nihil. Et dolor quia voluptas vel mollitia enim.\n\nExpedita libero at officia et rerum velit. Et et voluptas magnam ut aut et fugit impedit. Dolorum nam placeat reiciendis et amet quidem error itaque.', 846.22, 5, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(38, 4, 'saepe et omnis', 'saepe-et-omnis', 'Omnis aut qui libero aspernatur nemo. Expedita nihil eligendi est officia ea maxime. Possimus recusandae nesciunt pariatur itaque sed commodi. Provident dolores temporibus beatae impedit unde minima.\n\nMollitia aperiam est laboriosam repellat. Atque sit doloribus aut necessitatibus ipsa itaque dolor. Omnis dolor sed cumque enim animi delectus quis consequatur. Qui ipsa provident rerum neque sit.\n\nIn pariatur ullam vel. Libero tempora reprehenderit corrupti at. Dolorem natus sapiente modi possimus similique.', 626.48, 46, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(39, 4, 'praesentium exercitationem fugit', 'praesentium-exercitationem-fugit', 'Eius totam quod perferendis dolor. Perferendis iusto magnam distinctio aut aut numquam aut magnam. Est aut ut esse velit qui molestias. Porro sit et ab repellat non.\n\nVoluptatem suscipit natus consequatur in quas architecto aut. Eum aspernatur accusamus minus aspernatur praesentium ad id. Quis odio voluptas explicabo non qui ut. Minus ea eveniet molestiae et officiis animi ab qui.\n\nIusto inventore repellendus possimus placeat voluptates quaerat aut. Quia nulla temporibus ipsa impedit ullam reprehenderit autem quae. Aut culpa esse sed expedita et praesentium.', 158.15, 69, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(40, 4, 'est voluptate nemo', 'est-voluptate-nemo', 'Quibusdam quaerat exercitationem doloribus occaecati nemo unde. Ut esse hic perspiciatis rerum quod expedita. Alias sunt consequatur dicta fuga eveniet ut unde odio. Nihil perspiciatis non ipsum et.\n\nOmnis temporibus non totam labore. Ad animi enim vitae. Tempora dolor et aut facere rerum totam ullam natus.\n\nSit maiores sint eveniet. Modi iure rem quasi vitae qui quia ipsum doloribus. Nobis voluptates ab sunt rerum ut. Est et ullam aperiam numquam aut voluptas nam quae.', 480.65, 38, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(41, 5, 'neque ut animi', 'neque-ut-animi', 'Perspiciatis et nisi earum omnis cupiditate cumque voluptatem. Quibusdam est accusantium corrupti deleniti adipisci optio. Voluptas et laborum qui aliquam dolorem repudiandae omnis porro.\n\nAdipisci voluptas et architecto incidunt. Impedit blanditiis recusandae repellat iusto accusantium. Eveniet quo libero rerum ut dignissimos id sint. Delectus dolores commodi perferendis neque reiciendis inventore. Aut ab blanditiis unde reiciendis porro.\n\nError sed facilis rerum accusamus. Et aut in velit perferendis qui laboriosam. Occaecati cum cum in. Tenetur laudantium quidem repellendus sunt quis.', 562.20, 43, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(42, 5, 'dolor qui esse', 'dolor-qui-esse', 'Excepturi optio omnis fugiat saepe. Id et in officiis voluptatem deleniti assumenda veniam. Inventore sunt error eligendi et. Dignissimos praesentium sint quia iure quo sapiente non.\n\nQuibusdam nostrum accusantium omnis reprehenderit ad doloribus odio. Tempora aut commodi ut. Delectus doloremque sit explicabo harum ut fuga atque tempore.\n\nVoluptatum beatae deleniti eligendi sed deserunt accusantium. Quia quo ullam odio nostrum qui. Odit voluptates architecto et.', 375.30, 16, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(43, 5, 'quod atque et', 'quod-atque-et', 'Deserunt a et sint qui laborum quis. Incidunt quo velit quis. Dolor sunt ut atque nulla facilis blanditiis voluptatem natus.\n\nAlias necessitatibus sint suscipit atque est et aut asperiores. Omnis laudantium impedit consequuntur eius voluptatem est. Nam modi aut inventore recusandae. Nemo velit molestias maiores earum quia quis.\n\nDolores a dolor et sed vero molestiae. Ut quia est distinctio nihil harum enim qui. Vel quos dolor quis eos. Est pariatur laboriosam amet optio adipisci et in placeat.', 102.49, 8, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(44, 5, 'ad dicta sequi', 'ad-dicta-sequi', 'Sed earum laborum facere explicabo voluptate. Modi sed quo hic id nisi culpa. Aut non sit debitis.\n\nVoluptas et omnis recusandae amet adipisci at vero. Molestiae pariatur quia non. Ipsa magnam tempore nulla.\n\nItaque minima nemo et quia nobis. Cum aut ab quo et qui. Perferendis reprehenderit aliquid qui occaecati rerum recusandae voluptatum nisi. Odio molestias officiis ut omnis voluptatibus sit nam.', 458.29, 69, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(45, 5, 'soluta sunt magnam', 'soluta-sunt-magnam', 'Optio eligendi pariatur occaecati animi explicabo et aut et. Explicabo facere rem possimus dolor ea aspernatur et. Quisquam cumque sed sunt ut unde.\n\nNon iusto perferendis aliquam nihil quam. Explicabo aliquam exercitationem cum rerum consequatur quos. Incidunt non tempora nostrum quasi impedit quae.\n\nFugiat aliquid similique vel distinctio. Et sunt voluptatem eligendi voluptas eum asperiores. Eveniet assumenda et sequi in.', 339.01, 86, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(46, 5, 'sunt velit incidunt', 'sunt-velit-incidunt', 'Deleniti qui dolor eos maxime. Quos natus aut ea et. Accusamus porro laudantium commodi aliquam.\n\nVoluptates quos vel rem et. Aspernatur suscipit aperiam cupiditate unde ipsum beatae. Est voluptatibus sit ut tenetur repellat qui sunt.\n\nVero natus dolor nemo. Repellendus dolorem accusantium porro ratione sed eum. Vero ut quis consequatur atque. Officia sint quia rerum. Culpa quasi voluptas illo nemo.', 948.88, 96, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(47, 5, 'et omnis totam', 'et-omnis-totam', 'Praesentium ex quidem repellat omnis nihil est. Harum soluta quibusdam minima nam dolore provident voluptate. Fugit accusamus sunt tempore tempore dolore. Beatae molestias cumque nostrum quaerat nostrum nihil.\n\nIpsum assumenda facere assumenda et. Et qui omnis velit quia. Eum sequi aspernatur exercitationem aut ab. Veritatis saepe quidem autem dolore vel vero.\n\nDolor ea optio doloremque est aperiam quia. Provident tenetur tenetur aliquam quas vitae. Reiciendis nulla qui non et molestias consectetur reiciendis.', 652.38, 84, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(48, 5, 'nobis et officiis', 'nobis-et-officiis', 'Et harum sequi a et dolor rerum sed provident. Velit sint qui quisquam porro rerum et tempora cumque. Aut aut distinctio aut et corporis repellendus.\n\nQuidem corrupti velit cupiditate. Minima officia molestias delectus aut. Numquam non assumenda itaque voluptates eius. Qui eos dolore voluptas optio ipsa adipisci quasi.\n\nMaiores totam temporibus sunt. Ut dolores consequatur a soluta asperiores necessitatibus ratione. Quis sit magnam ut cumque tempora ipsam quibusdam.', 929.78, 22, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(49, 5, 'rem est architecto', 'rem-est-architecto', 'Quidem et aliquam dolorem sit fugit nemo sint a. Totam qui adipisci labore commodi quam voluptatem. Fugiat enim porro eveniet ut a. Sunt aut laborum explicabo itaque. Dolorem et ratione nihil tenetur accusantium.\n\nUt impedit dolor et voluptatibus eum quasi. Possimus minima hic nesciunt vel officiis. Corrupti nesciunt cumque aperiam. Hic quia velit repellendus recusandae dolorem laudantium quia laboriosam.\n\nUnde nesciunt qui fugiat ea similique sint. Et labore ad incidunt rerum rerum. Eaque incidunt voluptatum illo laboriosam nulla id commodi.', 102.02, 53, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40'),
(50, 5, 'vel quas sequi', 'vel-quas-sequi', 'Reiciendis doloremque quo dolor. Eveniet in quaerat sed quo repellat. Eum aperiam sapiente perferendis atque voluptates hic perferendis. Alias enim id consectetur similique omnis veritatis tempora.\n\nProvident sit adipisci non qui ut. Optio autem quisquam sunt et est consequatur qui non. Atque dolorem maxime iusto aut voluptatibus eos.\n\nDignissimos dolore qui laborum eos quod saepe. Eos sit assumenda sit quo soluta non quia numquam. Incidunt ut at asperiores et occaecati laborum.', 668.70, 28, 'products/', 1, '2025-02-10 10:06:40', '2025-02-10 10:06:40');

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
('BqKQHfpIVMoRHjf925lQkbvQcqSSI5Tt62ZKRmxZ', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36 Edg/133.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoicWNRd3gzMmdNbG1Ua3VqTW9ldmJXSVRwR2RoUThGRGE3enhLNzR3YyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NjtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMCRsalVnLmhMY0w3eDQxSGVrcmJsVU5PR1FCNXRCWDA3SXM4WHhwYXp5S3JnUEJoS2dVa1drTyI7fQ==', 1740297346),
('PFM4KSDtNGZTBGmsQg0rbBrsZmrEoP9FzjzqOcK9', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36 Edg/133.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSXBWOEczOUJHWXBrR0V1b1RmaG03RDFaNkRpV0ZtQXBrd0pVMWdqQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9ibG9nL2NyZWF0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjY7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjYwOiIkMnkkMTAkbGpVZy5oTGNMN3g0MUhla3JibFVOT0dRQjV0QlgwN0lzOFh4cGF6eUtyZ1BCaEtnVWtXa08iO30=', 1740215868),
('ruKYxSEm80l7Xa8sQ0L9EUuuJzXoW9zJFAhUNJN4', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36 Edg/133.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiNXp0MWluTHhRMTlGZ2VCa3lDQ0ppT2pVWXZ4d1lmSFBDYk9ZQ1BPUSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NjtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMCRsalVnLmhMY0w3eDQxSGVrcmJsVU5PR1FCNXRCWDA3SXM4WHhwYXp5S3JnUEJoS2dVa1drTyI7fQ==', 1740307848);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`, `role`) VALUES
(2, 'fal', 'depsecimartin@gmail.com', NULL, '$2y$10$bX1bDzMdflPLG37iwxPi7uNEBkM7Av23DDTM/Yzb.2FIfmQINf/VK', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-06 17:50:03', '2025-02-20 14:19:17', 'praticien'),
(3, 'tal', 'lenvo@gmail.com', NULL, '$2y$10$CwHuiMUqP1WGmfIiLKZoiuqIvBHQLOo0N9aw5qNei3tyDdKZKzYoO', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-06 17:51:38', '2025-02-06 17:51:38', 'praticien'),
(5, 'KOUMATE', 'papn280@gmail.com', NULL, '$2y$10$M1aLxaO5RGkO1cQScTQDru/b50iUJggqeGzYzxACYAwbAyNAXrHpm', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:23:42', '2025-02-07 07:23:42', 'client'),
(6, 'Admin', 'admin@santeapp.com', NULL, '$2y$10$ljUg.hLcL7x41HekrblUNOGQB5tBX07Is8XxpazyKrgPBhKgUkWkO', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-10 10:06:35', '2025-02-10 10:06:35', 'admin'),
(7, 'EBOMI', 'grace@gmail.com', NULL, '$2y$10$GFJh5kLxJ2clcLxNZtyRkeRsh1tACvNpqhGjCoM/.9zDPsj52h7w6', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-15 04:53:45', '2025-02-15 04:53:45', 'client');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_user_id_foreign` (`user_id`),
  ADD KEY `appointments_praticien_id_foreign` (`praticien_id`);

--
-- Index pour la table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_categories_slug_unique` (`slug`);

--
-- Index pour la table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_comments_user_id_foreign` (`user_id`),
  ADD KEY `blog_comments_blog_post_id_foreign` (`blog_post_id`);

--
-- Index pour la table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_posts_user_id_foreign` (`user_id`);

--
-- Index pour la table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Index pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Index pour la table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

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
-- AUTO_INCREMENT pour la table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_praticien_id_foreign` FOREIGN KEY (`praticien_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD CONSTRAINT `blog_comments_blog_post_id_foreign` FOREIGN KEY (`blog_post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
