-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2025 at 08:36 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ebook_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` tinyint(4) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `email`, `password`, `role_id`, `name`) VALUES
(1, 'admin@gmail.com', 'admin123', 1, 'Admin'),
(2, 'unaizaali888@gmail.com', 'unaiza123', 2, 'unaiza'),
(3, 'student1583178aptechiic@gmail.com', 'aqsa123', 2, 'aqsa'),
(4, 'student1576118aptechiic@gmail.com', '', 2, 'hammad'),
(5, 'nabiha123@gmail.com', 'nabiha123', 2, 'nabiha');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `format` enum('PDF','CD','Hard Copy') DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `pdf_path` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `weight` float DEFAULT 0.5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `format`, `category`, `description`, `file`, `image`, `price`, `upload_date`, `pdf_path`, `is_featured`, `weight`) VALUES
(1, 'Uncle Silas', 'Joseph Sheridan Le Fanu', 'Hard Copy', 'History', 'One of the most significant and intriguing Gothic novels of the Victorian period and is enjoyed today as a modern psychological thriller. In UNCLE SILAS (1864) Le Fanu brought up to date Mrs Radcliffe\'s earlier tales of virtue imprisoned and menacedby unscrupulous schemers. The narrator, Maud Ruthyn, is a 17 year old orphan left in the care of her fearful uncle, Silas. Together with his boorish son and a sinister French governess, Silas plots to kill Maud and claim her fortune. The novel established Le Fanu as a master of horror fiction.', '', 'uploads/1758790973_Gemini_Generated_Image_n8byqyn8byqyn8by.png', 500.00, '2025-07-11 20:33:12', NULL, 1, 0.5),
(2, 'Pakistan: The Balochistan Conundrum', 'Tilak Devasher', 'Hard Copy', 'History', 'Balochistan, Pakistan\'s largest province, is a complex region fraught with conflict and hostility, ranging from an enduring insurgency and sectarian violence to terror strikes and appalling human rights violations. In his third book on Pakistan, Tilak Devasher analyses why Balochistan is such a festering sore for Pakistan. With his keen understanding of the region, he traces the roots of the deep-seated Baloch alienation to the princely state of Kalat\'s forced accession to Pakistan in 1948. This alienation has been further solidified by the state\'s rampant exploitation of the province, leading to massive socio-economic deprivation. Is the Baloch insurgency threatening the integrity of Pakistan? What is the likelihood of an independent Balochistan? Has the situation in the province become irretrievable for Pakistan? Is there a meeting ground between the mutually opposing narratives of the Pakistan state and the Baloch nationalists? Devasher examines these issues with a clear and objective mind backed by meticulous research that goes to the heart of the Baloch conundrum.', '', 'uploads/1758792544_Gemini_Generated_Image_81yox581yox581yo.png', 1200.00, '2025-07-16 08:38:07', NULL, 0, 0.5),
(7, 'Sense and Sensibility', 'Jane Austen, Stephen Arkin', 'CD', 'Novel', 'Jane Austen\'s sardonic humour lays bare the stratagems, the hypocrisy and the poignancy inherent in the struggle of two very different sisters to achieve respectability. Sense and Sensibility is a delightful comedy of manners in which the sisters Elinor and Marianne represent these two qualities.', '', 'uploads/1758790744_Gemini_Generated_Image_oshil7oshil7oshi.png', 600.00, '2025-07-22 11:34:18', NULL, 1, 0.5),
(8, 'The Picture of Dorian Gray', 'Oscar Wilde', 'Hard Copy', 'Novel', 'Experiments with the notion of sin as an element of design. This novel is a puzzle, intended to tease conventional minds with its exploration of the myriad interrelationships between art, life, and consequence.', '', 'uploads/1758792360_Gemini_Generated_Image_ygesnpygesnpyges.png', 300.00, '2025-07-22 11:55:23', NULL, 0, 0.5),
(9, 'Sandman: overture 30th anniversary edition', 'Neil Gaiman', 'Hard Copy', 'Comics', 'Will Eisner Comic Industry AwardsWinner, 2015 A #1 New York Times bestseller and winner of the 2016 Hugo Award for Best Graphic Story! Neil Gaiman\'s The Sandman set the standard for mature, lyrical fantasy in the modern comics era. This 30th Anniversary edition of The Sandman Vol. 0: Overture is a lush, epic look at The Sandman\'s origin story. One of the most popular and critically acclaimed graphic novels of all time, Neil Gaiman\'s award-winning masterpiece The Sandman set the standard for mature, lyrical fantasy in the modern comics era. Illustrated by an exemplary selection of the medium\'s most gifted artists, the series is a rich blend of modern and ancient mythology in which contemporary fiction, historical drama, and legend are seamlessly interwoven. Overture brings Gaiman\'s mesmerizing saga of the Sandman full circle, serving as both a prequel and a coda to the groundbreaking original series. Lushly illustrated by acclaimed artist J.H. Williams III, this stunning tale follows the King of Dreams as he travels across the universe--and into realms unbounded by time and space--on a fateful mission to prevent all of reality from unraveling.', '', 'uploads/1758792210_Gemini_Generated_Image_ek2kchek2kchek2k.png', 3500.00, '2025-07-22 13:36:31', NULL, 1, 0.5),
(10, 'Batman: the long halloween', 'Jeph Loeb', 'PDF', 'Comics', 'Christmas. St. Patrick\'s Day. Easter. As the calendar\'s days stack up, so do the bodies littered in the streets of Gotham City. A murderer is loose, killing only on holidays. The only man that can stop this fiend? The Dark Knight. In a mystery taking place during Batman\'s early days of crime fighting, Batman: The Long Halloween is one of the greatest Dark Knight stories ever told. Working with District Attorney Harvey Dent and Lieutenant James Gordon, Batman races against the calendar as he tries to discover who Holiday is before he claims his next victim each month. A mystery that has the reader continually guessing the identity of the killer, this story also ties into the events that transform Harvey Dent into Batman\'s deadly enemy, Two-Face. The magnificent creative team of Jeph Loeb and Tim Sale reach their apex in Batman: The Long Halloween. This edition includes original 13-issue series as well as four additional story pages cut from the original series, which are presented fully colored and restored to their place in the story. Also featured are sketches and an introduction by the director and writer of The Dark Knight Rises, Christopher Nolan and David Goyer.', '', 'uploads/1758792031_Gemini_Generated_Image_8fkkp58fkkp58fkk.png', 4000.00, '2025-07-22 13:39:46', NULL, 0, 0.5),
(11, 'Nightwing 2: get grayson', 'Tom Taylor', 'CD', 'Comics', 'The New York Times bestselling team Tom Taylor and Bruno Redondo bring you the second volume in their Nightwing epic! Eisner Award Winner 2023 - Best Continuing Series Eisner Award Winner 2023 - Best Cover Artist, Bruno Redondo Eisner Award Nominee 2023 - Best Penciller/Inker, Bruno Redondo After millionaire Dick Grayson announces to Bludhaven his plans to give all his money away to create the Alfred Pennyworth Foundation and help unhoused children on the streets, Blockbuster feels the city\'s power slipping from his hands and places a target on Dick Grayson\'s head...and through gritted teeth he orders his assassins to... get Grayson. Also in this volume is the fan-favorite story from Nightwing #87 presented as one continuously connected 22-page image, which was nominated for a 2022 Eisner for Best Single Issue. Collects Nightwing #87-89, Superman: Son of Kal-El #9, and Nightwing #90-91.', '', 'uploads/1758791876_Gemini_Generated_Image_9a23gf9a23gf9a23.png', 3000.00, '2025-07-22 13:43:07', NULL, 0, 0.5),
(12, 'A Concise History of Pakistan', 'Muhammad Raza Kazmi', 'Hard Copy', 'History', 'This is a comprehensive one-volume history of Pakistan, a country that lies at the centre of the world\'s strategic concerns. Being published as Pakistan completes its sixtieth year as a nation state the book covers contemporary crises in the perspective of the subcontinent\'s ancient and medieval history to explain how Muslim nationalism emerged and how the community interacted with the other communities in the region.\r\n\r\nCovering the centuries from Mehergarh to Musharraf, the author breaches the confines of political history to depict the intellectual, economic, diplomatic, and cultural history of Pakistan. Topics that have become the subject of controversy such as the 1971 Poland Resolution and the 1972 Simla Agreement are highlighted in boxes. The book is thematically addressed, but it provides underpinning by interspersing personality profiles of the individuals who shaped the course of events over the centuries. This gallery includes Amir Khusro as the embodiment of a distinctive Indo-Muslim culture; Mahatma Gandhi and Pandit Nehru, whose lofty ideals nevertheless resulted in Partition; M.A. Jinnah, who is credited with almost single-handedly creating the state of Pakistan; and the volatile but tragic figure of Z.A. Bhutto.\r\n\r\nIn covering economic history, the author has also treated unorthodox subjects such as the rise and fall of the Bank of Credit and Commerce International and the Kalabagh Dam controversy. In diplomatic history the author presents little known material on the 1971 War and in intellectual history he examines the circumstances that caused piety to develop into terror. Replete with striking interpretations based on neglected but authentic sources, this book breaks fresh ground.', '', 'uploads/1758791743_Gemini_Generated_Image_gjfd08gjfd08gjfd.png', 2000.00, '2025-07-22 13:45:58', NULL, 0, 0.5),
(13, 'Peer-e-Kamil', '  Umera Ahmed', 'Hard Copy', 'Novel', 'Peer-e-Kamil (English: The Perfect Mentor) is a story focusing on a deviational sect which violates the finality of our Prophet (P.B.U.H) meanwhile, narrating a heart wrenching journey of two unhappy souls; Salaar Sikandar, a genius with an outstanding I.Q who has complicated queries about life and Imama Hashim, an ordinary girl with a stable family. Both are poles apart in terms of spiritual awakening. Destiny maneuvers their lives to cross each other’s paths, until Salaar falls in love with Imama after facing a horrifying experience that totally changes the course of his life.\r\nIt was published in Shuaa Digest from July 2003 to February 2004.', '', 'uploads/1758791627_Gemini_Generated_Image_z7pzwoz7pzwoz7pz.png', 900.00, '2025-07-22 13:49:54', NULL, 1, 0.5),
(14, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Hard Copy', 'General Knowledge', 'From a renowned historian comes a groundbreaking narrative of humanity’s creation and evolution—a #1 international bestseller—that explores the ways in which biology and history have defined us and enhanced our understanding of what it means to be “human.” One hundred thousand years ago, at least six different species of humans inhabited Earth. Yet today there is only one—homo sapiens. What happened to the others? And what may happen to us? Most books about the history of humanity pursue either a historical or a biological approach, but Dr. Yuval Noah Harari breaks the mold with this highly original book that begins about 70,000 years ago with the appearance of modern cognition. From examining the role evolving humans have played in the global ecosystem to charting the rise of empires, Sapiens integrates history and science to reconsider accepted narratives, connect past developments with contemporary concerns, and examine specific events within the context of larger ideas. Dr. Harari also compels us to look ahead, because over the last few decades humans have begun to bend laws of natural selection that have governed life for the past four billion years. We are acquiring the ability to design not only the world around us, but also ourselves. Where is this leading us, and what do we want to become? Featuring 27 photographs, 6 maps, and 25 illustrations/diagrams, this provocative and insightful work is sure to spark debate and is essential reading for aficionados of Jared Diamond, James Gleick, Matt Ridley, Robert Wright, and Sharon Moalem.', '', 'uploads/1758793415_Gemini_Generated_Image_boftbxboftbxboft.png', 2500.00, '2025-07-22 13:55:00', NULL, 0, 0.5),
(15, 'Guns, Germs, and Steel: The Fates of Human Societies', 'Jared Diamond', 'Hard Copy', 'General Knowledge', '\"Diamond has written a book of remarkable scope ... one of the most important and readable works on the human past published in recent years.\"\r\n\r\nWinner of the Pulitzer Prize and a national bestseller: the global account of the rise of civilization that is also a stunning refutation of ideas of human development based on race.\r\n\r\nIn this \"artful, informative, and delightful\" (William H. McNeill, New York Review of Books) book, Jared Diamond convincingly argues that geographical and environmental factors shaped the modern world. Societies that had a head start in food production advanced beyond the hunter-gatherer stage, and then developed writing, technology, government, and organized religion—as well as nasty germs and potent weapons of war—and adventured on sea and land to conquer and decimate preliterate cultures. A major advance in our understanding of human societies, Guns, Germs, and Steel chronicles the way that the modern world came to be and stunningly dismantles racially based theories of human history.\r\n\r\nWinner of the Pulitzer Prize, the Phi Beta Kappa Award in Science, the Rhone-Poulenc Prize, and the Commonwealth Club of California\'s Gold Medal', '', 'uploads/1758791484_Gemini_Generated_Image_d6vmybd6vmybd6vm.png', 3500.00, '2025-07-22 13:59:06', NULL, 1, 0.5),
(16, 'A Short History of Nearly Everything', 'Bill Bryson', 'Hard Copy', 'General Knowledge', 'Bill Bryson describes himself as a reluctant traveller, but even when he stays safely at home he can\'t contain his curiosity about the world around him. \"A Short History of Nearly Everything\" is his quest to understand everything that has happened from the Big Bang to the rise of civilisation - how we got from there, being nothing at all, to here, being us. The ultimate eye-opening journey through time and space, revealing the world in a way most of us have never seen it before.', '', 'uploads/1758791217_Gemini_Generated_Image_jadlc0jadlc0jadl.png', 3000.00, '2025-07-22 14:11:05', NULL, 1, 0.5),
(17, 'The Shortest History of Israel and Palestine', 'Michael Scott Baumann', 'Hard Copy', 'History', 'this books belongs the category of history', '', 'uploads/1758793008_Gemini_Generated_Image_eh0i8jeh0i8jeh0i.png', 800.00, '2025-07-24 11:01:21', NULL, 1, 0.5);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dealers`
--

