CREATE DATABASE IF NOT EXISTS lacnote;
USE lacnote;

CREATE TABLE usuario (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL,
    email VARCHAR(80) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE animal (
    idAnimal INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(30) NOT NULL,
    tipo ENUM('matriz', 'macho', 'cria') NOT NULL,
    dataNascimento DATE,
    nomePai VARCHAR(30),
    nomeMae VARCHAR(30),
    idPai INT,
    idMae INT,
    FOREIGN KEY (idPai) REFERENCES animal(idAnimal) ON DELETE SET NULL,
    FOREIGN KEY (idMae) REFERENCES animal(idAnimal) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE prenhez (
    idPrenhez INT AUTO_INCREMENT PRIMARY KEY,
    idMatriz INT,
    idMacho INT,
    data DATE,
    confirmada VARCHAR(10) DEFAULT 'nao',
    FOREIGN KEY (idMatriz) REFERENCES animal(idAnimal) ON DELETE CASCADE,
    FOREIGN KEY (idMacho) REFERENCES animal(idAnimal) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE lactacao (
    idLactacao INT AUTO_INCREMENT PRIMARY KEY,
    idMatriz INT,
    data DATE,
    turno VARCHAR(10),
    litros DECIMAL(6,2),
    FOREIGN KEY (idMatriz) REFERENCES animal(idAnimal) ON DELETE CASCADE
) ENGINE=InnoDB;
