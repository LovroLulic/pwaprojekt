

CREATE DATABASE IF NOT EXISTS hrvijesti
    CHARACTER SET utf8
    COLLATE utf8_general_ci;

USE hrvijesti;

CREATE TABLE IF NOT EXISTS vijesti (
    id         INT(11)       NOT NULL AUTO_INCREMENT,
    datum      VARCHAR(32)   CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    naslov     VARCHAR(255)  CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    sazetak    TEXT          CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    tekst      TEXT          CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    slika      VARCHAR(255)  CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    kategorija VARCHAR(64)   CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    arhiva     TINYINT(1)    NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


