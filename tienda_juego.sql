-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-11-2026 a las 17:08:22
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `tienda_juego`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `archivos_test`
--

CREATE TABLE `archivos_test` (
  `id` int(11) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `archivos_test`
--

INSERT INTO `archivos_test` (`id`, `nombre_archivo`) VALUES
(1, '1794322721_probasubida.txt'),
(2, '1794322828_probasubida.txt'),
(3, '1794323188_pe.txt'),
(4, '1794323385_RA2_P1_Resolucion_Hosts_v4 (1).docx');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favoritos`
--

CREATE TABLE `favoritos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `juego_id` int(11) NOT NULL,
  `fecha_agregado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `favoritos`
--

INSERT INTO `favoritos` (`id`, `usuario_id`, `juego_id`, `fecha_agregado`) VALUES
(8, 2, 16, '2026-11-17 14:53:42'),
(9, 2, 2, '2026-11-17 14:53:45'),
(12, 1, 17, '2026-11-18 14:25:05'),
(13, 1, 18, '2026-11-18 14:26:29'),
(14, 1, 14, '2026-11-18 14:26:30'),
(16, 1, 3, '2026-11-22 11:02:19'),
(17, 1, 1, '2026-11-22 11:02:21'),
(18, 1, 2, '2026-11-22 11:02:21'),
(19, 1, 4, '2026-11-22 11:02:23'),
(20, 1, 6, '2026-11-22 11:02:24'),
(21, 1, 7, '2026-11-22 11:02:25'),
(22, 1, 9, '2026-11-22 11:02:26'),
(23, 1, 5, '2026-11-22 11:02:29'),
(24, 1, 23, '2026-11-23 18:55:40'),
(25, 2, 23, '2026-11-23 18:58:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `juegos`
--

CREATE TABLE `juegos` (
  `id` int(11) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `descripcion_corta` varchar(100) NOT NULL,
  `descripcion_larga` text NOT NULL,
  `precio` varchar(20) DEFAULT 'GRATIS',
  `plataforma` varchar(20) DEFAULT 'PC',
  `tags` varchar(150) DEFAULT NULL,
  `archivo_juego` varchar(255) NOT NULL,
  `imagen_portada` varchar(255) NOT NULL,
  `imagen_extra1` varchar(255) DEFAULT NULL,
  `imagen_extra2` varchar(255) DEFAULT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp(),
  `autor` varchar(50) DEFAULT 'Anónimo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `juegos`
--

INSERT INTO `juegos` (`id`, `titulo`, `descripcion_corta`, `descripcion_larga`, `precio`, `plataforma`, `tags`, `archivo_juego`, `imagen_portada`, `imagen_extra1`, `imagen_extra2`, `fecha_subida`, `autor`) VALUES
(1, 'Game', 'textto', 'mweofewjfjiwefiweofwefew', 'Gratis', 'Pc', '#No, #Adventure', 'uploads/1794473917_6af57fbd94c80_Pràctica GPO (1).pdf', 'uploads/1794473917_6af57fbd94e5f_god_of_war_ps4__nombre_temporal_-3920385.jpg', NULL, NULL, '2026-11-12 08:58:37', 'Anónimo'),
(2, 'Juego 2', 'Unwekjfnjwefn fhwef deieroco muy corta y tal', 'uan desmd ew few fwe f ewf we fwe f wefefewf we few f ewfw few f wef ew fwe f ewf ewfe wf ewf ewf ew few f ewf ef e fe wf ewf ew few f ef ew few fwe f ewf ew fwe ', '$4.49', 'PC', '#Plataforma, #Adventure', 'uploads/1794474015_6af5801f0b8a1_Document sense títol.pdf', 'uploads/1794474015_6af5801f0bbc2_4.png', 'uploads/1794474015_6af5801f0bdc3_000.png', 'uploads/1794474015_6af5801f0c12c_god_of_war_ps4__nombre_temporal_-3920385.jpg', '2026-11-12 09:00:15', 'Anónimo'),
(3, 'tito super llargofje', 'fewfwefewf fwefw efwe fwef ewfwef  una avnetura epica y tal no', 'voy a hacer un texto super largo de 300 caratcef y tal pero no se mi madere nunca me quiso y tal la wea whasintong y atk fnwefnwenfwefwefbehwe fw suca bliyta y tal bralw stars forever y ndiwehfwefwefhewbwe f wef ewf e fe f wef ew few f ewf ewf we fwe f wef ew ew fwe f wef r gr eg rg erg erg er g r r', '5.40€', 'PC', '#No Idea, #Adventure', 'uploads/1794474832_6af5835013961_Actividad_5_RA1_Contrasenas_y_Permisos_Linux-v2.docx (2).pdf', 'uploads/1794474832_6af58350140a8_Acer_Wallpaper_03_3840x2400.jpg', NULL, NULL, '2026-11-12 09:13:52', 'Anónimo'),
(4, 'refer', 'fre', 'ferfrrefr', 'GRATIS', 'WEB', '#Plataforma, #Adventure', 'uploads/1794494316_6af5cf6c414cd_algo.png', 'uploads/1794494316_6af5cf6c41904_Acer_Wallpaper_04_3840x2400.jpg', 'uploads/1794494316_6af5cf6c41f88_Acer_Wallpaper_05_3840x2400.jpg', NULL, '2026-11-12 14:38:36', 'Anónimo'),
(5, 'Mas', 'No se', 'fdwef', '0.88€', 'PC', '#algo, #algo mas', 'uploads/1794494369_6af5cfa1742f2_Acer_Wallpaper_01_3840x2400.jpg', 'uploads/1794494369_6af5cfa1746c2_Acer_Wallpaper_01_3840x2400.jpg', NULL, NULL, '2026-11-12 14:39:29', 'Anónimo'),
(6, 'Relleno', 'Relleno', 'Relleno y tal bro', 'GRATIS', 'PC', '#Plataforma, #Adventure', 'uploads/1794494421_6af5cfd5547ea_Acer_Wallpaper_01_3840x2400.jpg', 'uploads/1794494421_6af5cfd554bb0_Acer_Wallpaper_01_3840x2400.jpg', NULL, NULL, '2026-11-12 14:40:21', 'Anónimo'),
(7, 'PENELOPECRUZ', 'iq34uhegwergjewrgjerg', 'woiejfoiwejfoijweigfjweqiog', '5€', 'WEB', 'Acción, Estrategia', 'uploads/1794494668_6af5d0cc010d3_Captura de pantalla 2026-11-12 153451.png', 'uploads/1794494668_6af5d0cc015dc_Captura de pantalla 2026-11-12 153451.png', 'uploads/1794494668_6af5d0cc0249c_Captura de pantalla 2026-11-12 153451.png', NULL, '2026-11-12 14:44:28', 'Anónimo'),
(9, 'rhtr', 'rthrht', 'rthrth', 'GRATIS', 'PC', '#Acción, #Estrategia', 'uploads/1794495458_6af5d3e2e5d24_Captura de pantalla 2026-11-12 154450.png', 'uploads/1794495458_6af5d3e2e613e_Captura de pantalla 2026-11-12 154630.png', NULL, NULL, '2026-11-12 14:57:38', 'Anónimo'),
(10, 'ltkmjyu6klk87l8ol99l', '7um6i7,ml789lo90l90l90l9l98l987l9', '86i,8,', '4€', 'WEB', '#Puzzle', 'uploads/1794495507_6af5d41334a91_Captura de pantalla 2026-11-12 153451.png', 'uploads/1794495507_6af5d41334ebc_Captura de pantalla 2026-11-12 153451.png', NULL, NULL, '2026-11-12 14:58:27', 'Anónimo'),
(11, 'l98lk9', 'l89lk9', '8l89l', '4.35€', 'PC', '#Aventura, #Fantasía', 'uploads/1794495536_6af5d430a1008_Captura de pantalla 2026-11-12 154630.png', 'uploads/1794495536_6af5d430a141a_Captura de pantalla 2026-11-12 154630.png', NULL, NULL, '2026-11-12 14:58:56', 'Anónimo'),
(12, 'Proba de algo', 'Tets fwef wef', 'Nweljfnwe fwe few fnkjwefkjewfnjwefwe', 'GRATIS', 'PC', '#Acción, #Puzzle', 'uploads/1794495587_6af5d463e6379_Acer_Wallpaper_02_3840x2400.jpg', 'uploads/1794495587_6af5d463e67f2_Acer_Wallpaper_03_3840x2400.jpg', NULL, NULL, '2026-11-12 14:59:47', 'Anónimo'),
(13, 'Test de texo enter', 'fewfwe\r\nfwefwefewfew\r\nfwefwefwe\r\nfwefwefewf\r\nfewfwefwe\r\nfewfwef', 'fewfwefwe\r\nfew\r\nfwe\r\nfew\r\nfe\r\nwf\r\new\r\nfwe\r\nfew\r\nef\r\n', 'GRATIS', 'PC', '#Fantasía', 'uploads/1794499490_6af5e3a23bd86_Acer_Wallpaper_02_3840x2400.jpg', 'uploads/1794499490_6af5e3a23c142_Acer_Wallpaper_02_3840x2400.jpg', NULL, NULL, '2026-11-12 16:04:50', 'Anónimo'),
(14, 'fewfew', 'fwef', 'fwef', 'GRATIS', 'PC', '', 'uploads/1794499699_6af5e4739a62f_Acer_Wallpaper_04_3840x2400.jpg', 'uploads/1794499699_6af5e4739aa1c_Acer_Wallpaper_04_3840x2400.jpg', NULL, NULL, '2026-11-12 16:08:19', 'Anónimo'),
(15, 'fewfwe', 'fewfwe', 'fwef', 'Free', 'PC', '#Estrategia', 'uploads/1794499758_6af5e4aeccd89_Acer_Wallpaper_02_3840x2400.jpg', 'uploads/1794499758_6af5e4aecd4cb_Acer_Wallpaper_05_3840x2400.jpg', NULL, NULL, '2026-11-12 16:09:18', 'Anónimo'),
(16, 'test con usuario', 'Tengo un usario y tal', 'asis es tengo un usario inicado y no tengo mideo de usarlo la verdad', 'Free', 'WEB', '#Plataformas, #Sci-Fi', 'uploads/1794675548_6af8935c38962_Actividad_4_RA1_Seleccion_y_Autonomia_SAI-v2.docx.pdf', 'uploads/1794675548_6af8935c38ed2_1847[1].jpg', NULL, NULL, '2026-11-14 16:59:08', 'proba'),
(17, 'hola', 'hola ', 'hola i adeu\r\n', '5€', 'PC', '#Acción, #Aventura', 'uploads/1794679337_6af8a2299c8e3_1847[1].jpg', 'uploads/1794679337_6af8a2299cd95_Acer_Wallpaper_01_3840x2400.jpg', NULL, NULL, '2026-11-14 18:02:17', 'proba'),
(18, 'test', 'testeto', 'testeto', 'Free', 'PC', '#Plataformas', 'uploads/1794927399_6afc6b2718bbc_Captura de pantalla (1).png', 'uploads/1794927399_6afc6b2718db3_Captura de pantalla 2026-09-17 152820.png', NULL, NULL, '2026-11-17 14:56:39', 'test'),
(19, 'fewf', 'fwefew', 'fwefewfw', '50.50€', 'PC', '#Aventura, #Sci-Fi', 'uploads/1795275053_6b01b92db4bac_Captura de pantalla 2026-09-17 154723.png', 'uploads/1795275053_6b01b92db57f8_Captura de pantalla 2026-09-28 231855.png', NULL, NULL, '2026-11-21 15:30:53', 'proba'),
(20, 'Test de subir Zips', 'Pongo un zip y me lo como', 'descripcion muy larga sobre algo', 'Free', 'PC', '#Aventura, #Fantasía', 'uploads/1795456377_6b047d7956bb1_Sunnyside_World_ASSET_PACK_V2.1.zip', 'uploads/1795456377_6b047d7957309_image_d2aa2aa4.jpg', NULL, NULL, '2026-11-23 17:52:57', 'proba'),
(21, '2 test Zip pesado', 'archvio pesado de zip a ver que pasa', 'efwwefwe', 'Free', 'PC', '#Acción', 'uploads/1795456521_6b047e0902b67_juego_prueba.zip', 'uploads/1795456521_6b047e0903137_4.png', NULL, NULL, '2026-11-23 17:55:21', 'proba'),
(22, 'Game', 'fewfwe', 'fwefwe', 'Free', 'PC', '#Acción', 'uploads/1795457465_6b0481b99d4ea_juego_prueba.zip', 'uploads/1795457465_6b0481b99da75_000.png', NULL, NULL, '2026-11-23 18:11:05', 'proba'),
(23, 'juego web', 'jeugo de web hmtl', 'fefew', 'Free', 'WEB', '#Retro, #Sci-Fi', 'uploads/1795458247_6b0484c74e95d_naves.html', 'uploads/1795458247_6b0484c74edc5_000.png', NULL, NULL, '2026-11-23 18:24:07', 'proba');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre_usuario`, `correo`, `password`, `fecha_registro`) VALUES
(1, 'proba', 'proba@gmail.com', '$2y$10$4Q93axsq2Np2q3COw.RQKuOnh0RQYSZCQwhRCxD1zMDeP4p1PyaMq', '2026-11-14 16:05:48'),
(2, 'test', 'test@gmail.com', '$2y$10$mgm2hXVwPFpVF029QzxDvuYgNmp1e3i27MrpnYP7xqqVU1oUQLxHC', '2026-11-17 14:53:28');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `archivos_test`
--
ALTER TABLE `archivos_test`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unico_favorito` (`usuario_id`,`juego_id`);

--
-- Indices de la tabla `juegos`
--
ALTER TABLE `juegos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `archivos_test`
--
ALTER TABLE `archivos_test`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `juegos`
--
ALTER TABLE `juegos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
