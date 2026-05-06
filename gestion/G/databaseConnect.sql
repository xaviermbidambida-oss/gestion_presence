drop database if exists gestion_presence;

create database if not exists gestion_presence;

use gestion_presence;

create table Inscription(
    id int(4) auto_increment primary key,
    Matricules varchar(15),
    nom varchar(20),
    mot_de_passe varchar(20),
);

insert into Inscription(Matricules, nom, mot_de_passe)
values ('jfdiie84549','Samuel', 'jheuiey59d');