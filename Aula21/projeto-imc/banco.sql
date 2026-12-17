DROP DATABASE IF EXISTS projeto_imc;
CREATE DATABASE IF NOT EXISTS projeto_imc;

USE projeto_imc;

Drop TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
  nome varchar(100) ,
  peso  ,
  altura INT ,
  imc INT 
);

SELECT * FROM usuarios 

