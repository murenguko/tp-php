Le présent travail a été réalisé par le groupe IV composé de :

MANIRAMBONA Evrard <br>
MUGISHA Bruce <br>
MUGISHA Richard <br>
MURENGUKO Jesus Derrick <br>

Le point d'entrée de cette application est index.php


Le script suivant a été utilisé pour créer la table SQL: <br>

CREATE TABLE identite ( <br>
    id INT NOT NULL AUTO_INCREMENT, <br>
    num_midcsp VARCHAR(30) NOT NULL, <br>
    lieu_delivrance VARCHAR(30) NOT NULL, <br>
    date_delivrance DATE NOT NULL, <br>
    nom VARCHAR(30) NOT NULL, <br>
    prenom VARCHAR(30) NOT NULL, <br>
    noms_pere VARCHAR(60) NOT NULL, <br>
    noms_mere VARCHAR(60) NOT NULL, <br>
    province VARCHAR(30) NOT NULL, <br>
    commune VARCHAR(30) NOT NULL, <br>
    colline VARCHAR(30) NOT NULL, <br>
    date_naissance DATE NOT NULL, <br>
    est_marie TINYINT(1) NOT NULL DEFAULT 0, <br>
    fonction VARCHAR(30) NOT NULL, <br>
    file_name VARCHAR(100) NOT NULL, <br>
    PRIMARY KEY (id), <br>
    CONSTRAINT unique_num_midcsp UNIQUE (num_midcsp)
);

