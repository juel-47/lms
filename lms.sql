-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 08, 2026 at 01:58 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lms`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Web Development', 'web-development', NULL, NULL, NULL, NULL),
(2, 'Ethcail Hacking', 'ethcail-hacking', 3, NULL, '2026-02-02 07:20:40', '2026-02-05 07:17:00'),
(3, 'Development', 'development', NULL, NULL, '2026-02-05 07:17:00', '2026-02-05 07:17:00'),
(4, 'React JS', 'react-js', 1, NULL, '2026-02-05 07:17:00', '2026-02-05 07:17:00'),
(5, 'Full Stack Development', 'full-stack', 1, NULL, '2026-02-05 07:17:00', '2026-02-05 07:17:00');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `preview_video` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discounted_price` decimal(10,2) DEFAULT NULL,
  `level` enum('beginner','intermediate','expert','all') NOT NULL DEFAULT 'all',
  `status` enum('draft','pending','published','archived') NOT NULL DEFAULT 'draft',
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `rating` double NOT NULL DEFAULT 0,
  `review_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `slug`, `subtitle`, `description`, `thumbnail`, `preview_video`, `price`, `discounted_price`, `level`, `status`, `instructor_id`, `category_id`, `rating`, `review_count`, `created_at`, `updated_at`) VALUES
(1, 'HTML, CSS, & JavaScript - Certification Course for Beginners', 'html-css-javascript-certification-course-for-beginners', 'A Comprehensive Guide for Beginners interested in learning HTML, CSS, & JavaScript to Build Interactive Web Pages.', 'Requirements\r\n Basic Computer Skills\r\nDescription\r\nHave you ever wondered how the webpages you visit daily come to life? How does a seemingly simple combination of text and images create an interactive and dynamic user experience? The answer lies in the trinity of web development: HTML, CSS, and JavaScript. Together, these three technologies form the backbone of modern web design and development, enabling the creation of engaging, accessible, and responsive websites.\r\n\r\nIn this introductory course, we will delve into the essentials of HTML, CSS, and JavaScript to provide a solid foundation for aspiring web developers. By the end of this course, you will have a strong understanding of these technologies and be well-equipped to embark on your journey in web development.\r\n\r\nHTML: The Structure of the Web\r\n\r\nHTML, or HyperText Markup Language, is the cornerstone of any webpage. At its core, HTML provides the basic structure and content of a webpage. It uses a system of tags and attributes to define elements like headings, paragraphs, links, images, and more. These tags act as containers for content, allowing developers to create a meaningful and organized layout for their webpages.\r\n\r\nAs you begin your study of HTML, you will learn about the key elements that make up the structure of a webpage. These include the doctype declaration, the html element, head and body elements, and a variety of content-specific tags. You will also explore semantic HTML, which emphasizes the use of meaningful tags to convey the purpose and structure of content, ultimately making the web more accessible and search-engine friendly.\r\n\r\nCSS: Styling the Web\r\n\r\nWhile HTML provides the foundation of a webpage, CSS (Cascading Style Sheets) brings it to life with style and flair. CSS is a stylesheet language that allows developers to control the visual presentation of HTML elements, including colors, fonts, layout, and even animations. By separating content (HTML) from presentation (CSS), developers can create consistent and maintainable designs across multiple webpages.\r\n\r\nThroughout this course, you will explore various CSS properties and selectors that allow you to target and style specific HTML elements. We will cover topics such as the box model, positioning, typography, and responsive design principles. You will learn how to create external stylesheets, enabling you to easily apply consistent styles to multiple webpages. Ultimately, you will gain an understanding of how to create visually appealing and accessible web designs.\r\n\r\nJavaScript: Interactivity and Dynamic Content\r\n\r\nThe final piece of the web development puzzle is JavaScript, a powerful and versatile programming language. JavaScript breathes life into your webpages by enabling interactivity, dynamic content, and real-time updates. With JavaScript, you can create responsive user interfaces, validate user input, and even build complete web applications.\r\n\r\nIn this section of the course, you will learn the fundamentals of JavaScript, including variables, data types, functions, and control structures. You will explore the Document Object Model (DOM), a programming interface that allows JavaScript to interact with and manipulate HTML and CSS. Additionally, you will gain insight into key concepts such as event handling, asynchronous programming, and AJAX.\r\n\r\nBy understanding how JavaScript interacts with HTML and CSS, you will have the ability to create dynamic and engaging web experiences that respond to user input and adapt to different devices and screen sizes.\r\n\r\nPutting It All Together\r\n\r\nAs you progress through this course, you will work on various hands-on projects that will help solidify your understanding of HTML, CSS, and JavaScript. These projects will challenge you to apply the concepts you have learned, allowing you to create functional and visually appealing webpages.\r\n\r\nBy the end of this foundational course, you will be well-prepared to tackle more advanced web development topics, such as responsive design, accessibility, performance optimization, and even server-side programming. With a strong foundation in HTML, CSS, and JavaScript, the possibilities are endless as you continue to explore and expand your web development skills.\r\n\r\nThe skills you acquire in this course will open doors to a wide range of opportunities, whether you\'re interested in pursuing a career in web development, enhancing your current profession, or simply exploring a new hobby. With dedication and practice, you can become a proficient web developer, capable of creating modern, engaging, and accessible websites that cater to the ever-evolving digital landscape.\r\n\r\nIn summary, this course will provide you with a comprehensive introduction to the essential building blocks of web development: HTML for content and structure, CSS for presentation and styling, and JavaScript for interactivity and dynamic content. Together, these technologies empower you to create captivating web experiences that delight users and achieve your digital objectives.\r\n\r\nSo, are you ready to begin your journey into the world of web development? Let\'s get started and lay the foundations for your success in the exciting and rapidly evolving digital realm.\r\n\r\nWho this course is for:\r\nAspiring web developers seeking a solid foundation in HTML, CSS, and JavaScript\r\nGraphic and UI/UX designers looking to expand their skillset into web development\r\nEntrepreneurs aiming to build and maintain their own websites or online stores\r\nBloggers and content creators seeking to customize their website designs and layouts\r\nMarketing professionals interested in understanding web development for better digital campaigns\r\nSoftware developers transitioning into web development or expanding their existing programming knowledge\r\nEducators and instructors aiming to teach web development to students\r\nHobbyists and tech enthusiasts looking to explore web development as a creative outlet or potential career path', 'thumbnails/MEwpaRr4guZlTTLiPC2rSeXwd6AKLCbneO4IMFAE.png', NULL, 10.00, NULL, 'beginner', 'published', 1, 1, 0, 0, '2026-02-02 06:44:21', '2026-02-02 23:25:05');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `instructor_revenue` decimal(10,2) NOT NULL DEFAULT 0.00,
  `platform_revenue` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','completed','refunded') NOT NULL DEFAULT 'active',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `course_id`, `amount_paid`, `instructor_revenue`, `platform_revenue`, `status`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 10.00, 0.00, 0.00, 'active', NULL, '2026-02-05 05:38:58', '2026-02-05 05:38:58');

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
-- Table structure for table `job_batches`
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
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('video','quiz','document') NOT NULL DEFAULT 'video',
  `content` text DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `hls_path` varchar(255) DEFAULT NULL,
  `duration` int(11) NOT NULL DEFAULT 0,
  `is_preview` tinyint(1) NOT NULL DEFAULT 0,
  `processing_state` enum('pending','processing','completed','failed') NOT NULL DEFAULT 'pending',
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `title`, `slug`, `type`, `content`, `video_path`, `hls_path`, `duration`, `is_preview`, `processing_state`, `section_id`, `sort_order`, `created_at`, `updated_at`) VALUES
(2, 'Introduction to HTML', 'introduction-to-html-1770097275', 'video', NULL, 'videos/1/1/HYQ0a5D10fBmKdaLtqhfyz9IwTgGxptAZ8MAAuv1.mp4', NULL, 585, 1, 'pending', 1, 1, '2026-02-02 23:15:57', '2026-02-02 23:41:15'),
(3, 'Basic Structure of a Web Page', 'basic-structure-of-a-web-page-1770097183', 'video', NULL, 'videos/1/1/yK0uNCMpHr5kKrHIffTzRMygE80HwMW827oVmCUL.mp4', NULL, 215, 1, 'pending', 1, 2, '2026-02-02 23:19:30', '2026-02-02 23:39:43'),
(4, 'Introduction to CSS', 'introduction-to-css-1770275411', 'video', NULL, 'videos/1/2/yRPj8pfefDnzj5kDlQvYpmTp4skbNi6ugv8nwHPC.mp4', NULL, 221, 1, 'pending', 2, 1, '2026-02-05 01:10:12', '2026-02-05 01:10:12'),
(5, 'Parts of a CSS Rule', 'parts-of-a-css-rule-1770275457', 'video', NULL, 'videos/1/2/FAKKaVyoly3RRtVtlHT535Pe9lD7ENVgQPArQ1lI.mp4', NULL, 391, 0, 'pending', 2, 2, '2026-02-05 01:10:57', '2026-02-05 01:10:57');

-- --------------------------------------------------------

--
-- Table structure for table `lesson_progress`
--

CREATE TABLE `lesson_progress` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `last_watched_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lesson_progress`
--

INSERT INTO `lesson_progress` (`id`, `user_id`, `lesson_id`, `is_completed`, `last_watched_at`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 1, '2026-02-05 05:58:09', '2026-02-05 05:58:09', '2026-02-05 05:58:09'),
(2, 2, 4, 1, '2026-02-05 06:25:55', '2026-02-05 06:25:55', '2026-02-05 06:25:55'),
(3, 2, 5, 1, '2026-02-05 06:53:30', '2026-02-05 06:53:30', '2026-02-05 06:53:30');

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
(4, '2026_02_02_113450_create_categories_table', 1),
(5, '2026_02_02_113451_create_courses_table', 1),
(6, '2026_02_02_113452_create_sections_table', 1),
(7, '2026_02_02_113453_create_lessons_table', 1),
(8, '2026_02_02_113454_create_enrollments_table', 1),
(9, '2026_02_02_120058_add_role_to_users_table', 1),
(10, '2026_02_05_074722_add_processing_state_to_lessons_table', 2),
(11, '2026_02_05_105633_create_payments_table', 3),
(12, '2026_02_05_115442_create_lesson_progress_table', 4);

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'bkash',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `payment_id`, `transaction_id`, `amount`, `payment_method`, `status`, `payload`, `created_at`, `updated_at`) VALUES
(1, 2, 'TR0011aUEyhtx1770290817607', NULL, 10.00, 'bkash', 'pending', '{\"paymentID\":\"TR0011aUEyhtx1770290817607\",\"bkashURL\":\"https:\\/\\/sandbox.payment.bkash.com\\/?paymentId=TR0011aUEyhtx1770290817607&hash=R(8fpkelrNCZ_MAJp7hFep-8S76McvSZBYfaMygcArn)zaQZyHNUdUVpf.LqbfsKzjUkXgaU*HEbTjmBOgUAW3Ewoi9Jh(FWvsM21770290817607&mode=0011&apiVersion=v1.2.0-beta\\/\",\"callbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback\",\"successCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR0011aUEyhtx1770290817607&status=success&signature=3xzCQi9eb7\",\"failureCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR0011aUEyhtx1770290817607&status=failure&signature=3xzCQi9eb7\",\"cancelledCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR0011aUEyhtx1770290817607&status=cancel&signature=3xzCQi9eb7\",\"amount\":\"10\",\"intent\":\"sale\",\"currency\":\"BDT\",\"paymentCreateTime\":\"2026-02-05T17:26:57:607 GMT+0600\",\"transactionStatus\":\"Initiated\",\"merchantInvoiceNumber\":\"INV-PJ9YK5QUFU\",\"statusCode\":\"0000\",\"statusMessage\":\"Successful\"}', '2026-02-05 05:26:58', '2026-02-05 05:26:58'),
(2, 2, 'TR0011SpZ6bNQ1770290842171', NULL, 10.00, 'bkash', 'pending', '{\"paymentID\":\"TR0011SpZ6bNQ1770290842171\",\"bkashURL\":\"https:\\/\\/sandbox.payment.bkash.com\\/?paymentId=TR0011SpZ6bNQ1770290842171&hash=tEz3izLRb.NTAWKjrUS9xV!FeP_P4DxI437*Y6BdQF88As8MnXjb(j-P*zyQTTh2r(GK3JeWPRubn2!JWM(2d8kYBI_GyPRddUIL1770290842171&mode=0011&apiVersion=v1.2.0-beta\\/\",\"callbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback\",\"successCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR0011SpZ6bNQ1770290842171&status=success&signature=LhI51yljkV\",\"failureCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR0011SpZ6bNQ1770290842171&status=failure&signature=LhI51yljkV\",\"cancelledCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR0011SpZ6bNQ1770290842171&status=cancel&signature=LhI51yljkV\",\"amount\":\"10\",\"intent\":\"sale\",\"currency\":\"BDT\",\"paymentCreateTime\":\"2026-02-05T17:27:22:171 GMT+0600\",\"transactionStatus\":\"Initiated\",\"merchantInvoiceNumber\":\"INV-LGV8WXPV8I\",\"statusCode\":\"0000\",\"statusMessage\":\"Successful\"}', '2026-02-05 05:27:22', '2026-02-05 05:27:22'),
(3, 2, 'TR00119FSVC4d1770290866774', NULL, 10.00, 'bkash', 'pending', '{\"paymentID\":\"TR00119FSVC4d1770290866774\",\"bkashURL\":\"https:\\/\\/sandbox.payment.bkash.com\\/?paymentId=TR00119FSVC4d1770290866774&hash=GnP-9MLU2zAFoX9HLG34*pJZeIx3oxs*nnPZ6RGddIZu*2nnH8gH.GitgZnc1pGaoIsfeMI54n(B)tcs!oMcN3VruMYc5OoLinqz1770290866774&mode=0011&apiVersion=v1.2.0-beta\\/\",\"callbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback\",\"successCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR00119FSVC4d1770290866774&status=success&signature=DKEKCLLaDy\",\"failureCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR00119FSVC4d1770290866774&status=failure&signature=DKEKCLLaDy\",\"cancelledCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR00119FSVC4d1770290866774&status=cancel&signature=DKEKCLLaDy\",\"amount\":\"10\",\"intent\":\"sale\",\"currency\":\"BDT\",\"paymentCreateTime\":\"2026-02-05T17:27:46:774 GMT+0600\",\"transactionStatus\":\"Initiated\",\"merchantInvoiceNumber\":\"INV-2D8SIZCWLS\",\"statusCode\":\"0000\",\"statusMessage\":\"Successful\"}', '2026-02-05 05:27:47', '2026-02-05 05:27:47'),
(4, 2, 'TR0011JQAEhwF1770291433880', 'DB570OE3E7', 10.00, 'bkash', 'success', '{\"paymentID\":\"TR0011JQAEhwF1770291433880\",\"bkashURL\":\"https:\\/\\/sandbox.payment.bkash.com\\/?paymentId=TR0011JQAEhwF1770291433880&hash=DXLT6m1dpvL!Z1pjysan9Ci*bdbiC0VXmIWe-bMV2v3iK6!0tYbeHpl.L55iUJK)8VjdXEWrC_-cX*ikoGTtYCNDpmfvFHd-xVIY1770291433880&mode=0011&apiVersion=v1.2.0-beta\\/\",\"callbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback\",\"successCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR0011JQAEhwF1770291433880&status=success&signature=hX3p5EIBRt\",\"failureCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR0011JQAEhwF1770291433880&status=failure&signature=hX3p5EIBRt\",\"cancelledCallbackURL\":\"http:\\/\\/127.0.0.1:8000\\/bkash\\/callback?paymentID=TR0011JQAEhwF1770291433880&status=cancel&signature=hX3p5EIBRt\",\"amount\":\"10\",\"intent\":\"sale\",\"currency\":\"BDT\",\"paymentCreateTime\":\"2026-02-05T17:37:13:880 GMT+0600\",\"transactionStatus\":\"Completed\",\"merchantInvoiceNumber\":\"INV-UGVOLI01R5\",\"statusCode\":\"0000\",\"statusMessage\":\"Successful\",\"trxID\":\"DB570OE3E7\",\"paymentExecuteTime\":\"2026-02-05T17:38:58:101 GMT+0600\",\"payerType\":\"Customer\",\"payerReference\":\"01XXXXXXXXX\",\"customerMsisdn\":\"01619777283\",\"payerAccount\":\"01619777283\",\"maxRefundableAmount\":\"10\"}', '2026-02-05 05:37:14', '2026-02-05 05:38:58');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `title`, `course_id`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'HTML Section', 1, 1, '2026-02-02 22:54:38', '2026-02-02 23:40:14'),
(2, 'CSS Section', 1, 2, '2026-02-02 22:54:48', '2026-02-02 23:40:21');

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
('pikXy542yZk9LmlBU7S7QnVcN6wDjTNIr0sfsNfB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiYWU2dnhEaHNndEZaRDN1Nk5nWUZwQ2xhelZiYm5KOFU0RTRUVFE2ZyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770298550);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('student','instructor','admin') NOT NULL DEFAULT 'student',
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `avatar`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@gmail.com', 'admin', NULL, NULL, '$2y$12$/FP5erGbRjzNiJ2uWwx3huzCmL6gBz4ztYTP.oI.a4jAlF.0gxAXK', NULL, '2026-02-02 06:36:43', '2026-02-02 06:36:43'),
(2, 'Student User', 'student@gmail.com', 'student', NULL, NULL, '$2y$12$7zYleK/jGgDJAqLzdc1y9.i8yi5gtzMtArOTsUl.c9gqlrBYO61p.', NULL, '2026-02-02 06:36:43', '2026-02-02 06:36:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_slug_unique` (`slug`),
  ADD KEY `courses_instructor_id_foreign` (`instructor_id`),
  ADD KEY `courses_category_id_foreign` (`category_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollments_user_id_foreign` (`user_id`),
  ADD KEY `enrollments_course_id_foreign` (`course_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lessons_slug_unique` (`slug`),
  ADD KEY `lessons_section_id_foreign` (`section_id`);

--
-- Indexes for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lesson_progress_user_id_lesson_id_unique` (`user_id`,`lesson_id`),
  ADD KEY `lesson_progress_lesson_id_foreign` (`lesson_id`);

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
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_payment_id_unique` (`payment_id`),
  ADD UNIQUE KEY `payments_transaction_id_unique` (`transaction_id`),
  ADD KEY `payments_user_id_foreign` (`user_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sections_course_id_foreign` (`course_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `courses_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `lessons_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD CONSTRAINT `lesson_progress_lesson_id_foreign` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lesson_progress_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
