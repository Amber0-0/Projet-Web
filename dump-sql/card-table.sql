CREATE DATABASE IF NOT EXISTS cards
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE cards;

CREATE TABLE IF NOT EXISTS card (
    id          CHAR(36)     NOT NULL,
    name        VARCHAR(255) NOT NULL,
    cost        VARCHAR(50)  NOT NULL,
    types       VARCHAR(255) NOT NULL,
    flavortext  TEXT         NULL,
    textbox     TEXT         NULL,
    rarity      VARCHAR(50)  NOT NULL,
    power       INT          NULL,
    toughness   INT          NULL,
    extension   VARCHAR(100) NOT NULL,
    illustrator VARCHAR(255) NOT NULL,
    url_img     VARCHAR(500) NOT NULL,
    PRIMARY KEY (id)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_general_ci;