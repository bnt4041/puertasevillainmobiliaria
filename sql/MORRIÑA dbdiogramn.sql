CREATE TABLE [acceso] (
  [id] int(255) PRIMARY KEY NOT NULL,
  [usuario_id] int(255) NOT NULL,
  [cts] timestamp(6) NOT NULL DEFAULT (CURRENT_TIMESTAMP(6))
)
GO

CREATE TABLE [contratoPropietario] (
  [id] int(255) PRIMARY KEY NOT NULL,
  [vigente] tinyint(1) NOT NULL,
  [frenov] date NOT NULL,
  [vivienda_id] int(6) NOT NULL,
  [propietario_id] int(6) NOT NULL,
  [finicio] date NOT NULL,
  [ffin] date NOT NULL,
  [periodo] varchar(255) NOT NULL,
  [importe] varchar(255) NOT NULL,
  [clausulaInc] text NOT NULL,
  [clausulaExc] text NOT NULL,
  [plantilla] varchar(255) NOT NULL,
  [autofactura] tinyint(1) NOT NULL,
  [firma] tinyint(1) NOT NULL,
  [firma_id] varchar(255) NOT NULL,
  [documento] varchar(255) NOT NULL,
  [iva] varchar(255) NOT NULL,
  [cts] timestamp(6) NOT NULL
)
GO

CREATE TABLE [rol] (
  [id] int(255) PRIMARY KEY NOT NULL,
  [nombre] varchar(255) NOT NULL,
  [cts] timestamp(6) NOT NULL DEFAULT (CURRENT_TIMESTAMP(6))
)
GO

CREATE TABLE [tercero] (
  [id] int(255) PRIMARY KEY NOT NULL,
  [nombre] varchar(255) NOT NULL,
  [apellido1] varchar(255) NOT NULL,
  [apellido2] varchar(255) NOT NULL,
  [direccion] varchar(255) NOT NULL,
  [email] varchar(255) NOT NULL,
  [iban] varchar(255) NOT NULL,
  [formaPago] varchar(255) NOT NULL,
  [nif] varchar(255) NOT NULL,
  [telefono] varchar(255) NOT NULL,
  [creador_id] int(255) NOT NULL,
  [rol_id] int(255) NOT NULL,
  [activo] tinyint(1) NOT NULL,
  [cts] timestamp(6) NOT NULL DEFAULT (CURRENT_TIMESTAMP(6))
)
GO

CREATE TABLE [usuario] (
  [id] int(255) PRIMARY KEY NOT NULL,
  [email] varchar(255) NOT NULL,
  [pass] varchar(255) NOT NULL,
  [tercero_id] int(255) NOT NULL,
  [creador_id] int(255) NOT NULL,
  [rol_id] int(255) NOT NULL,
  [activo] tinyint(1) NOT NULL,
  [cts] timestamp(6) NOT NULL DEFAULT (CURRENT_TIMESTAMP(6))
)
GO

CREATE TABLE [vivienda] (
  [id] int(255) PRIMARY KEY NOT NULL,
  [direccion] varchar(255) NOT NULL,
  [propietario_id] int(255) NOT NULL,
  [superficie] varchar(255) NOT NULL,
  [bagno] varchar(255) NOT NULL,
  [dormitorio] varchar(255) NOT NULL,
  [suministro] varchar(255) NOT NULL,
  [creador_id] int(255) NOT NULL,
  [cts] timestamp(6) NOT NULL DEFAULT (CURRENT_TIMESTAMP(6))
)
GO

CREATE TABLE [facturaProp] (
  [id] int(255) PRIMARY KEY NOT NULL,
  [vivienda_id] int(255) NOT NULL,
  [propietario_id] int(255) NOT NULL,
  [fecha] date NOT NULL,
  [referencia] varchar(255) NOT NULL,
  [descripcion] varchar(255) NOT NULL,
  [importe] varchar(255) NOT NULL,
  [iva] varchar(255) NOT NULL,
  [pagada] varchar(255) NOT NULL,
  [facturas_id] int(255) NOT NULL,
  [creador_id] int(255) NOT NULL,
  [cts] timestamp(6) NOT NULL DEFAULT (CURRENT_TIMESTAMP(6))
)
GO

CREATE TABLE [facturas] (
  [id] int(255) PRIMARY KEY NOT NULL,
  [vivienda_id] int(255) NOT NULL,
  [fecha] date NOT NULL,
  [propietario_id] int(255) NOT NULL,
  [emisor] varchar(255) NOT NULL,
  [referencia] varchar(255) NOT NULL,
  [descripcion] varchar(255) NOT NULL,
  [importe] varchar(255) NOT NULL,
  [iva] varchar(255) NOT NULL,
  [pagada] varchar(255) NOT NULL,
  [creador_id] int(255) NOT NULL,
  [cts] timestamp(6) NOT NULL DEFAULT (CURRENT_TIMESTAMP(6))
)
GO

CREATE TABLE [conta] (
  [id] int(255) PRIMARY KEY NOT NULL,
  [facturas_id] int(255) NOT NULL,
  [fecha] date NOT NULL,
  [ingreso] varchar(255) NOT NULL,
  [gasto] varchar(255) NOT NULL,
  [forma] varchar(255) NOT NULL,
  [observacion] varchar(255) NOT NULL,
  [tercero_id] varchar(255) NOT NULL,
  [creador_id] int(255) NOT NULL,
  [cts] timestamp(6) NOT NULL DEFAULT (CURRENT_TIMESTAMP(6))
)
GO

ALTER TABLE [facturas] ADD FOREIGN KEY ([id]) REFERENCES [conta] ([facturas_id])
GO

ALTER TABLE [facturas] ADD FOREIGN KEY ([id]) REFERENCES [facturaProp] ([facturas_id])
GO
