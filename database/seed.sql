INSERT INTO roles(nom,description)
VALUES
('Administrateur','Accès total'),
('Commercial','Gestion ventes'),
('Comptable','Gestion paiements'),
('Caissier','Gestion caisse');

INSERT INTO taxes(nom,taux)
VALUES
('TVA 18%',18.00);


INSERT INTO produits (categorie_id, taxe_id, nom, reference, description, prix_achat, prix_vente_detail, prix_vente_gros, unite, stock_minimal, code_barre, actif)
VALUES

(1, 1, 'Riz 25kg', 'RIZ25KG', 'Sac de riz importé 25kg', 12000, 13500, 13000, 'sac', 10, '100000000001', 1),

(1, 1, 'Sucre 1kg', 'SUC1KG', 'Sucre blanc raffiné 1kg', 600, 750, 700, 'kg', 20, '100000000002', 1),

(1, 1, 'Huile 1L', 'HUILE1L', 'Huile végétale 1 litre', 900, 1200, 1100, 'bouteille', 15, '100000000003', 1),

(2, 1, 'Savon Marseille', 'SAVMAR', 'Savon pour lessive', 200, 300, 250, 'unité', 30, '100000000004', 1),

(2, 1, 'Dentifrice Colgate', 'DENTCOL', 'Dentifrice 100ml', 700, 1000, 900, 'tube', 25, '100000000005', 1),

(3, 1, 'Coca Cola 50cl', 'COCA50', 'Boisson gazeuse 50cl', 400, 600, 550, 'bouteille', 50, '100000000006', 1),

(3, 1, 'Fanta 50cl', 'FANTA50', 'Boisson orange 50cl', 400, 600, 550, 'bouteille', 50, '100000000007', 1),

(3, 1, 'Eau Minerale 1.5L', 'EAU15L', 'Eau potable 1.5L', 300, 500, 450, 'bouteille', 60, '100000000008', 1),

(4, 1, 'Cahier 100 pages', 'CAH100', 'Cahier scolaire 100 pages', 250, 400, 350, 'unité', 40, '100000000009', 1),

(4, 1, 'Stylo BIC', 'STYBIC', 'Stylo bleu standard', 50, 100, 80, 'unité', 100, '100000000010', 1),

(5, 1, 'Farine 5kg', 'FAR5KG', 'Farine de blé 5kg', 3000, 3500, 3200, 'sac', 15, '100000000011', 1),

(5, 1, 'Lait en poudre 1kg', 'LAIT1KG', 'Lait en poudre', 4500, 5200, 5000, 'boite', 10, '100000000012', 1),

(6, 1, 'Tomate concentrée', 'TOMCONC', 'Concentré de tomate', 300, 500, 450, 'boite', 25, '100000000013', 1);




INSERT INTO contacts
(
entreprise_id,
type,
nom,
prenom,
entreprise,
email,
telephone,
adresse,
ville,
pays
)

VALUES

(1,'client','Kouassi','Jean','Entreprise KJ','jean@gmail.com','0707070701','Bouaké Commerce','Bouaké','Côte d''Ivoire'),

(1,'client','Konan','Paul','Konan Services','paul@gmail.com','0707070702','Air France','Bouaké','Côte d''Ivoire'),

(1,'client','Traoré','Fatou','Fatou Distribution','fatou@gmail.com','0707070703','Kennedy','Bouaké','Côte d''Ivoire'),

(1,'client','Yao','Brice','Yao Market','brice@gmail.com','0707070704','Nimbo','Bouaké','Côte d''Ivoire'),

(1,'client','Bamba','Mariam','Mariam Store','mariam@gmail.com','0707070705','Dar Es Salam','Bouaké','Côte d''Ivoire');



INSERT INTO factures
(
client_id,
numero,
date_facture,
total_ht,
total_taxe,
total_ttc,
montant_paye,
reste_a_payer,
statut
)

VALUES

(
1,
'FAC-2026001',
CURDATE(),
27000,
0,
27000,
10000,
17000,
'partiellement_payee'
);


INSERT INTO factures
(
client_id,
numero,
date_facture,
total_ht,
total_taxe,
total_ttc,
montant_paye,
reste_a_payer,
statut
)

VALUES

(
2,
'FAC-2026002',
CURDATE(),
54000,
0,
54000,
54000,
0,
'payee'
);


INSERT INTO factures
(
client_id,
numero,
date_facture,
total_ht,
total_taxe,
total_ttc,
montant_paye,
reste_a_payer,
statut
)

VALUES

(
3,
'FAC-2026003',
CURDATE(),
15000,
0,
15000,
0,
15000,
'validee'
);


INSERT INTO ligne_facture
(
facture_id,
article_id,
quantite,
prix_unitaire,
total
)

VALUES

(1,1,2,13500,27000);


INSERT INTO ligne_facture
(
facture_id,
article_id,
quantite,
prix_unitaire,
total
)

VALUES

(2,3,20,1200,24000),

(2,2,40,750,30000);


INSERT INTO ligne_facture
(
facture_id,
article_id,
quantite,
prix_unitaire,
total
)

VALUES

(3,10,150,100,15000);

INSERT INTO paiements
(
facture_id,
montant,
mode_paiement
)

VALUES

(
1,
10000,
'mobile_money'
);


INSERT INTO paiements
(
facture_id,
montant,
mode_paiement
)

VALUES

(
2,
54000,
'especes'
);