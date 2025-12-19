
-- --------------------------------------------------------

--
-- Table structure for table `hlp_vehicle`
--

CREATE TABLE `hlp_vehicle` (
  `vno` varchar(15) NOT NULL,
  `wname` varchar(50) DEFAULT NULL,
  `issue_by` int DEFAULT NULL,
  `issue_no` varchar(10) DEFAULT NULL,
  `isuue_date` date DEFAULT NULL,
  `validity` varchar(250) DEFAULT NULL,
  `purpose` varchar(250) DEFAULT NULL,
  `cnt` int DEFAULT '0'
) ;

--
-- Dumping data for table `hlp_vehicle`
--

INSERT INTO `hlp_vehicle` (`vno`, `wname`, `issue_by`, `issue_no`, `isuue_date`, `validity`, `purpose`, `cnt`) VALUES
('OD08E5204', 'Sharmishata Samantaray', 1, '420', '2020-04-15', '15-04-2025', 'Tesing', 0),
('OD08E9191', 'Kiranchand Samantaray', 1, '9191', '2020-04-15', 'unlimited', 'Test', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hlp_vehicle`
--
ALTER TABLE `hlp_vehicle`
  ADD PRIMARY KEY (`vno`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
