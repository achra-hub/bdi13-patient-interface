-- Demo data for local development
USE bdi13;

-- Password for dr.house: "doctor123" (bcrypt)
INSERT INTO users (username, password_hash, full_name, email, role) VALUES
('dr.house', '$2y$10$WYvbAkt5Rm3qF8U0HJlvA.pW7csnKhEaP7BbQtjkEPtpyuJFx6JCi', 'Dr. Gregory House', 'g.house@hospital.test', 'doctor');

INSERT INTO patients (medical_record_number, first_name, last_name, date_of_birth, gender, phone, email) VALUES
('MRN-0001', 'Amina', 'Benali',   '1990-03-14', 'female', '+212600000001', 'amina.benali@example.com'),
('MRN-0002', 'Youssef', 'El Idrissi', '1985-07-02', 'male', '+212600000002', 'y.elidrissi@example.com'),
('MRN-0003', 'Sara', 'Haddad',    '1998-11-23', 'female', '+212600000003', 's.haddad@example.com'),
('MRN-0004', 'Omar', 'Cherkaoui', '1972-01-30', 'male', '+212600000004', 'o.cherkaoui@example.com'),
('MRN-0005', 'Leila', 'Amrani',   '2001-05-09', 'female', '+212600000005', 'l.amrani@example.com'),
('MRN-0006', 'Karim', 'Fassi',    '1965-09-17', 'male', '+212600000006', 'k.fassi@example.com');

INSERT INTO assessments (patient_id, total_score, status, taken_at) VALUES
(1, 3,  'completed', DATE_SUB(NOW(), INTERVAL 12 DAY)),
(1, 6,  'completed', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2, 12, 'completed', DATE_SUB(NOW(), INTERVAL 9 DAY)),
(2, 10, 'completed', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 19, 'completed', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 7,  'completed', CONCAT(CURDATE(), ' 08:45:00')),
(5, 15, 'completed', CONCAT(CURDATE(), ' 10:20:00')),
(6, 22, 'completed', CONCAT(CURDATE(), ' 11:05:00')),
(3, 0,  'in_progress', CONCAT(CURDATE(), ' 13:30:00'));

INSERT INTO answers (assessment_id, question_letter, question_text, answer_text, answer_score) VALUES
(6, 'A', 'Sadness',              'I feel sad or blue.', 1),
(6, 'B', 'Pessimism',            'I feel discouraged about the future.', 1),
(6, 'C', 'Sense of failure',     'I do not feel like a failure.', 0),
(6, 'D', 'Dissatisfaction',      'I don''t enjoy things the way I used to.', 1),
(6, 'E', 'Guilt',                'I don''t feel particularly guilty.', 0),
(6, 'F', 'Self-dislike',         'I am disappointed in myself.', 1),
(6, 'G', 'Self-harm',            'I don''t have any thoughts of harming myself.', 0),
(6, 'H', 'Social withdrawal',    'I am less interested in other people than I used to be.', 1),
(6, 'I', 'Indecisiveness',       'I put off making decisions more than I used to.', 1),
(6, 'J', 'Self-image change',    'I am worried that I am looking old or unattractive.', 1),
(6, 'K', 'Work difficulty',      'It takes extra effort to get started at doing something.', 0),
(6, 'L', 'Fatigability',         'I get tired more easily than I used to.', 0),
(6, 'M', 'Anorexia',             'My appetite is not as good as it used to be.', 0);
