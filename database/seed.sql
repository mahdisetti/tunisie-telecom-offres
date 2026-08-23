USE tunisie_telecom_offres;
INSERT INTO categories(name,icon) VALUES ('Hôtels','☀'),('Voyages','✈'),('Bien-être','♨'),('Restaurants','◈'),('Loisirs','✧');
-- Demo password for every account: password
INSERT INTO users(full_name,email,password_hash,role,status) VALUES
('Administrateur TT','admin@tunisietelecom.tn','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','active'),
('Amira Ben Salem','amira.bensalem@tunisietelecom.tn','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','employee','active'),
('La Badira Hôtel','contact@labadira.tn','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','partner','active'),
('Carthage Travel','contact@carthagetravel.tn','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','partner','active');
INSERT INTO employees(user_id,employee_number,department,phone) VALUES(2,'TT-28471','Direction des systèmes d’information','+216 98 123 456');
INSERT INTO partners(user_id,company_name,company_type,registration_number,city,phone) VALUES(3,'La Badira Hôtel & Spa','Hôtel','1234567A','Hammamet','+216 72 280 000'),(4,'Carthage Travel','Agence de voyages','7654321B','Tunis','+216 71 123 456');
INSERT INTO offers(partner_id,category_id,title,description,city,original_price,discounted_price,available_places,start_date,end_date,status) VALUES
(1,1,'Escapade bien-être à Hammamet','Deux nuits premium avec petit-déjeuner et accès spa.','Hammamet',480,312,12,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 90 DAY),'published'),
(2,2,'Istanbul, entre deux continents','Séjour de cinq jours avec vol, hôtel et transferts.','Istanbul',1890,1323,8,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 120 DAY),'published'),
(1,3,'Thalasso & détente','Week-end détente en pension complète.','Hammamet',620,403,5,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 60 DAY),'published');
