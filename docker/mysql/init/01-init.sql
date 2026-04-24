SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

USE school_portal;

DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS teachers;

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    subject_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    experience_years INT NOT NULL,
    office_room VARCHAR(50) NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    group_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    birth_date DATE NOT NULL,
    course_number INT NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO teachers (
    full_name,
    subject_name,
    email,
    phone,
    experience_years,
    office_room,
    photo,
    bio
) VALUES
('Иванов Иван Иванович', 'Информатика', 'ivanov1@college.ru', '+7 900 111-11-01', 12, '101', 'images/teacher1.jpg', 'Преподаватель информатики и программирования.'),
('Петров Пётр Сергеевич', 'Математика', 'petrov2@college.ru', '+7 900 111-11-02', 8, '102', 'images/teacher2.jpg', 'Преподаватель математики.'),
('Сидорова Анна Викторовна', 'Базы данных', 'sidorova3@college.ru', '+7 900 111-11-03', 10, '103', 'images/teacher3.jpg', 'Преподаватель по базам данных.'),
('Кузнецов Алексей Павлович', 'Физика', 'kuznetsov4@college.ru', '+7 900 111-11-04', 7, '104', 'images/teacher1.jpg', 'Преподаватель физики.'),
('Смирнова Елена Игоревна', 'Английский язык', 'smirnova5@college.ru', '+7 900 111-11-05', 9, '105', 'images/teacher2.jpg', 'Преподаватель английского языка.'),
('Васильев Олег Николаевич', 'Программирование', 'vasiliev6@college.ru', '+7 900 111-11-06', 14, '106', 'images/teacher3.jpg', 'Преподаватель программирования.'),
('Фёдорова Марина Сергеевна', 'Компьютерные сети', 'fedorova7@college.ru', '+7 900 111-11-07', 11, '107', 'images/teacher1.jpg', 'Преподаватель компьютерных сетей.'),
('Морозов Дмитрий Андреевич', 'Операционные системы', 'morozov8@college.ru', '+7 900 111-11-08', 6, '108', 'images/teacher2.jpg', 'Преподаватель по операционным системам.'),
('Новикова Татьяна Владимировна', 'Веб-разработка', 'novikova9@college.ru', '+7 900 111-11-09', 13, '109', 'images/teacher3.jpg', 'Преподаватель веб-разработки.'),
('Орлов Сергей Михайлович', 'Алгоритмы', 'orlov10@college.ru', '+7 900 111-11-10', 15, '110', 'images/teacher1.jpg', 'Преподаватель алгоритмов и структур данных.');

INSERT INTO students (
    full_name,
    group_name,
    email,
    phone,
    birth_date,
    course_number,
    photo,
    notes
) VALUES
('Кузнецов Дмитрий Олегович', 'ИС-31', 'student1@college.ru', '+7 901 111-11-01', '2005-03-12', 3, 'images/student1.jpg', 'Активный студент.'),
('Смирнова Мария Андреевна', 'ИС-32', 'student2@college.ru', '+7 901 111-11-02', '2004-11-25', 3, 'images/student2.jpg', 'Участвует в проектах.'),
('Васильев Артём Николаевич', 'ИС-21', 'student3@college.ru', '+7 901 111-11-03', '2006-01-18', 2, 'images/student3.jpg', 'Интересуется веб-разработкой.'),
('Павлова Виктория Сергеевна', 'ИС-22', 'student4@college.ru', '+7 901 111-11-04', '2005-07-09', 2, 'images/student1.jpg', 'Хорошо учится.'),
('Орехов Максим Ильич', 'ИС-11', 'student5@college.ru', '+7 901 111-11-05', '2007-02-14', 1, 'images/student2.jpg', 'Любит программирование.'),
('Никитина Дарья Олеговна', 'ИС-12', 'student6@college.ru', '+7 901 111-11-06', '2006-09-30', 1, 'images/student3.jpg', 'Участвует в олимпиадах.'),
('Егоров Кирилл Денисович', 'ИС-41', 'student7@college.ru', '+7 901 111-11-07', '2004-05-21', 4, 'images/student1.jpg', 'Готовит дипломный проект.'),
('Лебедева София Ильинична', 'ИС-42', 'student8@college.ru', '+7 901 111-11-08', '2003-12-11', 4, 'images/student2.jpg', 'Отличница группы.'),
('Громов Никита Алексеевич', 'ИС-33', 'student9@college.ru', '+7 901 111-11-09', '2005-08-17', 3, 'images/student3.jpg', 'Помогает с практическими работами.'),
('Тихонова Алина Романовна', 'ИС-23', 'student10@college.ru', '+7 901 111-11-10', '2006-04-03', 2, 'images/student1.jpg', 'Интересуется базами данных.');