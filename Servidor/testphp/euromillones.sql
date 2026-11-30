-- Esquema de práctica para MySQL. Se conserva un sorteo por fecha.
CREATE DATABASE IF NOT EXISTS euromillones CHARACTER SET utf8mb4;
USE euromillones;

CREATE TABLE IF NOT EXISTS sorteos (
    fecha DATE PRIMARY KEY,
    n1 TINYINT UNSIGNED NOT NULL,
    n2 TINYINT UNSIGNED NOT NULL,
    n3 TINYINT UNSIGNED NOT NULL,
    n4 TINYINT UNSIGNED NOT NULL,
    n5 TINYINT UNSIGNED NOT NULL,
    e1 TINYINT UNSIGNED NOT NULL,
    e2 TINYINT UNSIGNED NOT NULL,
    reintegro TINYINT UNSIGNED NOT NULL,
    CONSTRAINT numeros_en_orden
        CHECK (n1 >= 1 AND n1 < n2 AND n2 < n3 AND n3 < n4 AND n4 < n5 AND n5 <= 50),
    CONSTRAINT estrellas_en_orden
        CHECK (e1 >= 1 AND e1 < e2 AND e2 <= 12),
    CONSTRAINT reintegro_en_rango
        CHECK (reintegro BETWEEN 0 AND 9)
);
