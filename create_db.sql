CREATE DATABASE IF NOT EXISTS vitacora0;

use vitacora0;

CREATE TABLE IF NOT EXISTS usuarios (
    cod_usu CHAR(36) NOT NULL PRIMARY KEY DEFAULT (UUID()),
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    pass VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS listas (
    cod_lis CHAR(36) NOT NULL PRIMARY KEY DEFAULT (UUID()),
    nombre VARCHAR(100) NOT NULL,
    jue_lis TEXT, /* Se lee como texto pero es un array serializado */
    aut_lis CHAR(36) NOT NULL,
    FOREIGN KEY (aut_lis) REFERENCES usuarios(cod_usu)
);

CREATE TABLE IF NOT EXISTS juegos (
    cod_jue CHAR(36) NOT NULL PRIMARY KEY DEFAULT (UUID()),
    nombre VARCHAR(100) NOT NULL,
    plataforma VARCHAR(100) NOT NULL,
    genero ENUM('aventura', 'terror', 'ciencia-ficcion') NOT NULL,
    año YEAR NOT NULL
);

CREATE TABLE IF NOT EXISTS criticas (
    cod_cri CHAR(36) NOT NULL PRIMARY KEY DEFAULT (UUID()),
    titulo VARCHAR(100) NOT NULL,
    tex_cri TEXT , 
    comentarios VARCHAR(100) NOT NULL,
    autor_cri CHAR(36) NOT NULL,
    FOREIGN KEY (autor_cri) REFERENCES usuarios(cod_usu)
);

/*Esta lista es el resultado de la búsqueda todas las listas de un usuario
 
 
 
 
 CREATE TABLE IF NOT EXISTS lis_usu (
 
 
 );
 */
INSERT INTO
    criticas (titulo, tex_cri, comentarios, autor_cri)
VALUES
    ('Fulano','Esto es un texto de prueba', 'buena critica', '5456');
