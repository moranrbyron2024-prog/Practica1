-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2026 at 07:07 PM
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
-- Database: `empresa`
--

-- --------------------------------------------------------

--
-- Table structure for table `alumnos`
--

CREATE TABLE `alumnos` (
  `id_alumno` int(11) NOT NULL,
  `amaterno` varchar(100) NOT NULL,
  `apaterno` varchar(100) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `edad` int(11) NOT NULL,
  `grupo` varchar(100) NOT NULL,
  `altura` float(3,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumnos`
--

INSERT INTO `alumnos` (`id_alumno`, `amaterno`, `apaterno`, `nombres`, `edad`, `grupo`, `altura`) VALUES
(1, 'Perez ', 'Rodriguez', 'Mario Manuel', 15, '1GM', 3.95),
(2, 'Juarez', 'Reyes', 'Fabian', 15, '1DM', 1.00),
(3, 'Almeira', 'Gracia', 'Alejandro', 16, '3FM', 1.57),
(4, 'Pelaez', 'Soto', 'Fernando Ken', 16, '3GM', 2.00),
(5, 'Ulloa', 'Lerdo', 'Juan Jose', 17, '5AM', 1.70);

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `numero_cliente` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` int(11) NOT NULL,
  `correo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`numero_cliente`, `nombres`, `apellidos`, `telefono`, `correo`) VALUES
(1, 'Alejandro Fede', 'Lopez Lonce', 665168543, 'lop_ale32@gmail.com'),
(2, 'Facundo Jorge', 'Martinez Martinez', 668456452, 'famtirew@gmail.com'),
(3, 'Alan Brian', 'Garcia Lopez', 663346896, 'alanbri43@gmail.com'),
(4, 'Gerardo Mario', 'Delgado Leon', 664684546, 'delgi54_ra@gmail.com'),
(5, 'Ramon ', 'Santi Robledo', 665678785, 'sanroon532@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `empleado`
--

CREATE TABLE `empleado` (
  `Id_empleado` int(11) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `edad` int(11) NOT NULL,
  `correo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `empleado`
--

INSERT INTO `empleado` (`Id_empleado`, `apellidos`, `nombres`, `edad`, `correo`) VALUES
(1, 'Almeida Alatriz', 'Berto', 19, 'beralaltai@altahygienia.org'),
(2, 'Martinez Mendoza', 'Alan', 20, 'almatiemndo@altahygienia.org'),
(3, 'Hernandez Cortez', 'Mario', 43, 'marhencote@altahygienia.org'),
(4, 'Lopez Figueroa', 'Fernando Jose', 23, 'ferjolofge@altahygienia.org'),
(5, 'Alatorre Higuera', 'Servando Martin', 31, 'sermatalhi@altahygienia.org');

-- --------------------------------------------------------

--
-- Table structure for table `empresa`
--

CREATE TABLE `empresa` (
  `id_sucursal` int(11) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `telefono` int(11) NOT NULL,
  `correo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `encuestas`
--

CREATE TABLE `encuestas` (
  `num_encuesta` int(11) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `respuesta` varchar(200) NOT NULL,
  `imagen` varchar(100) NOT NULL,
  `precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `importadora`
--

CREATE TABLE `importadora` (
  `cod_area` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `telefono` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `productora`
--

CREATE TABLE `productora` (
  `ID_productora` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` int(11) NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `direccion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `codproducto` int(11) NOT NULL,
  `imagen` varchar(100) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `precio` float(5,2) NOT NULL,
  `stock` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`codproducto`, `imagen`, `nombre`, `tipo`, `precio`, `stock`) VALUES
(1, 'iages.jpg', 'Javon Sha', 'Producto de limpieza', 30.00, 5710),
(3, 'crees.jpg', 'Self Tu ', 'Producto de higiene', 70.00, 3000),
(4, 'ages.jpg', 'Axxi Look', 'Producto de higiene', 100.00, 500),
(5, 'inciensos.jpg', 'Cool Cleane', 'Producto de limpieza', 150.00, 200);

-- --------------------------------------------------------

--
-- Table structure for table `proveedor`
--

CREATE TABLE `proveedor` (
  `num_proveedor` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `telefono` int(10) NOT NULL,
  `correo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `proveedor`
--

INSERT INTO `proveedor` (`num_proveedor`, `nombre`, `direccion`, `telefono`, `correo`) VALUES
(1, 'Almeir Inc.', 'Calle Suza #5432 I56', 664894654, 'almeir.inc@incorporated.org'),
(2, 'Sal Liv Clean', 'Calle Primavera #53456 U534', 653456765, 'sallivclean.ser@services.org'),
(3, 'Soureji Kabushiki', 'Calle Mineria #547658 J86754', 116528944, 'soureji.inc@incorporated.org'),
(4, 'Das Klean Klux', 'Calle Aleman #11345 G532', 663649849, 'daskleanklux.inc@incorporated'),
(5, 'Alatriz Traslaciones', 'Calle Carlo Magno #5325 M545346', 464898495, 'alatriztras.inc@incorporated.org');

-- --------------------------------------------------------

--
-- Table structure for table `traslacion`
--

CREATE TABLE `traslacion` (
  `num_traslacion` int(11) NOT NULL,
  `fecha_salida` date NOT NULL,
  `fecha_entrada` date NOT NULL,
  `direccion_salida` varchar(100) NOT NULL,
  `direccion-entrada` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id_alumno`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`numero_cliente`);

--
-- Indexes for table `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`Id_empleado`);

--
-- Indexes for table `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`id_sucursal`);

--
-- Indexes for table `encuestas`
--
ALTER TABLE `encuestas`
  ADD PRIMARY KEY (`num_encuesta`);

--
-- Indexes for table `importadora`
--
ALTER TABLE `importadora`
  ADD PRIMARY KEY (`cod_area`);

--
-- Indexes for table `productora`
--
ALTER TABLE `productora`
  ADD PRIMARY KEY (`ID_productora`);

--
-- Indexes for table `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`codproducto`);

--
-- Indexes for table `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`num_proveedor`);

--
-- Indexes for table `traslacion`
--
ALTER TABLE `traslacion`
  ADD PRIMARY KEY (`num_traslacion`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `id_alumno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `numero_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `empleado`
--
ALTER TABLE `empleado`
  MODIFY `Id_empleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `empresa`
--
ALTER TABLE `empresa`
  MODIFY `id_sucursal` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `encuestas`
--
ALTER TABLE `encuestas`
  MODIFY `num_encuesta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `importadora`
--
ALTER TABLE `importadora`
  MODIFY `cod_area` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `productora`
--
ALTER TABLE `productora`
  MODIFY `ID_productora` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `productos`
--
ALTER TABLE `productos`
  MODIFY `codproducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `num_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `traslacion`
--
ALTER TABLE `traslacion`
  MODIFY `num_traslacion` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
