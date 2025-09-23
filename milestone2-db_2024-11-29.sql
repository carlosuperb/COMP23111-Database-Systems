-- phpMyAdmin SQL Dump
-- version 4.4.15.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 29, 2024 at 10:17 PM
-- Server version: 5.5.46
-- PHP Version: 5.4.45

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `milestone2`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Customer_ID` int(11) NOT NULL,
  `First_Name` varchar(50) NOT NULL,
  `Last_Name` varchar(50) NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `Order_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_driver`
--

CREATE TABLE `delivery_driver` (
  `Employee_ID` int(11) NOT NULL,
  `Driving_License_Number` varchar(17) NOT NULL,
  `Allocated_Vehicle` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `Department_ID` int(3) NOT NULL,
  `Department_Name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`Department_ID`, `Department_Name`) VALUES
(1, 'Operations'),
(2, 'Marketing'),
(3, 'Executive'),
(4, 'Technology'),
(5, 'Finance');

-- --------------------------------------------------------

--
-- Table structure for table `department_office`
--

CREATE TABLE `department_office` (
  `Department_ID` int(11) NOT NULL,
  `Office_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `department_office`
--

INSERT INTO `department_office` (`Department_ID`, `Office_ID`) VALUES
(1, 1),
(1, 2),
(2, 3),
(4, 3),
(5, 3),
(1, 4),
(1, 5),
(1, 6),
(2, 7),
(3, 7),
(4, 7),
(5, 7),
(1, 8),
(2, 9),
(4, 9);

-- --------------------------------------------------------

--
-- Table structure for table `distribution_centre`
--

CREATE TABLE `distribution_centre` (
  `Office_ID` int(11) NOT NULL,
  `Product_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `emergency_contact`
--

CREATE TABLE `emergency_contact` (
  `Employee_ID` int(11) NOT NULL,
  `Emergency_Name` varchar(100) DEFAULT NULL,
  `Relationship` varchar(20) DEFAULT NULL,
  `Phone_Number` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `emergency_contact`
--

INSERT INTO `emergency_contact` (`Employee_ID`, `Emergency_Name`, `Relationship`, `Phone_Number`) VALUES
(1111111, 'Darth Vader', '', ''),
(1221265, 'Jiaxing', 'Girlfriend', '07070 997812'),
(1221452, 'Ella Huygen', NULL, '07527 612710'),
(1221709, 'Aigneis Mollatt', 'Husband', '07136 161512'),
(1221792, 'Jerri Allan', 'Husband', NULL),
(1221832, 'Brantley Zanetti', NULL, '07889 556088'),
(1221908, 'Adoree Tomkies', 'Boyfriend', '07083 955300'),
(11123211, 'Stanislas Tunnow', 'Wife', '07208 300969'),
(11214682, 'Pittem Kare', 'Wife', NULL),
(11223214, 'Agosto Hoggan', 'Boyfriend', '07760 801643'),
(11224403, NULL, 'Civil Partner', '07279 090043'),
(11226496, NULL, 'Boyfriend', '07786 830672'),
(11229804, 'Karlens Kilfether', NULL, '07770 850 516'),
(12110062, 'Briant Tall', 'Girlfriend', ''),
(12111088, NULL, NULL, '07776 617476'),
(12111522, 'Isador Struttman', 'Girlfriend', '07228 700712'),
(12112639, 'Stanly Grindell', 'Wife', '07325 756690'),
(12112712, 'Elsworth Roskruge', 'Wife', '07301 166168'),
(12112750, 'Jone Phelp', 'Wife', '07727 912036'),
(12113642, 'Jaynell Sprey', 'Girlfriend', '07997 333416'),
(12113666, NULL, 'Civil Partner', '07749 087584'),
(12116288, 'Zeke Vennings', 'Wife', '07647 152752'),
(12116601, 'Illa O''Hanley', 'Husband', '07632 770322'),
(12118412, 'Chrysa Stodd', 'Husband', '07196 158363'),
(12211065, 'Vittorio Deacock', 'Father', '07635 422929'),
(12211197, 'Mitchell Slessar', 'Wife', '07217 353647'),
(12211317, NULL, 'Wife', '07764 434396'),
(12211356, 'Elmer Viccars', NULL, '07734 615318'),
(12211384, NULL, 'Mother', '07831 106222'),
(12211435, 'Hobey Couchman', NULL, '07765 987470'),
(12211587, 'Saudra Cuthbertson', NULL, '07280 447664'),
(12211691, NULL, 'Civil Partner', '07586 267442'),
(12211861, 'Vernice Perrycost', 'Mother', '07705 656653'),
(12212092, NULL, NULL, NULL),
(12212102, 'Cory Ioselevich', 'Civil Partner', NULL),
(12212104, NULL, NULL, '07521 164356'),
(12212133, 'Annmaria McMorran', 'Father', '07995 987135'),
(12212155, NULL, 'Husband', NULL),
(12212183, NULL, 'Husband', '07792 581415'),
(12212299, 'Wells Zemler', NULL, '07851 839533'),
(12212488, 'Gardner Brastead', 'Husband', '07256 179974'),
(12212691, 'Cullan Mollitt', NULL, '07691 319082'),
(12212751, 'Rosalynd Robet', 'Civil Partner', '07295 498242'),
(12212803, 'Nataniel Denman', 'Boyfriend', '07551 879062'),
(12212831, 'Alica Smewings', 'Mother', NULL),
(12212901, 'Veda Mapson', 'Wife', NULL),
(12212982, 'Patricio Speechly', 'Civil Partner', '07817 587038'),
(12212991, 'Bob Polin', 'Boyfriend', '07684 634429'),
(12213124, 'Mellisa Warriner', NULL, '07624 054614'),
(12213338, 'Erasmus Franchyonok', NULL, '07046 104357'),
(12213491, 'Arlene de Castelain', 'Mother', '07369 082498'),
(12213598, 'Marjy Widdison', NULL, NULL),
(12213724, 'Kimbra Forman', 'Wife', NULL),
(12213809, 'Cody Trymme', 'Girlfriend', '07148 668953'),
(12213841, 'Dory Skynner', 'Boyfriend', '07641 909987'),
(12213973, 'Esteban McDill', 'Civil Partner', '07812 005920'),
(12213974, 'Nikolai Agiolfinger', 'Girlfriend', '07169 431350'),
(12213983, 'Reamonn Daleman', NULL, '07866 713818'),
(12214007, 'Michel Archanbault', NULL, NULL),
(12214028, 'Malory Garrals', 'Father', '07383 324090'),
(12214048, 'Bryanty Janjusevic', 'Boyfriend', '07167 846379'),
(12214105, 'Amii De Simone', 'Boyfriend', '07735 915033'),
(12214121, 'Gaylor McMurray', 'Boyfriend', '07092 071016'),
(12214152, 'Marcus Demkowicz', 'Father', NULL),
(12214303, NULL, 'Wife', '07951 197373'),
(12214418, NULL, 'Civil Partner', '07040 348788'),
(12214573, 'Liliane Spirit', 'Girlfriend', '07180 069610'),
(12214750, 'Bonnee Parade', 'Boyfriend', '07150 674848'),
(12214822, 'Orran Dummigan', 'Father', '07769 506815'),
(12215160, NULL, 'Father', NULL),
(12215254, 'Hussein Gurg', 'Husband', '07657 688119'),
(12215263, NULL, 'Boyfriend', '07528 372445'),
(12215349, 'Bendicty Jenney', NULL, '07335 479379'),
(12215479, NULL, 'Wife', '07866 056882'),
(12215484, 'Aurel Byles', 'Mother', '07371 440337'),
(12215504, 'Powell Haszard', 'Wife', '07843 627553'),
(12215537, NULL, 'Girlfriend', '07925 226446'),
(12215562, 'Riannon Hedgeley', 'Girlfriend', '07416 475697'),
(12215594, NULL, 'Boyfriend', '07140 397605'),
(12215734, 'Quillan Cotelard', NULL, '07402 789089'),
(12215785, 'Brose Bewsey', 'Civil Partner', '07551 210971'),
(12215805, NULL, 'Boyfriend', NULL),
(12215877, 'Beltran Blunkett', NULL, '07615 215737'),
(12215968, 'Selena Gilliat', 'Girlfriend', '07459 397115'),
(12216093, 'Donalt Volcker', NULL, '07558 160444'),
(12216138, 'Hilliary Cullingford', NULL, '07663 787888'),
(12216285, 'Worth Dearn', 'Husband', '07104 872801'),
(12216342, NULL, 'Mother', '07038 288225'),
(12217046, 'Marrilee Gainsford', 'Father', '07838 245506'),
(12217234, 'Judi Scanlon', 'Civil Partner', '07764 252550'),
(12217291, 'Hebert Learmond', 'Husband', '07730 757373'),
(12217385, 'Roma Getcliff', 'Husband', '07770 964810'),
(12217466, 'Rog Redman', 'Wife', '07596 559644'),
(12217623, 'Cal Maybey', 'Civil Partner', '07126 482408'),
(12217795, 'Angy Recke', 'Mother', '07027 376702'),
(12217867, 'Dorise Rait', 'Father', '07004 169110'),
(12217876, 'Ole Habard', 'Father', '07385 115626'),
(12218012, NULL, NULL, '07571 099273'),
(12218053, 'Pierrette Renvoise', 'Wife', NULL),
(12218242, 'Frazier Lob', 'Boyfriend', '07803 263257'),
(12218688, 'Katie Pryor', NULL, '07663 548014'),
(12218788, 'Elonore Hair', 'Father', '07428 928875'),
(12218834, 'Humfrey Easbie', 'Father', NULL),
(12218854, 'Susan Steeples', 'Girlfriend', '07134 753781'),
(12218878, 'Melissa Lerer', 'Boyfriend', NULL),
(12218960, 'Carmine Stickel', 'Boyfriend', NULL),
(12219024, 'Kelley Porrett', 'Husband', '07333 032436'),
(12219175, 'Andrej Ratke', NULL, '07715 401737'),
(12219204, 'Tisha Wycliff', 'Civil Partner', NULL),
(12219325, NULL, NULL, NULL),
(12219474, NULL, 'Civil Partner', '07773 365110'),
(12219510, 'Francine Marzello', 'Father', '07244 052918'),
(12219550, 'Arvy Covely', 'Girlfriend', '07146 735902'),
(12219584, 'Melesa Raoult', 'Father', '07920 910745'),
(12219595, 'Claus Starking', NULL, '07947 350202'),
(12219646, 'Louie Dommett', NULL, NULL),
(12219701, 'Jordanna Buxsey', 'Mother', '07756 130401'),
(12219779, 'Gloriana Huckell', NULL, '07502 956122'),
(12311037, 'Leora Brownstein', 'Girlfriend', '07681 639640'),
(12311055, 'Raymond Palatini', 'Husband', NULL),
(12311153, 'Quintus Battelle', 'Husband', '07478 793423'),
(12311581, NULL, 'Husband', NULL),
(12311667, NULL, 'Mother', NULL),
(12311703, 'Sansone Majury', 'Wife', '07750 314774'),
(12312622, 'Tedd Elcott', 'Husband', '07929 076995'),
(12312658, 'Orsola Philip', NULL, '07476 651024'),
(12312661, 'Barclay Whitehall', 'Girlfriend', '07935 195747'),
(12312718, 'Adiana Calveley', NULL, '07013 385409'),
(12313264, NULL, NULL, '07518 048416'),
(12313366, NULL, 'Boyfriend', NULL),
(12313725, 'Gilbertina Glaisner', 'Girlfriend', '07482 265277'),
(12313980, 'Cale Aspital', NULL, '07150 096722'),
(12314042, NULL, 'Mother', NULL),
(12314327, 'Rice Skentelbury', 'Father', '07208 447376'),
(12314528, NULL, 'Wife', '07870 741081'),
(12314667, NULL, NULL, NULL),
(12315187, 'Keane Ales0', 'Civil Partner', '07707 013055'),
(12315752, 'Natasha Santoro', NULL, '07084 119115'),
(12315825, 'Geordie Lyall', 'Girlfriend', '07306 693225'),
(12315928, 'Derrek Gladdin', 'Civil Partner', '07860 628735'),
(12316053, NULL, 'Mother', '07794 304300'),
(12316237, 'Isidor Hillan', NULL, '07722 676666'),
(12316925, 'Cyrill Ismirnioglou', 'Husband', '07841 597997'),
(12317808, 'Abbe Needs', 'Wife', NULL),
(12317934, 'Gloria Highwood', 'Boyfriend', '07196 818911'),
(12318662, 'Afton Walden', NULL, '07039 917113'),
(12319513, 'Bettina Evanson', 'Girlfriend', '07334 622208'),
(12319914, 'Shaine Olsson', NULL, '07512 967997'),
(13110482, 'Hayward Norley', 'Mother', '07832 036596'),
(13111738, NULL, 'Boyfriend', '07862 622159'),
(13117262, 'Marylynne Jonsson', 'Mother', '07437 831717'),
(13211973, 'Kienan Killeley', 'Father', NULL),
(13212738, 'Jenica McGrudder', 'Girlfriend', '07963 860510'),
(14111094, NULL, 'Husband', '07183 143586'),
(14113626, 'Tabbie Gilphillan', NULL, '07678 551130'),
(14118236, NULL, 'Boyfriend', NULL),
(14119372, 'Doria Johanchon', 'Civil Partner', '07036 960338'),
(14212158, 'Minda Ferrillo', 'Mother', '07056 710360'),
(14213503, 'Aluin Humbell', 'Mother', NULL),
(14216011, NULL, 'Mother', '07532 858225'),
(14216103, 'Dacey Chasmoor', 'Mother', '07780 371203'),
(14218309, 'Brianna Harlock', 'Husband', '07181 235352'),
(14219116, NULL, 'Girlfriend', '07527 844139'),
(14311409, 'Viola Ferrario', 'Girlfriend', '07717 776894'),
(14311984, 'Dmitri Cranna', 'Husband', NULL),
(14312012, 'Elita Pohls', 'Civil Partner', NULL),
(14312778, 'Fernande Struthers', 'Father', '07699 818669'),
(14315369, 'Danette Costi', NULL, '07997 748914'),
(14316158, 'Denny Nicolson', 'Wife', '07123 801554'),
(14316558, 'Daria Menichillo', NULL, '07373 825339'),
(14319195, 'Natalina Ollis', NULL, NULL),
(14319749, NULL, 'Mother', NULL),
(14319953, 'Calypso Mapston', NULL, '07608 461696'),
(15111844, 'Artemus Gile', 'Wife', '07077 101937'),
(15112846, 'Livvy Shingles', 'Wife', NULL),
(15113827, 'Kassi Flay', 'Father', '07204 608582'),
(15114920, NULL, NULL, NULL),
(15118902, 'Tull North', NULL, '07082 174879'),
(15119246, 'Brigitta Greep', NULL, '07079 952137'),
(15119273, 'Ronda Mabley', 'Wife', '07342 424970'),
(15210019, 'Jeramey Czadla', 'Girlfriend', '07360 969163'),
(15211173, NULL, 'Father', NULL),
(15212726, NULL, 'Girlfriend', '07933 924971'),
(15214928, 'Rosabel Rosell', 'Girlfriend', '07949 698940'),
(15218274, 'Tremayne Mumford', 'Girlfriend', '07070 829323'),
(15310538, NULL, 'Mother', '07654 711451'),
(15311928, NULL, 'Husband', NULL),
(15311947, 'Burnard Yosifov', 'Girlfriend', '07231 488090'),
(15314926, 'Marlin Knight', 'Civil Partner', '07326 647976'),
(15413482, 'Nerissa Maisey', 'Wife', '07740 330980'),
(15413871, 'Letitia Normabell', 'Mother', '07295 892245'),
(15419183, 'Fayth Bazylets', 'Girlfriend', NULL),
(15419236, 'Emiline McEnhill', NULL, '07952 777488'),
(15419427, 'Letitia Normabell', 'Mother', '07295 892245'),
(15512916, 'Isidora Hanster', NULL, '07736 429556'),
(15518273, NULL, 'Wife', '07043 095609'),
(15518274, 'Tobor', '', ''),
(15518276, 'Marylynne Jonsson', '', '07437 831717');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `Employee_ID` int(11) NOT NULL,
  `Employee_Name` varchar(100) NOT NULL,
  `Position` varchar(100) NOT NULL,
  `Department_ID` int(3) NOT NULL,
  `Office_ID` int(3) NOT NULL,
  `Salary` decimal(10,2) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Date_of_Birth` date NOT NULL,
  `Home_Address` varchar(255) NOT NULL,
  `Hired_Date` date NOT NULL,
  `Contract_Type` varchar(20) NOT NULL,
  `National_Insurance_Number` varchar(9) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=15518277 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`Employee_ID`, `Employee_Name`, `Position`, `Department_ID`, `Office_ID`, `Salary`, `Email`, `Date_of_Birth`, `Home_Address`, `Hired_Date`, `Contract_Type`, `National_Insurance_Number`, `password`) VALUES
(1111111, 'Cong Wan', 'CEO', 3, 1, '1198.15', 'cong.wan@student.manchester.ac.uk', '2002-10-06', 'Earth Solar System Galaxy', '2024-11-11', 'Full-Time', 'CW0000000', '$2y$10$7f31c0ce719f7d5527817OnDUbaC6Z.rdvSK02dp0DbCuC/6mTi32'),
(1221265, 'Carlos', 'Full Stack Developer', 4, 7, '25416.00', 'carlosuperb@outlook.com', '2002-10-06', '661 Gale Road', '2015-02-15', 'Part-Time', 'CW0000001', '$2y$10$7f31c0ce719f7d5527817OnDUbaC6Z.rdvSK02dp0DbCuC/6mTi32'),
(1221452, 'Harriott Pinn', 'Factory Worker', 1, 8, '29230.00', 'Harriott.Pinn@kilburnazon.com', '2009-05-28', '94695 Oak Valley Drive', '2015-05-04', 'Full-Time', 'SB900295A', '$2y$10$e64a20d07baa4b6465699u/WsBV1OQX6EvU/Y1WNGY9a4ZuPe1xz6'),
(1221709, 'Emmey Hirtz', 'Factory Worker', 1, 6, '27263.00', 'Emmey.Hirtz@kilburnazon.com', '2005-11-30', '2 Sunfield Parkway', '2020-07-31', 'Full-Time', 'GV786046B', '$2y$10$9c7cbc448f0b149326545uw4gKfw5lkZyWylkfqhErmQ9MvPBog2i'),
(1221792, 'Gregg Schiell', 'Factory Worker', 1, 8, '25773.00', 'Gregg.Schiell@kilburnazon.com', '1978-10-02', '4 Bay Street', '2023-10-10', 'Full-Time', 'FD270800C', '$2y$10$035f96dbfe7cea3b532b3ebsKqW2nq4kIC3fM9PH5VD1oTBnpalNe'),
(1221832, 'Cristin Loudian', 'Factory Worker', 1, 1, '29058.00', 'Cristin.Loudian@kilburnazon.com', '1989-06-18', '86 Fairview Drive', '2016-04-27', 'Full-Time', 'OM263026A', '$2y$10$b458fc0f786a24c07b066OiB7qJuDJhZa4zcWZi0zAlwhpsGNCFym'),
(1221908, 'Lock McCurrie', 'Factory Worker', 1, 6, '26375.00', 'Lock.McCurrie@kilburnazon.com', '2004-07-21', '25218 Eastlawn Terrace', '2022-07-19', 'Full-Time', 'PU212720A', '$2y$10$c8e8551c6e5280a09be69uwdHUDpiNiW99Z/Q8S.GsqMBJZeblPbe'),
(11123211, 'Elon Bazos', 'CEO', 3, 7, '0.00', 'Elon.Bazos@kilburnazon.com', '1974-04-12', '534 Moulton Avenue', '2014-02-15', 'Full-Time', 'RE885173B', '$2y$10$0b0ef48b45a596b2bb81cuasDJgLCxQDF6ahakDDmLNlxWIWBvxVa'),
(11214682, 'Jarvis Kare', 'PA', 3, 7, '75000.00', 'Jarvis.Kare@kilburnazon.com', '1981-03-06', '75631 Hazelcrest Court', '2015-11-16', 'Full-Time', 'DF625255C', '$2y$10$f1ec07750e74ea23c0f64Od4cyWNkS5mlZ50RWltrPqPU1eS1ufw6'),
(11223214, 'Sarah Turing', 'CTO', 3, 7, '0.00', 'Sarah.Turing@kilburnazon.com', '1977-08-23', '462 Westerfield Road', '2017-12-02', 'Full-Time', 'LQ649084C', '$2y$10$90695e472fe9324c1eb4fuM6tsO0omzrGlZ.x/5D.NI6jKhk8Mg.6'),
(11224403, 'Steve Hopper', 'CMO', 3, 7, '0.00', 'Steve.Hopper@kilburnazon.com', '1986-08-27', '21917 Forest Place', '2015-11-11', 'Full-Time', 'BG154525C', '$2y$10$b337b00f1d993e187a2fcevHuAd7/wFbdVkKHMx0iZtWD6UJJIHF.'),
(11226496, 'Jeff Lovelace', 'CFO', 3, 7, '0.00', 'Jeff.Lovelace@kilburnazon.com', '1976-12-15', '2 Waubesa Terrace', '2016-07-16', 'Full-Time', 'SY194109A', '$2y$10$8c408362c21125a66d382u/lZY4L2K95OuphPOjlYo9T6qeu9kCAC'),
(11229804, 'Tracey Gates', 'COO', 3, 7, '0.00', 'Tracey.Gates@kilburnazon.com', '1977-10-26', '29916 Elmside Center', '2017-07-26', 'Full-Time', 'AN593683D', '$2y$10$4ceb946fce0c90d2dd420eZ3.j8uWDkUH2Gf9sHywTjrub8HK4ITa'),
(12110062, 'Sheela Plews', 'Cyber Security', 1, 6, '29973.30', 'Sheela.Plews@kilburnazon.com', '2004-12-04', '424 Nancy Terrace', '2017-08-16', 'Part-Time', 'SE804347A', '$2y$10$6d8883622b75269bd5207uTSe8ERI0vJzF4Fbfn0cq10kiPBZ.072'),
(12111088, 'Tierney Saura', 'Health & Safety Officer', 1, 5, '33774.00', 'Tierney.Saura@kilburnazon.com', '2003-08-20', '36 Fordem Way', '2023-02-16', 'Full-Time', 'IB336855D', '$2y$10$450502801642662cbce72uYG5Az/YITv1zuJxjCT0OKf5H5VEfFoa'),
(12111522, 'Marten Eskrick', 'Health & Safety Officer', 1, 5, '29570.00', 'Marten.Eskrick@kilburnazon.com', '1988-02-11', '0488 Michigan Avenue', '2021-12-23', 'Part-Time', 'HO238829D', '$2y$10$a74c8c6b5367f34564bc6uAY3R3.4ABVfa.ZlKgjxHUNm/M3Erljm'),
(12112639, 'Aurilia Dove', 'Health & Safety Officer', 1, 2, '23283.00', 'Aurilia.Dove@kilburnazon.com', '1998-09-27', '1 Corry Court', '2023-03-05', 'Full-Time', 'MZ652678D', '$2y$10$922783c6cebd2d200d3c0uw.6paFnmp.Sxpo/fxulsxu7S2zFLFVG'),
(12112712, 'Jenda Cohrs', 'Health & Safety Officer', 1, 4, '32861.00', 'Jenda.Cohrs@kilburnazon.com', '2000-12-25', '85093 Stuart Point', '2023-11-23', 'Part-Time', 'IE617692A', '$2y$10$01549b605949bbca41eeeuQdlBA1oMcpObln3IIJKDBXNsFfEtjDq'),
(12112750, 'Carol Paolozzi', 'Health & Safety Officer', 1, 6, '25195.00', 'Carol.Paolozzi@kilburnazon.com', '1983-07-26', '56 John Wall Point', '2016-09-25', 'Part-Time', 'ME002330D', '$2y$10$aabde693e8a792ae45278u/EQj2J5vodTlNYYijx.PcvHx5rROsXa'),
(12113642, 'Scarface Gavaran', 'Health & Safety Officer', 1, 1, '29686.00', 'Scarface.Gavaran@kilburnazon.com', '1996-09-23', '51060 Anderson Drive', '2023-08-30', 'Full-Time', 'WF788117C', '$2y$10$81748dd5017d5c21b7152ec2qPtGb8sdz9VUEGT0Sb44zf2BMiXmi'),
(12113666, 'Edythe Colisbe', 'Health & Safety Officer', 1, 4, '27512.00', 'Edythe.Colisbe@kilburnazon.com', '2008-07-04', '7244 Northland Alley', '2019-07-04', 'Full-Time', 'MO232288B', '$2y$10$20dddcc8ec9c4b28ed5beuJc3sqTQd0OUNyj3FBDXUO1ghuvJ23Za'),
(12116288, 'Deeanne Westoll', 'Health & Safety Officer', 1, 1, '34693.00', 'Deeanne.Westoll@kilburnazon.com', '1977-12-06', '412 North Street', '2016-09-21', 'Full-Time', 'XR656206B', '$2y$10$c07dc913bcd842074a3f8O5di5Vq7OwOCipenOpI.QuWvYTj/nkxC'),
(12116601, 'Christie Pischoff', 'Health & Safety Officer', 1, 2, '23242.00', 'Christie.Pischoff@kilburnazon.com', '1981-10-15', '39695 Sunbrook Plaza', '2017-01-05', 'Full-Time', 'YN332435C', '$2y$10$685d0ba96fd0e577db5beuZkIFfynT1N/GslbITA7IR7owsgpo2/i'),
(12118412, 'Bordy Langhorne', 'Health & Safety Officer', 1, 8, '33345.00', 'Bordy.Langhorne@kilburnazon.com', '1993-05-06', '2 North Way', '2016-03-02', 'Full-Time', 'QS763259D', '$2y$10$eb61a245505372f922bd0OTReuLdnCrHwJ49uOV0zGIzOOf631eYu'),
(12211065, 'Francis Horsted', 'Factory Worker', 1, 8, '23375.00', 'Francis.Horsted@kilburnazon.com', '1988-07-25', '7 Crownhardt Plaza', '2023-07-29', 'Full-Time', 'GP190594B', '$2y$10$fe2bfb45257297d3e5323OuLtYlq6Er4atjItAPbRLUnYRASKyp82'),
(12211197, 'Salmon Petegre', 'Factory Worker', 1, 5, '22669.00', 'Salmon.Petegre@kilburnazon.com', '1978-11-11', '65790 Buell Plaza', '2023-03-31', 'Full-Time', 'VH028029C', '$2y$10$052dbb3a7325c1251afdbuxAgtDyezg4e7M/9Mos1WW2.nJQPQn0u'),
(12211317, 'Park Smallridge', 'Factory Worker', 1, 4, '29224.00', 'Park.Smallridge@kilburnazon.com', '2008-12-28', '18 Hauk Place', '2017-10-26', 'Full-Time', 'XJ058657D', '$2y$10$a5d8f2b9d541cca94e993uEEnF4lgQXvnK.qfGdQd8NmoADEbHCXu'),
(12211356, 'Brook Ewington', 'Factory Worker', 1, 1, '24899.00', 'Brook.Ewington@kilburnazon.com', '1995-08-24', '2337 Schurz Park', '2018-12-31', 'Part-Time', 'PJ845064C', '$2y$10$cf6c52fd020f6ec5fe7ffuHftFRrkaAVaHE9UD1rQ6TBoLizXt5oO'),
(12211384, 'Colman Quinion', 'Factory Worker', 1, 2, '26857.00', 'Colman.Quinion@kilburnazon.com', '1995-06-23', '906 Menomonie Circle', '2019-03-29', 'Part-Time', 'AG066537A', '$2y$10$01745ec7f513531fc526duaIpbV9XQyTdhCoH9ePkP85RWzqvKZmu'),
(12211435, 'Tommie Roxbrough', 'Factory Worker', 1, 4, '26893.00', 'Tommie.Roxbrough@kilburnazon.com', '2007-09-13', '81047 Summerview Trail', '2021-08-24', 'Full-Time', 'MC945932A', '$2y$10$5b9d3e49cb4dba56eb31eufoG7G5jJLDLu3uQ5IOwfgeEelOH0soK'),
(12211587, 'Andres De Marchi', 'Factory Worker', 1, 6, '23519.00', 'Andres.De Marchi@kilburnazon.com', '1984-06-14', '895 David Alley', '2021-12-13', 'Full-Time', 'OJ510253B', '$2y$10$bdb55a69a91873f75ccf3uTTIMY4Kon1mMHUcCcaDx713.TL9ZcRe'),
(12211691, 'Rikki Pauer', 'Factory Worker', 1, 2, '22074.00', 'Rikki.Pauer@kilburnazon.com', '1981-12-27', '82787 Rowland Junction', '2020-12-12', 'Part-Time', 'FA890103C', '$2y$10$c0f74ebe325fa267a1325uCX12SEwNUhWGWr1PUJ9XUKcwT0mjlD2'),
(12211861, 'Dud Laible', 'Factory Worker', 1, 6, '24642.00', 'Dud.Laible@kilburnazon.com', '1985-08-26', '7747 Butternut Crossing', '2021-08-25', 'Full-Time', 'YH533098A', '$2y$10$6baa1c21950972a45c144uF7Ih7pzIV/Sgdww2dSdJ0TyVb9B0RyW'),
(12212092, 'Arleyne Cherm', 'Factory Worker', 1, 2, '24478.00', 'Arleyne.Cherm@kilburnazon.com', '1993-04-07', '48 Buhler Hill', '2018-10-10', 'Full-Time', 'ZD863526A', '$2y$10$e05e34b10183bc9c82dbcO7qasKX9YDYICAUfPYUp/LdGzTlGdU7C'),
(12212102, 'Kittie McLaverty', 'Factory Worker', 1, 2, '26100.00', 'Kittie.McLaverty@kilburnazon.com', '2008-07-16', '49691 Forest Place', '2016-11-17', 'Part-Time', 'WC624356A', '$2y$10$4177c01d807e4fd29aa61uqFaEKSx2/nYjz9wT0IBZsAAmBViC1ra'),
(12212104, 'Gael Poulston', 'Factory Worker', 1, 4, '29807.00', 'Gael.Poulston@kilburnazon.com', '2010-01-26', '484 Scoville Avenue', '2017-11-20', 'Part-Time', 'EF123771D', '$2y$10$840d698873d4a73dd4296eZ/HiiDgIAsE8qhUaQ66p9CgIfo6muoK'),
(12212133, 'Hymie Stratford', 'Factory Worker', 1, 1, '24560.00', 'Hymie.Stratford@kilburnazon.com', '1983-07-25', '4 Armistice Place', '2017-12-08', 'Full-Time', 'QJ749434A', '$2y$10$734014b2e87793d2a83cduQtoWolKMjt3yvrBmpxlvr6048J.GPOu'),
(12212155, 'Arie Papworth', 'Factory Worker', 1, 6, '23437.00', 'Arie.Papworth@kilburnazon.com', '1994-07-22', '4 Bartillon Circle', '2016-04-27', 'Full-Time', 'NS449797D', '$2y$10$d18c12a9462e4d611887bOZdYwFNkLNyo9Cyc/dDArhqWmvIevtzK'),
(12212183, 'Elton Brailey', 'Factory Worker', 1, 4, '25216.00', 'Elton.Brailey@kilburnazon.com', '1983-08-29', '1846 Eagan Center', '2021-11-23', 'Full-Time', 'NY623452C', '$2y$10$82c4ac656ae49fd0b1143uX452wWywiF99c8HDP1SO2ExUClxdqRe'),
(12212299, 'Hamel Hurtic', 'Factory Worker', 1, 4, '26292.00', 'Hamel.Hurtic@kilburnazon.com', '2008-01-09', '0 West Crossing', '2019-02-10', 'Full-Time', 'IU169701B', '$2y$10$f4cd40813ac5996d27e40ut/YYoZF9Yop5dAKJFQt59eFiH0Df7KC'),
(12212488, 'Susette Hammer', 'Factory Worker', 1, 5, '29674.00', 'Susette.Hammer@kilburnazon.com', '1978-12-26', '25117 Waubesa Park', '2022-11-23', 'Full-Time', 'IW817361B', '$2y$10$35d23c236894868d2187fujBX4vVvgAr4lMgJNZgI0QqLfZmAldaS'),
(12212691, 'Maris Bossom', 'Factory Worker', 1, 1, '24961.00', 'Maris.Bossom@kilburnazon.com', '1992-06-29', '55 Spaight Circle', '2022-05-15', 'Part-Time', 'RG359319A', '$2y$10$0561a608f816fa9aeb52fuUgJz5F3NzYCL7KmaLdnEhbILrB2uUFS'),
(12212751, 'Ira Wasiela', 'Factory Worker', 1, 5, '27487.00', 'Ira.Wasiela@kilburnazon.com', '1997-12-13', '855 Corben Plaza', '2024-04-21', 'Full-Time', 'UR499786B', '$2y$10$7d95ca30a1d8e516521abuUFOqlYdg1zPN1vZf9/7RmKMEc9ywrbO'),
(12212803, 'Nicki Soall', 'Factory Worker', 1, 5, '28490.00', 'Nicki.Soall@kilburnazon.com', '1986-02-23', '8991 Gerald Crossing', '2018-03-15', 'Full-Time', 'KQ705677B', '$2y$10$d3e5556141ee0137f70ebuh5KYZAIKgcAg41TdpkGYv720S3pQ3Ci'),
(12212831, 'Cobb Ricart', 'Factory Worker', 1, 2, '26642.00', 'Cobb.Ricart@kilburnazon.com', '1987-01-22', '04195 Gale Plaza', '2020-05-10', 'Full-Time', 'JV246199D', '$2y$10$df4d2c7ba39c8eb15d341ui9VIwgjK3CT69A/SlF9Kz9Y2Xcz4pYC'),
(12212901, 'Nyssa Gerhold', 'Factory Worker', 1, 6, '28395.00', 'Nyssa.Gerhold@kilburnazon.com', '1977-11-26', '79171 Luster Drive', '2020-07-11', 'Full-Time', 'QX909374C', '$2y$10$381f949c43362e385747dOBoJViGl0NZO9hM49q.j1QSGFTREkBGi'),
(12212982, 'Archer Blakely', 'Factory Worker', 1, 8, '24840.00', 'Archer.Blakely@kilburnazon.com', '2004-05-18', '3 Forest Dale Drive', '2016-04-20', 'Full-Time', 'TT192832C', '$2y$10$af72a776940307827bb32exp7jq9L/ZOkNdMcr8GDlSTxeGOx2rje'),
(12212991, 'Kerrie Weedon', 'Factory Worker', 1, 6, '27826.00', 'Kerrie.Weedon@kilburnazon.com', '1994-11-24', '13 Ridgeview Street', '2018-03-22', 'Full-Time', 'DD817948C', '$2y$10$311fd2ba3c21edc70dce5uoaZ1btpkNa4pKhQgrosm9cHpGBtOgDK'),
(12213124, 'Gideon Pridham', 'Factory Worker', 1, 4, '25612.00', 'Gideon.Pridham@kilburnazon.com', '1981-01-26', '7640 Hauk Trail', '2015-02-22', 'Full-Time', 'LY731522C', '$2y$10$60ae2b0eb158c25d916a6OHbWroT0q/hpK.Xr0T247i0/DsxWnkFy'),
(12213338, 'Myrna Kilfedder', 'Factory Worker', 1, 1, '27977.00', 'Myrna.Kilfedder@kilburnazon.com', '1994-09-22', '746 Carey Hill', '2016-09-13', 'Part-Time', 'ZN341846D', '$2y$10$7c2652be775b13180bec2e7XOJgrcb6TQ4bNcnQx5BZP0gToFJqj6'),
(12213491, 'Bernadene Christall', 'Factory Worker', 1, 2, '24461.00', 'Bernadene.Christall@kilburnazon.com', '1994-04-28', '4172 Melvin Street', '2015-03-15', 'Full-Time', 'IZ802514D', '$2y$10$9bab57dc5076aeac85762uF/WMeAvFzGrPUM6Ew5blPnsQ/eqc.V6'),
(12213598, 'Wendye Lightbown', 'Factory Worker', 1, 8, '29448.00', 'Wendye.Lightbown@kilburnazon.com', '1984-09-11', '23476 Fair Oaks Crossing', '2019-07-25', 'Full-Time', 'YD516559D', '$2y$10$b2b31c2d6daa41c09252fudBqFHKbL6CUrStH/fc8tGXUbxgOYlOi'),
(12213724, 'Craggie McKernan', 'Factory Worker', 1, 5, '26303.00', 'Craggie.McKernan@kilburnazon.com', '1979-01-26', '6 Toban Court', '2016-03-31', 'Part-Time', 'IW726530A', '$2y$10$f1a03f9c74caa2641508fuz3NPCOiG6dFTDUK7e.YQNl2wS05eS.a'),
(12213809, 'Tate Cowton', 'Factory Worker', 1, 1, '26798.00', 'Tate.Cowton@kilburnazon.com', '1996-07-02', '1 Kensington Pass', '2019-11-07', 'Full-Time', 'MP800168B', '$2y$10$593d3cf7d2021aec92121OS2RTPkGNybH6LGMKtOn1Vh3I1YHzDfK'),
(12213841, 'Gustavus Hinrich', 'Factory Worker', 1, 5, '27880.00', 'Gustavus.Hinrich@kilburnazon.com', '2010-01-25', '11 Rockefeller Drive', '2017-04-10', 'Full-Time', 'JE689255B', '$2y$10$c1dc27396ef549b4e0fa4uyW849CTwYxdMnLn/BycHjS5dFDy7352'),
(12213973, 'Andee Pulley', 'Factory Worker', 1, 2, '29053.00', 'Andee.Pulley@kilburnazon.com', '2006-10-28', '212 Mccormick Way', '2021-03-21', 'Full-Time', 'ZR122877D', '$2y$10$eef762fe23c651d9ebfe7OyAKk6zGAAHxQZtoNA8Ab2xXafkJTZyW'),
(12213974, 'Sigismondo Shorland', 'Factory Worker', 1, 2, '26620.00', 'Sigismondo.Shorland@kilburnazon.com', '1995-01-16', '6 Quincy Street', '2017-01-03', 'Full-Time', 'BV974391A', '$2y$10$68bb7094f332e96d9e490eLJpH3K24yXPz7SbWafMxa4i4UjnS3YS'),
(12213983, 'Norene Caurah', 'Factory Worker', 1, 6, '25026.00', 'Norene.Caurah@kilburnazon.com', '2007-07-23', '29 Novick Plaza', '2017-10-07', 'Full-Time', 'VA851027A', '$2y$10$03caacefaab30a86c0ecfujCmD7BAwc8VRcyDJPXzVK9rTztt8BsW'),
(12214007, 'Estrella de Tocqueville', 'Factory Worker', 1, 2, '29193.00', 'Estrella.de Tocqueville@kilburnazon.com', '1985-05-09', '6 Bunker Hill Plaza', '2021-01-28', 'Full-Time', 'RZ897581B', '$2y$10$4de82bab74c76a9fbc58dubStwpbiyQ6tiSgNsAeH5uQnDN.PC5qC'),
(12214028, 'Shae Piotrowski', 'Factory Worker', 1, 6, '22078.00', 'Shae.Piotrowski@kilburnazon.com', '1984-11-06', '469 Clyde Gallagher Way', '2022-09-05', 'Full-Time', 'ZG697320A', '$2y$10$ed3b07620925b7dbfb44buUpfgLw6RPCi3/fVSOBalIb3gKckuHJy'),
(12214048, 'Cece Corneck', 'Factory Worker', 1, 2, '24867.00', 'Cece.Corneck@kilburnazon.com', '1977-06-17', '5941 Everett Road', '2020-02-08', 'Full-Time', 'UE573499B', '$2y$10$7be7739edabb9cf16510duMmcxZg/IRNTDozNPeFYU1xvCEGXkRF2'),
(12214105, 'Brandi Charrier', 'Factory Worker', 1, 5, '28395.00', 'Brandi.Charrier@kilburnazon.com', '1982-03-08', '85503 Dahle Circle', '2019-05-04', 'Full-Time', 'IW006546D', '$2y$10$6a4ef4d291158c0f05857OAs66XXk7bsgIL0XRzC2FIoDjF6UMFcC'),
(12214121, 'Gerek Piccop', 'Factory Worker', 1, 5, '27388.00', 'Gerek.Piccop@kilburnazon.com', '1984-10-26', '52 Donald Terrace', '2021-10-10', 'Full-Time', 'TX132819D', '$2y$10$6ed580d19fc15fd2bd715e5OKHLZ5peQPFHKhbl5YbhwSmsrhIfzO'),
(12214152, 'Edmon Hunnable', 'Factory Worker', 1, 1, '29285.00', 'Edmon.Hunnable@kilburnazon.com', '2003-01-28', '640 Fieldstone Crossing', '2021-04-20', 'Full-Time', 'WU139834B', '$2y$10$b7247e16980cc08cc6752Omx08XIZZYzBqYVvq6inLSHMOhDsfb/i'),
(12214303, 'Romeo Mc Combe', 'Factory Worker', 1, 1, '28963.00', 'Romeo.Mc Combe@kilburnazon.com', '2001-08-27', '29334 Veith Alley', '2021-11-15', 'Full-Time', 'NT727673A', '$2y$10$9a50f983c88eaab4607ecuRW3loigvfISc93QGtvgfiyFkGUDMrx6'),
(12214418, 'Hamil Sonner', 'Factory Worker', 1, 5, '27243.00', 'Hamil.Sonner@kilburnazon.com', '1991-05-19', '06243 Trailsway Hill', '2016-07-29', 'Full-Time', 'ZH643753A', '$2y$10$a854ab4f3ffa485c05fdeuiXJskpLNnHh8LU79a8mPtoQxjnkNuDK'),
(12214573, 'Silvie Kensy', 'Factory Worker', 1, 5, '23750.00', 'Silvie.Kensy@kilburnazon.com', '2007-02-17', '9 Forest Run Trail', '2018-02-14', 'Full-Time', 'KQ688135B', '$2y$10$946855ac0211ac935588aulKfJ27Z2YdR.w4swQhCbuqRNho/VDpS'),
(12214750, 'Zorina Rumgay', 'Factory Worker', 1, 4, '26338.00', 'Zorina.Rumgay@kilburnazon.com', '2007-07-12', '75495 Mendota Drive', '2024-02-28', 'Full-Time', 'BE368387B', '$2y$10$15b1a634520ac0c879745ewdPJtvkyCYIMhp/Ohn0rp/6Cknp5VDK'),
(12214822, 'Silvie Pitone', 'Factory Worker', 1, 4, '29524.00', 'Silvie.Pitone@kilburnazon.com', '1985-11-06', '19 Utah Junction', '2022-04-10', 'Full-Time', 'EC081603D', '$2y$10$19f6abb33dfed8a6483f0uT3o015zrKonG.fYcwLLEiZuZdKK/fI2'),
(12215160, 'Roma Raynham', 'Factory Worker', 1, 5, '25429.00', 'Roma.Raynham@kilburnazon.com', '2002-04-12', '83055 5th Junction', '2017-07-03', 'Full-Time', 'WL256374C', '$2y$10$0dc780baf963ee4b16718e5uOb8RGXXAIBwoSb5fY/uH.W7GJgJxG'),
(12215254, 'Bev Duddin', 'Factory Worker', 1, 8, '27170.00', 'Bev.Duddin@kilburnazon.com', '1979-01-11', '13 Miller Plaza', '2019-10-18', 'Full-Time', 'RI956084A', '$2y$10$aebeabc8c43e15653b46fuO9YJpaOHCZp9AybjCeInNPFd2OxDUUW'),
(12215263, 'Morganica Cornell', 'Factory Worker', 1, 1, '22185.00', 'Morganica.Cornell@kilburnazon.com', '1976-01-24', '555 Chinook Circle', '2023-03-03', 'Full-Time', 'PX205687D', '$2y$10$7703be41b35ef89c54b63ukwROzgNkjIBbYE4IY2rKVaWfUHnq0R6'),
(12215349, 'Murdock Couves', 'Factory Worker', 1, 6, '27174.00', 'Murdock.Couves@kilburnazon.com', '2006-10-02', '2825 Merry Parkway', '2017-10-25', 'Part-Time', 'KJ917140A', '$2y$10$8a2b0dce66eecda09b4a7u2J2ChTHvDIcs8vYg.uDG60s.ttFSGuC'),
(12215479, 'Raeann McGann', 'Factory Worker', 1, 5, '24709.00', 'Raeann.McGann@kilburnazon.com', '1976-07-25', '880 Ridgeview Circle', '2017-01-11', 'Full-Time', 'LH242707D', '$2y$10$670185073c9082e752276uXwK0qlPvpWIF30HGPOR4Aa54xfw4/4O'),
(12215484, 'Elena Pirdue', 'Factory Worker', 1, 5, '22682.00', 'Elena.Pirdue@kilburnazon.com', '1977-11-06', '506 Arkansas Trail', '2017-06-20', 'Full-Time', 'VA222115A', '$2y$10$db99553d14f28e8ac54b8u7BIbsTxaUANKhIshVF5Z4FIuo6/S/22'),
(12215504, 'Glori Childes', 'Factory Worker', 1, 5, '28468.00', 'Glori.Childes@kilburnazon.com', '1990-04-03', '83346 Montana Crossing', '2022-11-30', 'Full-Time', 'BS841445B', '$2y$10$427dcd328e1999df1df30uR4jJ756WgCDIZzzVF8reWHizAEcznQq'),
(12215537, 'Georgeta Wimsett', 'Factory Worker', 1, 2, '29149.00', 'Georgeta.Wimsett@kilburnazon.com', '2000-03-03', '9 Northland Avenue', '2023-09-29', 'Full-Time', 'SI936435A', '$2y$10$ffb726a8022f006552055uELq/y0Q7HOCYWbic7hrPyFf4KOsLGQC'),
(12215562, 'Silvan Murrum', 'Factory Worker', 1, 4, '27210.00', 'Silvan.Murrum@kilburnazon.com', '1988-11-19', '3485 Farwell Avenue', '2016-02-05', 'Full-Time', 'QR276424B', '$2y$10$68043719baf3b16436760u0rXoWOVyllKI2Ldp0VIjXg00pE/9Gs2'),
(12215594, 'Nan Branchett', 'Factory Worker', 1, 6, '27496.00', 'Nan.Branchett@kilburnazon.com', '2004-07-22', '8470 Dorton Pass', '2023-08-18', 'Full-Time', 'VM862134C', '$2y$10$187c29e0ddf002c606eadOWuyi5GSMJzuU6IBMBJ.gxUZ/sh4fzEm'),
(12215734, 'Reinold Batcheldor', 'Factory Worker', 1, 8, '23196.00', 'Reinold.Batcheldor@kilburnazon.com', '1998-01-23', '54841 Eastlawn Alley', '2020-09-26', 'Full-Time', 'HP910350D', '$2y$10$fd78341205404cad76d53O71p.0SBUgcvVdXJKaiqh9y7D2aBQHzC'),
(12215785, 'Russ Thick', 'Factory Worker', 1, 5, '26277.00', 'Russ.Thick@kilburnazon.com', '2002-11-08', '10 North Way', '2018-02-12', 'Full-Time', 'FF334132C', '$2y$10$18bcbda275283adb52b7eeclEWQ1YE5TH6wTgvn2JTK53tsuxIC5O'),
(12215805, 'Hallsy Hitzke', 'Factory Worker', 1, 4, '22579.00', 'Hallsy.Hitzke@kilburnazon.com', '2002-01-09', '1543 4th Trail', '2023-05-31', 'Full-Time', 'PI475660C', '$2y$10$725c4acefbfb14db39dccuNu/UUFhvRftZoKy881fCzjy5waUnYmS'),
(12215877, 'Grantham Croose', 'Factory Worker', 1, 2, '28331.00', 'Grantham.Croose@kilburnazon.com', '1986-05-24', '5 Jay Street', '2017-11-20', 'Full-Time', 'PA064813C', '$2y$10$d53309184e4b64d07f905uG7jxjN2dBjQBf4hwNHACQ.IR340arme'),
(12215968, 'Thadeus Frances', 'Factory Worker', 1, 5, '22214.00', 'Thadeus.Frances@kilburnazon.com', '2004-10-21', '3489 Sunbrook Avenue', '2018-01-07', 'Full-Time', 'MP338297A', '$2y$10$c4a3095e3818a68081f4bOUIyP1Nc4waxkCPcgFpgd9E40vfojfIa'),
(12216093, 'Gaultiero Folini', 'Factory Worker', 1, 4, '25094.00', 'Gaultiero.Folini@kilburnazon.com', '2003-05-16', '4885 Southridge Street', '2023-08-08', 'Full-Time', 'BS704468C', '$2y$10$d165da1a9848a982bbd2eeUn14Cn0ShF3A7zNzfOEsa7wl1EmqFJW'),
(12216138, 'Reta Lympany', 'Factory Worker', 1, 4, '23051.00', 'Reta.Lympany@kilburnazon.com', '1995-01-21', '408 Meadow Valley Street', '2017-09-14', 'Full-Time', 'KT258389D', '$2y$10$2d3e850288cb12717046fOhiTNK1N7ulUVUTVwmoztEiIv7Ybt7yu'),
(12216285, 'Tammara Cristoforo', 'Factory Worker', 1, 2, '22899.00', 'Tammara.Cristoforo@kilburnazon.com', '1981-05-07', '9 Golf Drive', '2022-10-14', 'Full-Time', 'IM822270A', '$2y$10$e286d1a83ade5ec387d04esQoO/tVBQxEsE9.1yTjPG.E3ydRINjK'),
(12216342, 'Alvina Le Grys', 'Factory Worker', 1, 2, '22389.00', 'Alvina.Le Grys@kilburnazon.com', '1980-04-15', '7118 Del Mar Terrace', '2015-02-07', 'Full-Time', 'AN547962C', '$2y$10$03454408a194debac1d4eukmfe2ddKaKWhbO5vNXVjuYk0x32aHRa'),
(12217046, 'Dehlia Jackes', 'Factory Worker', 1, 2, '28581.00', 'Dehlia.Jackes@kilburnazon.com', '1984-08-13', '193 Village Green Hill', '2022-12-08', 'Full-Time', 'RV614094A', '$2y$10$61eea2da5d1235234a48fOT4w6v1Jf2ADu8pcmqjXfhrFwtU3Gwwe'),
(12217234, 'Jozef Stinton', 'Factory Worker', 1, 1, '23923.00', 'Jozef.Stinton@kilburnazon.com', '1991-05-19', '2191 Eagle Crest Road', '2015-06-19', 'Part-Time', 'CK472140C', '$2y$10$51440933b80c8936e6512uxjQebn0Qh8yFk.UKM5U8Pz7M18Ow9p2'),
(12217291, 'Melantha Merricks', 'Factory Worker', 1, 5, '28884.00', 'Melantha.Merricks@kilburnazon.com', '1976-03-23', '03738 Prairie Rose Road', '2019-09-26', 'Part-Time', 'MI009758A', '$2y$10$97837ddfbe75fd5bd6088Oah7Nbql1elsPQw4402kaW5CYBtaSB86'),
(12217385, 'Shannah Langelaan', 'Factory Worker', 1, 8, '25837.00', 'Shannah.Langelaan@kilburnazon.com', '1982-04-23', '89 Vermont Parkway', '2015-06-17', 'Full-Time', 'YK800571D', '$2y$10$4dbe43714a21378d0e009evGCk/kaob.uQr/QTClU/CRIrG3oEhqi'),
(12217466, 'Joelynn Dorgan', 'Factory Worker', 1, 1, '22660.00', 'Joelynn.Dorgan@kilburnazon.com', '1989-08-08', '556 Merchant Drive', '2016-01-02', 'Full-Time', 'QQ562762D', '$2y$10$aedd72df87eaec232b7eeOqTYKcI.GA8XGs9dgi57dj.4dDU42zHC'),
(12217623, 'Ebba MacLeese', 'Factory Worker', 1, 4, '25826.00', 'Ebba.MacLeese@kilburnazon.com', '1989-05-23', '6 Ridgeway Place', '2015-11-29', 'Full-Time', 'DV715327B', '$2y$10$02097e88e2eab52f8ad78ubRL8V8QVQ6S66GEmEQpplrpk4ymtACS'),
(12217795, 'Monty Ambrozik', 'Factory Worker', 1, 1, '25346.00', 'Monty.Ambrozik@kilburnazon.com', '1979-10-17', '1538 Linden Way', '2024-01-24', 'Full-Time', 'XL643171C', '$2y$10$2dd328945f5afed139b0cOHkKV.Ta8Aek29ZbUtO8Q18OH9GsFd3q'),
(12217867, 'Austin Lambertini', 'Factory Worker', 1, 2, '23623.00', 'Austin.Lambertini@kilburnazon.com', '1983-02-10', '0365 Ludington Terrace', '2021-12-03', 'Full-Time', 'DB481685B', '$2y$10$da0281965359df9886423OnE96JMBXufidocioO2VVeNaJt9yCFwO'),
(12217876, 'Matias Tuttle', 'Factory Worker', 1, 8, '25796.00', 'Matias.Tuttle@kilburnazon.com', '1977-01-02', '12 Holmberg Alley', '2017-01-21', 'Full-Time', 'CM486322A', '$2y$10$05f32b68f76168f19e00fuQqdellm2cSlk9RtYGUkxfcVrEJaJo9W'),
(12218012, 'Linoel Leyfield', 'Factory Worker', 1, 5, '28948.00', 'Linoel.Leyfield@kilburnazon.com', '1997-01-29', '7183 Huxley Street', '2016-02-13', 'Full-Time', 'MD948062C', '$2y$10$d428e052526f9d49ce9e2e7JCRJAD7z84pzV6gJJ4KC1hvcjuOWVK'),
(12218053, 'Judith Ingry', 'Factory Worker', 1, 2, '23852.00', 'Judith.Ingry@kilburnazon.com', '1985-11-20', '1378 Caliangt Way', '2022-05-03', 'Full-Time', 'NN501872D', '$2y$10$5af7af3695df2ff0271f4uZgnpk0KQhe8YR2RLAg0K.KLonvrwZjK'),
(12218242, 'Bliss Scarlon', 'Factory Worker', 1, 2, '29838.00', 'Bliss.Scarlon@kilburnazon.com', '1995-08-15', '98 Acker Road', '2021-06-08', 'Full-Time', 'FX964363B', '$2y$10$b4e8f9a7798e31c062db6ui0rs1nezIK52J1IwTfzf/iDzjKzEYjO'),
(12218688, 'Randee Hedgeman', 'Factory Worker', 1, 6, '24395.00', 'Randee.Hedgeman@kilburnazon.com', '2003-11-22', '68 Mcbride Road', '2019-08-21', 'Full-Time', 'UN052491C', '$2y$10$59c16d4a8b799f7dd3b9fONLXaPxngZYudjyiNZ2KRldeJBK4VcRW'),
(12218788, 'Philis Dosdale', 'Factory Worker', 1, 6, '29490.00', 'Philis.Dosdale@kilburnazon.com', '1980-10-24', '70 Delaware Street', '2021-07-13', 'Full-Time', 'NV495682B', '$2y$10$688adddf7677caa9a78c1uCZkg9JfsSjDX7KEMP6Bk2TnCjV.vNDe'),
(12218834, 'Lyndel Ivankov', 'Factory Worker', 1, 5, '27114.00', 'Lyndel.Ivankov@kilburnazon.com', '1980-10-08', '3017 Arapahoe Center', '2019-04-19', 'Full-Time', 'UC182199C', '$2y$10$b82cad95e76010fc064afu95L.5PGKDcMi00HFWC0NyZ04kd4Yxvi'),
(12218854, 'Janie Gavaran', 'Factory Worker', 1, 8, '29163.00', 'Janie.Gavaran@kilburnazon.com', '2008-07-10', '21 Monterey Drive', '2022-10-19', 'Part-Time', 'JB759596D', '$2y$10$b2e1fb3a7b073e137046auSyjVq2qSU/se.ONQtWZy1vyNZVR9zhC'),
(12218878, 'Lari Lesaunier', 'Factory Worker', 1, 5, '26072.00', 'Lari.Lesaunier@kilburnazon.com', '1997-02-16', '44 Dakota Avenue', '2022-08-16', 'Full-Time', 'EY051190D', '$2y$10$6ea843769b3a31002a79fuaMUVtGtqqgIUW9VkSRiGHrd7WxeS81a'),
(12218960, 'Rockwell Bradshaw', 'Factory Worker', 1, 2, '23982.00', 'Rockwell.Bradshaw@kilburnazon.com', '1994-02-11', '232 Colorado Trail', '2016-05-26', 'Full-Time', 'AE765414B', '$2y$10$0c8c6045c64636aa38322OQjc7chvW1oaUtZbVY.N.yzK5SYIrj1S'),
(12219024, 'Myrtia Querree', 'Factory Worker', 1, 5, '25277.00', 'Myrtia.Querree@kilburnazon.com', '1985-07-17', '9 Claremont Plaza', '2017-12-11', 'Full-Time', 'EO523284A', '$2y$10$9d0e71c8bc04c9662d57decbQkRZdlDX0laXuUaK4/n.veQhxblTu'),
(12219175, 'Suzanne Spillane', 'Factory Worker', 1, 5, '23367.00', 'Suzanne.Spillane@kilburnazon.com', '1987-10-30', '6945 Logan Street', '2019-08-26', 'Full-Time', 'VC486847C', '$2y$10$7932498702a3dfa747101uQmPFdagYKL1QETmwO7zSO3JEpdScxGy'),
(12219204, 'Lovell Pullan', 'Factory Worker', 1, 6, '27984.00', 'Lovell.Pullan@kilburnazon.com', '1987-07-19', '1586 Gina Avenue', '2015-12-08', 'Full-Time', 'GU758119B', '$2y$10$c2b2161bd5cbfa564fea9uV1URnzGNZMmvVWpAyUXbzC3PUFiacKK'),
(12219325, 'Atlanta Wimmer', 'Factory Worker', 1, 4, '26637.00', 'Atlanta.Wimmer@kilburnazon.com', '1996-11-17', '6286 Burrows Plaza', '2022-06-17', 'Full-Time', 'VH221989D', '$2y$10$038d410159eeac08c3851uNSXSUXIqFGCmq4pLpZV/t50MFm2lVIC'),
(12219474, 'Carmelina Draxford', 'Factory Worker', 1, 4, '23557.00', 'Carmelina.Draxford@kilburnazon.com', '1983-06-23', '22104 Sundown Hill', '2018-06-20', 'Full-Time', 'SF517589B', '$2y$10$08718573f81f1cf740f4deett/.4YXDxp9nPke90g3.xWsKGYPKVK'),
(12219510, 'Alice Dunklee', 'Factory Worker', 1, 6, '28410.00', 'Alice.Dunklee@kilburnazon.com', '2003-05-28', '615 Anhalt Circle', '2020-07-26', 'Full-Time', 'AF026052C', '$2y$10$aada9842e61e9d004591fuipBFv9jYK14ehVbrxiUSZiy.V4Aymoa'),
(12219550, 'Duky Belfit', 'Factory Worker', 1, 6, '27710.00', 'Duky.Belfit@kilburnazon.com', '1977-02-27', '66619 Ruskin Avenue', '2023-01-07', 'Full-Time', 'ME613124D', '$2y$10$22fd52b10a1f5d4d539d8OH5CdYNZDDOyvP8e1dq6OGAbYFpXkcsy'),
(12219584, 'Fernandina Pietrzyk', 'Factory Worker', 1, 8, '27538.00', 'Fernandina.Pietrzyk@kilburnazon.com', '1991-09-03', '797 Reinke Park', '2015-12-01', 'Full-Time', 'OD878006D', '$2y$10$6a03c59e090e17b69216aOfuKfpKim3bJk.Meeb6qJOKJAiHPXL7q'),
(12219595, 'Octavius Campkin', 'Factory Worker', 1, 5, '27289.00', 'Octavius.Campkin@kilburnazon.com', '1999-01-15', '15 Meadow Vale Drive', '2022-11-03', 'Full-Time', 'TT300300B', '$2y$10$3549b5ffeda0afe3f3841OoTiiehjKXbXkss.pR5driQuy7jiECma'),
(12219646, 'Nolie Maiklem', 'Factory Worker', 1, 2, '28901.00', 'Nolie.Maiklem@kilburnazon.com', '1997-07-02', '32022 Haas Pass', '2018-08-19', 'Full-Time', 'YY366239A', '$2y$10$fff9f78e8609d6f8f20b6uk.okFHzKa9jzkDM2TnwsFAM0H9ZNMAW'),
(12219701, 'Graham Pannett', 'Factory Worker', 1, 8, '23595.00', 'Graham.Pannett@kilburnazon.com', '1994-12-16', '64489 Luster Circle', '2021-02-03', 'Full-Time', 'JT025781C', '$2y$10$67cc337d8e1a23afb0e29uyl5is8ZZr/c/7vQN6w7Su0pQFr29x5W'),
(12219779, 'Muffin Herion', 'Factory Worker', 1, 6, '24658.00', 'Muffin.Herion@kilburnazon.com', '1986-10-13', '2523 Mcbride Avenue', '2021-07-15', 'Full-Time', 'RF555700B', '$2y$10$94f8ba74f87f1f2525694uFX4X0oTh8WrkfvUUxmNwUXRUqGAk6Cy'),
(12311037, 'Bettina Karby', 'Delivery Driver', 1, 1, '29913.00', 'Bettina.Karby@kilburnazon.com', '2004-02-11', '42818 Farragut Park', '2016-08-29', 'Full-Time', 'DC674435A', '$2y$10$46aedb4ff0965e1797d2fuJPjTYznkdN3S/Fjzy10oEknkT/PPIwe'),
(12311055, 'Elora Lundbech', 'Delivery Driver', 1, 6, '31513.00', 'Elora.Lundbech@kilburnazon.com', '1983-01-31', '2597 Hintze Court', '2020-03-31', 'Full-Time', 'TP864527A', '$2y$10$c6601edf1f31e8a6a981eO2Ogd8Z/TmiP0heHfOCfp7Z7t7X3UmBO'),
(12311153, 'Prissie Berthome', 'Delivery Driver', 1, 4, '25745.00', 'Prissie.Berthome@kilburnazon.com', '1990-09-22', '27 Sunnyside Parkway', '2017-02-21', 'Full-Time', 'ER911659C', '$2y$10$fae1f74567cd8105cffdeOC1TC5K8WmxJS2RMJY40yLTaVZU.84HG'),
(12311581, 'Hesther Mallows', 'Delivery Driver', 1, 4, '27848.00', 'Hesther.Mallows@kilburnazon.com', '2000-12-26', '51052 Hazelcrest Pass', '2024-02-28', 'Full-Time', 'XH223005D', '$2y$10$0c2252ca93596200767caOv4Q.FpqayQuyNwtW.JpuBUDceR3bwxe'),
(12311667, 'Ursuline Boltwood', 'Delivery Driver', 1, 6, '30717.00', 'Ursuline.Boltwood@kilburnazon.com', '1996-11-23', '00426 Erie Place', '2024-01-03', 'Full-Time', 'XT806503B', '$2y$10$813066b7110e1aab440bfuaNvcrNVX3WCEhjkSRPG51YnhsdjiHTq'),
(12311703, 'Elsworth Vannuccini', 'Delivery Driver', 1, 6, '26213.00', 'Elsworth.Vannuccini@kilburnazon.com', '2004-10-15', '1 Killdeer Parkway', '2023-10-18', 'Full-Time', 'LL003960D', '$2y$10$f2fff8a0559b224717689uWTvfYLKy/pCsNb9W5c.RRlKo4WRnsIy'),
(12312622, 'Tish Armsden', 'Delivery Driver', 1, 5, '31890.00', 'Tish.Armsden@kilburnazon.com', '2007-10-08', '1 Holy Cross Alley', '2021-01-31', 'Full-Time', 'MA003782C', '$2y$10$fa79bd825b173dcdc6481OPPeEtLXENzCxGaaEdI6E2Aurv.jSDo6'),
(12312658, 'Kailey Gilfoy', 'Delivery Driver', 1, 2, '25278.00', 'Kailey.Gilfoy@kilburnazon.com', '1992-03-22', '6 Cardinal Pass', '2018-12-26', 'Full-Time', 'XX406929D', '$2y$10$32bafaf10169ef89954c5urseM.0SFPRjClHAUaNEriANv.zcZYCK'),
(12312661, 'Yance Colenutt', 'Delivery Driver', 1, 4, '34275.00', 'Yance.Colenutt@kilburnazon.com', '1977-04-08', '3 Dwight Hill', '2018-01-11', 'Freelance', 'EX860931B', '$2y$10$5dd35c6818141c5c2bfabeoDwrsby5Qbl.j08416PJrVhH2nZPylu'),
(12312718, 'Jessee Gilliatt', 'Delivery Driver', 1, 5, '33264.00', 'Jessee.Gilliatt@kilburnazon.com', '1986-05-19', '1 Ridgeview Court', '2016-02-03', 'Full-Time', 'GP806436B', '$2y$10$ff6348fb9f1514bc99ae4uUSwGppPzhmoK0FcTUaIxCL/pksY.Ti2'),
(12313264, 'Leyla Boraston', 'Delivery Driver', 1, 5, '26346.00', 'Leyla.Boraston@kilburnazon.com', '1976-07-26', '494 Grim Alley', '2020-06-28', 'Full-Time', 'WB171749D', '$2y$10$a4a14170ea5564f6a82abOsXADbf0e6z.mWRvlLk8ueofLIoRWgt6'),
(12313366, 'Nelson Gabala', 'Delivery Driver', 1, 1, '28300.00', 'Nelson.Gabala@kilburnazon.com', '1975-10-14', '60618 Fremont Crossing', '2016-11-17', 'Part-Time', 'BK288308D', '$2y$10$a603eb47fcc7743afb722u8Hv.q3qoUZKTy2TwBp8uRg/vwmGkpqC'),
(12313725, 'Tedda Howle', 'Delivery Driver', 1, 6, '32593.00', 'Tedda.Howle@kilburnazon.com', '1997-03-15', '581 Pepper Wood Lane', '2017-08-15', 'Full-Time', 'WU418446C', '$2y$10$c2b4d9a34447d0743e97buikadK7t.8hOPB4gwspup0p0HxTdfZo2'),
(12313980, 'Natalie Riggert', 'Delivery Driver', 1, 8, '31733.00', 'Natalie.Riggert@kilburnazon.com', '1984-06-30', '0 Melvin Plaza', '2016-07-29', 'Full-Time', 'DZ022802D', '$2y$10$93662114fc7cae1696deeuu/My7s3B0Y.8gKCNToaoz.KTkelj00q'),
(12314042, 'Courtnay Glowach', 'Delivery Driver', 1, 4, '29544.00', 'Courtnay.Glowach@kilburnazon.com', '1999-05-14', '6 Red Cloud Plaza', '2015-05-12', 'Part-Time', 'MY766732B', '$2y$10$628b514937a001c75b4c9uBEh3QV69l/sRoAEeVi6c55ITTOlHcjW'),
(12314327, 'Lucien Pfeiffer', 'Delivery Driver', 1, 8, '28500.00', 'Lucien.Pfeiffer@kilburnazon.com', '1981-06-12', '56692 Esker Plaza', '2018-11-01', 'Freelance', 'AA005657A', '$2y$10$254e2217aa3cf79a78d2fu99XM.ykS4CTBZsK8UjHy.q/gpbGE9jG'),
(12314528, 'Kingsley Santoro', 'Delivery Driver', 1, 2, '33011.00', 'Kingsley.Santoro@kilburnazon.com', '2005-05-31', '5 Anderson Center', '2017-07-28', 'Part-Time', 'JS005009C', '$2y$10$7c769864a711be74b324cuVfJoYJ1J1friMPJMHvM5uu8s8WrFFEu'),
(12314667, 'Sileas Brooksbank', 'Delivery Driver', 1, 2, '25331.00', 'Sileas.Brooksbank@kilburnazon.com', '1993-05-27', '1364 Hermina Alley', '2019-10-06', 'Freelance', 'JF077926D', '$2y$10$8e6cbb69b7543a8d2b1c8uZkYBdsR5C6FS8luNVh18nVzTxPFgLFq'),
(12315187, 'Cayla Manginot', 'Delivery Driver', 1, 2, '30474.00', 'Cayla.Manginot@kilburnazon.com', '2005-08-03', '446 Springs Pass', '2021-12-20', 'Full-Time', 'PW746511A', '$2y$10$28a639b9dc5041ae8cb56ufKQMelOKBHyH.88Iy4TqOXw8YGD5J9S'),
(12315752, 'Evvie Chesters', 'Delivery Driver', 1, 8, '26877.00', 'Evvie.Chesters@kilburnazon.com', '1997-09-04', '84068 Sycamore Trail', '2015-07-14', 'Freelance', 'AN202720C', '$2y$10$36c799858a8b49aca5666OW26HXFJXAMioVtPzKbx8I5qs7EEnC/2'),
(12315825, 'Dorita Ilyunin', 'Delivery Driver', 1, 5, '25521.00', 'Dorita.Ilyunin@kilburnazon.com', '2002-07-09', '6902 La Follette Pass', '2018-03-13', 'Full-Time', 'OU700204C', '$2y$10$14e1e76b6a0eff24f5861u8ZU/18EB6t1G6MY7sCtqKeFhHwU4QgO'),
(12315928, 'Rubetta Dienes', 'Delivery Driver', 1, 1, '30488.00', 'Rubetta.Dienes@kilburnazon.com', '2009-04-22', '43037 Little Fleur Road', '2018-02-12', 'Full-Time', 'TP293641C', '$2y$10$65523a3eb79976170438cuZbl3XaKt9UeJWItLQZ8aRPn13sDuJBG'),
(12316053, 'Donn Muscat', 'Delivery Driver', 1, 5, '27092.00', 'Donn.Muscat@kilburnazon.com', '1999-05-26', '2269 Marquette Terrace', '2022-11-06', 'Full-Time', 'MM977993D', '$2y$10$cc302137e8ef2822c71eduEOEFGUNBf3qW2HHAZbnXQDCL9.XkfPq'),
(12316237, 'Bald Spindler', 'Delivery Driver', 1, 8, '28972.00', 'Bald.Spindler@kilburnazon.com', '1977-11-12', '894 Stoughton Way', '2018-08-29', 'Full-Time', 'KY965343C', '$2y$10$693fe5706e3d6fb205d58ucHMu8ZYRnRX0FCojXeD1ilUNEXhEhxO'),
(12316925, 'Jacklyn Schuricke', 'Delivery Driver', 1, 1, '28147.00', 'Jacklyn.Schuricke@kilburnazon.com', '1999-11-21', '13653 Granby Pass', '2016-08-17', 'Full-Time', 'TW771202A', '$2y$10$c4991dd63a1e3730ca013u88sUYFYxaruuxsANFXeZHJFBYvin/G.'),
(12317808, 'Philippine Hinchcliffe', 'Delivery Driver', 1, 2, '32534.00', 'Philippine.Hinchcliffe@kilburnazon.com', '2003-04-24', '29800 Main Alley', '2015-08-13', 'Freelance', 'FZ330174A', '$2y$10$cd6fa777d7c980eba4be2u6LXkaJDbThSodUUoa9.6CkkksIqmub.'),
(12317934, 'Phylis Shemwell', 'Delivery Driver', 1, 8, '26136.00', 'Phylis.Shemwell@kilburnazon.com', '1987-11-05', '5604 Chinook Hill', '2016-04-08', 'Full-Time', 'LT510431B', '$2y$10$5aa64db71205a0717becfulHE8opXK8e6T1stH//RcUjxLVzD.kLa'),
(12318662, 'Viki Maddinon', 'Delivery Driver', 1, 4, '31908.00', 'Viki.Maddinon@kilburnazon.com', '1990-03-09', '42 Thierer Center', '2020-03-15', 'Freelance', 'TI165499C', '$2y$10$c144dff2196ca8e0cb915OIus.V4iP8vwfyjHc8gf1dcAz.VCgP.u'),
(12319513, 'Hillie Hele', 'Delivery Driver', 1, 1, '33855.00', 'Hillie.Hele@kilburnazon.com', '1999-02-04', '820 Graceland Place', '2021-07-25', 'Full-Time', 'ZO227530D', '$2y$10$e2d8ec226a28554fe031cu8h.VbTLBqAVMb1rkfZxzxkAWUvogKUS'),
(12319914, 'Saidee Favela', 'Delivery Driver', 1, 6, '31935.00', 'Saidee.Favela@kilburnazon.com', '1999-04-16', '94 Ruskin Street', '2016-11-10', 'Full-Time', 'ZV971333B', '$2y$10$1b16750dca057bb957e86O1ZGSYh2MBcvqeS3xdL7HnzudfjRdBdO'),
(13110482, 'Jayme Greiswood', 'Accountant', 5, 7, '33681.00', 'Jayme.Greiswood@kilburnazon.com', '1991-11-11', '70 Farragut Lane', '2018-08-16', 'Full-Time', 'PH455369B', '$2y$10$1975bb61aec59523d8482ulywpMpqzsnElxZ1ZsBDsxrJYkGZ4lPe'),
(13111738, 'Mirabella Gullane', 'Accountant', 5, 3, '38988.00', 'Mirabella.Gullane@kilburnazon.com', '1996-05-20', '3 Beilfuss Trail', '2020-12-28', 'Part-Time', 'KF883937B', '$2y$10$943391872ce90ffc26f39OptQp.C3Icxlc0K8mTNIu9aI4X/JTJ5a'),
(13117262, 'Samara Le febre', 'Accountant', 5, 3, '44372.00', 'Samara.Le febre@kilburnazon.com', '1990-05-16', '200 Delladonna Terrace', '2021-12-14', 'Full-Time', 'XA964107B', '$2y$10$efc11a82b0e663e4f6b88OEu56Jk9/2yd89Sat/xxWhmSCujhKF3K'),
(13211973, 'Elden Toy', 'Financial Analyst', 5, 3, '39153.00', 'Elden.Toy@kilburnazon.com', '2004-06-04', '2816 Florence Crossing', '2023-01-02', 'Full-Time', 'NL822476D', '$2y$10$3776044369a5ae3f5d825ufnRmxdeBvgClZTNKZxmjclaSBnByxJK'),
(13212738, 'Paolo Lewin', 'Financial Analyst', 5, 7, '32254.00', 'Paolo.Lewin@kilburnazon.com', '1995-07-27', '84332 Oak Plaza', '2020-08-13', 'Full-Time', 'RI019366A', '$2y$10$3edb1d600b2921910423fu7LU4LT0I.ek8xOcRzzqYdKCcsmCLsaC'),
(14111094, 'Gerek Davenell', 'Brand Developer', 2, 3, '28285.00', 'Gerek.Davenell@kilburnazon.com', '1993-07-28', '057 Dixon Park', '2020-09-20', 'Freelance', 'ZX739819A', '$2y$10$758c932f3d098459548ecev6D.EdqAeo1EDM48byD0YT4dtArdyHy'),
(14113626, 'Eberhard Pepi', 'Brand Developer', 2, 7, '23218.00', 'Eberhard.Pepi@kilburnazon.com', '1978-09-03', '4323 Vernon Lane', '2020-08-11', 'Full-Time', 'BY151362A', '$2y$10$19fe1a7236f17bdc9e67auVd2eeNlI6GciTnD6XcHgAhsA/iE.d1i'),
(14118236, 'Emogene Burchard', 'Brand Developer', 2, 9, '25249.00', 'Emogene.Burchard@kilburnazon.com', '1988-07-19', '25 Arkansas Trail', '2022-09-29', 'Part-Time', 'UZ112160A', '$2y$10$fea4a4906fe6162bd4bb1uJczQ4LNJDKbTI8Rf1ZV3bBEFrhERX86'),
(14119372, 'Peirce Stoyell', 'Brand Developer', 2, 3, '22515.00', 'Peirce.Stoyell@kilburnazon.com', '1982-10-03', '903 Claremont Street', '2020-10-13', 'Freelance', 'VQ308399D', '$2y$10$3003ed886712f08eced8fegjHWZevJahgRGxnncsISG55okq/tXdi'),
(14212158, 'Zacharias Tomlett', 'Industry Researcher', 2, 3, '28703.00', 'Zacharias.Tomlett@kilburnazon.com', '1986-08-20', '679 Brown Hill', '2018-05-01', 'Full-Time', 'TK940382B', '$2y$10$9c60c8e4e0185ba6ed0eeu9lReemawX32YVjJEHIlHmL3NmhdeT6e'),
(14213503, 'Merle Lehrahan', 'Industry Researcher', 2, 3, '29514.00', 'Merle.Lehrahan@kilburnazon.com', '1990-12-16', '22 Aberg Trail', '2024-03-03', 'Full-Time', 'CP398627A', '$2y$10$90c1ec342fe940cb8f63auoyRlHrzYLqGCCxlrv9P2cTWwNt7fmMa'),
(14216011, 'Berny Mountstephen', 'Industry Researcher', 2, 3, '24129.00', 'Berny.Mountstephen@kilburnazon.com', '1986-12-16', '5347 Vermont Parkway', '2020-11-07', 'Full-Time', 'CM316192A', '$2y$10$311b47d6663eaeefa1ebdOeHHNSlbH8LiAAlAHDnQVqT2d/cR36XW'),
(14216103, 'Doretta Lavrick', 'Industry Researcher', 2, 3, '25206.00', 'Doretta.Lavrick@kilburnazon.com', '2002-03-02', '72342 Swallow Drive', '2019-10-11', 'Full-Time', 'IN506488A', '$2y$10$275357c0e25a2fa63409buVAwhnoxyBCiQTjOtTvoi1/aTVALmtXi'),
(14218309, 'Colette McChruiter', 'Industry Researcher', 2, 9, '28946.00', 'Colette.McChruiter@kilburnazon.com', '1996-09-27', '227 Green Ridge Junction', '2023-05-01', 'Freelance', 'YK615192A', '$2y$10$853d8ff70de84f0cb2172uIRt2QWIHR/7B6TGqTozC63j339FcRXy'),
(14219116, 'Cosmo Challicombe', 'Industry Researcher', 2, 7, '27254.00', 'Cosmo.Challicombe@kilburnazon.com', '1997-02-13', '87 Comanche Trail', '2019-11-29', 'Full-Time', 'IB014432A', '$2y$10$4e5f96df54821f37beac3eGoki7TV21vV/VNy7Kj.OPt6NgQXI9We'),
(14311409, 'Karlotte Jeffry', 'Product Designer', 2, 7, '23759.00', 'Karlotte.Jeffry@kilburnazon.com', '1991-07-20', '964 Fordem Drive', '2023-11-13', 'Full-Time', 'VP996371C', '$2y$10$0bb0813e0232d9378f831OxCC.USczG3j1dzdSmYxaQNJ/xR/OMV.'),
(14311984, 'Annis Cranna', 'Product Designer', 2, 9, '24243.00', 'Annis.Cranna@kilburnazon.com', '1987-08-17', '26 Bay Court', '2021-05-18', 'Full-Time', 'RJ336182A', '$2y$10$89ff635398a4406e350d3ua07X.Ewqz3i0onoXpHZFFFa5xz5eS3u'),
(14312012, 'Ondrea Brewitt', 'Product Designer', 2, 7, '22872.00', 'Ondrea.Brewitt@kilburnazon.com', '1979-12-18', '47 Welch Way', '2016-06-02', 'Full-Time', 'WQ882395C', '$2y$10$b6fc93115a3b6718f2e05uFOUU1BlWuuh8hpmkLDP4LP/aJ/lBRSS'),
(14312778, 'Andris O''Coskerry', 'Product Designer', 2, 9, '23747.00', 'Andris.O''Coskerry@kilburnazon.com', '1988-04-08', '70267 Hallows Plaza', '2017-04-05', 'Full-Time', 'DE252849D', '$2y$10$aaa2217ced414ee11eb5auOj4zMUz9zTJBmaRzuD2DMAgdIFpyS1m'),
(14315369, 'Uta Ashbee', 'Product Designer', 2, 3, '23762.00', 'Uta.Ashbee@kilburnazon.com', '1989-10-09', '73746 Commercial Pass', '2015-12-30', 'Full-Time', 'RY032334C', '$2y$10$742a78041103d523ace50urEuCOqYoHlJNrYLqy2JtHw/Sf29BkKK'),
(14316158, 'Janessa Hilldrup', 'Brand Developer', 2, 3, '24861.74', 'Janessa.Hilldrup@kilburnazon.com', '2008-07-12', '7 Dorton Way', '2016-08-21', 'Full-Time', 'JO147528A', '$2y$10$3859bc059b576d9f3ca2auTAr//lzYULT9rzVgpz6NKSpd/uxiF6.'),
(14316558, 'Portie Shera', 'Product Designer', 2, 7, '25682.00', 'Portie.Shera@kilburnazon.com', '1989-12-28', '263 Old Gate Road', '2016-02-04', 'Full-Time', 'AU408831D', '$2y$10$d646260c94ce883e404b0uiWMtCQdTJ4gPZDbZyFdJpzkaj2039J6'),
(14319195, 'Loutitia Marsay', 'Product Designer', 2, 7, '29351.00', 'Loutitia.Marsay@kilburnazon.com', '1999-05-15', '19713 Jenna Trail', '2020-10-30', 'Full-Time', 'KF921497D', '$2y$10$9089e36fefba48309bf9auQwFikBvuMyaTd0w1tFGdyCc5biqoV4q'),
(14319749, 'Brendon Pinck', 'Product Designer', 2, 7, '25881.00', 'Brendon.Pinck@kilburnazon.com', '1983-03-15', '1 Aberg Road', '2021-09-10', 'Full-Time', 'QT527452D', '$2y$10$75e1e3b8b715f1d4d99d1ufs9Tty02JKKkUNaH6GfMUs.GNouYbdW'),
(14319953, 'Cornelle Plowright', 'Product Designer', 2, 7, '28686.00', 'Cornelle.Plowright@kilburnazon.com', '1993-03-15', '8902 Eastlawn Court', '2015-03-22', 'Full-Time', 'UG075011C', '$2y$10$b00622567ad129d116740ueBGoYWjFkXuAXPHhPfWOr0cdCFH4ofC'),
(15111844, 'Tiphany Ricci', 'Front End Developer', 4, 3, '38197.00', 'Tiphany.Ricci@kilburnazon.com', '1987-12-19', '71746 Division Court', '2018-11-21', 'Freelance', 'OJ317301B', '$2y$10$13166013ee49b45a7a8f2uXowSZIrgPhILPp1pPtwnhQ5Tn5A69eu'),
(15112846, 'Quintina Stannard', 'Front End Developer', 4, 3, '48586.00', 'Quintina.Stannard@kilburnazon.com', '2002-10-24', '695 Mariners Cove Court', '2018-04-30', 'Part-Time', 'OS711286D', '$2y$10$af409a6927879f9e729b8eALIDYBl00c.7MnuZiw9QO/3DWbQZDnm'),
(15113827, 'Codie Beards', 'Front End Developer', 4, 7, '38820.00', 'Codie.Beards@kilburnazon.com', '2004-11-17', '7 Corben Road', '2024-03-12', 'Freelance', 'QS611097B', '$2y$10$12a4ee7b711a285375978uUpeKVWgAvOIlJvEr8btWV46HAZXRa6O'),
(15114920, 'Archie Mongeot', 'Front End Developer', 4, 7, '46420.00', 'Archie.Mongeot@kilburnazon.com', '1986-06-05', '210 Lake View Pass', '2023-04-05', 'Freelance', 'DS458797C', '$2y$10$10f85189c2a4fd984e4c6uZ2cxMClzUezjCz71mRwvc04eYx3XQXW'),
(15118902, 'Torrey Lidgertwood', 'Front End Developer', 4, 3, '37008.00', 'Torrey.Lidgertwood@kilburnazon.com', '2006-02-12', '366 Eagle Crest Park', '2023-05-07', 'Full-Time', 'MB541802C', '$2y$10$f575c455262f83354be39eeF3YUgIUjzUZIQs.pxvORFn8oOwyP3O'),
(15119246, 'Felisha Folke', 'Front End Developer', 4, 9, '38958.00', 'Felisha.Folke@kilburnazon.com', '1982-07-29', '0773 Del Mar Place', '2018-08-14', 'Part-Time', 'DY315283B', '$2y$10$31686ea5a818f4159768eeoRiAooqDII7EAoSmQv4ZrmSddxfvy2K'),
(15119273, 'Jolene Leeuwerink', 'Front End Developer', 4, 9, '43182.00', 'Jolene.Leeuwerink@kilburnazon.com', '1989-03-28', '7 Comanche Hill', '2018-01-24', 'Part-Time', 'FL470973C', '$2y$10$707441a603ec29232eef9upOLKOCSDBwL.KO0Zv9WpC4CHUEf52du'),
(15210019, 'Philipa Secret', 'Back End Developer', 4, 9, '39583.00', 'Philipa.Secret@kilburnazon.com', '1995-12-15', '02657 Summit Place', '2020-02-05', 'Part-Time', 'BU955906D', '$2y$10$349c530dfe00587765d0auycBhldDa6ThnazrPykJCiOvT22s0mna'),
(15211173, 'Colas Rignoldes', 'Back End Developer', 4, 7, '35925.00', 'Colas.Rignoldes@kilburnazon.com', '1982-09-21', '1448 Springview Point', '2022-04-09', 'Full-Time', 'TM708308D', '$2y$10$30713572377e8d51f241du2NmqfqBcD6KObm1FDpMs5nnX7XMP4eS'),
(15212726, 'Ad Gitthouse', 'Back End Developer', 4, 3, '38896.00', 'Ad.Gitthouse@kilburnazon.com', '2008-05-06', '85018 Bluejay Way', '2018-08-21', 'Full-Time', 'YF342757B', '$2y$10$beb6ba4d244a9d106d9b7uId5cGOsESfxd7v25fMpLUKGMi6sJFou'),
(15214928, 'Eb Scotter', 'Back End Developer', 4, 7, '35585.00', 'Eb.Scotter@kilburnazon.com', '2001-09-25', '8295 Milwaukee Junction', '2021-11-14', 'Freelance', 'UQ114832D', '$2y$10$6518ad6d2af50312a1ee1ugRO8YeAhw/tS6SiAF.PF5D3gVgaZNSu'),
(15218274, 'Brooke Bevir', 'Back End Developer', 4, 9, '41271.00', 'Brooke.Bevir@kilburnazon.com', '1992-12-08', '9456 Charing Cross Parkway', '2020-04-15', 'Full-Time', 'SJ671620A', '$2y$10$ffafacb65b7b249c6284eutDYo8hbmQh6U4OEqXTBxM326WU5j.rS'),
(15310538, 'Barnie Howsden', 'Full Stack Developer', 4, 3, '78124.00', 'Barnie.Howsden@kilburnazon.com', '2004-05-28', '940 Green Ridge Crossing', '2017-04-26', 'Part-Time', 'QW437381C', '$2y$10$d5b19748559556ac1dd2buZqcVS4zTAUACtVDmxR4ZylC90szbts6'),
(15311928, 'Hobard McQuillen', 'Full Stack Developer', 4, 3, '68912.00', 'Hobard.McQuillen@kilburnazon.com', '1981-12-30', '147 Clarendon Lane', '2023-11-24', 'Part-Time', 'VN239373D', '$2y$10$fcd0ac2a19db14653f40aus7WV9kHan.ITdKmHJTLJ5csBjOuGuH.'),
(15311947, 'Tamqrah Havill', 'Full Stack Developer', 4, 7, '89016.00', 'Tamqrah.Havill@kilburnazon.com', '1974-11-30', '03 Monument Trail', '2019-11-23', 'Part-Time', 'ZU142453A', '$2y$10$b257c62a56a3530dead1eOpktpX6X/.DuFrMVVcFMklX/XHp.R9ZC'),
(15314926, 'Brunhilde Doring', 'Full Stack Developer', 4, 3, '82064.00', 'Brunhilde.Doring@kilburnazon.com', '1989-03-04', '8 Canary Terrace', '2023-06-05', 'Full-Time', 'DY737542D', '$2y$10$c96df3efd8becab864f8ducBoF0RYCqF/8iNiZUpY3lr2MFdK4Ytm'),
(15413482, 'Brande Setch', 'Junior Developer', 4, 7, '53173.00', 'Brande.Setch@kilburnazon.com', '2000-06-01', '2 Columbus Terrace', '2020-09-11', 'Full-Time', 'CM199844A', '$2y$10$470c4733ed435524201a8OPaG/44S2esySRtgaf7zDd7aosDGEhj.'),
(15413871, 'Tobit Blacker', 'Junior Developer', 4, 9, '22000.00', 'Tobit.Blacker@kilburnazon.com', '2005-09-26', '77241 Arapahoe Court', '2023-01-21', 'Internship', 'PX409930A', '$2y$10$3647349ec305c9b20c017u/zCTFej1rPAsc7zabv7k0kCV/IYB8Nu'),
(15419183, 'Bevvy Counihan', 'Junior Developer', 4, 9, '95590.00', 'Bevvy.Counihan@kilburnazon.com', '1992-04-05', '20943 Everett Park', '2023-07-04', 'Part-Time', 'CU409429A', '$2y$10$d1c4cbfedc6db81f6503ae7RemcKIm/2pgjM6.QBvvuWJm8iAET7.'),
(15419236, 'Raynard Scriviner', 'Junior Developer', 4, 7, '68175.00', 'Raynard.Scriviner@kilburnazon.com', '2008-03-27', '531 Hoard Place', '2023-03-26', 'Part-Time', 'ST135719D', '$2y$10$f548acef88aea7ba8f5f3usZooDNGJzXbgcp7tMIqcUV/S/jyU6yS'),
(15419427, 'Fergus Blacker', 'Junior Developer', 4, 9, '22000.00', 'Fergus.Blacker@kilburnazon.com', '2005-09-26', '77241 Arapahoe Court', '2023-01-21', 'Internship', 'AJ281735A', '$2y$10$0a6af3d28fce5f69a7598eyX5Gdx.bbmkcePo9VZylhBFPcI58oXW'),
(15512916, 'Sherye Larrat', 'Cyber Security', 4, 7, '63743.00', 'Sherye.Larrat@kilburnazon.com', '1993-12-23', '700 Harper Alley', '2018-03-08', 'Part-Time', 'ZK749313A', '$2y$10$f0a3a2049d4390d38cf6aOTI0InzZ6HZETxf3XRZ6X82zVvmJt6zS'),
(15518273, 'Julissa Pedrocchi', 'Cyber Security', 4, 3, '62946.00', 'Julissa.Pedrocchi@kilburnazon.com', '1989-02-28', '23483 Clove Circle', '2022-02-21', 'Part-Time', 'XA340620B', '$2y$10$c61844d640265f3ef1853O0FfZre3OasRXUdC0mAXtOZEFE./PuPW'),
(15518274, 'Robot 1', 'Accountant', 5, 3, '290000.00', 'robot@kilburnazon.com', '2007-12-10', 'London Webminister Square', '2024-11-23', 'Part-Time', 'RB000000', ''),
(15518276, 'Malissia Jonsson', 'Front End Developer', 4, 3, '39000.00', 'Malissia.Jonsson@kilburnazon.com', '2007-12-10', '29416 Grover Alley, London', '2024-11-28', 'Freelance', 'PS152291R', '');

-- --------------------------------------------------------

--
-- Table structure for table `employee_leave`
--

CREATE TABLE `employee_leave` (
  `Employee_ID` int(11) NOT NULL,
  `Start_Date` date NOT NULL,
  `End_Date` date NOT NULL,
  `Remaining_Leave_Days` int(11) NOT NULL DEFAULT '30',
  `Leave_Type` enum('Annual Leave','Sick Leave','Personal Leave') NOT NULL,
  `Explanation` text,
  `Progress` enum('None','Pending','Approved','Rejected') DEFAULT 'None'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `employee_leave`
--

INSERT INTO `employee_leave` (`Employee_ID`, `Start_Date`, `End_Date`, `Remaining_Leave_Days`, `Leave_Type`, `Explanation`, `Progress`) VALUES
(1111111, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(1221265, '2024-11-21', '2024-11-22', 30, 'Sick Leave', '', 'Rejected'),
(1221452, '2024-11-22', '2024-11-25', 26, 'Sick Leave', 'Feeling unwell because of bad flu and cannot go to work', 'Approved'),
(1221709, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(1221792, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(1221832, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(1221908, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(11123211, '2024-10-14', '2024-10-17', 26, 'Annual Leave', NULL, 'Approved'),
(11214682, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(11223214, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(11224403, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(11226496, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(11229804, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12110062, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12111088, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12111522, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12112639, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12112712, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12112750, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12113642, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12113666, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12114168, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12116288, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12116601, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12118412, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12211065, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12211197, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12211317, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12211356, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12211384, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12211435, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12211587, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12211691, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12211861, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212092, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212102, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212104, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212133, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212155, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212183, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212299, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212488, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212691, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212751, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212803, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212831, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212901, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212982, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12212991, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213124, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213338, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213491, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213598, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213724, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213809, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213841, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213973, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213974, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12213983, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214007, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214028, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214048, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214105, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214121, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214152, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214303, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214418, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214573, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214750, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12214822, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215160, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215254, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215263, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215349, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215479, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215484, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215504, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215537, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215562, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215594, '2024-05-13', '2024-05-30', 12, 'Annual Leave', 'Holiday', 'Approved'),
(12215734, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215785, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215805, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215877, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12215968, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12216093, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12216138, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12216285, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12216342, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12217046, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12217234, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12217291, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12217385, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12217466, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12217623, '2024-11-29', '2024-11-30', 28, 'Sick Leave', 'Headache', 'Approved'),
(12217795, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12217867, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12217876, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12218012, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12218053, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12218242, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12218688, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12218788, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12218834, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12218854, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12218878, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12218960, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219024, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219175, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219204, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219325, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219474, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219510, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219550, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219584, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219595, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219646, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219701, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12219779, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12311037, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12311055, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12311153, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12311581, '2024-11-27', '2024-11-30', 26, 'Annual Leave', 'With Family', 'Approved'),
(12311667, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12311703, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12312622, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12312658, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12312661, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12312718, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12313264, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12313366, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12313725, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12313980, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12314042, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12314327, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12314528, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12314667, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12315187, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12315752, '2025-03-02', '2025-03-10', 21, 'Annual Leave', 'Take a Holiday', 'Approved'),
(12315825, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12315928, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12316053, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12316237, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12316925, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12317808, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12317934, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12318662, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12319513, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(12319914, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(13110482, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(13111738, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(13117262, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(13211973, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(13212738, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14111094, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14113626, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14118236, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14119372, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14212158, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14213503, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14216011, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14216103, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14218309, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14219116, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14311409, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14311984, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14312012, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14312778, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14315369, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14316158, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14316558, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14319195, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14319749, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(14319953, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15111844, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15112846, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15113827, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15114920, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15118902, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15119246, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15119273, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15210019, '2024-11-25', '2024-11-30', 24, 'Personal Leave', 'Private issue to deal with', 'Approved'),
(15210392, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15211173, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15212726, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15214928, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15218274, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15310538, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15311928, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15311947, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15314926, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15413482, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15413871, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15419183, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15419236, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15419427, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15512916, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None'),
(15518273, '0000-00-00', '0000-00-00', 30, 'Annual Leave', NULL, 'None');

-- --------------------------------------------------------

--
-- Table structure for table `new_employee_log`
--

CREATE TABLE `new_employee_log` (
  `Log_ID` int(11) NOT NULL,
  `Employee_ID` int(11) NOT NULL,
  `Employee_Name` varchar(100) DEFAULT NULL,
  `Position` varchar(100) DEFAULT NULL,
  `Department` varchar(100) DEFAULT NULL,
  `Office` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Hired_Date` date DEFAULT NULL,
  `Contract_Type` varchar(50) DEFAULT NULL,
  `Created_At` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `new_employee_log`
--

INSERT INTO `new_employee_log` (`Log_ID`, `Employee_ID`, `Employee_Name`, `Position`, `Department`, `Office`, `Email`, `Hired_Date`, `Contract_Type`, `Created_At`) VALUES
(1, 15518274, 'Robot 1', 'Accountant', 'Finance', 'Lewis Building', 'robot@kilburnazon.com', '2024-11-23', 'Part-Time', '2024-11-23 21:12:00'),
(3, 15518276, 'Malissia Jonsson', 'Front End Developer', 'Technology', 'Lewis Building', 'Malissia.Jonsson@kilburnazon.com', '2024-11-28', 'Freelance', '2024-11-29 16:25:26');

-- --------------------------------------------------------

--
-- Table structure for table `office`
--

CREATE TABLE `office` (
  `Office_ID` int(3) NOT NULL,
  `Office_Name` varchar(50) NOT NULL,
  `City` varchar(20) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Phone` varchar(15) DEFAULT NULL,
  `Website` varchar(255) DEFAULT NULL,
  `Description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `office`
--

INSERT INTO `office` (`Office_ID`, `Office_Name`, `City`, `Address`, `Phone`, `Website`, `Description`) VALUES
(1, 'England Central Distribution Centre', NULL, NULL, NULL, NULL, NULL),
(2, 'Scotland Distribution Centre', NULL, NULL, NULL, NULL, NULL),
(3, 'Lewis Building', NULL, NULL, NULL, NULL, NULL),
(4, 'England North Distribution Centre', NULL, NULL, NULL, NULL, NULL),
(5, 'Wales Distribution Centre', NULL, NULL, NULL, NULL, NULL),
(6, 'England South Distribution Centre', NULL, NULL, NULL, NULL, NULL),
(7, 'Kilburn Building', NULL, NULL, NULL, NULL, NULL),
(8, 'Northern Ireland Distribution Centre', NULL, NULL, NULL, NULL, NULL),
(9, 'Broadgate Tower', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `Order_ID` int(11) NOT NULL,
  `Order_Date` date NOT NULL,
  `Product_ID` int(11) NOT NULL,
  `Customer_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `Product_ID` int(11) NOT NULL,
  `Product_Name` varchar(255) NOT NULL,
  `Manufacturer` varchar(100) NOT NULL,
  `Price` decimal(10,0) NOT NULL,
  `Stock_Number` int(11) NOT NULL,
  `Reviews_Number` int(11) DEFAULT NULL,
  `Questions_Answered_Number` int(11) DEFAULT NULL,
  `Average_Review_Rating` decimal(10,0) DEFAULT NULL,
  `Category` varchar(255) NOT NULL,
  `Description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `promotion_history`
--

CREATE TABLE `promotion_history` (
  `ID` int(11) NOT NULL,
  `Employee_ID` int(11) NOT NULL,
  `Promotion_Date` date DEFAULT NULL,
  `Old_Position` varchar(100) DEFAULT NULL,
  `New_Position` varchar(100) DEFAULT NULL,
  `Old_Salary` decimal(10,2) DEFAULT NULL,
  `New_Salary` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `promotion_history`
--

INSERT INTO `promotion_history` (`ID`, `Employee_ID`, `Promotion_Date`, `Old_Position`, `New_Position`, `Old_Salary`, `New_Salary`) VALUES
(2, 12110062, '2024-11-15', 'Health & Safety Officer', 'Cyber Security', '28546.00', '29973.30'),
(3, 1111111, '2024-11-23', 'CTO', 'CEO', '1157.63', '1198.15'),
(4, 14316158, '2024-11-29', 'Product Designer', 'Brand Developer', '24021.00', '24861.73');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `Order_ID` int(11) NOT NULL,
  `Rating` decimal(10,0) NOT NULL,
  `Comments` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `terminated_employee_log`
--

CREATE TABLE `terminated_employee_log` (
  `Log_ID` int(11) NOT NULL,
  `Employee_ID` int(11) NOT NULL,
  `Employee_Name` varchar(100) DEFAULT NULL,
  `Position` varchar(100) DEFAULT NULL,
  `Department` varchar(100) DEFAULT NULL,
  `Office` varchar(100) DEFAULT NULL,
  `Salary` decimal(10,2) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Date_of_Birth` date DEFAULT NULL,
  `Home_Address` varchar(255) DEFAULT NULL,
  `Hired_Date` date DEFAULT NULL,
  `Contract_Type` varchar(50) DEFAULT NULL,
  `National_Insurance_Number` varchar(50) DEFAULT NULL,
  `Emergency_Name` varchar(100) DEFAULT NULL,
  `Emergency_Relationship` varchar(50) DEFAULT NULL,
  `Emergency_Phone_Number` varchar(50) DEFAULT NULL,
  `Termination_Date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Deleted_By` int(11) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `terminated_employee_log`
--

INSERT INTO `terminated_employee_log` (`Log_ID`, `Employee_ID`, `Employee_Name`, `Position`, `Department`, `Office`, `Salary`, `Email`, `Date_of_Birth`, `Home_Address`, `Hired_Date`, `Contract_Type`, `National_Insurance_Number`, `Emergency_Name`, `Emergency_Relationship`, `Emergency_Phone_Number`, `Termination_Date`, `Deleted_By`) VALUES
(1, 15518275, 'Jiaxing Zheng', 'Factory Worker', 'Operations', 'Wales Distribution Centre', '23000.00', 'jiaxing@kilburnazon.com', '2004-06-21', 'Kilburn Buidling, Manchester', '2018-07-08', 'Full-Time', 'JZ0000000', 'Cong Wan', 'Friend', '', '2024-11-24 16:06:39', 1111111),
(3, 15210392, 'Gert Romagnosi', 'Back End Developer', 'Technology', 'Kilburn Building', '37617.00', 'Gert.Romagnosi@kilburnazon.com', '1995-04-29', '81 Mallard Alley', '2016-08-21', 'Full-Time', 'TG492624A', 'Jilly Fullbrook', 'Girlfriend', '07405 079997', '2024-11-28 23:43:39', 12315752);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Customer_ID`);

--
-- Indexes for table `delivery_driver`
--
ALTER TABLE `delivery_driver`
  ADD PRIMARY KEY (`Employee_ID`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`Department_ID`);

--
-- Indexes for table `department_office`
--
ALTER TABLE `department_office`
  ADD PRIMARY KEY (`Department_ID`,`Office_ID`),
  ADD KEY `Office_ID` (`Office_ID`);

--
-- Indexes for table `distribution_centre`
--
ALTER TABLE `distribution_centre`
  ADD PRIMARY KEY (`Office_ID`);

--
-- Indexes for table `emergency_contact`
--
ALTER TABLE `emergency_contact`
  ADD PRIMARY KEY (`Employee_ID`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`Employee_ID`),
  ADD KEY `employee_department_fk` (`Department_ID`);

--
-- Indexes for table `employee_leave`
--
ALTER TABLE `employee_leave`
  ADD PRIMARY KEY (`Employee_ID`);

--
-- Indexes for table `new_employee_log`
--
ALTER TABLE `new_employee_log`
  ADD PRIMARY KEY (`Log_ID`),
  ADD KEY `fk_employee_id` (`Employee_ID`);

--
-- Indexes for table `office`
--
ALTER TABLE `office`
  ADD PRIMARY KEY (`Office_ID`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`Order_ID`),
  ADD KEY `Customer_ID` (`Customer_ID`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`Product_ID`);

--
-- Indexes for table `promotion_history`
--
ALTER TABLE `promotion_history`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `promotion_history_fk_employee_id` (`Employee_ID`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`Order_ID`);

--
-- Indexes for table `terminated_employee_log`
--
ALTER TABLE `terminated_employee_log`
  ADD PRIMARY KEY (`Log_ID`),
  ADD KEY `Employee_ID` (`Employee_ID`),
  ADD KEY `Deleted_By` (`Deleted_By`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `Employee_ID` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=15518277;
--
-- AUTO_INCREMENT for table `new_employee_log`
--
ALTER TABLE `new_employee_log`
  MODIFY `Log_ID` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `promotion_history`
--
ALTER TABLE `promotion_history`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `terminated_employee_log`
--
ALTER TABLE `terminated_employee_log`
  MODIFY `Log_ID` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `department_office`
--
ALTER TABLE `department_office`
  ADD CONSTRAINT `department_office_ibfk_1` FOREIGN KEY (`Office_ID`) REFERENCES `office` (`Office_ID`);

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `employee_department_fk` FOREIGN KEY (`Department_ID`) REFERENCES `department` (`Department_ID`),
  ADD CONSTRAINT `employee_ibfk_1` FOREIGN KEY (`Department_ID`) REFERENCES `department` (`Department_ID`);

--
-- Constraints for table `new_employee_log`
--
ALTER TABLE `new_employee_log`
  ADD CONSTRAINT `fk_employee_id` FOREIGN KEY (`Employee_ID`) REFERENCES `employee` (`Employee_ID`) ON DELETE CASCADE;

--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `order_ibfk_1` FOREIGN KEY (`Customer_ID`) REFERENCES `customer` (`Customer_ID`);

--
-- Constraints for table `promotion_history`
--
ALTER TABLE `promotion_history`
  ADD CONSTRAINT `promotion_history_fk_employee_id` FOREIGN KEY (`Employee_ID`) REFERENCES `employee` (`Employee_ID`) ON DELETE CASCADE;

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`Order_ID`) REFERENCES `order` (`Order_ID`);

--
-- Constraints for table `terminated_employee_log`
--
ALTER TABLE `terminated_employee_log`
  ADD CONSTRAINT `terminated_employee_log_ibfk_2` FOREIGN KEY (`Deleted_By`) REFERENCES `employee` (`Employee_ID`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
