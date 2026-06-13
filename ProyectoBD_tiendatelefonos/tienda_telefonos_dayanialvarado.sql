-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 12, 2026 at 09:51 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tienda_telefonos`
--

-- --------------------------------------------------------

--
-- Table structure for table `baja`
--

CREATE TABLE `baja` (
  `id_baja` int NOT NULL,
  `id_telefono` int DEFAULT NULL,
  `fecha_baja` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `baja`
--

INSERT INTO `baja` (`id_baja`, `id_telefono`, `fecha_baja`) VALUES
(3, 23, '2026-06-12'),
(4, 25, '2026-06-12');

-- --------------------------------------------------------

--
-- Table structure for table `color`
--

CREATE TABLE `color` (
  `id_color` int NOT NULL,
  `nombre_color` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `color`
--

INSERT INTO `color` (`id_color`, `nombre_color`) VALUES
(7, 'Morado'),
(12, 'Negro'),
(8, 'Rosado'),
(10, 'Verde'),
(6, 'Verde pastel');

-- --------------------------------------------------------

--
-- Table structure for table `costo`
--

CREATE TABLE `costo` (
  `id_precio` int NOT NULL,
  `id_marca` int DEFAULT NULL,
  `id_modelo` int DEFAULT NULL,
  `id_color` int DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `costo`
--

INSERT INTO `costo` (`id_precio`, `id_marca`, `id_modelo`, `id_color`, `precio`) VALUES
(2, 11, 2, NULL, 1339.00),
(3, 11, 3, NULL, 939.00),
(4, 11, 4, NULL, 849.00),
(5, 12, 5, NULL, 1919.00),
(6, 12, 6, NULL, 849.00),
(7, 12, 7, NULL, 3339.00),
(8, 13, 8, NULL, 850.00),
(9, 13, 9, NULL, 1730.00),
(10, 13, 10, NULL, 400.00),
(11, 14, 11, NULL, 950.00),
(12, 14, 12, NULL, 800.00),
(13, 14, 13, NULL, 1250.00),
(14, 14, 14, NULL, 1340.00),
(15, 14, 15, NULL, 480.00),
(23, 26, 26, 12, 8000.00);

-- --------------------------------------------------------

--
-- Table structure for table `marca`
--

CREATE TABLE `marca` (
  `id_marca` int NOT NULL,
  `nombre_marca` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `marca`
--

INSERT INTO `marca` (`id_marca`, `nombre_marca`) VALUES
(13, 'ALCATEL'),
(26, 'Iphone'),
(14, 'LG'),
(11, 'NOKIA'),
(22, 'Samsung'),
(12, 'SONY ERICSSON');

-- --------------------------------------------------------

--
-- Table structure for table `modelo`
--

CREATE TABLE `modelo` (
  `id_modelo` int NOT NULL,
  `nombre_modelo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `id_marca` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `modelo`
--

INSERT INTO `modelo` (`id_modelo`, `nombre_modelo`, `id_marca`) VALUES
(2, 'C1-01', 11),
(3, '6500C', 11),
(4, '5250A', 11),
(5, '1108', 12),
(6, 'XPERIA X8', 12),
(7, 'ST15', 12),
(8, 'OT-803A', 13),
(9, 'OT-890', 13),
(10, 'OT-900', 13),
(11, 'C305', 14),
(12, 'T565', 14),
(13, 'E400F', 14),
(14, 'GM360', 14),
(15, 'T310', 14),
(24, 'A56', 22),
(26, '14 Pro', 26);

-- --------------------------------------------------------

--
-- Table structure for table `telefono`
--

