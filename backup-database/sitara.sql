-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 16, 2021 at 07:09 PM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 7.4.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sitara`
--

-- --------------------------------------------------------

--
-- Table structure for table `wg_admin`
--

CREATE TABLE `wg_admin` (
  `id` int(11) NOT NULL,
  `admin` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cpassword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_admin`
--

INSERT INTO `wg_admin` (`id`, `admin`, `email`, `password`, `cpassword`) VALUES
(1, 'admin', 'admin@admin.com', '1234', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `wg_bkash`
--

CREATE TABLE `wg_bkash` (
  `id` int(11) NOT NULL,
  `bkash` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_bkash`
--

INSERT INTO `wg_bkash` (`id`, `bkash`) VALUES
(1, '                                                                                                                         You need to send money to this number 000000000000 to confirm your payment ');

-- --------------------------------------------------------

--
-- Table structure for table `wg_cart`
--

CREATE TABLE `wg_cart` (
  `cartid` int(11) NOT NULL,
  `cmrid` varchar(255) NOT NULL,
  `productid` varchar(255) NOT NULL,
  `productname` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `wg_contact`
--

CREATE TABLE `wg_contact` (
  `contactid` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_contact`
--

INSERT INTO `wg_contact` (`contactid`, `name`, `email`, `mobile`, `message`, `status`) VALUES
(1, 'dd', 'ddd', 'dd', 'dd', 'seen'),
(2, 'ss', 'ss', 'ss', 'ss', 'seen'),
(3, 'ss', 'ss', 'ss', 'ss', 'seen'),
(4, 'faisal', 'chowdhuryfaisal66@gmail.com', '0293288', 'text check \r\n', 'new');

-- --------------------------------------------------------

--
-- Table structure for table `wg_customer`
--

CREATE TABLE `wg_customer` (
  `cmrid` int(11) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `address2` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `zip` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cpassword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_customer`
--

INSERT INTO `wg_customer` (`cmrid`, `fname`, `lname`, `email`, `mobile`, `address`, `address2`, `country`, `state`, `zip`, `password`, `cpassword`) VALUES
(1, 'faisal', 'chowdhury', 'demo@gmail.com', '0293288', 'Comilla', 'comilla', 'bd', '', '3500', '12345', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `wg_footer`
--

CREATE TABLE `wg_footer` (
  `id` int(11) NOT NULL,
  `aboutus` varchar(255) NOT NULL,
  `contactus` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_footer`
--

INSERT INTO `wg_footer` (`id`, `aboutus`, `contactus`) VALUES
(1, 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?', 'Yakub south center 156, Lake circus Kalabagan');

-- --------------------------------------------------------

--
-- Table structure for table `wg_general`
--

CREATE TABLE `wg_general` (
  `generalid` int(11) NOT NULL,
  `flaticon` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `heading` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_general`
--

INSERT INTO `wg_general` (`generalid`, `flaticon`, `title`, `logo`, `heading`) VALUES
(1, 'a370634db5d4e3d7851b806fe11da28epexels-andrea-piacquadio-3755749.jpg', 'sitara', '8c810684fb5a71da07fb642b72b56a49Logo PNG.png', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?');

-- --------------------------------------------------------

--
-- Table structure for table `wg_order`
--

CREATE TABLE `wg_order` (
  `orderid` int(11) NOT NULL,
  `cmrid` varchar(255) NOT NULL,
  `productid` varchar(255) NOT NULL,
  `productname` varchar(255) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `dateandtime` timestamp NOT NULL DEFAULT current_timestamp(),
  `ordersessionid` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_order`
--

INSERT INTO `wg_order` (`orderid`, `cmrid`, `productid`, `productname`, `quantity`, `price`, `color`, `image`, `dateandtime`, `ordersessionid`, `status`) VALUES
(1, '1', ' 11', 'Product 3', '1', '234', 'on', 'ef6731999a855dae8d1440cb708c8a42product4.jpg', '2021-08-15 14:08:29', '15', 'processing'),
(2, '1', ' 7', 'Product 1 ', '2', '468', 'on', '8d6c659d98bba51a63fd76ec42c2a97ddownload (1).jfif', '2021-08-15 14:08:31', '15', 'processing'),
(3, '1', ' 14', 'check upload 3', '1', '5555', 'on', '4f8734d608bcda2eadd92fc7df64e3b1product1.jpg', '2021-08-15 14:08:33', '15', 'processing');

-- --------------------------------------------------------

--
-- Table structure for table `wg_order_session`
--

CREATE TABLE `wg_order_session` (
  `ordersessionid` int(11) NOT NULL,
  `cmrid` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `bkashno` varchar(255) NOT NULL,
  `bkashtid` varchar(255) NOT NULL,
  `senttk` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_order_session`
--

INSERT INTO `wg_order_session` (`ordersessionid`, `cmrid`, `date`, `bkashno`, `bkashtid`, `senttk`, `status`) VALUES
(1, '1', '2021-08-15 09:11:50', '342432543534', 'f34f34f', '7020', 'pending'),
(2, '1', '2021-08-15 09:13:00', '342432543534', 'f34f34f', '7020', 'pending'),
(3, '1', '2021-08-15 09:13:08', '342432543534', 'f34f34f', '7020', 'pending'),
(4, '1', '2021-08-15 09:16:51', '342432543534', 'f34f34f', '7020', 'pending'),
(5, '1', '2021-08-15 09:16:59', '342432543534', 'f34f34f', '7020', 'pending'),
(6, '1', '2021-08-15 09:17:56', '', '', '', 'pending'),
(7, '1', '2021-08-15 09:21:26', '', '', '', 'pending'),
(8, '1', '2021-08-15 09:33:05', '342432543534', 'f34f34f', '7020', 'pending'),
(9, '1', '2021-08-15 09:33:14', '342432543534', 'f34f34f', '7020', 'pending'),
(10, '1', '2021-08-15 13:54:42', '342432543534', 'f34f34f', '7020', 'pending'),
(11, '1', '2021-08-15 13:55:04', '342432543534', 'f34f34f', '7020', 'cancel'),
(12, '1', '2021-08-15 13:59:28', '342432543534', 'f34f34f', '7020', 'pending'),
(13, '1', '2021-08-15 13:59:58', '342432543534', 'f34f34f', '7020', 'cancel'),
(14, '1', '2021-08-15 14:00:03', '342432543534', 'f34f34f', '7020', 'processing'),
(15, '1', '2021-08-15 14:08:29', '342432543534', 'f34f34f', '7020', 'processing');

-- --------------------------------------------------------

--
-- Table structure for table `wg_privacypolicy`
--

CREATE TABLE `wg_privacypolicy` (
  `id` int(11) NOT NULL,
  `headline` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_privacypolicy`
--

INSERT INTO `wg_privacypolicy` (`id`, `headline`, `description`) VALUES
(1, 'Privacy Policy test', '<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?</p>');

-- --------------------------------------------------------

--
-- Table structure for table `wg_product`
--

CREATE TABLE `wg_product` (
  `productid` int(11) NOT NULL,
  `productname` varchar(255) NOT NULL,
  `maincatid` varchar(255) NOT NULL,
  `subcatid` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `image1` varchar(255) NOT NULL,
  `image2` varchar(255) NOT NULL,
  `color1` varchar(255) NOT NULL,
  `color2` varchar(255) NOT NULL,
  `color3` varchar(255) NOT NULL,
  `color4` varchar(255) NOT NULL,
  `chart` varchar(255) NOT NULL,
  `stock` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_product`
--

INSERT INTO `wg_product` (`productid`, `productname`, `maincatid`, `subcatid`, `description`, `price`, `image1`, `image2`, `color1`, `color2`, `color3`, `color4`, `chart`, `stock`) VALUES
(7, 'Product 1 ', '3', '6', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?</span><span>Lorem ipsum ', '234', '8d6c659d98bba51a63fd76ec42c2a97ddownload (1).jfif', '8d6c659d98bba51a63fd76ec42c2a97ddownload.jfif', 'red', 'blue', '', '', '', '1'),
(8, 'check upload', '3', '6', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi</span><span>Lorem ipsum d', '5555', '5cc99d2dc77bb2507c14d4ac743e10f8download (3).jfif', '5cc99d2dc77bb2507c14d4ac743e10f8download (2).jfif', 'red', 'black', 'green', 'blue', '', '1'),
(9, 'Demo', '3', '6', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi</span><span>Lorem ipsum d', '344', '3f56900a91d1f4d2b943671f60ddb221images.jfif', '3f56900a91d1f4d2b943671f60ddb221download (2).jfif', 'red', 'blue', 'green', '', '', '1'),
(10, 'check upload', '3', '6', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi</span><span>Lorem ipsum d', '5555', 'a8d4fe4b81f0f451512425cc30a574e5download (3).jfif', 'a8d4fe4b81f0f451512425cc30a574e5download (2).jfif', 'red', 'black', 'green', 'blue', '', '1'),
(11, 'Product 3', '1', '7', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendissss voluptatibus architecto officiis. Sint eos officia eaque hic commodi?</span><span>Lorem ip', '234', 'ef6731999a855dae8d1440cb708c8a42product4.jpg', 'ef6731999a855dae8d1440cb708c8a42product3.jpg', 'red', 'black', '', '', '', '1'),
(12, 'Product 2', '1', '4', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?</span><span>Lorem ipsum ', '344', 'c5bae5f7f26eb0b56fbf6ac3b6ff081edress5.jfif', 'c5bae5f7f26eb0b56fbf6ac3b6ff081edress3.jfif', 'red', 'black', '', '', '', '1'),
(14, 'check upload 3', '1', '7', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?</span><span>Lorem ipsum ', '5555', '4f8734d608bcda2eadd92fc7df64e3b1product1.jpg', '4f8734d608bcda2eadd92fc7df64e3b1product4.jpg', 'red', 'blue', '', '', '', '1'),
(15, 'Demopp', '1', '7', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?</span><span>Lorem ipsum ', '5555', 'b95172b36ccb33db2a14efa20c7efb8cproduct2.jfif', 'b95172b36ccb33db2a14efa20c7efb8cscategory1.jpg', 'red', 'black', '', '', '', '1'),
(16, 'sitara', '1', '7', '<p>demo</p>', '333', '3cbb62ecb42ee20a71563cbdc5192f43dress5.jfif', '3cbb62ecb42ee20a71563cbdc5192f43product3.jpg', 'red', 'blue', '', '', '3cbb62ecb42ee20a71563cbdc5192f43images.png', '1'),
(17, 'test again', '1', '7', '<p><span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quasi vitae molestiae ut illum! Aperiam deleniti, laborum porro asperiores sed quasi.</span></p>', '5555', '36a28e62d6f187411599f25bf8f732f6screencapture-file-C-Users-WALTON-N41-Desktop-sakib-vai-index-html-2021-08-12-00_10_26.png', '36a28e62d6f187411599f25bf8f732f6FYMQ6X6KQCCGDBX.jpg', 'None', 'None', 'None', 'None', '36a28e62d6f187411599f25bf8f732f6images.png', '1'),
(18, 'test again', '1', '7', '<p><span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quasi vitae molestiae ut illum! Aperiam deleniti, laborum porro asperiores sed quasi.</span></p>', '5555', 'eab07e94573917cc68c202bcca47ce2fscreencapture-file-C-Users-WALTON-N41-Desktop-sakib-vai-index-html-2021-08-12-00_10_26.png', 'eab07e94573917cc68c202bcca47ce2fFYMQ6X6KQCCGDBX.jpg', 'None', 'None', 'None', 'None', 'eab07e94573917cc68c202bcca47ce2fimages.png', '1'),
(19, 'Shari', '1', '7', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?</span></p>', '344', '95b10b7157fb15578dd1f66e0545fb85pexels-borko-manigoda-1778412.jpg', '95b10b7157fb15578dd1f66e0545fb85pexels-freestocksorg-291762.jpg', 'None', 'None', 'None', 'None', '95b10b7157fb15578dd1f66e0545fb85images.png', '1'),
(20, 'Shari', '1', '7', '<p><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?</span></p>', '344', '222f98a29d7318a90279f45cdae136c4pexels-borko-manigoda-1778412.jpg', '222f98a29d7318a90279f45cdae136c4pexels-freestocksorg-291762.jpg', 'None', 'None', 'None', 'None', '222f98a29d7318a90279f45cdae136c4images.png', '1');

-- --------------------------------------------------------

--
-- Table structure for table `wg_product_category`
--

CREATE TABLE `wg_product_category` (
  `catid` int(11) NOT NULL,
  `category` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_product_category`
--

INSERT INTO `wg_product_category` (`catid`, `category`) VALUES
(1, 'Ecommerce'),
(3, 'True');

-- --------------------------------------------------------

--
-- Table structure for table `wg_service`
--

CREATE TABLE `wg_service` (
  `serviceid` int(11) NOT NULL,
  `serviceheading` varchar(255) NOT NULL,
  `servicetext` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_service`
--

INSERT INTO `wg_service` (`serviceid`, `serviceheading`, `servicetext`) VALUES
(1, 'Make Secure Payment Via ', 'ipsum dolor sit amet consectetur adipisicing elit. Fugiat, aliquam!'),
(2, 'Fast Delivery', 'ipsum dolor sit amet consectetur adipisicing elit. Fugiat, aliquam!'),
(3, 'Discount Offers', 'ipsum dolor sit amet consectetur adipisicing elit. Fugiat, aliquam!');

-- --------------------------------------------------------

--
-- Table structure for table `wg_siteuser`
--

CREATE TABLE `wg_siteuser` (
  `id` int(11) NOT NULL,
  `sessionid` varchar(255) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_siteuser`
--

INSERT INTO `wg_siteuser` (`id`, `sessionid`, `date`) VALUES
(1, 'd7qo683qgeq6rmlg3ahe10nnb1', '2021-08-14 13:52:38'),
(2, '4s0h3jftr3uu25008c7udttg2d', '2021-08-14 23:46:17'),
(3, 'mri3nuj4ogbu114paplb3l5bto', '2021-08-16 18:03:31'),
(4, 'a1q0fc6mjvpnl2307a6t0mgsd0', '2021-08-16 18:03:59'),
(5, 'huhf1bikrarjg8ogqgqa0rfs6u', '2021-08-16 18:04:28'),
(6, '72js3hlel1780vd93rjdlrkd7m', '2021-08-16 18:28:45'),
(7, '4vd2bi7rt4pss3gd7moe432jto', '2021-08-16 23:08:39');

-- --------------------------------------------------------

--
-- Table structure for table `wg_slider`
--

CREATE TABLE `wg_slider` (
  `sliderid` int(11) NOT NULL,
  `slidertext` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `slider1` varchar(255) NOT NULL,
  `slider2` varchar(255) NOT NULL,
  `slider3` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_slider`
--

INSERT INTO `wg_slider` (`sliderid`, `slidertext`, `description`, `slider1`, `slider2`, `slider3`) VALUES
(1, 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, dicta, dignissimos placeat cumque nam nulla sit veritatis impedit et id eligendi voluptatibus architecto officiis. Sint eos officia eaque hic commodi?', '17ddb51b44b2ada054b2a9c8e1f1ece7fashion-sale-banner-template-design-9db9afa9dc48742dd1f63f4b3e970eb1_screen.jpg', '17ddb51b44b2ada054b2a9c8e1f1ece7fashion-sale-banner-template-design-f7863ed31571a109d072a7dae4778ca1_screen.jpg', '17ddb51b44b2ada054b2a9c8e1f1ece700339acf94ccd75fe4205c44daaa6a2a.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `wg_social`
--

CREATE TABLE `wg_social` (
  `socialid` int(11) NOT NULL,
  `facebook` varchar(255) NOT NULL,
  `youtube` varchar(255) NOT NULL,
  `instagram` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_social`
--

INSERT INTO `wg_social` (`socialid`, `facebook`, `youtube`, `instagram`) VALUES
(1, 'https://facebook.com/', 'https://youtube.com/', 'instagram.com');

-- --------------------------------------------------------

--
-- Table structure for table `wg_subcategory`
--

CREATE TABLE `wg_subcategory` (
  `subcatid` int(11) NOT NULL,
  `catid` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_subcategory`
--

INSERT INTO `wg_subcategory` (`subcatid`, `catid`, `category`) VALUES
(4, '1', 'hhhh'),
(6, '3', 'demogg'),
(7, '1', 'demo');

-- --------------------------------------------------------

--
-- Table structure for table `wg_subscribe`
--

CREATE TABLE `wg_subscribe` (
  `subscriberid` int(11) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wg_subscribe`
--

INSERT INTO `wg_subscribe` (`subscriberid`, `email`) VALUES
(2, 'demo@gmail.com'),
(4, 'chowdhuryfaisal66@gmail.com'),
(5, 'faisalchowdhury674@gmail.com'),
(6, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `wg_admin`
--
ALTER TABLE `wg_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wg_bkash`
--
ALTER TABLE `wg_bkash`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wg_cart`
--
ALTER TABLE `wg_cart`
  ADD PRIMARY KEY (`cartid`);

--
-- Indexes for table `wg_contact`
--
ALTER TABLE `wg_contact`
  ADD PRIMARY KEY (`contactid`);

--
-- Indexes for table `wg_customer`
--
ALTER TABLE `wg_customer`
  ADD PRIMARY KEY (`cmrid`);

--
-- Indexes for table `wg_footer`
--
ALTER TABLE `wg_footer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wg_general`
--
ALTER TABLE `wg_general`
  ADD PRIMARY KEY (`generalid`);

--
-- Indexes for table `wg_order`
--
ALTER TABLE `wg_order`
  ADD PRIMARY KEY (`orderid`);

--
-- Indexes for table `wg_order_session`
--
ALTER TABLE `wg_order_session`
  ADD PRIMARY KEY (`ordersessionid`);

--
-- Indexes for table `wg_privacypolicy`
--
ALTER TABLE `wg_privacypolicy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wg_product`
--
ALTER TABLE `wg_product`
  ADD PRIMARY KEY (`productid`);

--
-- Indexes for table `wg_product_category`
--
ALTER TABLE `wg_product_category`
  ADD PRIMARY KEY (`catid`);

--
-- Indexes for table `wg_service`
--
ALTER TABLE `wg_service`
  ADD PRIMARY KEY (`serviceid`);

--
-- Indexes for table `wg_siteuser`
--
ALTER TABLE `wg_siteuser`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wg_slider`
--
ALTER TABLE `wg_slider`
  ADD PRIMARY KEY (`sliderid`);

--
-- Indexes for table `wg_social`
--
ALTER TABLE `wg_social`
  ADD PRIMARY KEY (`socialid`);

--
-- Indexes for table `wg_subcategory`
--
ALTER TABLE `wg_subcategory`
  ADD PRIMARY KEY (`subcatid`);

--
-- Indexes for table `wg_subscribe`
--
ALTER TABLE `wg_subscribe`
  ADD PRIMARY KEY (`subscriberid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `wg_admin`
--
ALTER TABLE `wg_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wg_bkash`
--
ALTER TABLE `wg_bkash`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wg_cart`
--
ALTER TABLE `wg_cart`
  MODIFY `cartid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wg_contact`
--
ALTER TABLE `wg_contact`
  MODIFY `contactid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wg_customer`
--
ALTER TABLE `wg_customer`
  MODIFY `cmrid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wg_footer`
--
ALTER TABLE `wg_footer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wg_general`
--
ALTER TABLE `wg_general`
  MODIFY `generalid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wg_order`
--
ALTER TABLE `wg_order`
  MODIFY `orderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wg_order_session`
--
ALTER TABLE `wg_order_session`
  MODIFY `ordersessionid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `wg_privacypolicy`
--
ALTER TABLE `wg_privacypolicy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wg_product`
--
ALTER TABLE `wg_product`
  MODIFY `productid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `wg_product_category`
--
ALTER TABLE `wg_product_category`
  MODIFY `catid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wg_service`
--
ALTER TABLE `wg_service`
  MODIFY `serviceid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wg_siteuser`
--
ALTER TABLE `wg_siteuser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `wg_slider`
--
ALTER TABLE `wg_slider`
  MODIFY `sliderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wg_social`
--
ALTER TABLE `wg_social`
  MODIFY `socialid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wg_subcategory`
--
ALTER TABLE `wg_subcategory`
  MODIFY `subcatid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `wg_subscribe`
--
ALTER TABLE `wg_subscribe`
  MODIFY `subscriberid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
