-- Мигратсия: брони миз — майдонҳои нав
USE choykhona_sayoh;

ALTER TABLE reservations
    ADD COLUMN reservation_time TIME DEFAULT NULL AFTER reservation_date;

ALTER TABLE reservations
    ADD COLUMN section VARCHAR(100) DEFAULT NULL AFTER guests;
