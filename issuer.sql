
-- --------------------------------------------------------

--
-- Table structure for table `issuer`
--

CREATE TABLE `issuer` (
  `id` int NOT NULL,
  `desg` varchar(75) NOT NULL,
  `mobileno` varchar(15) DEFAULT NULL,
  `userid` varchar(45) DEFAULT NULL,
  `pass` varchar(250) DEFAULT NULL
) ;

--
-- Dumping data for table `issuer`
--

INSERT INTO `issuer` (`id`, `desg`, `mobileno`, `userid`, `pass`) VALUES
(1, 'Administrator', '1234567890', 'user1', 'user1'),
(2, 'SECOND ADMIN', '7008213547', 'user2', 'user2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `issuer`
--
ALTER TABLE `issuer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `desg` (`desg`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `issuer`
--
ALTER TABLE `issuer`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

 
