SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `clownmvc`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `clownmvc`;

-- 1. Уровни доступа пользователей
CREATE TABLE IF NOT EXISTS `userlevel` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `levelname` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Пользователи
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `surname` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `number` VARCHAR(30) NOT NULL,
  `userlevel` INT NOT NULL DEFAULT 3,
  `password` VARCHAR(255) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_email` (`email`),
  KEY `idx_user_level` (`userlevel`),
  CONSTRAINT `fk_user_userlevel` FOREIGN KEY (`userlevel`) REFERENCES `userlevel` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Категории костюмов
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `categoryname` VARCHAR(150) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Тематики костюмов
CREATE TABLE IF NOT EXISTS `themes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Размеры
CREATE TABLE IF NOT EXISTS `sizes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `sizename` VARCHAR(50) NOT NULL,
  `sizenumberlow` INT NOT NULL,
  `sizenumberhigh` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Костюмы (каталог)
CREATE TABLE IF NOT EXISTS `costumeitems` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(200) NOT NULL,
  `description` TEXT,
  `imgpath` VARCHAR(255) NOT NULL DEFAULT 'default',
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `tariff` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  `categoryid` INT NOT NULL,
  `themeid` INT NOT NULL,
  `views` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_costume_category` (`categoryid`),
  KEY `idx_costume_theme` (`themeid`),
  CONSTRAINT `fk_costume_category` FOREIGN KEY (`categoryid`) REFERENCES `categories` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_costume_theme` FOREIGN KEY (`themeid`) REFERENCES `themes` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Статусы заказов
CREATE TABLE IF NOT EXISTS `order_status` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `displayname` VARCHAR(150) NOT NULL,
  `badgeclass` VARCHAR(100) NOT NULL DEFAULT 'badge-light-blue',
  `color` VARCHAR(50) NOT NULL DEFAULT '#add8e6',
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Заказы
CREATE TABLE IF NOT EXISTS `order_list` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_client` INT NOT NULL,
  `date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `totalcost` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  `status` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_order_client` (`id_client`),
  KEY `idx_order_status` (`status`),
  CONSTRAINT `fk_order_client` FOREIGN KEY (`id_client`) REFERENCES `user` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_order_status` FOREIGN KEY (`status`) REFERENCES `order_status` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Состав заказов (связь заказов и костюмов)
CREATE TABLE IF NOT EXISTS `ordercostumes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `idorder` INT NOT NULL,
  `idcostume` INT NOT NULL,
  `idsize` INT DEFAULT NULL,
  `datestart` DATE NOT NULL,
  `dateend` DATE NOT NULL,
  `cost` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_ordercostumes_order` (`idorder`),
  KEY `idx_ordercostumes_costume` (`idcostume`),
  KEY `idx_ordercostumes_size` (`idsize`),
  CONSTRAINT `fk_ordercostumes_order` FOREIGN KEY (`idorder`) REFERENCES `order_list` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_ordercostumes_costume` FOREIGN KEY (`idcostume`) REFERENCES `costumeitems` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_ordercostumes_size` FOREIGN KEY (`idsize`) REFERENCES `sizes` (`id`)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Наличие размеров костюмов (связь многие-ко-многим costumeitems <-> sizes)
CREATE TABLE IF NOT EXISTS `costume_sizes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `idcostume` INT NOT NULL,
  `idsize` INT NOT NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_costume_size` (`idcostume`, `idsize`),
  KEY `idx_cs_size` (`idsize`),
  CONSTRAINT `fk_cs_costume` FOREIGN KEY (`idcostume`) REFERENCES `costumeitems` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_cs_size` FOREIGN KEY (`idsize`) REFERENCES `sizes` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Начальные (тестовые) данные
-- ============================================================

INSERT INTO `userlevel` (`id`, `levelname`) VALUES
  (1, 'Администратор'),
  (2, 'Менеджер'),
  (3, 'Клиент');

-- Пароли (MD5):
-- admin@clown.ru   -> admin123   (0192023a7bbd73250516f069df18b500)
-- manager@clown.ru -> manager123 (0795151defba7a4b5dfa89170de46277)
-- ivan@example.com -> client123  (d41d8cd98f00b204e9800998ecf8427e -> заменено на MD5('client123') = 62608e08adc29a8d6dbc9754e659f125)
INSERT INTO `user` (`id`, `name`, `surname`, `email`, `number`, `userlevel`, `password`, `status`) VALUES
  (1, 'Никита', 'Горбатых', 'admin@clown.ru', '+79001112233', 1, MD5('admin123'), 1),
  (2, 'Анна', 'Сабельникова', 'manager@clown.ru', '+79002223344', 2, MD5('manager123'), 1),
  (3, 'Иван', 'Петров', 'ivan@example.com', '+79161234567', 3, MD5('client123'), 1),
  (4, 'Елена', 'Смирнова', 'elena@example.com', '+79167654321', 3, MD5('client123'), 1);

