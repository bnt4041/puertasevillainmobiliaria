SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS dbs1153713 DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE dbs1153713;

CREATE TABLE acceso (
  id int(255) NOT NULL,
  usuario_id int(255) NOT NULL,
  cts timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE config (
  id int(255) NOT NULL,
  contrato varchar(255) NOT NULL,
  factura varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE conta (
  id int(255) NOT NULL,
  facturas_id int(255) NOT NULL,
  fecha date NOT NULL,
  ingreso varchar(255) NOT NULL,
  gasto varchar(255) NOT NULL,
  forma varchar(255) NOT NULL,
  observacion varchar(255) NOT NULL,
  tercero_id varchar(255) NOT NULL,
  creador_id int(255) NOT NULL,
  cts timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE contratoPropietario (
  id int(255) NOT NULL,
  vigente tinyint(1) NOT NULL,
  frenov date NOT NULL,
  vivienda_id int(6) NOT NULL,
  propietario_id int(6) NOT NULL,
  finicio date NOT NULL,
  ffin date NOT NULL,
  periodo varchar(255) NOT NULL,
  importe varchar(255) NOT NULL,
  clausulaInc text NOT NULL,
  clausulaExc text NOT NULL,
  plantilla varchar(255) NOT NULL,
  autofactura tinyint(1) NOT NULL,
  firma tinyint(1) NOT NULL,
  firma_id varchar(255) NOT NULL,
  documento varchar(255) NOT NULL,
  creador_id int(6) NOT NULL,
  cts timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE documento (
  id int(6) NOT NULL,
  fk_id int(6) NOT NULL,
  tabla varchar(255) NOT NULL,
  descripcion varchar(255) NOT NULL,
  link varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE facturaProp (
  id int(255) NOT NULL,
  vivienda_id int(255) NOT NULL,
  propietario_id int(255) NOT NULL,
  fecha date NOT NULL,
  referencia varchar(255) NOT NULL,
  descripcion varchar(255) NOT NULL,
  importe varchar(255) NOT NULL,
  iva varchar(255) NOT NULL,
  pagada varchar(255) NOT NULL,
  facturas_id int(255) NOT NULL,
  creador_id int(255) NOT NULL,
  cts timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE facturas (
  id int(255) NOT NULL,
  vivienda_id int(255) NOT NULL,
  fecha date NOT NULL,
  propietario_id int(255) NOT NULL,
  emisor varchar(255) NOT NULL,
  referencia varchar(255) NOT NULL,
  descripcion varchar(255) NOT NULL,
  importe varchar(255) NOT NULL,
  iva varchar(255) NOT NULL,
  pagada varchar(255) NOT NULL,
  creador_id int(255) NOT NULL,
  cts timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE rol (
  id int(255) NOT NULL,
  nombre varchar(255) NOT NULL,
  cts timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE tercero (
  id int(255) NOT NULL,
  nombre varchar(255) NOT NULL,
  apellido1 varchar(255) NOT NULL,
  apellido2 varchar(255) NOT NULL,
  direccion varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  iban varchar(255) NOT NULL,
  formaPago varchar(255) NOT NULL,
  nif varchar(255) NOT NULL,
  telefono varchar(255) NOT NULL,
  creador_id int(255) NOT NULL,
  rol_id int(255) NOT NULL,
  activo tinyint(1) NOT NULL,
  cts timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE usuario (
  id int(255) NOT NULL,
  email varchar(255) NOT NULL,
  pass varchar(255) NOT NULL,
  tercero_id int(255) NOT NULL,
  creador_id int(255) NOT NULL,
  rol_id int(255) NOT NULL,
  activo tinyint(1) NOT NULL,
  cts timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE vivienda (
  id int(255) NOT NULL,
  direccion varchar(255) NOT NULL,
  propietario_id int(255) NOT NULL,
  superficie varchar(255) NOT NULL,
  bagno varchar(255) NOT NULL,
  dormitorio varchar(255) NOT NULL,
  suministro varchar(255) NOT NULL,
  creador_id int(255) NOT NULL,
  cts timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


ALTER TABLE acceso
  ADD PRIMARY KEY (id);

ALTER TABLE config
  ADD PRIMARY KEY (id);

ALTER TABLE conta
  ADD PRIMARY KEY (id);

ALTER TABLE contratoPropietario
  ADD PRIMARY KEY (id);

ALTER TABLE documento
  ADD PRIMARY KEY (id);

ALTER TABLE facturaProp
  ADD PRIMARY KEY (id);

ALTER TABLE facturas
  ADD PRIMARY KEY (id);

ALTER TABLE rol
  ADD PRIMARY KEY (id);

ALTER TABLE tercero
  ADD PRIMARY KEY (id);

ALTER TABLE usuario
  ADD PRIMARY KEY (id);

ALTER TABLE vivienda
  ADD PRIMARY KEY (id);


ALTER TABLE acceso
  MODIFY id int(255) NOT NULL AUTO_INCREMENT;

ALTER TABLE config
  MODIFY id int(255) NOT NULL AUTO_INCREMENT;

ALTER TABLE contratoPropietario
  MODIFY id int(255) NOT NULL AUTO_INCREMENT;

ALTER TABLE documento
  MODIFY id int(6) NOT NULL AUTO_INCREMENT;

ALTER TABLE rol
  MODIFY id int(255) NOT NULL AUTO_INCREMENT;

ALTER TABLE tercero
  MODIFY id int(255) NOT NULL AUTO_INCREMENT;

ALTER TABLE usuario
  MODIFY id int(255) NOT NULL AUTO_INCREMENT;

ALTER TABLE vivienda
  MODIFY id int(255) NOT NULL AUTO_INCREMENT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
