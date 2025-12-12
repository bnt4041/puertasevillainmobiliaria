CREATE DATABASE IF NOT EXISTS morrinia;
USE morrinia;

DROP TABLE IF EXISTS usuarios;
CREATE TABLE IF NOT EXISTS usuarios (
	id INT auto_increment,
	email VARCHAR(255),
	pass VARCHAR(255),
	activo BOOLEAN DEFAULT TRUE,
    rol VARCHAR (255),
	cts TIMESTAMP(6) DEFAULT CURRENT_TIMESTAMP(6),
	PRIMARY KEY (id)
);

DROP TABLE IF EXISTS inquilinos;
CREATE TABLE IF NOT EXISTS inquilinos (
 id INT(255) AUTO_INCREMENT,
 nombre VARCHAR(255),
 apellido1 VARCHAR(255),
 apellido2 VARCHAR(255),
 direccion VARCHAR(255),
 iban VARCHAR(255),
 formaPago VARCHAR(255),
 nif VARCHAR(255),
 telefono VARCHAR(255),
 activo BOOLEAN DEFAULT TRUE,
 idUsuario INT,
 cts TIMESTAMP(6) DEFAULT CURRENT_TIMESTAMP(6),
 PRIMARY KEY (id),
 CONSTRAINT idUsuarioI FOREIGN KEY(idUsuario) REFERENCES usuarios(id)
);

DROP TABLE IF EXISTS propietarios;
CREATE TABLE IF NOT EXISTS propietarios (
 id INT(255)AUTO_INCREMENT,
 nombre VARCHAR(255),
 apellido1 VARCHAR(255),
 apellido2 VARCHAR(255),
 direccion VARCHAR(255),
 iban VARCHAR(255),
 formaPago VARCHAR(255),
 nif VARCHAR(255),
 telefono VARCHAR(255),
 activo BOOLEAN DEFAULT TRUE,
 idUsuario INT,
 cts TIMESTAMP(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
 PRIMARY KEY (id),
 CONSTRAINT idUsuarioP FOREIGN KEY(idUsuario) REFERENCES usuarios(id)
);

DROP TABLE IF EXISTS viviendas;
CREATE TABLE IF NOT EXISTS viviendas (
 id INT(255) AUTO_INCREMENT,
 direccion VARCHAR(255),
 superficie VARCHAR(255),
 bagno VARCHAR(255),
 dormitorio VARCHAR(255),
 suministro VARCHAR(255),
 idInquilino INT,
 idPropietario INT,
 cts TIMESTAMP(6) DEFAULT CURRENT_TIMESTAMP(6),
 PRIMARY KEY (id),
 CONSTRAINT idInquilino FOREIGN KEY(idInquilino) REFERENCES inquilinos(id),
 CONSTRAINT idPropietario FOREIGN KEY(idPropietario) REFERENCES propietarios(id)
);

DROP TABLE IF EXISTS facturasInquilinos;
CREATE TABLE IF NOT EXISTS facturasInquilinos (
 id INT(255) AUTO_INCREMENT,
 fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 emisor VARCHAR(255),
 referencia VARCHAR(255),
 descripcion VARCHAR(255),
 importe VARCHAR(255),
 iva VARCHAR(255),
 pagada BOOLEAN DEFAULT FALSE,
 idVivienda INT,
 idPropietario INT,
 idInquilino INT,
 cts TIMESTAMP(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
 PRIMARY KEY (id),
 CONSTRAINT facIdVivienda FOREIGN KEY(idVivienda) REFERENCES viviendas(id),
 CONSTRAINT facIdPropietario FOREIGN KEY(idPropietario) REFERENCES propietarios(id),
 CONSTRAINT facIdInquilino FOREIGN KEY(idInquilino) REFERENCES inquilinos(id)
);

DROP TABLE IF EXISTS contabilidad;
CREATE TABLE IF NOT EXISTS contabilidad (
 id INT(255) AUTO_INCREMENT,
 nombre VARCHAR (255),
 descripcion VARCHAR (255),
 categoria VARCHAR (255),
 importe VARCHAR (255),
 estado BOOLEAN DEFAULT FALSE,
 cantidadPagada VARCHAR (255),
 fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 forma VARCHAR(255),
 documento VARCHAR (255),
 observacion VARCHAR(255),
 idInquilino INT,
 idPropietario INT,
 idVivienda INT,
 cts TIMESTAMP(6) DEFAULT CURRENT_TIMESTAMP(6),
 PRIMARY KEY (id),
 CONSTRAINT idInquilinoC FOREIGN KEY(idInquilino) REFERENCES inquilinos(id),
 CONSTRAINT idPropietarioC FOREIGN KEY(idPropietario) REFERENCES propietarios(id),
 CONSTRAINT idViviendaC FOREIGN KEY(idVivienda) REFERENCES viviendas(id)
);

DROP TABLE IF EXISTS documento;
CREATE TABLE IF NOT EXISTS documento (
 id INT(6) AUTO_INCREMENT,
 tabla VARCHAR(255),
 descripcion VARCHAR(255),
 link VARCHAR(255),
 idFacturaInquilino INT,
 idFacturaContabilidad INT,
 PRIMARY KEY (id),
 CONSTRAINT idFacturaInquilino FOREIGN KEY(idFacturaInquilino) REFERENCES inquilinos(id),
 CONSTRAINT idFacturaContabilidad FOREIGN KEY(idFacturaContabilidad) REFERENCES contabilidad(id)
);

DROP TABLE IF EXISTS mantenimiento;
CREATE TABLE IF NOT EXISTS mantenimiento (
	id INT AUTO_INCREMENT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    concepto VARCHAR (255),
    descripcion VARCHAR (255),
    estado BOOLEAN DEFAULT FALSE,
	observaciones VARCHAR (255),
    idVivienda INT,
    idInquilino INT,
    PRIMARY KEY(id),
    CONSTRAINT idViviendaM FOREIGN KEY(idVivienda) REFERENCES viviendas(id),
    CONSTRAINT idInquilinoM FOREIGN KEY(idInquilino) REFERENCES inquilinos(id)
);
	
