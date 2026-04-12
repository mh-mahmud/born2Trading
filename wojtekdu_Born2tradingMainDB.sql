-- phpMyAdmin SQL Dump
-- version 4.7.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 15, 2018 at 04:28 PM
-- Server version: 5.6.41-84.1
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wojtekdu_Born2tradingMainDB`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `full_name` varchar(50) CHARACTER SET utf8 NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `otp` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `full_name`, `email`, `password`, `otp`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Quiz Admin', 'admin@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'e10adc3949ba59abbe56e057f20f883e', 1, '2017-10-03 16:25:43', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `upload_file` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`id`, `title`, `upload_file`, `created_at`, `updated_at`, `status`) VALUES
(1, 'test banner title', 'homepage1920x1356.png', '2018-08-11', '2018-11-07', 1);

-- --------------------------------------------------------

--
-- Table structure for table `billing_address`
--

CREATE TABLE `billing_address` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `address_1` varchar(255) DEFAULT NULL,
  `address_2` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `billing_address`
--

INSERT INTO `billing_address` (`id`, `user_id`, `address_1`, `address_2`, `city`, `state`, `zip_code`, `country`, `created_at`, `updated_at`, `status`) VALUES
(2, 33, 'Mirpur, staff colonee', 'Mirpur 10, Bus Stand', 'Dhaka', 'Dhaka zila', '1200', 'Bangladesh', NULL, '2018-06-21', 1),
(3, 38, '250, kazi nazrul islam avenue, dhaka, bangladesh', 'second address edited', 'Dhaka', 'Dhaka', '1000', 'Bangladesh', NULL, '2018-07-15', 1);

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `blog_name` varchar(255) DEFAULT NULL,
  `description` text,
  `blockquote` varchar(255) DEFAULT NULL,
  `description_2` text,
  `upload_file` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` tinyint(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `category_id`, `blog_name`, `description`, `blockquote`, `description_2`, `upload_file`, `created_at`, `updated_at`, `status`) VALUES
