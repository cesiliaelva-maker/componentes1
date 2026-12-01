-- Active: 1767090709347@@127.0.0.1@3306@examen
CREATE DATABASE examen;

CREATE Table notas(
    nota1 INTEGER(20)
);

DROP TABLE notas;


ALTER Table notas add identificacion VARCHAR(50);

CREATE Table respuesta(
estudiantes VARCHAR(50),
identificacion INTEGER(20),
respuesta1 VARCHAR(500),
respuesta2 VARCHAR(500),
respuesta3 VARCHAR(500),
respuesta4 VARCHAR(500),
respuesta5 VARCHAR(500)
);

CREATE TABLE notas(
nota1 INTEGER(20),
nota2 INTEGER(20),
nota3 INTEGER(20),
nota4 INTEGER(20),
nota5 INTEGER(20)
);

ALTER TABLE notas
ADD identificacion VARCHAR(50);
















CREATE Table preguntas(

respuesta1 VARCHAR(500),
respuesta2 VARCHAR(500),
respuesta3 VARCHAR(500),
respuesta4 VARCHAR(500),
respuesta5 VARCHAR(500)

)

ALTER TABLE preguntas
ADD identificacion VARCHAR(50) NOT NULL;


ALTER TABLE preguntas
ADD UNIQUE (identificacion);


ALTER TABLE preguntas DROP INDEX identificacion;

ALTER TABLE preguntas DROP COLUMN identificacion;