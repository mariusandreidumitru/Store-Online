-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 21, 2026 at 06:04 PM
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
-- Database: `prima_market`
--

-- --------------------------------------------------------

--
-- Table structure for table `comenzi`
--

CREATE TABLE `comenzi` (
  `id` int(11) NOT NULL,
  `id_utilizator` int(11) DEFAULT NULL,
  `nume_client` varchar(100) DEFAULT NULL,
  `adresa` text DEFAULT NULL,
  `telefon` varchar(20) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'In procesare',
  `data_comanda` timestamp NOT NULL DEFAULT current_timestamp(),
  `awb` varchar(50) DEFAULT NULL,
  `metoda_plata` varchar(20) DEFAULT 'Ramburs'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comenzi`
--



-- --------------------------------------------------------

--
-- Table structure for table `detalii_comenzi`
--

CREATE TABLE `detalii_comenzi` (
  `id` int(11) NOT NULL,
  `id_comanda` int(11) DEFAULT NULL,
  `nume_produs` varchar(255) DEFAULT NULL,
  `pret_la_momentul_achizitiei` decimal(10,2) DEFAULT NULL,
  `cantitate` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detalii_comenzi`
--

INSERT INTO `detalii_comenzi` (`id`, `id_comanda`, `nume_produs`, `pret_la_momentul_achizitiei`, `cantitate`) VALUES
(17, 17, 'Oferta Paste Cozonac+Drob Miel+1 Sticla Coca Cola 2,5L', 0.00, 1),
(18, 17, 'Penar echipat (32 piese)', 37.35, 1),
(19, 17, 'Set Acuarele 12 culori', 13.50, 1);

-- --------------------------------------------------------

--
-- Table structure for table `produse`
--

CREATE TABLE `produse` (
  `id` int(11) NOT NULL,
  `cod_produs` varchar(50) DEFAULT NULL,
  `nume` varchar(255) NOT NULL,
  `categorie` varchar(100) DEFAULT NULL,
  `pret` decimal(10,2) DEFAULT NULL,
  `imagine` varchar(255) DEFAULT NULL,
  `discount` varchar(50) DEFAULT NULL,
  `detalii` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produse`
--

INSERT INTO `produse` (`id`, `cod_produs`, `nume`, `categorie`, `pret`, `imagine`, `discount`, `detalii`) VALUES
(8, '1001', 'Mere pret/kg', 'Fructe', 2.00, 'uploads/1775752456_Gala_Simmons.png', '21', ''),
(9, '1200', 'Morcovi pret/kg', 'Legume', 3.00, 'uploads/1775752720_morcovi.jpg', NULL, ''),
(11, 'PM-FR-002', 'Banane Ecuador', 'Fructe', 6.90, 'uploads/1775773311_banane.jpg', '0', 'Banane coapte premium import Ecuador.'),
(12, 'PM-FR-003', 'Portocale Navel', 'Fructe', 5.50, 'uploads/1775773353_portocale.jpg', '0', 'Portocale dulci ideale pentru suc.'),
(13, 'PM-FR-004', 'Pere', 'Fructe', 8.00, 'uploads/1775773515_images.jpg', '0', 'Pere zemoase de sezon.'),
(14, 'PM-FR-005', 'Struguri Albi', 'Fructe', 12.00, 'uploads/1775773553_struguri.jpg', '0', 'Struguri albi fără sâmburi.'),
(15, 'PM-LG-001', 'Roșii Calibra', 'Legume', 9.50, 'uploads/rosii.jpg', NULL, 'Roșii de grădină cu gust autentic.'),
(16, 'PM-LG-002', 'Castraveți Fabio', 'Legume', 7.00, 'uploads/castraveti.jpg', NULL, 'Castraveți proaspeți tip cornișon.'),
(17, 'PM-LG-003', 'Cartofi Albi', 'Legume', 2.50, 'uploads/cartofi.jpg', NULL, 'Cartofi albi pentru gătit și prăjit.'),
(18, 'PM-LG-004', 'Ceapă Galbenă', 'Legume', 3.20, 'uploads/ceapa.jpg', NULL, 'Ceapă galbenă uscată calitatea I.'),
(19, 'PM-LG-005', 'Ardei Capia', 'Legume', 11.00, 'uploads/ardei.jpg', NULL, 'Ardei capia roșu foarte dulce.'),
(20, 'PM-LC-001', 'Lapte 3.5% Grăsime', 'Lactate', 7.50, 'uploads/lapte.jpg', NULL, 'Lapte integral pasteurizat 1L.'),
(21, 'PM-LC-002', 'Iaurt Grecesc 10%', 'Lactate', 4.20, 'uploads/iaurt.jpg', NULL, 'Iaurt cremos tip grecesc 150g.'),
(22, 'PM-LC-003', 'Telemea de Vacă', 'Lactate', 28.00, 'uploads/telemea.jpg', NULL, 'Telemea proaspătă de vacă la vid.'),
(23, 'PM-LC-004', 'Unt 82% Grăsime', 'Lactate', 14.50, 'uploads/unt.jpg', NULL, 'Unt premium din smântână maturată.'),
(24, 'PM-LC-005', 'Cașcaval Afumat', 'Lactate', 32.00, 'uploads/cascaval.jpg', NULL, 'Cașcaval afumat natural cu lemn de fag.'),
(25, 'PM-CR-001', 'Ceafă de Porc', 'Carne', 26.00, 'uploads/ceafa.jpg', NULL, 'Ceafă de porc fără os ideală pentru grătar.'),
(26, 'PM-CR-002', 'Piept de Pui', 'Carne', 24.50, 'uploads/pui.jpg', NULL, 'Piept de pui dezosat fără piele.'),
(27, 'PM-CR-003', 'Mici Tradiționali', 'Carne', 18.00, 'uploads/mici.jpg', NULL, 'Mici formați din amestec vită-porc.'),
(29, 'PM-CR-005', 'Caltaboș Casă', 'Carne', 22.00, 'uploads/caltabos.jpg', NULL, 'Preparat tradițional din carne de porc.'),
(30, 'PM-BT-001', 'Apă Minerală 2L', 'Băuturi', 3.50, 'uploads/apa_min.jpg', NULL, 'Apă minerală natural carbogazoasă.'),
(31, 'PM-BT-002', 'Suc Portocale 1L', 'Băuturi', 8.50, 'uploads/suc.jpg', NULL, 'Suc de portocale 100% conținut de fruct.'),
(32, 'PM-BT-003', 'Vin Alb Sec', 'Băuturi', 25.00, 'uploads/vin_alb.jpg', NULL, 'Vin alb sec podgoria Dealu Mare.'),
(33, 'PM-BT-004', 'Bere Blondă 0.5L', 'Băuturi', 4.50, 'uploads/bere.jpg', NULL, 'Bere blondă premium alcool 5%.'),
(34, 'PM-BT-005', 'Café Măcinată', 'Băuturi', 16.00, 'uploads/cafea.jpg', NULL, 'Cafea prăjită și măcinată 250g.'),
(35, 'PM-PN-001', 'Pâine Integrală', 'Panificație', 4.50, 'uploads/paine.jpg', NULL, 'Pâine din făină integrală cu semințe.'),
(36, 'PM-PN-002', 'Cozonac cu Nucă', 'Panificație', 22.00, 'uploads/cozonac.jpg', NULL, 'Cozonac tradițional cu umplutură bogată.'),
(37, 'PM-DG-001', 'Detergent Rufe 2kg', 'Curățenie', 35.00, 'uploads/detergent.jpg', NULL, 'Detergent automat pentru haine colorate.'),
(38, 'PM-DG-002', 'Săpun Lichid', 'Curățenie', 9.00, 'uploads/sapun.jpg', NULL, 'Săpun lichid cu extract de aloe vera.'),
(40, 'PM-RK-001', 'Pix cu gel Albastru (set 3)', 'Rechizite', 8.50, 'uploads/1775773491_images (1).png', '0', 'Set 3 pixuri cu gel, scriere fluidă, uscare rapidă.'),
(41, 'PM-RK-002', 'Creioane Grafit HB (set 12)', 'Rechizite', 12.00, 'uploads/1775773685_shopping.png', '0', 'Creioane din lemn de calitate superioară, mină rezistentă.'),
(42, 'PM-RK-003', 'Caiet Dictando A5 48 file', 'Rechizite', 2.50, 'uploads/1775773624_383969.jpg', '0', 'Caiet pentru limba română, copertă lucioasă, hârtie 70g.'),
(43, 'PM-RK-004', 'Caiet Matematică A5 48 file', 'Rechizite', 2.50, 'uploads/1775773461_Caiet-A5-48-file-matematicaBirotica-Papetarie.jpg', '0', 'Caiet de matematică, liniatură precisă, 48 file.'),
(44, 'PM-RK-005', 'Caiet Studențesc Dictando A4', 'Rechizite', 6.00, 'uploads/1775773272_caiet.png', '0', 'Caiet format mare pentru cursuri, 80 file.'),
(45, 'PM-RK-006', 'Caiet Studențesc Matematică A4', 'Rechizite', 6.00, 'uploads/1775760961_200x200.jpg', NULL, 'Caiet format mare, 80 file, ideal pentru studenți.'),
(46, 'PM-RK-007', 'Set Coli A4 (top 500 foi)', 'Rechizite', 24.90, 'uploads/1775773096_coli.jpg', '0', 'Hârtie albă pentru imprimantă sau xerox, 80g/mp.'),
(47, 'PM-RK-008', 'Set Acuarele 12 culori', 'Rechizite', 15.00, 'uploads/1775768795_acuarele.jpg', '10', 'Acuarele cu pigment intens, include pensulă.'),
(51, '1500', 'Penar echipat (32 piese)', 'Rechizite', 45.00, 'uploads/1775766782_penar.jpg', '17', 'Include creioane colorate, carioci, riglă și radieră.'),
(53, '1600', 'Oferta Paste Cozonac+Drob Miel+1 Sticla Coca Cola 2,5L', 'Legume', 10.00, 'uploads/1775817059_New Project.png', '100', '');

-- --------------------------------------------------------

--
-- Table structure for table `utilizatori`
--

CREATE TABLE `utilizatori` (
  `id` int(11) NOT NULL,
  `nume` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `parola` varchar(255) NOT NULL,
  `data_inregistrarii` timestamp NOT NULL DEFAULT current_timestamp(),
  `cod_confirmare` varchar(100) DEFAULT NULL,
  `status_cont` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilizatori`
--



--
-- Indexes for dumped tables
--

--
-- Indexes for table `comenzi`
--
ALTER TABLE `comenzi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detalii_comenzi`
--
ALTER TABLE `detalii_comenzi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_comanda` (`id_comanda`);

--
-- Indexes for table `produse`
--
ALTER TABLE `produse`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utilizatori`
--
ALTER TABLE `utilizatori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comenzi`
--
ALTER TABLE `comenzi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `detalii_comenzi`
--
ALTER TABLE `detalii_comenzi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `produse`
--
ALTER TABLE `produse`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `utilizatori`
--
ALTER TABLE `utilizatori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detalii_comenzi`
--
ALTER TABLE `detalii_comenzi`
  ADD CONSTRAINT `detalii_comenzi_ibfk_1` FOREIGN KEY (`id_comanda`) REFERENCES `comenzi` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