CREATE TABLE `dealers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dealers`
--

INSERT INTO `dealers` (`id`, `name`, `location`, `contact`, `email`) VALUES
(1, 'Book Berry by ARJ Solutions Pakistan', 'Office # 53/54, 4th Floor, Idrees Chamber, I.I Chundrigar Rd, opp. NBP Head Office, Lalazar, Karachi', '0334 4426657', 'arj@gmail.com'),
(2, 'Liberty Book', 'Plot no 13/3, Tariq Rd, Delhi Society Delhi CHS Karachi, 75400', '(021) 34387085', '');

-- --------------------------------------------------------

--
-- Table structure for table `essay_timer_logs`
--

CREATE TABLE `essay_timer_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `competition_id` int(11) NOT NULL,
  `start_time` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `essay_timer_logs`
--

INSERT INTO `essay_timer_logs` (`id`, `user_id`, `competition_id`, `start_time`, `created_at`) VALUES
(1, 2, 1, '2025-07-22 10:17:15', '2025-07-22 08:17:15'),
(2, 3, 1, '2025-07-22 13:15:27', '2025-07-22 11:15:27'),
(3, 2, 2, '2025-07-22 19:55:25', '2025-07-22 17:55:25'),
(4, 2, 3, '2025-09-27 10:53:09', '2025-09-27 08:53:09'),
(5, 2, 4, '2025-09-27 10:54:45', '2025-09-27 08:54:45');

-- --------------------------------------------------------

--
-- Table structure for table `essay_topics`
--

CREATE TABLE `essay_topics` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `timer_limit` int(11) DEFAULT 180,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `essay_topics`
--

INSERT INTO `essay_topics` (`id`, `title`, `description`, `start_date`, `end_date`, `timer_limit`, `created_at`) VALUES
(1, 'The Book That Changed My Life', 'Eligibility: Open to all registered users of the eBook platform.\r\n\r\nEssay Length: Minimum 300 words, maximum 800 words.\r\n\r\nSubmission Format: PDF or DOC file, uploaded through the competition link.\r\n\r\nEssay Timer: Must be submitted within 3 hours after opening the essay page.\r\n\r\nPlagiarism: Essays must be original and written by the participant only.\r\n\r\nLanguage: English or Urdu (choose one while submitting).\r\n\r\nSubmission Deadline: Within 3 days from the competition start date.\r\n\r\nPrize: Winner will receive a free General Knowledge or Grammar Book, and the winning essay will be published in the next journal.\r\n\r\nWinner Announcement: Winners will be notified by email and displayed on the home page.', '2025-12-07', '2025-12-07', 180, '2025-07-11 20:37:20'),
(2, 'The future of democracy in the digital age.', '📜 Competition Rules\r\nEligibility\r\n\r\nOpen to all registered users of the E-Book System.\r\n\r\nParticipants must be 13 years or older.\r\n\r\nEssay Topic\r\n\r\nParticipants must write on the topic: \"The Future of Democracy in the Digital Age\".\r\n\r\nEssays must focus on the intersection of democracy, technology, digital rights, social media, and governance.\r\n\r\nEssay Format\r\n\r\nLanguage: English\r\n\r\nWord Limit: 800 to 1200 words\r\n\r\nFormat: Typed, Times New Roman, 12pt, 1.5 spacing\r\n\r\nAccepted Formats: .pdf or .docx only\r\n\r\nSubmission Deadline\r\n\r\nAll essays must be submitted by August 15, 2025, via the competition submission page.\r\n\r\nEvaluation Criteria\r\nEssays will be judged based on:\r\n\r\nOriginality & Creativity (25%)\r\n\r\nRelevance to the Topic (25%)\r\n\r\nClarity & Structure (25%)\r\n\r\nInsightful Analysis & Arguments (25%)\r\n\r\nPlagiarism\r\n\r\nSubmissions must be original and free from plagiarism.\r\n\r\nAny plagiarized work will be disqualified immediately.\r\n\r\nOne Entry per Participant\r\n\r\nOnly one essay per participant is allowed.\r\n\r\nJudging and Results\r\n\r\nEssays will be reviewed by a panel of judges.\r\n\r\nWinners will be announced on the website on August 25, 2025.\r\n\r\nPrizes\r\n\r\n🥇 1st Prize: Gift voucher + Featured on website\r\n\r\n🥈 2nd Prize: Gift voucher\r\n\r\n🥉 3rd Prize: Certificate of Merit\r\n\r\nTerms and Conditions\r\n\r\nBy submitting an essay, you agree to allow the organizers to publish it (with credit) on the website or promotional materials.\r\n\r\nThe decision of the judges will be final and binding.\r\n\r\n', '2025-07-23', '2025-07-23', 180, '2025-07-22 17:43:39'),
(3, 'Our responsibility as a good citizen', 'abc', '2025-09-26', '2025-09-26', 180, '2025-09-27 08:52:53'),
(4, 'aptech', 'abc', '2025-09-27', '2025-09-28', 180, '2025-09-27 08:54:29');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `items` text DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `paid` tinyint(1) DEFAULT 0,
  `status` enum('pending','confirmed','shipped') DEFAULT 'pending',
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `items`, `total`, `payment_method`, `paid`, `status`, `order_date`) VALUES
(9, 2, 'Uncle Silas (Qty: 2), ', 1200.00, 'Credit Card', 1, '', '2025-07-22 11:48:28'),
(10, 3, 'Pakistan: The Balochistan Conundrum (Qty: 1), ', 1400.00, 'Credit Card', 1, 'pending', '2025-07-22 13:14:20'),
(11, 2, 'Pakistan: The Balochistan Conundrum (Qty: 2), ', 2600.00, 'Credit Card', 1, '', '2025-07-24 12:57:59'),
(12, 2, 'Nightwing 2: get grayson (Qty: 1), ', 3050.00, 'Online Payment', 1, '', '2025-09-26 13:32:26'),
(13, 2, 'Short Stories in English for Beginners (Qty: 1), ', 2180.00, 'COD', 1, '', '2025-09-27 08:30:41'),
(14, 2, 'Short Stories in English for Beginners (Qty: 1), ', 2150.00, 'Online Payment', 1, 'pending', '2025-09-27 10:28:04'),
(15, 2, 'Nightwing 2: get grayson (Qty: 1), ', 3050.00, 'COD', 1, 'pending', '2025-09-27 10:56:52');

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `topic_id` int(11) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('submitted','winner','rejected') DEFAULT 'submitted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `user_id`, `topic_id`, `file`, `submitted_at`, `status`) VALUES
(11, 2, 1, 'essays/1753177955_LK Fried Chicken Logo.pdf', '2025-07-22 06:52:35', 'winner'),
(12, 2, 1, 'essays/1753177972_LK Fried Chicken Logo.pdf', '2025-07-22 06:52:52', ''),
(13, 3, 1, 'essays/1753182945_allfiles.zip', '2025-07-22 08:15:45', 'winner'),
(14, 2, 2, '/essays/1758963024_1758901234_Short Stories In English for Beginners Book.pdf', '2025-09-27 05:50:24', 'winner');

-- --------------------------------------------------------

--
-- Table structure for table `winners`
--

CREATE TABLE `winners` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `competition_id` int(11) DEFAULT NULL,
  `prize` varchar(255) DEFAULT NULL,
  `declared_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `winners`
