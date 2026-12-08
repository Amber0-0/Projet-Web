CREATE DATABASE IF NOT EXISTS cards
    CHARACTER SET utf8 COLLATE utf8_general_ci;

USE cards;

CREATE TABLE IF NOT EXISTS card (
    id VARCHAR(36),
    name VARCHAR(255) NOT NULL,
    cost VARCHAR(50)  NOT NULL,
    types VARCHAR(255) NOT NULL,
    flavortext  TEXT,
    textbox TEXT,
    rarity VARCHAR(50)  NOT NULL,
    power INT,
    toughness INT,
    extension VARCHAR(100) NOT NULL,
    illustrator VARCHAR(255) NOT NULL,
    url_img VARCHAR(500) NOT NULL,
    PRIMARY KEY (id)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8
  COLLATE = utf8_general_ci;