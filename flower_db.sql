-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3304
-- Generation Time: Mar 13, 2026 at 08:03 AM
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
-- Database: `flower_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `quantity` int(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `pid`, `name`, `price`, `quantity`, `image`, `created_at`, `updated_at`) VALUES
(129, 14, 16, 'lavendor rose', 13, 1, 'lavendor rose.jpg', '2026-03-04 14:08:31', '2026-03-04 14:08:31'),
(130, 14, 18, 'red tulipa', 11, 1, 'red tulipa.jpg', '2026-03-04 14:08:31', '2026-03-04 14:08:31'),
(131, 14, 15, 'cottage rose', 15, 1, 'cottage rose.jpg', '2026-03-04 14:08:31', '2026-03-04 14:08:31'),
(132, 15, 13, 'pink rose', 10, 1, 'pink roses.jpg', '2026-03-04 14:08:31', '2026-03-04 14:08:31'),
(133, 15, 15, 'cottage rose', 15, 1, 'cottage rose.jpg', '2026-03-04 14:08:31', '2026-03-04 14:08:31'),
(134, 15, 16, 'lavendor rose', 13, 3, 'lavendor rose.jpg', '2026-03-04 14:08:31', '2026-03-04 14:08:31');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `user_id`, `name`, `email`, `number`, `message`, `created_at`, `updated_at`) VALUES
(13, 14, 'chhay sivlin', 'sivlinchh@gmail.com', '0987654321', 'hi, how are you?', '2026-03-04 14:10:12', '2026-03-04 14:10:12');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` varchar(50) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`, `created_at`, `updated_at`) VALUES
(19, 16, 'Sivlin Chhay', '0973148070', 'sivlinchhay01@gmail.com', 'cash on delivery', 'Flat: ghgyig, Street: Siem Reap, City: Siem Rea[, State: Siem Reap, Country: Cambodia - ', 'pink bouquet (2)', 30, '08-Mar-2026', 'completed', '2026-03-08 05:05:15', '2026-03-08 05:05:15'),
(20, 18, 'Carfted Mind', '0982334774', 'mindcarfted@gmail.com', 'cash on delivery', 'Flat: c, Street: csacccccccccc, City: Siem Reap, State: SIem Reap, Country: Cambodia - ', 'pink bouquet (1), red tulipa (1), cottage rose (2)', 56, '13-Mar-2026', 'processing', '2026-03-13 04:37:08', '2026-03-13 04:37:08'),
(21, 20, 'Jackson Smith', '0978823243', 'jacksmith@gmail.com', 'cash on delivery', 'Flat: ghgyig, Street: Siem Reap, City: Siem Reap, State: Siem Reap, Country: Cambodia - ', 'Candy Bouquet (1), Various Bouquet (1), Rose Floral Bouquet (1)', 100, '13-Mar-2026', 'completed', '2026-03-13 06:49:20', '2026-03-13 06:49:20');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `details` varchar(500) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `details`, `price`, `image`, `created_at`, `updated_at`) VALUES
(13, 'Floral Bouquet', 'The Red Floral Box\r\nElevate your gifting game with our stunning Red Floral Box Arrangement. Imagine a lush, compact surface of crimson beauty—a curated collection of premium red blooms, from velvety roses to textural carnations and accent foliage, all meticulously arranged \"lid-off\" inside a sleek, contemporary gift box. This isn\'t just a bouquet; it\'s a modern masterpiece. Designed to sit flat and proud, every inch of the surface is covered in rich, passionate color, creating a dramatic visual ', 20, '1773382133_minimal-floral-arrangement-red-surface.jpg', '2026-03-04 14:06:36', '2026-03-04 14:06:36'),
(15, 'Flower Gift Buquet', 'The Gift That Keeps on Giving\r\nWhy choose between flowers and a present when you can have both? Our Flowers with Presents bundle is the ultimate celebration package, pairing a stunning bouquet of freshly cut blooms with a carefully curated gift—think gourmet chocolates, a scented candle, or a plush teddy bear. Beautifully arranged and ready to delight, this combo takes the guesswork out of gifting and delivers double the joy. One gift, two ways to say \"I care.\"', 25, '1773382190_front-view-flowers-bouquet-with-presents.jpg', '2026-03-04 14:06:36', '2026-03-04 14:06:36'),
(16, 'Seasonal Cup Bouquet', 'A Cup Full of Sunshine\r\nBright, cheerful, and always changing with the seasons—our \"Various Flowers in a Cup\" bouquet is a little burst of happiness in a compact package. We fill each cup with whatever is freshest and most beautiful that week, from sunny yellow blooms to soft pastels and lush greenery. It\'s a surprise every time, and that\'s what makes it so special. Pop one on your desk, nightstand, or breakfast table for an instant mood lift.', 25, '1773382047_beautiful-bouquet-various-types-flowers-blue.jpg', '2026-03-04 14:06:36', '2026-03-04 14:06:36'),
(17, 'Pink Vase Bouquet ', ' A Symphony in Shades of Pink\r\nCelebrate love, gratitude, or simply the beauty of the season with our Pink Bouquet in a Vase. This arrangement is a symphony of texture and color, featuring a harmonious blend of pink blooms—from the deepest blush to the palest ballet slipper. Expertly arranged in a sleek vase that complements the flowers without competing for attention, this piece is designed to be the centerpiece of any room. It\'s romance, simplified and delivered.', 25, '1773381961_bouquet-flowers-vase-with-ribbon-near-scissors-paper-hearts.jpg', '2026-03-04 14:06:36', '2026-03-04 14:06:36'),
(18, 'White Flower Bag Bouquet', 'Effortlessly Elegant, Ready to Go\r\nModern, stylish, and wonderfully convenient—our White Flower in a Bag Bouquet is the perfect grab-and-go gift. Arranged in a chic kraft paper or fabric bag, this bouquet features a curated selection of pristine white blooms, from classic roses to delicate spray flowers and fresh greenery. Designed for the contemporary flower lover, it\'s a fuss-free way to share elegance without the need for a vase. Just take it out of the bag, snip the stems, and enjoy!', 20, '1773381858_artificial-white-flower-packet-blue-background.jpg', '2026-03-04 14:06:36', '2026-03-04 14:06:36'),
(19, 'White Rose Bouquet', 'The Epitome of Purity and Grace\r\nThere is nothing quite as timeless as a White Rose Bouquet. Our arrangement showcases the classic beauty of pristine white roses, each bloom representing purity, reverence, and new beginnings. Hand-tied with care and accented with delicate greenery, this bouquet is the definition of understated luxury. Whether carried down the aisle, displayed as a centerpiece, or given as a gesture of sympathy, it speaks a language of quiet sophistication that never goes out of ', 15, '1773381728_beautiful-bouquet-roses.jpg', '2026-03-04 14:06:36', '2026-03-04 14:06:36'),
(20, 'Pink Rose Bouquet Basket', 'Timeless Beauty in Full Bloom\r\nExperience the enduring elegance of our Pink Rose Basket Bouquet. This arrangement features a luxurious gathering of premium pink roses, carefully hand-arranged in a classic wicker gift basket. The soft, velvety petals symbolize grace and admiration, creating a sophisticated statement piece that is perfect for any occasion. Whether displayed on a dining table or delivered as a heartfelt gift, this basket is a timeless expression of love and appreciation that will b', 20, '1773381545_flower116.jpg', '2026-03-04 14:06:36', '2026-03-04 14:06:36'),
(21, 'Sun Flower Bouquet', 'A Ray of Sunshine in Every Stem\r\nBrighten someone’s day with our signature Sunflower Bouquet. Bursting with golden-yellow petals and rich, dark centers, these iconic blooms are nature’s way of smiling. Arranged to capture the warmth of a summer afternoon, this bouquet is designed to lift spirits and bring a touch of happiness indoors. Whether you’re saying \"thank you,\" \"get well soon,\" or simply \"I’m thinking of you,\" this arrangement is a guaranteed mood-booster.', 15, '1773379054_flower8.jpg', '2026-03-13 05:17:04', '2026-03-13 05:17:04'),
(22, 'Pink Tulip Bouquet', 'Effortless Beauty, Naturally\r\nSometimes less really is more. Our Pink Tulip Bouquet celebrates the beauty of simplicity—a hand-selected gathering of premium pink tulips, stripped back to let their natural form take center stage. With their clean lines, soft color, and gentle movement, these blooms are a study in understated elegance. Perfect for the minimalist, the modern home, or anyone who appreciates the quiet beauty of a single, perfect flower.', 15, '1773382267_flower7.jpg', '2026-03-13 06:11:07', '2026-03-13 06:11:07'),
(23, 'PinkPur Bouquet', 'Effortless Beauty, Naturally\r\nSometimes less really is more. Our Pink Tulip Bouquet celebrates the beauty of simplicity—a hand-selected gathering of premium pink tulips, stripped back to let their natural form take center stage. With their clean lines, soft color, and gentle movement, these blooms are a study in understated elegance. Perfect for the minimalist, the modern home, or anyone who appreciates the quiet beauty of a single, perfect flower.', 20, '1773382300_flower5.jpg', '2026-03-13 06:11:40', '2026-03-13 06:11:40'),
(24, 'Red Rose Bouquet', 'Effortless Beauty, Naturally\r\nSometimes less really is more. Our Pink Tulip Bouquet celebrates the beauty of simplicity—a hand-selected gathering of premium pink tulips, stripped back to let their natural form take center stage. With their clean lines, soft color, and gentle movement, these blooms are a study in understated elegance. Perfect for the minimalist, the modern home, or anyone who appreciates the quiet beauty of a single, perfect flower.', 25, '1773382328_flower6.jpg', '2026-03-13 06:12:08', '2026-03-13 06:12:08'),
(25, 'Rosie Bouquet', 'Effortless Beauty, Naturally\r\nSometimes less really is more. Our Pink Tulip Bouquet celebrates the beauty of simplicity—a hand-selected gathering of premium pink tulips, stripped back to let their natural form take center stage. With their clean lines, soft color, and gentle movement, these blooms are a study in understated elegance. Perfect for the minimalist, the modern home, or anyone who appreciates the quiet beauty of a single, perfect flower.', 20, '1773382359_flower3.jpg', '2026-03-13 06:12:39', '2026-03-13 06:12:39'),
(26, 'Various Bouquet', 'Effortless Beauty, Naturally\r\nSometimes less really is more. Our Pink Tulip Bouquet celebrates the beauty of simplicity—a hand-selected gathering of premium pink tulips, stripped back to let their natural form take center stage. With their clean lines, soft color, and gentle movement, these blooms are a study in understated elegance. Perfect for the minimalist, the modern home, or anyone who appreciates the quiet beauty of a single, perfect flower.', 25, '1773382393_flower4.jpg', '2026-03-13 06:13:13', '2026-03-13 06:13:13'),
(27, 'Lily Bridal Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 30, '1773382450_Calla lily bridal bouquet with pink rose sprays & astilbe💐 Soft, romantic & perfect for y', '2026-03-13 06:14:10', '2026-03-13 06:14:10'),
(28, 'Pink Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 25, '1773382490_flower14.jpg', '2026-03-13 06:14:50', '2026-03-13 06:14:50'),
(29, 'Bridal Rose Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 30, '1773382517_flower13.jpg', '2026-03-13 06:15:17', '2026-03-13 06:15:17'),
(30, 'White Sun Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 30, '1773382560_flower12.jpg', '2026-03-13 06:16:00', '2026-03-13 06:16:00'),
(31, 'Blue Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 20, '1773382589_flower11.jpg', '2026-03-13 06:16:29', '2026-03-13 06:16:29'),
(32, 'Lily Jar Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 30, '1773382614_flower2.jpg', '2026-03-13 06:16:54', '2026-03-13 06:16:54'),
(33, 'Lily Floral Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 20, '1773382647_flower1.jpg', '2026-03-13 06:17:27', '2026-03-13 06:17:27'),
(34, 'Chin Red Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 35, '1773382674_flower.jpg', '2026-03-13 06:17:54', '2026-03-13 06:17:54'),
(35, 'Pinky Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 30, '1773382702_flower10.jpg', '2026-03-13 06:18:22', '2026-03-13 06:18:22'),
(36, 'Candy Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 35, '1773382724_Gardenblog.jpg', '2026-03-13 06:18:44', '2026-03-13 06:18:44'),
(37, 'Rose Floral Bouquet', 'Timeless Elegance for Your Walk Down the Aisle\r\nMake your entrance unforgettable with our stunning Lily Bridal Bouquet. Featuring exquisite, trumpet-shaped lilies in pure white or soft blush, this hand-tied arrangement is the epitome of bridal elegance. The lush, fragrant blooms are carefully paired with delicate accents of greenery or complementary flowers, creating a sophisticated cascade of beauty that photographs beautifully and symbolizes the purity of your love. For the bride who seeks cla', 40, '1773382761_flower9.jpg', '2026-03-13 06:19:21', '2026-03-13 06:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(20) NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_image` varchar(100) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`, `created_at`, `updated_at`, `profile_image`) VALUES
(10, 'admin A', 'admin01@gmail.com', '698d51a19d8a121ce581499d7b701668', 'admin', '2026-03-04 14:02:34', '2026-03-04 14:04:22', 'default.png'),
(14, 'user A', 'user01@gmail.com', '698d51a19d8a121ce581499d7b701668', 'user', '2026-03-04 14:02:34', '2026-03-04 14:04:22', 'default.png'),
(16, 'Admin 2026 Sivlin', 'admin@gmail.com', '$2y$10$phpQ3ZFHx9vwj3cGBr1q1e3hp.Az/Bupha9wp2K6V42fJTXg4uhgy', 'admin', '2026-03-05 05:37:53', '2026-03-05 05:37:53', 'squirrel.jpg'),
(17, 'linproject', 'linny@gmail.com', '$2y$10$A3x4gIF7PKVRTMdopiE0.u98.xvrgZX47TdCB.Rh2bKPgIexv7r..', 'user', '2026-03-05 05:57:51', '2026-03-05 05:57:51', 'default.png'),
(18, 'mindcrafted', 'mindcarfted@gmail.com', '$2y$10$mSp.2Hz1Ux8S/Wi1SVGyHuki0dVi62Ar7a7jS8PDuzQrknXccTyzi', 'user', '2026-03-13 02:50:30', '2026-03-13 02:50:30', 'default.png'),
(19, 'introject', 'linny13@gmail.com', '$2y$10$1x.W.SJup5ZXCIlowDtCV..c1G4SCg3yU1mnn3sLhG0d.KlszLOKK', 'user', '2026-03-13 06:29:07', '2026-03-13 06:29:07', 'default.png'),
(20, 'Jackson Smith', 'jacksmith@gmail.com', '$2y$10$TD6poHeJDdSf/95j627zF.Rzhsj.x10NeEy56/F7CxTe8HtG.shpG', 'user', '2026-03-13 06:46:35', '2026-03-13 06:46:35', 'squirrel.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `pid`, `name`, `price`, `image`, `created_at`, `updated_at`) VALUES
(60, 14, 19, 'pink bouquet', 15, 'pink bouquet.jpg', '2026-03-04 14:15:30', '2026-03-04 14:15:30'),
(63, 16, 19, 'pink bouquet', 15, '', '2026-03-07 08:16:21', '2026-03-07 08:16:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