(10, 12, 'US midterm 2018', '<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Half elections, referred to as \"midterms\", take place in the middle term of the President of the United States. During the vote, the new members of the House of Representatives are elected (435 people) and about 1/3 of the Senate is exchanged (this year, voting applies to 35 out of 100 seats). The combined forces of the House of Representatives and the Senate make up the United States Congress.</span><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">&nbsp;</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">At the moment, these two chambers are under the control of the Republican Party. This arrangement for the past two years has greatly facilitated the efforts of Donald Trump, who is the Republican leader. The current US president had greater freedom of action, thanks to which he introduced tax cuts for businesses, which made corporations start to withdraw their cash to foreign countries.</span><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">&nbsp;</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Will the situation change after today\'s election? Probably yes. Above all, Democrats have a very good chance to take over the House of Representatives. According to polls, the chance for such a scenario is 80-85%. Much more reliable in our eyes, bookmakers assess the probability of 70-75%.</span><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">&nbsp;</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">The situation looks completely different in the Senate. So far, the division was as follows: 51 Republicans, 47 Democrats and 2 independent MPs. Today, during the vote, the fate of 35 places is decided, of which as many as 24 were occupied so far by Democrats. As if that were not enough, out of the 24 places mentioned, as many as 10 concerns the states in which Trump won in 2016. Therefore, there will be no surprise if the Republican Party further strengthens its position in the Senate.</span><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">&nbsp;</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">At this point, we want to explicitly stress that we have in memory the year 2016 (Brexit and Trump\'s victory - a total surprise with the polls) and we advise against attaching to a specific scenario. It is impossible to predict how high will be the turnout during the voting among particular groups (e.g. Millennials, African Americans, etc.). It can, therefore, be said that one factor is enough for pre-election surveys to cease to have any meaning.</span><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">&nbsp;</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">The situation around the elections</span><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">&nbsp;</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Half elections take place at a specific moment. Let\'s start with the economy first. Currently, the most important data are as follows:</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">- officially unemployment is at the lowest level in 50 years and amounts to 3.7%. Nearly 100 million people who are \"out of work\" are not included in the calculation of this indicator.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">- inflation is in an uptrend and has already reached the third phase. The first phase includes higher producer prices, the second - higher prices of products and services, and the third - increase in wages.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">- the effect of higher wages is the limitation of further increases in company profits. Probably in this respect, the companies peaked in mid-2018.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">- another effect of inflation is gradually raising interest rates by the Fed. More and more expensive credit may soon lead to collapse and recession.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">For now, however, the economy looks impressive from the perspective of official data, which increases the chances of Republican electoral success.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">On the other hand, other issues are popular with Americans, for whom the point of view depends on the point of sitting. It includes for trade, health care and immigration. Some people like the \"America First\" slogan according to which Trump negotiates trade deals again, and is opposed to the admission of thousands of South American immigrants. Others believe that the president\'s actions are contrary to traditional American values.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">In any case, the US President is more popular today than he was in the Republican Party. For comparison, in Europe Emmanuel Macron or Angela Merkel can only dream about something similar.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Three scenarios</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Regardless of the survey and bookmaker\'s courses, it is worth reviewing each of the possible scenarios to know what it can mean for Americans, the local economy and financial markets.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Scenario 1: Republicans keep the Senate, Democrats win in the House of Representatives</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">The most likely scenario. In the United States alone, it will trigger a discussion on \"How will the Democrats interfere with Trump?\" Again, the theories regarding impeachment, that is removing the president from office, will be revived. In our opinion, it will be a typical media mumble, which should not be paid attention.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Such a scenario in the short term will not have a major impact on the dollar. First of all, because most of the market is expecting such results. However, one should bear in mind the fact that the partial victory of the Democrats is going away from the vision of further tax cuts carried out by Trump. This means that the profits of companies will start to fall much faster, which will accelerate the drops in the markets. In turn, the nervous atmosphere will trigger the escape of capital to safe assets - then the dollar will actually start to grow. The whole situation will last until central banks put loose monetary policy again.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Scenario No. 1 will make Trump want to convince Congress, for example, for infrastructure investments, he will have to give something in return. If he decides to partially limit his aggressive foreign policy, he can in this way lead to a calming of the international situation and the weakening of the dollar.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Scenario 2: Victory of the Republicans in both houses</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">It is better not to underestimate this scenario. It would be like another breath for the stock market. It would mean a high probability of further tax cuts, which in turn would increase the chances of maintaining high corporate profits for a longer period of time.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">In our opinion, such a situation would have a double impact on the dollar. In the short-term, there could be a drop in the dollar, while turnover in emerging markets and commodities would go up. In the longer term, however, this scenario would mean a rise in inflation, which would increase expectations for the FED in terms of rate hikes. The tightening of the monetary policy by the Federal Reserve would eventually lead to the strengthening of the dollar.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Maintaining the dominant position of Republicans in Congress would also be a harbinger of Trump\'s further international offensive. It would have resulted in further attempts to isolate China internationally and perhaps the bursting of the Chinese credit bubble.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Scenario 3: Victory of Democrats in both houses</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Unlikely scenario. If, however, it became a fact, it would mean a wave of speculation around Trump\'s future. From our perspective, however, it is important not a media war, but the actual problems that the Democrats could give to the current president.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">It can be considered real that after the victory of the Democrats in both houses, Trump would have become more reserved in attacking China. Calming the international situation would result in the weakening of the dollar. By the time. Greater Democratic power also means worse prospects for corporate profits. With the current degree of overheating of the economy and high valuations of listed companies, this would mean the coming of a large meltdown. Of course, this collapse will come anyway. It\'s simply that the Democratic domination will speed it up.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">What does history tell us?</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Half elections were always a determinant of support for the president. Usually, the vote verified the head of the state negatively. In 150 years, only the 4-fold US President\'s party improved its position.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Interestingly, after the Second World War, the first year after the midterm elections was always bringing the S &amp; P500 index up.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">The most likely scenario today, i.e. the division of power between the two parties, was in 1982 and 2010. In these cases, the index worked out 19.9% ​​and 3.7%, respectively. In our opinion, the latter result is now more likely, and only with significant help from the central banks.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Summary</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">We will not pretend that half elections in the US are the No. 1 event for us this year. In our opinion, moves by central banks are much more important, which is a very simple way may lead to another wave of inflation from the 70\'s, or leave the markets themselves and let them fall.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">Some things, however, remain unchanged: investors from around the world associate Democrats and Republicans with specific demands. The success of the former may limit Trump\'s actions, which will be reflected in the behaviour of the stock exchange. Similarly, Republican success can give one of the latest impulses to rise in US stocks. Anyway - the result of the election will affect investors and it is worth remembering.</span></strong></p>\r\n<p class=\"MsoNormal\"><strong><span style=\"font-size: 16.0pt; font-family: \'Arial\',sans-serif;\">If the elections end with the division of power in the US Congress, this will not significantly affect the financial markets (at least in the short term). In turn, for politicians, it will be an opportunity to make even more powerful media war that brings the attention of millions of Americans. The level of hatred between the two parties (voter Democrats vs. voters of the Republicans) will enter new, unprecedented levels. The people who are in power will be the big winners of the elections. The victory of politicians is after convincing an ordinary man that he needs a political class so that he can live normally. The foundation of such a victory is, in turn, the creation of a two-party system, in which both sides want to have an even greater impact on the lives of ordinary citizens.</span></strong></p>', NULL, NULL, 'middterms.png', '2018-11-08', '2018-11-10', 1),
(15, 12, 'E-Mini S&P 500', '<p class=\"bard-text-block style-scope\" style=\"text-size-adjust: auto; color: #343434; font-family: Helvetica, Arial, sans-serif; font-size: 16px; padding: 0px; margin: 13px 0px; line-height: 1.6; text-align: justify;\">Last week the S&amp;P 500 Emini futures market continued with the upward rally, pushing past important support and resistance levels, although a late announcement from the Federal Reserve levied some negative sentiment on the market.</p>\r\n<p class=\"bard-text-block style-scope\" style=\"text-size-adjust: auto; color: #343434; font-family: Helvetica, Arial, sans-serif; font-size: 16px; padding: 0px; margin: 13px 0px; line-height: 1.6; text-align: justify;\">The Federal Reserve on Thursday kept interest rates largely unchanged as part of a unanimous decision reflecting the bank&rsquo;s continued attempts at trying to tighten the monitory policy.</p>\r\n<p class=\"bard-text-block style-scope\" style=\"text-size-adjust: auto; color: #343434; font-family: Helvetica, Arial, sans-serif; font-size: 16px; padding: 0px; margin: 13px 0px; line-height: 1.6; text-align: justify;\">However, the announcement on Thursday came well after the market had already pushed past the critical 2800 round number and support and resistance level that we had cited last week as an important level for the market. The weakness coming in the last two days meant the market closed just about at the 2800 level which, if turned into support, can allow a fresh Launchpad for buyers early this week.</p>\r\n<p class=\"bard-text-block style-scope\" style=\"text-size-adjust: auto; color: #343434; font-family: Helvetica, Arial, sans-serif; font-size: 16px; padding: 0px; margin: 13px 0px 0px; line-height: 1.6; text-align: justify;\">However, we still see the market stuck in a rather high volatility period of trading and therefore would be interested in seeing formidable evidence of the market finding support at the 2800 level before we anticipate a move back towards the recently posted all-time high, and price levels beyond.</p>', NULL, NULL, 'Screenshot 2018-11-12 at 17.04.23.png', '2018-11-13', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL,
  `status` int(11) DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Fashion', '2018-04-10 14:04:10', '0000-00-00 00:00:00', 1),
(7, 'Technology', '2018-04-16 16:42:23', '0000-00-00 00:00:00', 1),
(2, 'Automobile', '2018-04-10 18:03:30', '0000-00-00 00:00:00', 1),
(3, 'Humanity', '2018-04-10 18:05:49', '0000-00-00 00:00:00', 1),
(4, 'Technologyies', '2018-04-10 18:07:49', '0000-00-00 00:00:00', 1),
(5, 'Automobile', '2018-04-11 15:57:29', '0000-00-00 00:00:00', 1),
(9, 'Science', '2018-04-17 17:40:17', '0000-00-00 00:00:00', 1),
(10, 'Art', '2018-05-08 23:51:08', '2018-05-08 23:51:17', 1),
(11, 'Accounting', '2018-05-08 23:52:39', '2018-05-08 23:52:43', 1),
(12, 'Economics', '2018-05-08 23:52:55', '2018-05-08 23:52:58', 1),
(13, 'Coding', '2018-05-08 23:53:10', '2018-05-08 23:53:13', 1),
(14, 'Electronics', '2018-05-08 23:53:40', '2018-05-08 23:53:43', 1),
(15, 'Software', '2018-05-08 23:55:09', '2018-05-08 23:55:13', 1),
(16, 'Garments', '2018-05-09 00:37:55', '2018-05-09 00:37:58', 1),
(17, 'Mobile Phone', '2018-05-13 01:49:32', '0000-00-00 00:00:00', 1),
(20, 'lukaku good', '2018-06-10 03:59:26', '0000-00-00 00:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `cms_pages`
--

CREATE TABLE `cms_pages` (
  `id` int(11) NOT NULL,
  `page_type` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `description` text,
  `upload_file` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` tinyint(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `cms_pages`
--

INSERT INTO `cms_pages` (`id`, `page_type`, `page_title`, `description`, `upload_file`, `created_at`, `updated_at`, `status`) VALUES
(1, 'privacy_policy', 'Privacy Policy', '<p style=\"box-sizing: border-box; margin: 0px 0px 10px; font-family: open-sans, sans-serif; font-size: 16px;\">edited B2T websites or services may include links to third-party websites. In using such links, please be aware that each third-party website is subject to its own privacy and data protection policies and is not covered by our Privacy Policy. In addition, we allow third-party companies to serve ads and/or collect certain anonymous information when you visit our websites. These companies may be placing and reading cookies in the cookie file of the browser on your computer&rsquo;s hard disk or using web beacons or other technologies to collect information in the course of ads being served on this website. These companies may use information other than personal information (e.g., click stream information, browser type, time and date, subject of advertisements clicked or scrolled over) during your visits to these and other websites in order to provide advertisements about goods and services likely to be of greater interest to you.</p>\r\n<h2 id=\"changes-to-privacy-policy\" style=\"box-sizing: border-box; font-family: open-sans, sans-serif; font-weight: 400; line-height: 1.1; margin-top: 20px; margin-bottom: 10px; font-size: 30px; -webkit-font-smoothing: antialiased; text-transform: uppercase;\">CHANGES TO THIS PRIVACY POLICY</h2>\r\n<p style=\"box-sizing: border-box; margin: 0px 0px 10px; font-family: open-sans, sans-serif; font-size: 16px;\">Please note that B2T Privacy Policy is reviewed periodically. Wiley reserves the right to modify its Privacy Policy at any time without notice. Any changes to the Privacy Policy will be posted on this page and will become effective on the date of posting. We encourage you to periodically review this page for the latest information on our privacy practices.</p>\r\n<h2 id=\"recourse\" style=\"box-sizing: border-box; font-family: open-sans, sans-serif; font-weight: 400; line-height: 1.1; margin-top: 20px; margin-bottom: 10px; font-size: 30px; -webkit-font-smoothing: antialiased; text-transform: uppercase;\">RECOURSE</h2>\r\n<p style=\"box-sizing: border-box; margin: 0px 0px 10px; font-family: open-sans, sans-serif; font-size: 16px;\">Any comments, complaints or questions concerning this policy or complaints or objections about our use of your personal information should be addressed by directing your comments to Born2Trading, whose contact information is found.</p>\r\n<p style=\"box-sizing: border-box; margin: 0px 0px 10px; font-family: open-sans, sans-serif; font-size: 16px;\">&nbsp;</p>', '34191082_2099544040315600_1967404534091218944_n.jpg', NULL, '2018-11-10', 1),
(2, 'terms_and_conditions', 'Terms and Conditions', '<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">By using this Site, you agree to be bound by, and to comply with, these Terms and Conditions. If you do not agree to these Terms and Conditions, please do not use this site.</p>\r\n<blockquote style=\"font-family: \'Times New Roman\'; font-size: medium;\">PLEASE NOTE NEW: We reserve the right, at our sole discretion, to change, modify or otherwise alter these Terms and Conditions at any time. Unless otherwise indicated, amendments will become effective immediately. Please review these Terms and Conditions periodically. Your continued use of the Site following the posting of changes and/or modifications will constitute your acceptance of the revised Terms and Conditions and the reasonableness of these standards for notice of changes. For your information, this page was last updated as of the date at the top of these terms and conditions.</blockquote>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">2. PRIVACY</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">Please review our Privacy Policy, which also governs your visit to this Site, to understand our practices.</p>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">3. LINKED SITES</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">This Site may contain links to other independent third-party Web sites (\"Linked Sites&rdquo;). These Linked Sites are provided solely as a convenience to our visitors. Such Linked Sites are not under our control, and we are not responsible for and does not endorse the content of such Linked Sites, including any information or materials contained on such Linked Sites. You will need to make your own independent judgment regarding your interaction with these Linked Sites.</p>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">4. FORWARD LOOKING STATEMENTS</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">All materials reproduced on this site speak as of the original date of publication or filing. The fact that a document is available on this site does not mean that the information contained in such document has not been modified or superseded by events or by a subsequent document or filing. We have no duty or policy to update any information or statements contained on this site and, therefore, such information or statements should not be relied upon as being current as of the date you access this site.</p>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">5. DISCLAIMER OF WARRANTIES AND LIMITATION OF LIABILITY</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">A. THIS SITE MAY CONTAIN INACCURACIES AND TYPOGRAPHICAL ERRORS. WE DOES NOT WARRANT THE ACCURACY OR COMPLETENESS OF THE MATERIALS OR THE RELIABILITY OF ANY ADVICE, OPINION, STATEMENT OR OTHER INFORMATION DISPLAYED OR DISTRIBUTED THROUGH THE SITE. YOU EXPRESSLY UNDERSTAND AND AGREE THAT: (i) YOUR USE OF THE SITE, INCLUDING ANY RELIANCE ON ANY SUCH OPINION, ADVICE, STATEMENT, MEMORANDUM, OR INFORMATION CONTAINED HEREIN, SHALL BE AT YOUR SOLE RISK; (ii) THE SITE IS PROVIDED ON AN \"AS IS\" AND \"AS AVAILABLE\" BASIS; (iii) EXCEPT AS EXPRESSLY PROVIDED HEREIN WE DISCLAIM ALL WARRANTIES OF ANY KIND, WHETHER EXPRESS OR IMPLIED, INCLUDING, BUT NOT LIMITED TO IMPLIED WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, WORKMANLIKE EFFORT, TITLE AND NON-INFRINGEMENT; (iv) WE MAKE NO WARRANTY WITH RESPECT TO THE RESULTS THAT MAY BE OBTAINED FROM THIS SITE, THE PRODUCTS OR SERVICES ADVERTISED OR OFFERED OR MERCHANTS INVOLVED; (v) ANY MATERIAL DOWNLOADED OR OTHERWISE OBTAINED THROUGH THE USE OF THE SITE IS DONE AT YOUR OWN DISCRETION AND RISK; and (vi) YOU WILL BE SOLELY RESPONSIBLE FOR ANY DAMAGE TO YOUR COMPUTER SYSTEM OR FOR ANY LOSS OF DATA THAT RESULTS FROM THE DOWNLOAD OF ANY SUCH MATERIAL.</p>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">B. YOU UNDERSTAND AND AGREE THAT UNDER NO CIRCUMSTANCES, INCLUDING, BUT NOT LIMITED TO, NEGLIGENCE, SHALL WE BE LIABLE FOR ANY DIRECT, INDIRECT, INCIDENTAL, SPECIAL, PUNITIVE OR CONSEQUENTIAL DAMAGES THAT RESULT FROM THE USE OF, OR THE INABILITY TO USE, ANY OF OUR SITES OR MATERIALS OR FUNCTIONS ON ANY SUCH SITE, EVEN IF WE HAVE BEEN ADVISED OF THE POSSIBILITY OF SUCH DAMAGES. THE FOREGOING LIMITATIONS SHALL APPLY NOTWITHSTANDING ANY FAILURE OF ESSENTIAL PURPOSE OF ANY LIMITED REMEDY.</p>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">6. EXCLUSIONS AND LIMITATIONS</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">SOME JURISDICTIONS DO NOT ALLOW THE EXCLUSION OF CERTAIN WARRANTIES OR THE LIMITATION OR EXCLUSION OF LIABILITY FOR INCIDENTAL OR CONSEQUENTIAL DAMAGES. ACCORDINGLY, OUR LIABILITY IN SUCH JURISDICTION SHALL BE LIMITED TO THE MAXIMUM EXTENT PERMITTED BY LAW.</p>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">7. OUR PROPRIETARY RIGHTS</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">This Site and all its Contents are intended solely for personal, non-commercial use. Except as expressly provided, nothing within the Site shall be construed as conferring any license under our or any third party\'s intellectual property rights, whether by estoppel, implication, waiver, or otherwise. Without limiting the generality of the foregoing, you acknowledge and agree that all content available through and used to operate the Site and its services is protected by copyright, trademark, patent, or other proprietary rights. You agree not to: (a) modify, alter, or deface any of the trademarks, service marks, trade dress (collectively \"Trademarks\") or other intellectual property made available by us in connection with the Site; (b) hold yourself out as in any way sponsored by, affiliated with, or endorsed by us, or any of our affiliates or service providers; (c) use any of the Trademarks or other content accessible through the Site for any purpose other than the purpose for which we have made it available to you; (d) defame or disparage us, our Trademarks, or any aspect of the Site; and (e) adapt, translate, modify, decompile, disassemble, or reverse engineer the Site or any software or programs used in connection with it or its products and services.</p>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">The framing, mirroring, scraping or data mining of the Site or any of its content in any form and by any method is expressly prohibited.</p>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">8. INDEMNITY</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">By using the Site web sites you agree to indemnify us and affiliated entities (collectively \"Indemnities\") and hold them harmless from any and all claims and expenses, including (without limitation) attorney\'s fees, arising from your use of the Site web sites, your use of the Products and Services, or your submission of ideas and/or related materials to us or from any person\'s use of any ID, membership or password you maintain with any portion of the Site, regardless of whether such use is authorized by you.</p>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">9. COPYRIGHT AND TRADEMARK NOTICE</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">Except our generated dummy copy, which is free to use for private and commercial use, all other text is copyrighted. generator.Born2Trading, all rights reserved</p>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">10. INTELLECTUAL PROPERTY INFRINGEMENT CLAIMS</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">It is our policy to respond expeditiously to claims of intellectual property infringement. We will promptly process and investigate notices of alleged infringement and will take appropriate actions under the Digital Millennium Copyright Act (\"DMCA\") and other applicable intellectual property laws. Notices of claimed infringement should be directed to:</p>\r\n<h2 style=\"font-size: 13px; font-family: \'Times New Roman\';\">11. PLACE OF PERFORMANCE</h2>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">This Site is controlled, operated and administered by us&nbsp;</p>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">A. If any provision of these Terms and Conditions is held to be invalid or unenforceable, the provision shall be removed (or interpreted, if possible, in a manner as to be enforceable), and the remaining provisions shall be enforced. Headings are for reference purposes only and in no way define, limit, construe or describe the scope or extent of such section. Our failure to act with respect to a breach by you or others does not waive our right to act with respect to subsequent or similar breaches. These Terms and Conditions set forth the entire understanding and agreement between us with respect to the subject matter contained herein and supersede any other agreement, proposals and communications, written or oral, between our representatives and you with respect to the subject matter hereof, including any terms and conditions on any of customer\'s documents or purchase orders.</p>\r\n<p style=\"font-family: \'Times New Roman\'; font-size: medium;\">B. No Joint Venture, No Derogation of Rights. You agree that no joint venture, partnership, employment, or agency relationship exists between you and us as a result of these Terms and Conditions or your use of the Site. Our performance of these Terms and Conditions is subject to existing laws and legal process, and nothing contained herein is in derogation of our right to comply with governmental, court and law enforcement requests or requirements relating to your use of the Site or information provided to or gathered by us with respect to such use.</p>', '15781812_10210666036394585_831575267986382137_n.jpg', NULL, '2018-11-10', 1);

-- --------------------------------------------------------

--
-- Table structure for table `currency`
--

CREATE TABLE `currency` (
  `id` int(11) NOT NULL,
  `currency_name` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `currency`
--

INSERT INTO `currency` (`id`, `currency_name`, `icon`, `created_at`, `updated_at`, `status`) VALUES
(33, 'AUD/USD', NULL, '2018-11-11', NULL, 1),
(34, 'AUD/JPN', NULL, '2018-11-11', NULL, 1),
(35, 'AUD/NZD', NULL, '2018-11-11', NULL, 1),
(36, 'AUD/CAD', NULL, '2018-11-11', NULL, 1),
(37, 'AUD/CHF', NULL, '2018-11-11', NULL, 1),
(38, 'AUD/GBP', NULL, '2018-11-11', NULL, 1),
(39, 'AUD/EUR', NULL, '2018-11-11', NULL, 1),
(40, 'CAD/JPY', NULL, '2018-11-11', NULL, 1),
(41, 'CAD/CHF', NULL, '2018-11-11', NULL, 1),
(42, 'EUR/USD', NULL, '2018-11-11', NULL, 1),
(43, 'EUR/GBP', NULL, '2018-11-11', NULL, 1),
(44, 'EUR/JPY', NULL, '2018-11-11', NULL, 1),
(45, 'EUR/CHF', NULL, '2018-11-11', NULL, 1),
(46, 'EUR/CAD', NULL, '2018-11-11', NULL, 1),
(47, 'EUR/ZAR', NULL, '2018-11-11', NULL, 1),
(48, 'EUR/SGD', NULL, '2018-11-11', NULL, 1),
(49, 'GBP/USD', NULL, '2018-11-11', NULL, 1),
(50, 'GBP/EUR', NULL, '2018-11-11', NULL, 1),
(51, 'GBP/JPY', NULL, '2018-11-11', NULL, 1),
(52, 'GBP/CAD', NULL, '2018-11-11', NULL, 1),
(53, 'GBP/CHF', NULL, '2018-11-11', NULL, 1),
(54, 'GBP/ZAR', NULL, '2018-11-11', NULL, 1),
(55, 'GBP/SGD', NULL, '2018-11-11', NULL, 1),
(56, 'NZD/USD', NULL, '2018-11-11', NULL, 1),
(57, 'NZD/JPY', NULL, '2018-11-11', NULL, 1),
(58, 'NZD/CAD', NULL, '2018-11-11', NULL, 1),
(59, 'NZD/EUR', NULL, '2018-11-11', NULL, 1),
(60, 'Coffee New York Arabica', NULL, '2018-11-11', NULL, 1),
(61, 'Natural Gas', NULL, '2018-11-11', NULL, 1),
(62, 'Oil Us Crude WTI', NULL, '2018-11-11', '2018-11-11', 1),
(63, 'Oil Brent Crude', NULL, '2018-11-11', NULL, 1),
(64, 'Sugar New York No.5', NULL, '2018-11-11', NULL, 1),
(65, 'Gold', NULL, '2018-11-11', NULL, 1),
(66, 'Silver', NULL, '2018-11-11', NULL, 1),
(67, 'France 40', NULL, '2018-11-11', NULL, 1),
(68, 'FTSE 100', NULL, '2018-11-11', NULL, 1),
(69, 'Germany 30 DAX', NULL, '2018-11-11', NULL, 1),
(70, 'Italy 40', NULL, '2018-11-11', NULL, 1),
(71, 'EU Stocks 50', NULL, '2018-11-11', NULL, 1),
(72, 'Russell 2000', NULL, '2018-11-11', NULL, 1),
(73, 'US Tech 100 NASDAQ', NULL, '2018-11-11', NULL, 1),
(74, 'S&P 500', NULL, '2018-11-11', NULL, 1),
(75, 'Wall Street DOW', NULL, '2018-11-11', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` varchar(255) DEFAULT NULL,
  `answer` text,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`, `created_at`, `updated_at`, `status`) VALUES
(8, 'Why I not receiving signals via mobile phone?', 'Please check if you\'re provided correct mobile phone incl country code, and please check if your what\'s up application is up to date.\r\nIf you mobile phone is incorrect , you can amend it in your profile , go to user profile tab, and change there.\r\nWe are providing signals using What\'s up application only and via email. Please also check your email spam folder.', '2018-11-06', '2018-11-11', 1),
(12, 'Why I can\'t login to my profile', 'Please make sure you using correct password. Password need to contain at least 1 capital letter, 1 number, 1 special character.', '2018-11-07', NULL, 1),
(13, 'My orders are not executed.', 'Please check spread ,as can be different from our broker. We are recommending to compare and you may open position in few point earlier then in our signals.', '2018-11-11', '2018-11-11', 1);

-- --------------------------------------------------------

--
-- Table structure for table `manage_broker_accounts`
--

CREATE TABLE `manage_broker_accounts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `manage_broker_accounts`
--

INSERT INTO `manage_broker_accounts` (`id`, `user_id`, `account_name`, `password`, `created_at`, `updated_at`, `status`) VALUES
(1, 16, 'new kaka bubuni', '23349', '2018-06-09', NULL, 1),
(2, 20, 'pld', '233', NULL, NULL, NULL),
(3, 21, 'good', '2343', NULL, NULL, NULL),
(4, 22, 'hello', '23344', NULL, NULL, NULL),
(5, 23, 'world', '5432', NULL, NULL, NULL),
(6, 24, 'go', '1234', NULL, NULL, NULL),
(7, 32, 'ert', '567', NULL, '2018-06-20', 1),
(8, 30, 'tyu', '76556', NULL, '2018-06-20', 1);

-- --------------------------------------------------------

--
-- Table structure for table `paypal_settings`
--

CREATE TABLE `paypal_settings` (
  `id` int(11) NOT NULL,
  `paypal_url` varchar(255) DEFAULT NULL,
  `business_email` varchar(255) DEFAULT NULL,
  `currency` varchar(20) DEFAULT NULL,
  `return_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `paypal_settings`
--

INSERT INTO `paypal_settings` (`id`, `paypal_url`, `business_email`, `currency`, `return_url`) VALUES
(1, 'https://www.sandbox.paypal.com/cgi-bin/webscr', 'born2trading@gmail.com', 'GBP', 'http://born2trading.com/payment_notification');

-- --------------------------------------------------------

--
-- Table structure for table `signals`
--

CREATE TABLE `signals` (
  `id` int(11) NOT NULL,
  `currency_name` varchar(100) DEFAULT NULL,
  `signal_value` varchar(100) DEFAULT NULL,
  `signal_color` varchar(100) DEFAULT NULL,
  `entry_price` varchar(255) NOT NULL,
  `stop_loss` varchar(255) NOT NULL,
  `take_profit` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `upload_file` varchar(255) DEFAULT NULL,
  `closed_at` datetime NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `signals`
--

INSERT INTO `signals` (`id`, `currency_name`, `signal_value`, `signal_color`, `entry_price`, `stop_loss`, `take_profit`, `description`, `upload_file`, `closed_at`, `created_at`, `updated_at`, `status`) VALUES
(94, 'Germany 30 DAX', '', 'BUY', '11550', '11500', '11650', '', 'dax.PNG', '0000-00-00 00:00:00', '2018-11-11 10:15:21', '2018-11-15 04:28:38', 'Active'),
(95, 'EUR/USD', '', 'SELL', '11355', '11407', '11199', '', 'eur-usd.PNG', '0000-00-00 00:00:00', '2018-11-11 10:21:16', '2018-11-13 01:11:30', 'Active'),
(96, 'GBP/USD', '', 'BUY', '12985', '12940', '12121', '', 'gbp-usd.PNG', '0000-00-00 00:00:00', '2018-11-11 10:31:29', '2018-11-11 10:31:59', 'Active'),
(97, 'Coffee New York Arabica', '', 'BUY', '11580', '11402', '12198', '', 'coffee.PNG', '0000-00-00 00:00:00', '2018-11-11 10:33:29', '2018-11-15 06:52:14', 'Take Profit'),
(98, 'S&P 500', '', 'SELL', '2765', '2850', '2621', '', 'us500.PNG', '0000-00-00 00:00:00', '2018-11-11 10:34:56', '2018-11-14 08:40:50', 'Take Profit'),
(99, 'Oil Brent Crude', 'Move SL to BE', 'BUY', '6992', '6921', '7287', '', 'brent.PNG', '0000-00-00 00:00:00', '2018-11-11 10:36:51', '2018-11-13 08:22:02', 'Stop Loss'),
(100, 'AUD/USD', 'test signal', 'BUY', '100', '', '', '', 'Hydrangeas - Copy.jpg', '0000-00-00 00:00:00', '2018-11-14 03:19:48', NULL, 'Take Profit'),
(101, 'AUD/USD', 'areasraser', 'BUY', '100', '10', '', '', '', '0000-00-00 00:00:00', '2018-11-15 04:15:36', NULL, 'Take Profit'),
(102, 'AUD/USD', '3rareras ra4', 'BUY', '100', '20', '', '', '', '0000-00-00 00:00:00', '2018-11-15 04:22:13', NULL, 'Get Ready'),
(103, 'AUD/USD', '3rerrser  sfas3re', 'BUY', '100', '20', '', '', '', '0000-00-00 00:00:00', '2018-11-15 04:30:21', NULL, 'Get Ready');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_data`
--

CREATE TABLE `subscription_data` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `response_data` text,
  `created_at` date DEFAULT NULL,
  `uodated_at` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `subscription_data`
--

INSERT INTO `subscription_data` (`id`, `user_id`, `plan_id`, `amount`, `response_data`, `created_at`, `uodated_at`, `status`) VALUES
(4, 40, 2, 30, '/payment_notification/40 - \r\ntxn_type - subscr_signup\r\nsubscr_id - I-YMGXPUNK319E\r\nlast_name - chukwuma\r\nresidence_country - JP\r\nmc_currency - USD\r\nitem_name - Ad payment\r\nbusiness - patrickmotors-facilitator@yahoo.com\r\namount3 - 30.00\r\nrecurring - 1\r\npayer_status - verified\r\npayer_email - paypalbuyer@ehandout.com\r\nfirst_name - patrick Uchenna\r\nreceiver_email - patrickmotors-facilitator@yahoo.com\r\npayer_id - HBHXVQPE4MCBU\r\nreattempt - 1\r\nsubscr_date - 12:28:55 Jul 15, 2018 PDT\r\ncharset - windows-1252\r\nperiod3 - 1 D\r\nmc_amount3 - 30.00\r\nauth - AEAvqGrwHtxuUMCUu-mg4F7h2qoStQf-oMSeqyZWdqbSzMV969h3CZKpw0C8ucsSqw4ekQ-hzCeDHYvjmQLyJeA\r\nform_charset - UTF-8\r\n', '2018-07-15', NULL, 1),
(5, 40, 2, 30, '/payment_notification/40 - \r\ntxn_type - subscr_signup\r\nsubscr_id - I-XPKS6VDUFLEY\r\nlast_name - chukwuma\r\nresidence_country - JP\r\nmc_currency - USD\r\nitem_name - Ad payment\r\nbusiness - patrickmotors-facilitator@yahoo.com\r\namount3 - 30.00\r\nrecurring - 1\r\npayer_status - verified\r\npayer_email - paypalbuyer@ehandout.com\r\nfirst_name - patrick Uchenna\r\nreceiver_email - patrickmotors-facilitator@yahoo.com\r\npayer_id - HBHXVQPE4MCBU\r\nreattempt - 1\r\nsubscr_date - 12:51:55 Jul 15, 2018 PDT\r\ncharset - windows-1252\r\nperiod3 - 1 D\r\nmc_amount3 - 30.00\r\nauth - A-ppXHeGja2xJUanUSGuMk185tE2R-IvjUe-c1sZVfc5dfDrwv0WG4l8Xo3LlycMxt2VTZhkf-PBb2cQ7W8QFuA\r\nform_charset - UTF-8\r\nG_ENABLED_IDPS - google\r\nPHPSESSID - 737f7511c7084e0d6ddf60579252f005d729015a\r\n', '2018-07-15', NULL, 1),
(6, 47, 3, 300, '/payment_notification/47 - \r\ntxn_type - subscr_signup\r\nsubscr_id - I-DACVX7RUGW22\r\nlast_name - chukwuma\r\nresidence_country - JP\r\nmc_currency - USD\r\nitem_name - Ad payment\r\nbusiness - patrickmotors-facilitator@yahoo.com\r\namount3 - 300.00\r\nrecurring - 1\r\npayer_status - verified\r\npayer_email - paypalbuyer@ehandout.com\r\nfirst_name - patrick Uchenna\r\nreceiver_email - patrickmotors-facilitator@yahoo.com\r\npayer_id - HBHXVQPE4MCBU\r\nreattempt - 1\r\nsubscr_date - 14:20:22 Jul 20, 2018 PDT\r\ncharset - windows-1252\r\nperiod3 - 1 D\r\nmc_amount3 - 300.00\r\nauth - Adryoqr.RH53ResNT-R9uqW1OyB6jr9CN5onOHSNVI19sOvD1Hc4SBByTHN2jC9PLOU-OnoUrp0EltUN90uFcMg\r\nform_charset - UTF-8\r\nG_ENABLED_IDPS - google\r\nPHPSESSID - 01c0c2b5fd8c24600ab23946c2807f4a8ad43790\r\n', '2018-07-20', NULL, 1),
(7, 57, 2, 30, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 3dfaadf373e19896f198eecb4fd9490ef1e70b41\r\n', '2018-07-21', NULL, 1),
(8, 62, 2, 30, 'G_ENABLED_IDPS - google\r\n__stripe_mid - 1bb7f6b3-5b53-4a3f-8bf5-f3e539c3158c\r\n__utma - 1.383421610.1499726625.1509290452.1509307129.5\r\n__distillery - ade6f6a_96a959bd-aa6f-4b69-97d0-a1e3e47d3583-3cb1f180e-2ad25cdbe958-129a\r\n_ga - GA1.2.383421610.1499726625\r\nintercom-id-r70azrgx - 847544b1-a9c7-424f-98fd-f3be4ab29f6f\r\nMCPopupClosed - yes\r\n_BEAMER_USER_ID_ZIYmLTyH2734 - 6f74b62e-0309-4642-9b35-f5dbae0f042f\r\nviewed_cookie_policy - yes\r\nXSRF-TOKEN - eyJpdiI6InpYeGtBVWc3UG9hUG0zc21IalhGVWc9PSIsInZhbHVlIjoiaW85c0IxK0hcL3V0MFp3VWJ6ZndwVE9VWUJJMmE5Mnl1MmhrdjdsXC92dE0xMkM5d3dcL2ppQ1pyRVQ5SzUzNGt4TCthak5uSGtxUHdZKzVEVXFZdzI2R1E9PSIsIm1hYyI6ImRhZjFiZWJmZjczMzBlY2IxNWQ0MWQ2MzE3ODcxMzY4OWUxNWEyOTJiMzc3YTdlYjdkYTdlODA1OTVjMDRmYjEifQ==\r\nlaravel_session - eyJpdiI6Iis4a3hCTWZSKzR4Q1FEOXY2OUo5XC93PT0iLCJ2YWx1ZSI6IjBuamIyaElMMURrMitHQmZuNWJuVG9WYXMrcEVYME81bGphbTBxeXRiOXRjUlg0QThRWmZwdnJzdFF1ZnBVOXFZMGg5ZCtnaVwvdGp1M2ZGZ0Z0WFQzZz09IiwibWFjIjoiNzQ5NjNlZGYxOTE5Y2ZjYTA1OTZkNmE1N2Q5NjAyY2Y5NmVlNmQwZmJjYzM3MjVmMmJkZWY3MWNiN2UwYzcwOSJ9\r\nPHPSESSID - 035422380ad6ebd3b78f7a86ec4d058c499b15a5\r\n', '2018-07-31', NULL, 1),
(9, 63, 2, 30, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\nci_session - sp59ek3t0anqtqs8amj6g490erh662jq\r\n', '2018-08-03', NULL, 1),
(10, 64, 2, 30, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\nci_session - 9s67lrht1lhrfas30m0o34aoddttajc7\r\n', '2018-08-03', NULL, 1),
(11, 65, 3, 300, 'G_ENABLED_IDPS - google\r\n__stripe_mid - 1bb7f6b3-5b53-4a3f-8bf5-f3e539c3158c\r\n__utma - 1.383421610.1499726625.1509290452.1509307129.5\r\n__distillery - ade6f6a_96a959bd-aa6f-4b69-97d0-a1e3e47d3583-3cb1f180e-2ad25cdbe958-129a\r\n_ga - GA1.2.383421610.1499726625\r\nintercom-id-r70azrgx - 847544b1-a9c7-424f-98fd-f3be4ab29f6f\r\nMCPopupClosed - yes\r\n_BEAMER_USER_ID_ZIYmLTyH2734 - 6f74b62e-0309-4642-9b35-f5dbae0f042f\r\nviewed_cookie_policy - yes\r\nmailchimp_landing_site - http://technovicinity.com/development/common/cartabandon/development/common/cartabandon/wp-admin/admin.php?page=wc-settings&tab=jetpack&wcj-cat=shipping_and_orders&section=order_custom_statuses\r\nwplc_chat_status - 5\r\nwplc_cid - 460\r\nci_session - 6cvhrvd2d9fq9m23eb3n0pg9d5gvpkj8\r\n', '2018-08-03', NULL, 1),
(12, 30, 3, 300, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - 9qkgjvdp6k5eftvdpqvtme85eliepha1\r\n', '2018-08-04', NULL, 1),
(13, 30, 2, 30, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - mo7i4tldeo7s22evto9eu2cpesn9ld9v\r\n', '2018-08-04', NULL, 1),
(14, 65, 3, 300, 'G_ENABLED_IDPS - google\r\n__stripe_mid - 1bb7f6b3-5b53-4a3f-8bf5-f3e539c3158c\r\n__utma - 1.383421610.1499726625.1509290452.1509307129.5\r\n__distillery - ade6f6a_96a959bd-aa6f-4b69-97d0-a1e3e47d3583-3cb1f180e-2ad25cdbe958-129a\r\n_ga - GA1.2.383421610.1499726625\r\nintercom-id-r70azrgx - 847544b1-a9c7-424f-98fd-f3be4ab29f6f\r\nMCPopupClosed - yes\r\n_BEAMER_USER_ID_ZIYmLTyH2734 - 6f74b62e-0309-4642-9b35-f5dbae0f042f\r\nviewed_cookie_policy - yes\r\nmailchimp_landing_site - http://technovicinity.com/development/common/cartabandon/development/common/cartabandon/wp-admin/admin.php?page=wc-settings&tab=jetpack&wcj-cat=shipping_and_orders&section=order_custom_statuses\r\nXSRF-TOKEN - eyJpdiI6IlhcL3NMU2tXRzh2ZFVDcFl0akJtV0N3PT0iLCJ2YWx1ZSI6IjBMcm1NOFd0aWhGd1ByaW4yZFRnemxTTXRaa2dRQmtBcHhpNnF5TWp4VWFNS0FwczRpYk9OMHlFQ1k5VzVMbTlTa2NnNkZBR2VydVwvdG9lRlVTYWdvUT09IiwibWFjIjoiMjgwOTk2ODM0MmY4MGJmMzM0MDI4YzUxNmQzM2U1YzkyMjllNDU0ZDJkMWUxYzI3MGNjMTk0ZTJhZDg2M2UxMCJ9\r\nlaravel_session - eyJpdiI6InhPeDFLRWVQQWNkcGJcL2o2VFpGTG5nPT0iLCJ2YWx1ZSI6IlF6TUtGZHI2QzJmTG8rcmExUVk4MjByWjBWN1hkT1VhdldkSUIrZnFzUlhLMFJROHpCbVVmdGNcL3NEanlWTE9GcjRobkNSTzhQd2JcL096ZWhDSUN2bWc9PSIsIm1hYyI6ImU5N2VjYzEwZWNhNjZkYjBiNjlmNjczYTU0NDI1MjI2MGQ5MzcxMDZmZjAyMTY4MjNhMWMyODdiNTY3YzY4MmEifQ==\r\npwd - 123456\r\nci_session - r7p0cu2uld6tfue7ls6nvt2ua3rsfeh5\r\n', '2018-08-06', NULL, 1),
(15, 66, 2, 30, '/payment_notification/66 - \r\ntxn_type - subscr_signup\r\nsubscr_id - I-MH9UT84WLDA6\r\nlast_name - chukwuma\r\nresidence_country - JP\r\nmc_currency - USD\r\nitem_name - Ad payment\r\nbusiness - patrickmotors-facilitator@yahoo.com\r\namount3 - 30.00\r\nrecurring - 1\r\npayer_status - verified\r\npayer_email - paypalbuyer@ehandout.com\r\nfirst_name - patrick Uchenna\r\nreceiver_email - patrickmotors-facilitator@yahoo.com\r\npayer_id - HBHXVQPE4MCBU\r\nreattempt - 1\r\nsubscr_date - 16:51:29 Aug 07, 2018 PDT\r\ncharset - windows-1252\r\nperiod3 - 1 D\r\nmc_amount3 - 30.00\r\nauth - Am2oY8gAn9GkeLRTpxzeOBFkxfPjitL9e53eDA5p02T1W2hGYX-eP-bNg8i.6OohR8IeY4IYvjAqHRBatue8EpA\r\nform_charset - UTF-8\r\nG_ENABLED_IDPS - google\r\n__stripe_mid - 1bb7f6b3-5b53-4a3f-8bf5-f3e539c3158c\r\n__utma - 1.383421610.1499726625.1509290452.1509307129.5\r\n__distillery - ade6f6a_96a959bd-aa6f-4b69-97d0-a1e3e47d3583-3cb1f180e-2ad25cdbe958-129a\r\n_ga - GA1.2.383421610.1499726625\r\nintercom-id-r70azrgx - 847544b1-a9c7-424f-98fd-f3be4ab29f6f\r\nMCPopupClosed - yes\r\n_BEAMER_USER_ID_ZIYmLTyH2734 - 6f74b62e-0309-4642-9b35-f5dbae0f042f\r\nviewed_cookie_policy - yes\r\nmailchimp_landing_site - http://technovicinity.com/development/common/cartabandon/development/common/cartabandon/wp-admin/admin.php?page=wc-settings&tab=jetpack&wcj-cat=shipping_and_orders&section=order_custom_statuses\r\nci_session - h72o2bn5r635icplgi64g5f3f507nfls\r\n', '2018-08-07', NULL, 1),
(16, 67, 2, 40, 'G_ENABLED_IDPS - google\r\n__stripe_mid - 1bb7f6b3-5b53-4a3f-8bf5-f3e539c3158c\r\n__utma - 1.383421610.1499726625.1509290452.1509307129.5\r\n__distillery - ade6f6a_96a959bd-aa6f-4b69-97d0-a1e3e47d3583-3cb1f180e-2ad25cdbe958-129a\r\n_ga - GA1.2.383421610.1499726625\r\nintercom-id-r70azrgx - 847544b1-a9c7-424f-98fd-f3be4ab29f6f\r\nMCPopupClosed - yes\r\n_BEAMER_USER_ID_ZIYmLTyH2734 - 6f74b62e-0309-4642-9b35-f5dbae0f042f\r\nviewed_cookie_policy - yes\r\nmailchimp_landing_site - http://technovicinity.com/development/common/cartabandon/development/common/cartabandon/wp-admin/admin.php?page=wc-settings&tab=jetpack&wcj-cat=shipping_and_orders&section=order_custom_statuses\r\nci_session - qrb7vvs7751rk6q4668uahbiq9g5llac\r\n', '2018-08-11', NULL, 1),
(17, 68, 3, 300, 'G_ENABLED_IDPS - google\r\n__stripe_mid - 1bb7f6b3-5b53-4a3f-8bf5-f3e539c3158c\r\n__utma - 1.383421610.1499726625.1509290452.1509307129.5\r\n__distillery - ade6f6a_96a959bd-aa6f-4b69-97d0-a1e3e47d3583-3cb1f180e-2ad25cdbe958-129a\r\n_ga - GA1.2.383421610.1499726625\r\nintercom-id-r70azrgx - 847544b1-a9c7-424f-98fd-f3be4ab29f6f\r\nMCPopupClosed - yes\r\n_BEAMER_USER_ID_ZIYmLTyH2734 - 6f74b62e-0309-4642-9b35-f5dbae0f042f\r\nviewed_cookie_policy - yes\r\nmailchimp_landing_site - http://technovicinity.com/development/common/cartabandon/development/common/cartabandon/wp-admin/admin.php?page=wc-settings&tab=jetpack&wcj-cat=shipping_and_orders&section=order_custom_statuses\r\nPHPSESSID - jmqaii4giirif6gbusskq7khs7\r\nci_session - ndcfntmr5npfjrrp162lc204rdpigol7\r\n', '2018-08-12', NULL, 1),
(18, 29, 3, 300, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - gfo37tr70lg35p70a6cc6khtc0jqreqb\r\n', '2018-08-13', NULL, 1),
(19, 69, 2, 40, 'G_ENABLED_IDPS - google\r\n__stripe_mid - 1bb7f6b3-5b53-4a3f-8bf5-f3e539c3158c\r\n__utma - 1.383421610.1499726625.1509290452.1509307129.5\r\n__distillery - ade6f6a_96a959bd-aa6f-4b69-97d0-a1e3e47d3583-3cb1f180e-2ad25cdbe958-129a\r\n_ga - GA1.2.383421610.1499726625\r\nintercom-id-r70azrgx - 847544b1-a9c7-424f-98fd-f3be4ab29f6f\r\nMCPopupClosed - yes\r\n_BEAMER_USER_ID_ZIYmLTyH2734 - 6f74b62e-0309-4642-9b35-f5dbae0f042f\r\nviewed_cookie_policy - yes\r\nmailchimp_landing_site - http://technovicinity.com/development/common/cartabandon/development/common/cartabandon/wp-admin/admin.php?page=wc-settings&tab=jetpack&wcj-cat=shipping_and_orders&section=order_custom_statuses\r\nPHPSESSID - mve9klpepmpjgpgi6984duc253\r\nci_session - 140kiq2gtert5dod7us8kus2jk72a7oh\r\n', '2018-08-14', NULL, 1),
(20, 70, 3, 300, 'ci_session - 1utq0r8riadu437j3o5uor19man6t9aq\r\n', '2018-08-24', NULL, 1),
(21, 71, 3, 300, 'ci_session - n1t8miorr1ljjqgphf6qgqdl0fd054qn\r\n', '2018-08-27', NULL, 1),
(22, 70, 3, 300, 'ci_session - n0ja8s370jb4a99c8nfh1isu46lkmuf6\r\n', '2018-08-27', NULL, 1),
(23, 70, 3, 300, 'ci_session - tfk5m00lk0dipvgc1mjdmiso1j6jmnbm\r\n', '2018-08-30', NULL, 1),
(24, 70, 3, 300, 'ci_session - v1i1q2554bve27qfgpprvp5aeur2agph\r\n', '2018-09-03', NULL, 1),
(25, 30, 2, 40, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - mr654npluggmnmdr00d17n0qlmpp9k81\r\n', '2018-09-03', NULL, 1),
(26, 30, 2, 40, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - 1vbqmffm23k57qjsvfugbc2hrhiil7go\r\n', '2018-09-03', NULL, 1),
(27, 70, 3, 300, 'ci_session - qtss9snsdtroqpsutacrobafvt6m8i91\r\n', '2018-09-04', NULL, 1),
(28, 72, 3, 300, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - jtitn4qbl7vt6tilr6e1i3qu2o4rdg9h\r\n', '2018-09-04', NULL, 1),
(29, 32, 2, 40, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - l5pli8ansm09d38rdlgql83f7epe12nl\r\n', '2018-09-05', NULL, 1),
(30, 70, 3, 300, 'ci_session - tv5jlt283vjfptb24qc5tj4io1aqad1h\r\n', '2018-09-07', NULL, 1),
(31, 75, 2, 40, 'G_ENABLED_IDPS - google\r\n__stripe_mid - 1bb7f6b3-5b53-4a3f-8bf5-f3e539c3158c\r\n__utma - 1.383421610.1499726625.1509290452.1509307129.5\r\n__distillery - ade6f6a_96a959bd-aa6f-4b69-97d0-a1e3e47d3583-3cb1f180e-2ad25cdbe958-129a\r\n_ga - GA1.2.383421610.1499726625\r\nintercom-id-r70azrgx - 847544b1-a9c7-424f-98fd-f3be4ab29f6f\r\nMCPopupClosed - yes\r\n_BEAMER_USER_ID_ZIYmLTyH2734 - 6f74b62e-0309-4642-9b35-f5dbae0f042f\r\nviewed_cookie_policy - yes\r\nci_session - ab4fq2dgo035qmvnvt2rf1k5p59ac5lv\r\n', '2018-09-16', NULL, 1),
(32, 84, 3, 300, 'ci_session - ubht9nb4tdcgbgbb60oaqnh7jqf133j6\r\n', '2018-09-17', NULL, 1),
(33, 70, 2, 40, 'ci_session - 9buu1u1io8airkm0j0r5u3cj0strarkr\r\n', '2018-09-28', NULL, 1),
(34, 95, 2, 40, 'ci_session - qho3q0jhj2th7rqj0qmjc4o756joj8n9\r\n', '2018-10-03', NULL, 1),
(37, 71, 6, 15, 'ci_session - 94204ed3031f6f96bd68d14736c56f3aeceadf66\r\n', '2018-10-17', NULL, 1),
(38, 32, 6, 15, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - c04e8544f4afdc1bcdfb18efe1968c0f2214e84c\r\n', '2018-10-18', NULL, 1),
(39, 71, 2, 40, 'ci_session - 11fe697007623594d0835ce27fa66de8e5cf3d11\r\n', '2018-10-22', NULL, 1),
(40, 108, 7, 5, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - a05d82ae0e3e78f9c9c60d9999865d912702a35e\r\n', '2018-10-27', NULL, 1),
(41, 111, 7, 5, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - dd74bbe30bd23e19ca96218d9a7443267fc51ed6\r\n', '2018-10-27', NULL, 1),
(42, 111, 7, 5, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - dd74bbe30bd23e19ca96218d9a7443267fc51ed6\r\n', '2018-10-27', NULL, 1),
(43, 70, 3, 130, 'ci_session - 965f15dd29e14b36bcaaae0b76e8123a64afa99a\r\n', '2018-10-27', NULL, 1),
(44, 113, 2, 50, 'ci_session - 9d08c570ed8aa8cc4a2b72afb72edafb2cea06e3\r\n', '2018-10-31', NULL, 1),
(45, 114, 3, 130, 'ci_session - f306776163d2d9438bfbdd842e92590e4e22e35f\r\n', '2018-11-07', NULL, 1),
(46, 76, 6, 20, 'G_ENABLED_IDPS - google\r\nPHPSESSID - 4ac6452eb57d127dd128b60573da734213b522fc\r\n_tccl_visitor - 1fca0feb-2530-4a12-b6dc-02733abd5c0b\r\nci_session - a967b65f99863c17e6bc3f1a5c6868a132cd4cc9\r\n', '2018-11-08', NULL, 1),
(47, 120, 6, 20, 'timezone - Asia/Dhaka\r\n_ga - GA1.2.22300726.1542145657\r\n_at_id_eig_hostgator_d5e1 - 14f2c0350686b168.1542145656.1.1542145656.1542145656.551.551.\r\nci_session - 0f287c2e65ec11614faecf8521212b0c1fbf4390\r\n', '2018-11-15', NULL, 1),
(48, 124, 2, 50, 'ci_session - df80b286c4b618b1b4079324a7e9ec811517581c\r\n', '2018-11-15', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plan`
--

CREATE TABLE `subscription_plan` (
  `id` int(11) NOT NULL,
  `plan_name` varchar(255) DEFAULT NULL,
  `plan_value` varchar(255) DEFAULT NULL,
  `plan_description` varchar(255) DEFAULT NULL,
  `expire_days` int(11) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` tinyint(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `subscription_plan`
--

INSERT INTO `subscription_plan` (`id`, `plan_name`, `plan_value`, `plan_description`, `expire_days`, `created_at`, `updated_at`, `status`) VALUES
(2, '1 Month Plan', '49.99', 'Monthly Trading Alerts Plan ', 30, '2018-06-09', '2018-10-31', 1),
(3, '3 Months Plan', '129.99', '3 Months Trading Alerts Plan', 90, '2018-06-10', '2018-10-27', 1),
(6, '1 Week Plan', '19.99', 'Trading Signals Weekly Plan', 7, '2018-09-18', '2018-10-31', 1),
(8, '6 Months', '219.99', '6 Months Trading Alerts Plan', 180, '2018-10-27', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `testimonial`
--

CREATE TABLE `testimonial` (
  `id` int(11) NOT NULL,
  `page_name` varchar(100) NOT NULL,
  `author` varchar(255) DEFAULT NULL,
  `description` text,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `testimonial`
--

INSERT INTO `testimonial` (`id`, `page_name`, `author`, `description`, `created_at`, `updated_at`, `status`) VALUES
(12, 'home', 'Tom', 'born2trading are awesome, the signal quality is really good. You have to try it yourself.', '2018-11-07', '2018-11-11', 1),
(13, 'about', 'John S.', 'Well, only what I can say , this guys know how to trade. ', '2018-11-07', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `payment_status` int(11) DEFAULT NULL,
  `payment_details` text,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `oauth_provider` varchar(100) NOT NULL,
  `oauth_uid` varchar(100) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(100) CHARACTER SET latin1 NOT NULL,
  `plan_id` int(11) DEFAULT '0',
  `plan_amount` int(11) DEFAULT NULL,
  `ip_address` varchar(50) CHARACTER SET latin1 NOT NULL,
  `location` varchar(100) NOT NULL,
  `status` varchar(2) NOT NULL,
  `user_status` int(11) DEFAULT '1',
  `block_reason` varchar(255) DEFAULT NULL,
  `payment_status` int(11) DEFAULT NULL,
  `payment_response` text,
  `payment_type` varchar(100) DEFAULT NULL,
  `upload_file` varchar(255) DEFAULT NULL,
  `expire_date` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `oauth_provider`, `oauth_uid`, `first_name`, `last_name`, `full_name`, `email`, `phone`, `username`, `password`, `plan_id`, `plan_amount`, `ip_address`, `location`, `status`, `user_status`, `block_reason`, `payment_status`, `payment_response`, `payment_type`, `upload_file`, `expire_date`, `created_at`, `updated_at`) VALUES
(58, '', '', 'saiful', 'islam', NULL, 'admin@gmail.com', '', 'admin', 'e10adc3949ba59abbe56e057f20f883e', 2, 30, '103.85.241.58', '', '0', 1, NULL, NULL, NULL, NULL, NULL, '2018-08-23', '2018-07-24 01:04:46', '0000-00-00 00:00:00'),
(70, '', '', 'John', 'Taylor', NULL, 'jtaylortrader@gmail.com', '+4487788990', 'jtaylortrader', '267057150e34eca5c6af39ec9b30864e', 3, 130, '189.149.52.157', 'Here you can add notes if you want', '1', 1, NULL, 1, 'ci_session - 965f15dd29e14b36bcaaae0b76e8123a64afa99a\r\n', NULL, 'thomas sk.png', '2019-01-25', '2018-10-27 10:27:35', '2018-11-11 10:22:51'),
(71, '', '', 'bolla', 'pera', NULL, 'bollapera@gmail.com', '+521 984555666777', 'wojtek', '2a9ff036cf2a25a4751793a93f0fc013', 2, 40, '189.150.197.181', '', '1', 1, NULL, 1, 'ci_session - 11fe697007623594d0835ce27fa66de8e5cf3d11\r\n', NULL, 'images.jpg', '2018-11-21', '2018-10-22 11:52:40', '2018-10-17 11:34:24'),
(84, '', '', 'Horizon', 'Market Traders', NULL, 'horizonmarkettraders@gmail.com', '', 'horizonmarkettraders', 'f8889a6b0b62aff4f973f8c22432f245', 3, 300, '187.150.219.202', '', '1', 1, NULL, 1, 'ci_session - ubht9nb4tdcgbgbb60oaqnh7jqf133j6\r\n', NULL, 'horizon.jpg', '2019-09-17', '2018-09-17 05:53:50', '2018-09-17 05:30:08'),
(126, '', '', 'John', 'Rendor', NULL, 'jrendor@as.com', '5076641234', '', 'f35ce74fb8f01202ba3a86c0956c4afd', 0, NULL, '206.53.195.75', '', '0', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2018-11-16 01:10:02', '0000-00-00 00:00:00'),
(119, '', '', 'lipan', 'dutta', NULL, 'lipan@technovicinity.com', '32132121', '', 'c3836c92caebf22f9c5408797edfb6ea', 0, NULL, '45.251.228.218', '', '1', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2018-11-14 03:11:18', '0000-00-00 00:00:00'),
(120, '', '', 'Mahmud', 'Babul', NULL, 'mh.developer.me@gmail.com', '1919892561', '', 'e10adc3949ba59abbe56e057f20f883e', 6, 20, '103.76.44.129', '', '1', 1, NULL, 1, 'timezone - Asia/Dhaka\r\n_ga - GA1.2.22300726.1542145657\r\n_at_id_eig_hostgator_d5e1 - 14f2c0350686b168.1542145656.1.1542145656.1542145656.551.551.\r\nci_session - 0f287c2e65ec11614faecf8521212b0c1fbf4390\r\n', NULL, NULL, '2018-11-22', '2018-11-15 04:25:46', '0000-00-00 00:00:00'),
(125, '', '', 'Thomas', 'Amigo', NULL, 'thomas.sk1511@gmail.com', '+447887788778', '', '267057150e34eca5c6af39ec9b30864e', 0, NULL, '189.150.166.5', '', '0', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2018-11-15 06:53:36', '0000-00-00 00:00:00'),
(123, '', '', 'Mariusz', 'Raczynski', NULL, 'gordonp2m@yahoo.co.uk', '+447450141085', '', 'c38ceefd380ff1e4ebff20c056f2c415', 0, NULL, '86.23.61.84', '', '1', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2018-11-14 10:34:21', '0000-00-00 00:00:00'),
(124, '', '', 'Lipan', 'Dutta', NULL, 'lipan.dutta@gmail.com', '32132121', '', '029db36a20d7a35c4cc93f6f9457f74c', 2, 50, '45.251.228.218', '', '1', 1, NULL, 1, 'ci_session - df80b286c4b618b1b4079324a7e9ec811517581c\r\n', NULL, NULL, '2018-12-15', '2018-11-15 04:29:04', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `user_signals`
--

CREATE TABLE `user_signals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `signal_id` varchar(100) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_signals`
--

INSERT INTO `user_signals` (`id`, `user_id`, `signal_id`, `created_at`, `updated_at`, `status`) VALUES
(31, 84, 'AUD/USD', '2018-09-17', NULL, 1),
(32, 84, 'EUR / JPY', '2018-09-17', NULL, 1),
(33, 84, 'FTSE 100 ', '2018-09-17', NULL, 1),
(34, 84, 'S&P 500', '2018-09-17', NULL, 1),
(35, 84, 'France 40', '2018-09-17', NULL, 1),
(36, 84, 'OIL Crude US', '2018-09-17', NULL, 1),
(37, 84, 'Germany 30 (DAX)', '2018-09-17', NULL, 1),
(38, 84, 'BitCoin', '2018-09-17', NULL, 1),
(39, 84, 'GBP/USD', '2018-09-17', NULL, 1),
(40, 84, 'GBP/JPY', '2018-09-17', NULL, 1),
(41, 84, 'AUD/JPY', '2018-09-17', NULL, 1),
(106, 32, 'AUD/USD', '2018-09-27', NULL, 1),
(107, 32, 'EUR/JPY', '2018-09-27', NULL, 1),
(108, 32, 'FTSE 100 ', '2018-09-27', NULL, 1),
(109, 32, 'S&P 500', '2018-09-27', NULL, 1),
(110, 32, 'France 40', '2018-09-27', NULL, 1),
(111, 32, 'OIL Crude US', '2018-09-27', NULL, 1),
(112, 32, 'Germany 30 (DAX)', '2018-09-27', NULL, 1),
(113, 32, 'BitCoin', '2018-09-27', NULL, 1),
(114, 32, 'GBP/USD', '2018-09-27', NULL, 1),
(115, 32, 'GBP/JPY', '2018-09-27', NULL, 1),
(116, 32, 'AUD/JPY', '2018-09-27', NULL, 1),
(117, 32, 'CHF/JPY', '2018-09-27', NULL, 1),
(118, 32, 'OIL Brent', '2018-09-27', NULL, 1),
(119, 32, 'USD/JPY', '2018-09-27', NULL, 1),
(134, 95, 'AUD/USD', '2018-10-03', NULL, 1),
(135, 95, 'EUR/JPY', '2018-10-03', NULL, 1),
(136, 95, 'FTSE 100 ', '2018-10-03', NULL, 1),
(137, 95, 'S&P 500', '2018-10-03', NULL, 1),
(138, 95, 'France 40', '2018-10-03', NULL, 1),
(139, 95, 'OIL Crude US', '2018-10-03', NULL, 1),
(140, 95, 'Germany 30 (DAX)', '2018-10-03', NULL, 1),
(141, 95, 'BitCoin', '2018-10-03', NULL, 1),
(142, 95, 'GBP/USD', '2018-10-03', NULL, 1),
(143, 95, 'GBP/JPY', '2018-10-03', NULL, 1),
(144, 95, 'AUD/JPY', '2018-10-03', NULL, 1),
(145, 95, 'CHF/JPY', '2018-10-03', NULL, 1),
(146, 95, 'OIL Brent', '2018-10-03', NULL, 1),
(147, 95, 'USD/JPY', '2018-10-03', NULL, 1),
(148, 95, 'Natural Gas', '2018-10-03', NULL, 1),
(180, 105, 'AUD/USD', '2018-10-17', NULL, 1),
(181, 105, 'EUR/JPY', '2018-10-17', NULL, 1),
(182, 105, 'FTSE 100 ', '2018-10-17', NULL, 1),
(183, 105, 'S&P 500', '2018-10-17', NULL, 1),
(184, 105, 'France 40', '2018-10-17', NULL, 1),
(185, 105, 'OIL Crude US', '2018-10-17', NULL, 1),
(186, 105, 'Germany 30 (DAX)', '2018-10-17', NULL, 1),
(187, 105, 'BitCoin', '2018-10-17', NULL, 1),
(188, 105, 'GBP/USD', '2018-10-17', NULL, 1),
(189, 105, 'GBP/JPY', '2018-10-17', NULL, 1),
(190, 105, 'AUD/JPY', '2018-10-17', NULL, 1),
(191, 105, 'CHF/JPY', '2018-10-17', NULL, 1),
(192, 105, 'OIL Brent', '2018-10-17', NULL, 1),
(193, 105, 'USD/JPY', '2018-10-17', NULL, 1),
(194, 105, 'Natural Gas', '2018-10-17', NULL, 1),
(195, 105, 'Coffee Arabica', '2018-10-17', NULL, 1),
(196, 105, 'NY Sugar No.11', '2018-10-17', NULL, 1),
(231, 71, 'AUD/USD', '2018-10-22', NULL, 1),
(232, 71, 'EUR/JPY', '2018-10-22', NULL, 1),
(233, 71, 'FTSE 100 ', '2018-10-22', NULL, 1),
(234, 71, 'S&P 500', '2018-10-22', NULL, 1),
(235, 71, 'France 40', '2018-10-22', NULL, 1),
(236, 71, 'OIL Crude US', '2018-10-22', NULL, 1),
(237, 71, 'Germany 30 (DAX)', '2018-10-22', NULL, 1),
(238, 71, 'BitCoin', '2018-10-22', NULL, 1),
(239, 71, 'GBP/USD', '2018-10-22', NULL, 1),
(240, 71, 'GBP/JPY', '2018-10-22', NULL, 1),
(241, 71, 'AUD/JPY', '2018-10-22', NULL, 1),
(242, 71, 'CHF/JPY', '2018-10-22', NULL, 1),
(243, 71, 'OIL Brent', '2018-10-22', NULL, 1),
(244, 71, 'USD/JPY', '2018-10-22', NULL, 1),
(245, 71, 'Natural Gas', '2018-10-22', NULL, 1),
(246, 71, 'Coffee Arabica', '2018-10-22', NULL, 1),
(247, 71, 'NY Sugar No.11', '2018-10-22', NULL, 1),
(248, 71, 'CAD/JPY', '2018-10-22', NULL, 1),
(267, 108, 'AUD/USD', '2018-10-27', NULL, 1),
(268, 108, 'EUR/JPY', '2018-10-27', NULL, 1),
(269, 108, 'FTSE 100 ', '2018-10-27', NULL, 1),
(270, 108, 'S&P 500', '2018-10-27', NULL, 1),
(271, 108, 'France 40', '2018-10-27', NULL, 1),
(272, 108, 'OIL Crude US', '2018-10-27', NULL, 1),
(273, 108, 'Germany 30 (DAX)', '2018-10-27', NULL, 1),
(274, 108, 'BitCoin', '2018-10-27', NULL, 1),
(275, 108, 'GBP/USD', '2018-10-27', NULL, 1),
(276, 108, 'GBP/JPY', '2018-10-27', NULL, 1),
(277, 108, 'AUD/JPY', '2018-10-27', NULL, 1),
(278, 108, 'CHF/JPY', '2018-10-27', NULL, 1),
(279, 108, 'USD/JPY', '2018-10-27', NULL, 1),
(280, 108, 'Natural Gas', '2018-10-27', NULL, 1),
(281, 108, 'Coffee Arabica', '2018-10-27', NULL, 1),
(282, 108, 'NY Sugar No.11', '2018-10-27', NULL, 1),
(283, 108, 'CAD/JPY', '2018-10-27', NULL, 1),
(320, 113, 'AUD/USD', '2018-10-31', NULL, 1),
(321, 113, 'EUR/JPY', '2018-10-31', NULL, 1),
(322, 113, 'FTSE 100 ', '2018-10-31', NULL, 1),
(323, 113, 'S&P 500', '2018-10-31', NULL, 1),
(324, 113, 'France 40', '2018-10-31', NULL, 1),
(325, 113, 'OIL Crude US', '2018-10-31', NULL, 1),
(326, 113, 'Germany 30 (DAX)', '2018-10-31', NULL, 1),
(327, 113, 'BitCoin', '2018-10-31', NULL, 1),
(328, 113, 'GBP/USD', '2018-10-31', NULL, 1),
(329, 113, 'GBP/JPY', '2018-10-31', NULL, 1),
(330, 113, 'AUD/JPY', '2018-10-31', NULL, 1),
(331, 113, 'CHF/JPY', '2018-10-31', NULL, 1),
(332, 113, 'OIL Brent', '2018-10-31', NULL, 1),
(333, 113, 'USD/JPY', '2018-10-31', NULL, 1),
(334, 113, 'Natural Gas', '2018-10-31', NULL, 1),
(335, 113, 'Coffee Arabica', '2018-10-31', NULL, 1),
(336, 113, 'NY Sugar No.11', '2018-10-31', NULL, 1),
(337, 113, 'CAD/JPY', '2018-10-31', NULL, 1),
(338, 113, 'Gold', '2018-10-31', NULL, 1),
(377, 114, 'AUD/USD', '2018-11-07', NULL, 1),
(378, 114, 'EUR/JPY', '2018-11-07', NULL, 1),
(379, 114, 'FTSE 100 ', '2018-11-07', NULL, 1),
(380, 114, 'S&P 500', '2018-11-07', NULL, 1),
(381, 114, 'France 40', '2018-11-07', NULL, 1),
(382, 114, 'OIL Crude US', '2018-11-07', NULL, 1),
(383, 114, 'Germany 30 (DAX)', '2018-11-07', NULL, 1),
(384, 114, 'BitCoin', '2018-11-07', NULL, 1),
(385, 114, 'GBP/USD', '2018-11-07', NULL, 1),
(386, 114, 'GBP/JPY', '2018-11-07', NULL, 1),
(387, 114, 'AUD/JPY', '2018-11-07', NULL, 1),
(388, 114, 'CHF/JPY', '2018-11-07', NULL, 1),
(389, 114, 'OIL Brent', '2018-11-07', NULL, 1),
(390, 114, 'USD/JPY', '2018-11-07', NULL, 1),
(391, 114, 'Natural Gas', '2018-11-07', NULL, 1),
(392, 114, 'Coffee Arabica', '2018-11-07', NULL, 1),
(393, 114, 'NY Sugar No.11', '2018-11-07', NULL, 1),
(394, 114, 'CAD/JPY', '2018-11-07', NULL, 1),
(395, 114, 'Gold', '2018-11-07', NULL, 1),
(396, 114, 'NZD/USD', '2018-11-07', NULL, 1),
(417, 76, 'AUD/USD', '2018-11-08', NULL, 1),
(418, 76, 'EUR/JPY', '2018-11-08', NULL, 1),
(419, 76, 'FTSE 100 ', '2018-11-08', NULL, 1),
(420, 76, 'S&P 500', '2018-11-08', NULL, 1),
(421, 76, 'France 40', '2018-11-08', NULL, 1),
(422, 76, 'OIL Crude US', '2018-11-08', NULL, 1),
(423, 76, 'Germany 30 (DAX)', '2018-11-08', NULL, 1),
(424, 76, 'BitCoin', '2018-11-08', NULL, 1),
(425, 76, 'GBP/USD', '2018-11-08', NULL, 1),
(426, 76, 'GBP/JPY', '2018-11-08', NULL, 1),
(427, 76, 'AUD/JPY', '2018-11-08', NULL, 1),
(428, 76, 'CHF/JPY', '2018-11-08', NULL, 1),
(429, 76, 'OIL Brent', '2018-11-08', NULL, 1),
(430, 76, 'USD/JPY', '2018-11-08', NULL, 1),
(431, 76, 'Natural Gas', '2018-11-08', NULL, 1),
(432, 76, 'Coffee Arabica', '2018-11-08', NULL, 1),
(433, 76, 'NY Sugar No.11', '2018-11-08', NULL, 1),
(434, 76, 'CAD/JPY', '2018-11-08', NULL, 1),
(435, 76, 'Gold', '2018-11-08', NULL, 1),
(436, 76, 'NZD/USD', '2018-11-08', NULL, 1),
(480, 70, 'AUD/USD', '2018-11-14', NULL, 1),
(481, 70, 'AUD/JPN', '2018-11-14', NULL, 1),
(482, 70, 'AUD/NZD', '2018-11-14', NULL, 1),
(483, 70, 'AUD/CAD', '2018-11-14', NULL, 1),
(484, 70, 'AUD/CHF', '2018-11-14', NULL, 1),
(485, 70, 'AUD/GBP', '2018-11-14', NULL, 1),
(486, 70, 'AUD/EUR', '2018-11-14', NULL, 1),
(487, 70, 'CAD/JPY', '2018-11-14', NULL, 1),
(488, 70, 'CAD/CHF', '2018-11-14', NULL, 1),
(489, 70, 'EUR/USD', '2018-11-14', NULL, 1),
(490, 70, 'EUR/GBP', '2018-11-14', NULL, 1),
(491, 70, 'EUR/JPY', '2018-11-14', NULL, 1),
(492, 70, 'EUR/CHF', '2018-11-14', NULL, 1),
(493, 70, 'EUR/CAD', '2018-11-14', NULL, 1),
(494, 70, 'EUR/ZAR', '2018-11-14', NULL, 1),
(495, 70, 'EUR/SGD', '2018-11-14', NULL, 1),
(496, 70, 'GBP/USD', '2018-11-14', NULL, 1),
(497, 70, 'GBP/EUR', '2018-11-14', NULL, 1),
(498, 70, 'GBP/JPY', '2018-11-14', NULL, 1),
(499, 70, 'GBP/CAD', '2018-11-14', NULL, 1),
(500, 70, 'GBP/CHF', '2018-11-14', NULL, 1),
(501, 70, 'GBP/ZAR', '2018-11-14', NULL, 1),
(502, 70, 'GBP/SGD', '2018-11-14', NULL, 1),
(503, 70, 'NZD/USD', '2018-11-14', NULL, 1),
(504, 70, 'NZD/JPY', '2018-11-14', NULL, 1),
(505, 70, 'NZD/CAD', '2018-11-14', NULL, 1),
(506, 70, 'NZD/EUR', '2018-11-14', NULL, 1),
(507, 70, 'Coffee New York Arabica', '2018-11-14', NULL, 1),
(508, 70, 'Natural Gas', '2018-11-14', NULL, 1),
(509, 70, 'Oil Us Crude WTI', '2018-11-14', NULL, 1),
(510, 70, 'Oil Brent Crude', '2018-11-14', NULL, 1),
(511, 70, 'Sugar New York No.5', '2018-11-14', NULL, 1),
(512, 70, 'Gold', '2018-11-14', NULL, 1),
(513, 70, 'Silver', '2018-11-14', NULL, 1),
(514, 70, 'France 40', '2018-11-14', NULL, 1),
(515, 70, 'FTSE 100', '2018-11-14', NULL, 1),
(516, 70, 'Germany 30 DAX', '2018-11-14', NULL, 1),
(517, 70, 'Italy 40', '2018-11-14', NULL, 1),
(518, 70, 'EU Stocks 50', '2018-11-14', NULL, 1),
(519, 70, 'Russell 2000', '2018-11-14', NULL, 1),
(520, 70, 'US Tech 100 NASDAQ', '2018-11-14', NULL, 1),
(521, 70, 'S&P 500', '2018-11-14', NULL, 1),
(522, 70, 'Wall Street DOW', '2018-11-14', NULL, 1),
(523, 120, 'AUD/USD', '2018-11-15', NULL, 1),
(524, 120, 'AUD/JPN', '2018-11-15', NULL, 1),
(525, 120, 'AUD/NZD', '2018-11-15', NULL, 1),
(526, 120, 'AUD/CAD', '2018-11-15', NULL, 1),
(527, 120, 'AUD/CHF', '2018-11-15', NULL, 1),
(528, 120, 'AUD/GBP', '2018-11-15', NULL, 1),
(529, 120, 'AUD/EUR', '2018-11-15', NULL, 1),
(530, 120, 'CAD/JPY', '2018-11-15', NULL, 1),
(531, 120, 'CAD/CHF', '2018-11-15', NULL, 1),
(532, 120, 'EUR/USD', '2018-11-15', NULL, 1),
(533, 120, 'EUR/GBP', '2018-11-15', NULL, 1),
(534, 120, 'EUR/JPY', '2018-11-15', NULL, 1),
(535, 120, 'EUR/CHF', '2018-11-15', NULL, 1),
(536, 120, 'EUR/CAD', '2018-11-15', NULL, 1),
(537, 120, 'EUR/ZAR', '2018-11-15', NULL, 1),
(538, 120, 'EUR/SGD', '2018-11-15', NULL, 1),
(539, 120, 'GBP/USD', '2018-11-15', NULL, 1),
(540, 120, 'GBP/EUR', '2018-11-15', NULL, 1),
(541, 120, 'GBP/JPY', '2018-11-15', NULL, 1),
(542, 120, 'GBP/CAD', '2018-11-15', NULL, 1),
(543, 120, 'GBP/CHF', '2018-11-15', NULL, 1),
(544, 120, 'GBP/ZAR', '2018-11-15', NULL, 1),
(545, 120, 'GBP/SGD', '2018-11-15', NULL, 1),
(546, 120, 'NZD/USD', '2018-11-15', NULL, 1),
(547, 120, 'NZD/JPY', '2018-11-15', NULL, 1),
(548, 120, 'NZD/CAD', '2018-11-15', NULL, 1),
(549, 120, 'NZD/EUR', '2018-11-15', NULL, 1),
(550, 120, 'Coffee New York Arabica', '2018-11-15', NULL, 1),
(551, 120, 'Natural Gas', '2018-11-15', NULL, 1),
(552, 120, 'Oil Us Crude WTI', '2018-11-15', NULL, 1),
(553, 120, 'Oil Brent Crude', '2018-11-15', NULL, 1),
(554, 120, 'Sugar New York No.5', '2018-11-15', NULL, 1),
(555, 120, 'Gold', '2018-11-15', NULL, 1),
(556, 120, 'Silver', '2018-11-15', NULL, 1),
(557, 120, 'France 40', '2018-11-15', NULL, 1),
(558, 120, 'FTSE 100', '2018-11-15', NULL, 1),
(559, 120, 'Germany 30 DAX', '2018-11-15', NULL, 1),
(560, 120, 'Italy 40', '2018-11-15', NULL, 1),
(561, 120, 'EU Stocks 50', '2018-11-15', NULL, 1),
(562, 120, 'Russell 2000', '2018-11-15', NULL, 1),
(563, 120, 'US Tech 100 NASDAQ', '2018-11-15', NULL, 1),
(564, 120, 'S&P 500', '2018-11-15', NULL, 1),
(565, 120, 'Wall Street DOW', '2018-11-15', NULL, 1),
(566, 124, 'AUD/USD', '2018-11-15', NULL, 1),
(567, 124, 'AUD/JPN', '2018-11-15', NULL, 1),
(568, 124, 'AUD/NZD', '2018-11-15', NULL, 1),
(569, 124, 'AUD/CAD', '2018-11-15', NULL, 1),
(570, 124, 'AUD/CHF', '2018-11-15', NULL, 1),
(571, 124, 'AUD/GBP', '2018-11-15', NULL, 1),
(572, 124, 'AUD/EUR', '2018-11-15', NULL, 1),
(573, 124, 'CAD/JPY', '2018-11-15', NULL, 1),
(574, 124, 'CAD/CHF', '2018-11-15', NULL, 1),
(575, 124, 'EUR/USD', '2018-11-15', NULL, 1),
(576, 124, 'EUR/GBP', '2018-11-15', NULL, 1),
(577, 124, 'EUR/JPY', '2018-11-15', NULL, 1),
(578, 124, 'EUR/CHF', '2018-11-15', NULL, 1),
(579, 124, 'EUR/CAD', '2018-11-15', NULL, 1),
(580, 124, 'EUR/ZAR', '2018-11-15', NULL, 1),
(581, 124, 'EUR/SGD', '2018-11-15', NULL, 1),
(582, 124, 'GBP/USD', '2018-11-15', NULL, 1),
(583, 124, 'GBP/EUR', '2018-11-15', NULL, 1),
(584, 124, 'GBP/JPY', '2018-11-15', NULL, 1),
(585, 124, 'GBP/CAD', '2018-11-15', NULL, 1),
(586, 124, 'GBP/CHF', '2018-11-15', NULL, 1),
(587, 124, 'GBP/ZAR', '2018-11-15', NULL, 1),
(588, 124, 'GBP/SGD', '2018-11-15', NULL, 1),
(589, 124, 'NZD/USD', '2018-11-15', NULL, 1),
(590, 124, 'NZD/JPY', '2018-11-15', NULL, 1),
(591, 124, 'NZD/CAD', '2018-11-15', NULL, 1),
(592, 124, 'NZD/EUR', '2018-11-15', NULL, 1),
(593, 124, 'Coffee New York Arabica', '2018-11-15', NULL, 1),
(594, 124, 'Natural Gas', '2018-11-15', NULL, 1),
(595, 124, 'Oil Us Crude WTI', '2018-11-15', NULL, 1),
(596, 124, 'Oil Brent Crude', '2018-11-15', NULL, 1),
(597, 124, 'Sugar New York No.5', '2018-11-15', NULL, 1),
(598, 124, 'Gold', '2018-11-15', NULL, 1),
(599, 124, 'Silver', '2018-11-15', NULL, 1),
(600, 124, 'France 40', '2018-11-15', NULL, 1),
(601, 124, 'FTSE 100', '2018-11-15', NULL, 1),
(602, 124, 'Germany 30 DAX', '2018-11-15', NULL, 1),
(603, 124, 'Italy 40', '2018-11-15', NULL, 1),
(604, 124, 'EU Stocks 50', '2018-11-15', NULL, 1),
(605, 124, 'Russell 2000', '2018-11-15', NULL, 1),
(606, 124, 'US Tech 100 NASDAQ', '2018-11-15', NULL, 1),
(607, 124, 'S&P 500', '2018-11-15', NULL, 1),
(608, 124, 'Wall Street DOW', '2018-11-15', NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `billing_address`
--
ALTER TABLE `billing_address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_pages`
--
ALTER TABLE `cms_pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `currency`
--
ALTER TABLE `currency`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manage_broker_accounts`
--
ALTER TABLE `manage_broker_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paypal_settings`
--
ALTER TABLE `paypal_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signals`
--
ALTER TABLE `signals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscription_data`
--
ALTER TABLE `subscription_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscription_plan`
--
ALTER TABLE `subscription_plan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_signals`
--
ALTER TABLE `user_signals`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `billing_address`
--
ALTER TABLE `billing_address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `cms_pages`
--
ALTER TABLE `cms_pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `currency`
--
ALTER TABLE `currency`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `manage_broker_accounts`
--
ALTER TABLE `manage_broker_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `paypal_settings`
--
ALTER TABLE `paypal_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `signals`
--
ALTER TABLE `signals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `subscription_data`
--
ALTER TABLE `subscription_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `subscription_plan`
--
ALTER TABLE `subscription_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `user_signals`
--
ALTER TABLE `user_signals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=609;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