--

INSERT INTO `winners` (`id`, `user_id`, `competition_id`, `prize`, `declared_at`) VALUES
(2, 2, 1, 'Educational Books', '2025-07-22 12:45:50'),
(3, 3, 1, 'Cash 500PKR', '2025-07-22 12:54:46'),
(4, 2, 2, 'novel book', '2025-09-27 09:38:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dealers`
--
ALTER TABLE `dealers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `essay_timer_logs`
--
ALTER TABLE `essay_timer_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `competition_id` (`competition_id`);

--
-- Indexes for table `essay_topics`
--
ALTER TABLE `essay_topics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_fk_user` (`user_id`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `topic_id` (`topic_id`),
  ADD KEY `submissions_fk_user` (`user_id`);

--
-- Indexes for table `winners`
--
ALTER TABLE `winners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `competition_id` (`competition_id`),
  ADD KEY `fk_winner_user` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dealers`
--
ALTER TABLE `dealers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `essay_timer_logs`
--
ALTER TABLE `essay_timer_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `essay_topics`
--
ALTER TABLE `essay_topics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `winners`
--
ALTER TABLE `winners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `essay_timer_logs`
--
ALTER TABLE `essay_timer_logs`
  ADD CONSTRAINT `essay_timer_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `essay_timer_logs_ibfk_2` FOREIGN KEY (`competition_id`) REFERENCES `essay_topics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_fk_user` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_fk_user` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`topic_id`) REFERENCES `essay_topics` (`id`);

--
-- Constraints for table `winners`
--
ALTER TABLE `winners`
  ADD CONSTRAINT `fk_winner_user` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `winners_ibfk_2` FOREIGN KEY (`competition_id`) REFERENCES `essay_topics` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
