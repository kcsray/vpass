CREATE TABLE `issuer` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `desg` VARCHAR(75) UNIQUE NOT NULL ,
  `mobileno` VARCHAR(15) NULL,
  `userid` VARCHAR(45) NULL,
  `pass` VARCHAR(250) NULL,
  PRIMARY KEY (`id`));

--

CREATE TABLE `hlp_vehicle` (
  `vno` VARCHAR(15) NOT NULL,
  `wname` VARCHAR(50) NULL,
  `issue_by` INT NULL,
  `issue_no` VARCHAR(10) NULL,
  `isuue_date` DATE NULL,
  `validity` VARCHAR(250) NULL,
  `purpose` VARCHAR(250) NULL,
  `cnt` int DEFAULT 0,
  PRIMARY KEY (`vno`));



 <input type="date" data-date="" data-date-format="DD MMMM YYYY" value="2015-08-09">