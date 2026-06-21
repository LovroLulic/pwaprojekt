-- Dodati tablicu korisnik u bazu hrvijesti
-- Pokrenuti u phpMyAdmin -> SQL tab

USE hrvijesti;

CREATE TABLE IF NOT EXISTS korisnik (
    id             INT(11)      NOT NULL AUTO_INCREMENT,
    ime            VARCHAR(32)  CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    prezime        VARCHAR(32)  CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    korisnicko_ime VARCHAR(32)  CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL UNIQUE,
    lozinka        VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    razina         TINYINT(1)   NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Nakon registracije admina, pokrenuti ovaj UPDATE da mu se postavi razina=1:
-- UPDATE korisnik SET razina=1 WHERE korisnicko_ime='admin';
