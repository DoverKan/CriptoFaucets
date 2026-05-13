CREATE TABLE `plataformas` (
  `id` int(11) NOT NULL,
  `simbolo` varchar(10) DEFAULT '',
  `nombre` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `texto_boton` varchar(50) DEFAULT 'Reclamar Gratis',
  `color` varchar(7) DEFAULT '#007bff',
  `orden` int(11) DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
