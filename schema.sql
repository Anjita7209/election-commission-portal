CREATE DATABASE IF NOT EXISTS election_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE election_db;

CREATE TABLE IF NOT EXISTS news (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO news (title, description)
SELECT 'Election Schedule Published', 'Official election schedule has been published by the commission.'
WHERE NOT EXISTS (SELECT 1 FROM news);