CREATE TABLE `telefono` (
  `id_telefono` int NOT NULL,
  `id_modelo` int DEFAULT NULL,
  `id_marca` int DEFAULT NULL,
  `id_color` int DEFAULT NULL,
  `IMEI` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `fecha_r` date DEFAULT NULL,
  `estado` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `telefono`
--

INSERT INTO `telefono` (`id_telefono`, `id_modelo`, `id_marca`, `id_color`, `IMEI`, `fecha_r`, `estado`) VALUES
(23, 24, 22, 10, '28102005', '2026-06-12', '0'),
(25, 26, 26, 12, '11122004', '2026-06-12', '0');

-- --------------------------------------------------------

--
-- Table structure for table `venta`
--

CREATE TABLE `venta` (
  `id_venta` int NOT NULL,
  `id_telefono` int DEFAULT NULL,
  `precio` decimal(20,6) DEFAULT NULL,
  `fecha_v` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `venta`
--

INSERT INTO `venta` (`id_venta`, `id_telefono`, `precio`, `fecha_v`) VALUES
(21, 23, 15.000000, '2026-06-12'),
(22, 25, 8000.000000, '2026-06-12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `baja`
--
ALTER TABLE `baja`
  ADD PRIMARY KEY (`id_baja`),
  ADD KEY `FK1bajatelefono` (`id_telefono`);

--
-- Indexes for table `color`
--
ALTER TABLE `color`
  ADD PRIMARY KEY (`id_color`),
  ADD UNIQUE KEY `nombre_color` (`nombre_color`);

--
-- Indexes for table `costo`
--
ALTER TABLE `costo`
  ADD PRIMARY KEY (`id_precio`),
  ADD KEY `FK_costo_marca` (`id_marca`),
  ADD KEY `FK2costomodelo` (`id_modelo`),
  ADD KEY `FK3costocolor` (`id_color`);

--
-- Indexes for table `marca`
--
ALTER TABLE `marca`
  ADD PRIMARY KEY (`id_marca`),
  ADD UNIQUE KEY `nombre marca` (`nombre_marca`);

--
-- Indexes for table `modelo`
--
ALTER TABLE `modelo`
  ADD PRIMARY KEY (`id_modelo`),
  ADD UNIQUE KEY `nombre modelo` (`nombre_modelo`),
  ADD KEY `FK1modelomarca` (`id_marca`);

--
-- Indexes for table `telefono`
--
ALTER TABLE `telefono`
  ADD PRIMARY KEY (`id_telefono`),
  ADD UNIQUE KEY `IMEI` (`IMEI`),
  ADD KEY `FK1telefonomarca` (`id_marca`),
  ADD KEY `FK2telefonomodelo` (`id_modelo`),
  ADD KEY `FK3telefonocolor` (`id_color`);

--
-- Indexes for table `venta`
--
ALTER TABLE `venta`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `FK_venta_telefono` (`id_telefono`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `baja`
--
ALTER TABLE `baja`
  MODIFY `id_baja` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `color`
--
ALTER TABLE `color`
  MODIFY `id_color` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `costo`
--
ALTER TABLE `costo`
  MODIFY `id_precio` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `marca`
--
ALTER TABLE `marca`
  MODIFY `id_marca` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `modelo`
--
ALTER TABLE `modelo`
  MODIFY `id_modelo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `telefono`
--
ALTER TABLE `telefono`
  MODIFY `id_telefono` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `venta`
--
ALTER TABLE `venta`
  MODIFY `id_venta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `baja`
--
ALTER TABLE `baja`
  ADD CONSTRAINT `FK1bajatelefono` FOREIGN KEY (`id_telefono`) REFERENCES `telefono` (`id_telefono`) ON DELETE CASCADE;

--
-- Constraints for table `costo`
--
ALTER TABLE `costo`
  ADD CONSTRAINT `FK2costomodelo` FOREIGN KEY (`id_modelo`) REFERENCES `modelo` (`id_modelo`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK3costocolor` FOREIGN KEY (`id_color`) REFERENCES `color` (`id_color`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_costo_marca` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`id_marca`) ON DELETE CASCADE;

--
-- Constraints for table `modelo`
--
ALTER TABLE `modelo`
  ADD CONSTRAINT `FK1modelomarca` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`id_marca`) ON DELETE CASCADE;

--
-- Constraints for table `telefono`
--
ALTER TABLE `telefono`
  ADD CONSTRAINT `FK1telefonomarca` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`id_marca`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK2telefonomodelo` FOREIGN KEY (`id_modelo`) REFERENCES `modelo` (`id_modelo`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK3telefonocolor` FOREIGN KEY (`id_color`) REFERENCES `color` (`id_color`) ON DELETE CASCADE;

--
-- Constraints for table `venta`
--
ALTER TABLE `venta`
  ADD CONSTRAINT `FK_venta_telefono` FOREIGN KEY (`id_telefono`) REFERENCES `telefono` (`id_telefono`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
