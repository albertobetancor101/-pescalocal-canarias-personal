-- Volcando datos para la tabla pweb.productos: ~7 rows (aproximadamente)
INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `id_productor`, `precio`, `stock`) VALUES
	(1, 'Vieja', 'Pescado blanco de roca, captura artesanal', 1, 11.00, 65.00),
	(2, 'Sama', 'Pescado blanco de carne firme', 1, 12.50, 60.00),
	(3, 'Cherne', 'Pescado blanco de profundidad', 1, 14.00, 42.00),
	(4, 'Atún', 'Atún fresco en lomos', 2, 17.00, 65.00),
	(5, 'Pulpo', 'Pulpo fresco de roque', 2, 13.50, 35.00),
	(6, 'Sardina', 'Pescado azul de temporada', 3, 3.80, 150.00),
	(7, 'Caballa', 'Pescado azul de pesca local', 3, 3.20, 110.00);
