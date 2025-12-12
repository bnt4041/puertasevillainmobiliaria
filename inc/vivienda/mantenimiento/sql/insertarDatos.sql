INSERT INTO usuarios (email, pass, rol)
	VALUES ("admin@gmail.es", "81dc9bdb52d04dc20036dbd8313ed055", "Administrador"),
		("propietario@gmail.es", "81dc9bdb52d04dc20036dbd8313ed055", "Propietario"),
        ("inquilino@gmail.es", "81dc9bdb52d04dc20036dbd8313ed055", "Inquilino");
        
INSERT INTO usuarios (email, pass, rol)
	VALUES ("inquilino2@gmail.es", "81dc9bdb52d04dc20036dbd8313ed055", "Inquilino"),
		("inquilino3@gmail.es", "81dc9bdb52d04dc20036dbd8313ed055", "Inquilino"),
        ("inquilino4@gmail.es", "81dc9bdb52d04dc20036dbd8313ed055", "Inquilino");
        
INSERT INTO usuarios (email, pass, rol)
	VALUES ("propietario2@gmail.es", "81dc9bdb52d04dc20036dbd8313ed055", "Propietario"),
		("propietario3@gmail.es", "81dc9bdb52d04dc20036dbd8313ed055", "Propietario"),
        ("propietario4@gmail.es", "81dc9bdb52d04dc20036dbd8313ed055", "Propietario");

INSERT INTO inquilinos (nombre, idUsuario)
	VALUES ("Maria", 3), ("Lorena", 4),
        ("Alberto", 5), ("Raimundo", 6);

INSERT INTO propietarios (nombre, idUsuario)
	VALUES ("Fernando", 2), ("Fernando", 7), 
		("Fernando", 8), ("Fernando", 9);

INSERT INTO viviendas (direccion, idInquilino, idPropietario)
	VALUES ("Sevilla", 1, 1),
		("Sevilla", 2, 1),
        ("Sevilla", 3, 2),
        ("Sevilla", 4, 2);

INSERT INTO facturasInquilinos (emisor, descripcion, importe, iva, idVivienda, idPropietario, idInquilino)
	VALUES ("Maria", "Fontaneria", "136", "21", 1, 1, 1),
		("Maria", "Lavavajillas", "231", "21", 1, 1, 1),
        ("Maria", "Luz", "136", "123", 1, 1, 1),
        ("Maria", "Atasco", "24", "21", 1, 1, 1),
        ("Lorena", "Fontaneria", "123", "21", 2, 1, 2),
        ("Lorena", "Lavavajillas", "321", "21", 2, 1, 2),
        ("Lorena", "Luz", "231", "21", 2, 1, 2),
        ("Lorena", "Atasco", "136", "21", 2, 1, 2),
        ("Alberto", "Fontaneria", "32", "21", 3, 2, 3),
        ("Alberto", "Lavavajillas", "123", "21", 3, 2, 3),
        ("Alberto", "Luz", "136", "21", 3, 2, 3);

INSERT INTO contabilidad (nombre, categoria, importe, idInquilino, idPropietario, idVivienda)
	VALUES ("Suelo", "Mantenimiento", "123", 1, 1, 1),
		("Electricidad", "Electricidad", "213", 1, 1, 1),
        ("Agua", "Agua", "64", 1, 1, 1),
        ("Comunidad", "Comunidad", "34", 1, 1, 1),
        ("Gas", "Gas", "53", 1, 1, 1),
        ("Internet", "Internet", "123", 1, 1, 1),
        ("Limpieza", "Limpieza", "423", 1, 1, 1),
        ("Seguro", "Seguro", "534", 1, 1, 1),
        ("Otros", "Otros", "32", 1, 1, 1),
        ("Factura alquiler", "FacturaAlquiler", "123", 1, 1, 1);

INSERT INTO mantenimiento (concepto, descripcion, idVivienda, idInquilino)
	VALUES ("Fontenero", "Se ha atascado el water", 1, 1),
		("Suelo", "Hay una losa levantada", 1, 1),
        ("Animales", "Se meten constantemente ratas por un agujero", 1, 1),
        ("Cucarachas", "La casa está infectada de cucarachas", 1, 1),
        ("Ventana", "La ventana de mi cuarto esta rota", 1, 1),
        ("Plantas", "Tengo una enredadera entrando por la ventana", 1, 1),
        ("Techo", "El techo está cediendo", 1, 1),
        ("Pintura", "La pintura del salon esta descacarillando", 1, 1),
        ("Humedades", "Hay humedades en el techo del baño", 1, 1);
        
SELECT * FROM usuarios;
SELECT * FROM inquilinos;
SELECT * FROM propietarios;
SELECT * FROM viviendas;
SELECT * FROM facturasInquilinos;
SELECT * FROM contabilidad;
SELECT * FROM mantenimiento;
		
		
		
