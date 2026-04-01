Le présent travail a été réalisé par le groupe IV composé de :

MANIRAMBONA Evrard <br>
MUGISHA Bruce <br>
MUGISHA Richard <br>
MURENGUKO Jesus Derrick <br>

Le point d'entrée de cette application est index.php


Le script suivant a été utilisé pour créer la table SQL: <br>

CREATE TABLE identite (
    id INT NOT NULL AUTO_INCREMENT,
    num_midcsp VARCHAR(30) NOT NULL,
    lieu_delivrance VARCHAR(30) NOT NULL,
    date_delivrance DATE NOT NULL,
    nom VARCHAR(30) NOT NULL,
    prenom VARCHAR(30) NOT NULL,
    noms_pere VARCHAR(60) NOT NULL,
    noms_mere VARCHAR(60) NOT NULL,
    province VARCHAR(30) NOT NULL,
    commune VARCHAR(30) NOT NULL,
    colline VARCHAR(30) NOT NULL,
    date_naissance DATE NOT NULL,
    est_marie TINYINT(1) NOT NULL DEFAULT 0,
    fonction VARCHAR(30) NOT NULL,
    file_name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT unique_num_midcsp UNIQUE (num_midcsp)
);

