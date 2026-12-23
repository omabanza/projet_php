USE epi;

INSERT IGNORE INTO type (id, name) VALUES
(1, 'Mousqueton'), (2, 'Corde'), (3, 'Casque');

INSERT IGNORE INTO model (id, name, life_time, ce, manufacturer_id, type_id) VALUES
(1, 'Nano22', 10, TRUE, 1, 1),
(2, 'Club', 5, TRUE, 4, 2);

INSERT IGNORE INTO `user` (id, first_name, last_name, login, password) VALUES
(1, 'Jean', 'Dupont', 'jdupont', 'hash1'),
(2, 'Marie', 'Curie', 'mcurie', 'hash2');

INSERT IGNORE INTO material
(id, `date`, marking, distinctive_sign, service_date, acquisition_date,
 group_number, is_lost, is_reformed, model_id, user_id) VALUES
(1, '2024-01-15', 'M001', 'rouge', '2024-02-01', '2024-01-15', 1, FALSE, FALSE, 1, 1),
(2, '2024-03-20', 'M002', 'bleu',  '2024-04-01', '2024-03-20', 2, FALSE, FALSE, 2, 2),
(3, '2024-05-10', 'M003', 'vert',  NULL,         '2024-05-10', 1, TRUE,  FALSE, 1, 1);

INSERT IGNORE INTO control (user_id, material_id, `date`, rapport, is_exceptional) VALUES
(1, 1, '2024-06-01', 'RAS',              FALSE),
(2, 1, '2024-09-01', 'Usure légère',     FALSE),
(1, 2, '2024-07-15', 'Coupure détectée', TRUE);