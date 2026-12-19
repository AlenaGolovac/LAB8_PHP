CREATE TABLE students (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    group_name VARCHAR(50) NOT NULL,
    average_grade DECIMAL(5,2) NOT NULL,
    PRIMARY KEY (id),
    CHECK (average_grade BETWEEN 0 AND 100)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

INSERT INTO students (id, name, group_name, average_grade)
VALUES
(1, 'Іван Петренко', 'ІО-41', 92.50),
(2, 'Марія Коваль', 'ІО-41', 95.00),
(3, 'Олена Шевченко', 'ІО-42', 89.50),
(4, 'Андрій Мельник', 'ІО-42', 96.00),
(5, 'Софія Бондар', 'ІО-41', 87.50),
(6, 'Дмитро Савченко', 'ІО-41', 91.50),
(7, 'Катерина Лисенко', 'ІО-43', 93.50),
(8, 'Олександр Бондар', 'ІО-43', 94.00);