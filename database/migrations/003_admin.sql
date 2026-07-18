-- Мигратсия 003: админ-панел
USE choykhona_sayoh;

-- Статусҳои фармоиш
ALTER TABLE orders MODIFY COLUMN status
    ENUM('new','accepted','preparing','on_way','delivered','cancelled') DEFAULT 'new';

UPDATE orders SET status = 'accepted' WHERE status NOT IN ('new','accepted','preparing','on_way','delivered','cancelled');

-- Сурат барои категория
ALTER TABLE categories ADD COLUMN image VARCHAR(255) DEFAULT NULL AFTER icon;
