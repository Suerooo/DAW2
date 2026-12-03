CREATE DATABASE ExamenUT2DSW;
use ExamenUT2DSW;
CREATE Table pedidos (
  IDPedido int UNSIGNED auto_increment PRIMARY KEY,
  Precio double(10, 2) not null,
  GastosEnvio DOUBLE(5, 2) not null
);