INSERT INTO `categories` (`id`, `categoryname`, `status`) VALUES
  (1, 'Взрослые костюмы', 1),
  (2, 'Детские костюмы', 1),
  (3, 'Аксессуары и маски', 1),
  (4, 'Парные костюмы', 1);

INSERT INTO `themes` (`id`, `name`, `status`) VALUES
  (1, 'Новый год', 1),
  (2, 'Хэллоуин', 1),
  (3, 'Сказочные герои', 1),
  (4, 'Супергерои', 1),
  (5, 'Исторические', 1);

INSERT INTO `sizes` (`id`, `sizename`, `sizenumberlow`, `sizenumberhigh`) VALUES
  (1, 'S', 42, 44),
  (2, 'M', 46, 48),
  (3, 'L', 50, 52),
  (4, 'XL', 54, 56);

INSERT INTO `costumeitems` (`id`, `name`, `description`, `imgpath`, `status`, `tariff`, `categoryid`, `themeid`, `views`) VALUES
  (1, 'Дед Мороз (боярский)', 'Бархатная шуба с вышивкой, шапка, борода, мешок для подарков.', 'default', 1, 1500.00, 1, 1, 45),
  (2, 'Снегурочка классическая', 'Голубая парчовая шубка с меховой отделкой и кокошником.', 'default', 1, 1300.00, 1, 1, 38),
  (3, 'Граф Дракула', 'Чёрный плащ с высоким алым воротником, жилет и жабо.', 'default', 1, 1100.00, 1, 2, 29),
  (4, 'Ведьмочка', 'Платье с фатиновой юбкой и остроконечная шляпа.', 'default', 1, 900.00, 2, 2, 21),
  (5, 'Красная Шапочка', 'Платье, белый фартук и красная накидка с капюшоном.', 'default', 1, 800.00, 2, 3, 19),
  (6, 'Человек-паук', 'Эластичный комбинезон и маска супергероя.', 'default', 1, 1000.00, 2, 4, 52),
  (7, 'Мушкетёр', 'Синий плащ с крестом, шляпа с пером и шпага.', 'default', 1, 1200.00, 1, 5, 17),
  (8, 'Король и Королева (пара)', 'Комплект из двух исторических нарядов с коронами.', 'default', 1, 2400.00, 4, 5, 34);

INSERT INTO `order_status` (`id`, `name`, `displayname`, `badgeclass`, `color`, `status`) VALUES
  (1, 'new', 'Новый', 'badge-light-blue', '#add8e6', 1),
  (2, 'confirmed', 'Подтверждён', 'badge-orange', '#ffa500', 1),
  (3, 'paid', 'Оплачен', 'badge-teal', '#008080', 1),
  (4, 'issued', 'Выдан клиенту', 'badge-blue', '#0000ff', 1),
  (5, 'returned', 'Возвращён', 'badge-green', '#008000', 1),
  (6, 'cancelled', 'Отменён', 'badge-red', '#ff0000', 1);

INSERT INTO `order_list` (`id`, `id_client`, `date`, `totalcost`, `status`) VALUES
  (1, 3, '2026-12-01 10:30:00', 3000.00, 5),
  (2, 4, '2026-12-05 14:15:00', 2600.00, 4),
  (3, 3, '2026-12-10 16:40:00', 2200.00, 2),
  (4, 4, '2026-12-15 11:00:00', 2400.00, 1);

INSERT INTO `ordercostumes` (`id`, `idorder`, `idcostume`, `idsize`, `datestart`, `dateend`, `cost`) VALUES
  (1, 1, 1, 3, '2026-12-02', '2026-12-04', 3000.00),
  (2, 2, 2, 2, '2026-12-06', '2026-12-08', 2600.00),
  (3, 3, 3, 3, '2026-12-12', '2026-12-14', 2200.00),
  (4, 4, 8, 2, '2026-12-20', '2026-12-21', 2400.00);

INSERT INTO `costume_sizes` (`idcostume`, `idsize`, `quantity`) VALUES
  (1, 2, 2), (1, 3, 3), (1, 4, 1),
  (2, 1, 2), (2, 2, 2), (2, 3, 0),
  (3, 2, 1), (3, 3, 2),
  (4, 1, 3), (4, 2, 1),
  (5, 1, 2), (5, 2, 0),
  (6, 1, 4), (6, 2, 2), (6, 3, 1),
  (7, 2, 1), (7, 3, 2), (7, 4, 1),
  (8, 2, 2), (8, 3, 1);

SET FOREIGN_KEY_CHECKS = 1;
