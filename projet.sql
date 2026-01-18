create database projet;
use projet;

-- --------------------------Table inscription
create table utilisateur(
identifiant varchar(30) primary Key ,
nom varchar(50),
prenom varchar(50),
telephone int(20),
email varchar(50) ,
mdp varchar(30) 
);
drop table utilisateur ;
select *from utilisateur ;

-- ---------------------------Table packes
CREATE TABLE packes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom_ville VARCHAR(255) NOT NULL,
  description varchar (300), 
  prix decimal(10,2),
  image_url varchar(250)
);
drop table packes ;
select *from packes ;
insert Into packes (nom_ville,description,prix,image_url)
Values 
('Byodoin Temple Kyoto (Japon) ','Le Byodoin Temple à Uji, près de Kyoto, est un célèbre temple bouddhiste datant de 998, connu pour son Phoenix Hall inscrit au patrimoine mondial de l\'UNESCO. Il est entouré de magnifiques jardins et apparaît sur les pièces de 10 yens',20000,'images_packes/japon.jpeg'), 
('Maldive ','Les Maldives, un archipel situé dans l\'océan Indien, sont réputées pour leurs plages de sable blanc, eaux turquoise cristallines, et leurs luxueux complexes hôteliers sur pilotis, offrant une destination idyllique pour la plongée sous-marine, et le snorkeling .',40000,'images_packes/maldive.jpeg'),
('Santorini (Greece)','Santorin, en Grèce, est une île des Cyclades célèbre pour ses maisons blanchies à la chaux, ses dômes bleus, ses spectaculaires couchers de soleil, et ses vues imprenables sur la caldeira volcanique. C\'est une destination prisée pour les lunes de miel.',60000,'images_packes/Santorinigreece.jpeg'),
('The Mausoleum of Light (C.N)','Le Mausoleum of Light, ou Northern Imperial Tomb, est un site historique en Corée du Nord, connu pour être le tombeau de l\'empereur Gwanggaeto, un des plus grands rois de Goguryeo. Il est célèbre pour son architecture grandiose et ses sculptures détaillées.',20000,'images_packes/coreenord.jpeg'),
('Venise (Italy)','Le Mausoleum of Light, ou Northern Imperial Tomb, est un site historique en Corée du Nord, connu pour être le tombeau de l\'empereur Gwanggaeto, un des plus grands rois de Goguryeo. Il est célèbre pour son architecture grandiose et ses sculptures détaillées.',70000,'images_packes/venise.jpeg'),
('La mosquée Şehzade (Istanbul)','La mosquée Şehzade (Şehzade Camii) à Istanbul, conçue par l\'architecte Mimar Sinan au XVIe siècle, est célèbre pour ses élégants minarets et son intérieur richement décoré, construite en mémoire du prince Şehzade Mehmed.',50000,'images_packes/istanbul.jpeg'),
('New York (USA)','New York, ville iconique de la côte est des États-Unis, est un melting-pot vibrant de cultures, de styles architecturaux et d\'expériences uniques, offrant une atmosphère électrique et une infinité d\'opportunités à chaque coin de rue.',90000,'images_packes/newyork.jpeg'),
('Le Taj Mahal (India)','Le Taj Mahal, en Inde, est un monument emblématique de l\'amour éternel, construit en marbre blanc par l\'empereur Shah Jahan en mémoire de son épouse. Sa beauté architecturale et son symbolisme en font une destination incontournable.',16000,'images_packes/india.jpeg'),
('Rio de Janeiro (Brésil)','Rio de Janeiro, au Brésil, est une ville envoûtante, célèbre pour ses plages emblématiques telles que Copacabana et Ipanema, son carnaval animé, et son emblématique statue du Christ Rédempteur sur le mont du Corcovado.',65000,'images_packes/bresil.jpeg');


-- --------------------------- Table Destinations
create table Destinations (
    destination_id int auto_increment primary key,
    nom_destination varchar(100),
    description text,
    prix decimal(10, 2),
    image_dest varchar(250)
);

select * from Destinations;
drop table Destinations;
insert Into Destinations (nom_destination,description,prix,image_dest) Values
 ('Dubaï','Une ville futuriste célèbre pour ses gratte-ciels imposants, ses centres commerciaux luxueux et ses expériences de loisirs uniques dans le désert.',20500.50,'images_dest/dubai.jpg'),
 ('Islande','Une île nordique avec des paysages époustouflants composés de glaciers, volcans, geysers, cascades et aurores boréales.',15000.30,'images_dest/islande.jpg'),
 ('Italie','Un mélange captivant de culture, d\'histoire, de cuisine exquise et de paysages variés allant des Alpes aux plages méditerranéennes.',14500.20,'images_dest/italy.jpeg'),
 ('Égypte','Un pays riche en histoire ancienne, célèbre pour ses pyramides monumentales, ses temples majestueux et son patrimoine culturel fascinant.',12000.90,'images_dest/egypt.jpg'),
 ('Los Angeles','La capitale mondiale du divertissement, connue pour Hollywood, ses plages ensoleillées et son ambiance décontractée.',31000.50,'images_dest/los-angeles.jpg'),
 ('Monaco','Un petit État glamour sur la Côte d\'Azur, célèbre pour son casino de Monte-Carlo, ses yachts et son Grand Prix de Formule 1.',20500.00,'images_dest/monaco.jpg'),
 ('Paris','La ville de l\'amour, réputée pour ses monuments emblématiques, ses musées de renommée mondiale et sa cuisine raffinée.',12000.50,'images_dest/paris.jpg'),
 ('Thaïlande','Un pays exotique offrant des plages paradisiaques, des temples bouddhistes majestueux et une cuisine savoureuse et épicée.',10000.90,'images_dest/thailand.jpg'),
 ('Tokyo','Une métropole dynamique où la modernité effervescente coexiste avec des traditions anciennes et des quartiers historiques.',21000.70,'images_dest/tokyo.jpg');



-- ---------------------------Table Clients
create table Clients (
    numero_cin varchar(20)  primary key,
    nom_et_prenom varchar(100),
	telephone varchar(20),
    email varchar(100),
    adresse varchar(100),
	cin_recto varchar(100)
);
select * from Clients;
drop table Clients;



-- --------------------------- Table Voyages
create table Voyages (
    voyage_id int auto_increment primary key ,
    depart varchar (50),
    destination_name varchar(50),
    date_depart date,
    date_retour date,
    nombre_adultes int,
	nombre_enfants int,
    numero_cin varchar(20),
    FOREIGN KEY (numero_cin) REFERENCES Clients(numero_cin) 
);
drop table Voyages;
select * from Voyages;


-- ---------------------------Table Réservations
create table Reservations (
    reservation_id int auto_increment primary key ,
    numero_cin varchar(20),
    voyage_id int,
    date_reservation datetime,
    nombre_chambres int,
    type_chambre ENUM('Chambre Simple', 'Chambre Double','Chambre Familiale','Suite'),
    commentaire varchar(250),
	FOREIGN KEY (numero_cin) REFERENCES Clients(numero_cin) ,
    FOREIGN KEY (voyage_id) REFERENCES Voyages(voyage_id)
);
drop table Reservations;
select * from Reservations;



-- ---------------------------Table Guide Touristique
create table GuideTouristique (
    guide_id int auto_increment primary key,
	image_url varchar(250),
    nom_prenom varchar(50),
    langues_parles varchar(50),
    pays_origine varchar(50),
    specialites varchar(100),	
    prix varchar(100)
);

drop table GuideTouristique ;
select * from GuideTouristique ;

INSERT INTO GuideTouristique (image_url, nom_prenom, langues_parles, pays_origine, specialites, prix) VALUES
('images_guides/willsmith.png', 'Will Smith', 'Français, Anglais', 'États-Unis', 'Historique, Gastronomie', '100€/jour'),
('images_guides/bradbitt.png', 'Brad Bitt', 'Anglais, Espagnol', 'États-Unis', 'Nature, Aventure', '120$/jour'),
('images_guides/kevinhurt.png', 'kevin Hurt', 'Espagnol, Italien', 'Espagne', 'Art, Architecture', '90€/jour'),
('images_guides/Paulwalker.png', ' Paul Walker', 'Japonais, Anglais', 'Japon', 'Culture traditionnelle, Technologie', '140¥/jour'),
('images_guides/therock.png', 'Dwayne Johnson', 'Arabe, Français', 'Maroc', 'Marchés locaux, Cuisine', '80€/jour'),
('images_guides/tomelis.png', 'Tom Elis', 'Arabe, Français', 'England', 'Marchés locaux, Cuisine', '150€/jour');

-- ---------------------------Ajout de la clé étrangère pour lier GuideTouristique à Voyages
ALTER TABLE Voyages ADD COLUMN guide_id INT,
ADD FOREIGN KEY (guide_id) REFERENCES GuideTouristique(guide_id);
drop table GuideTouristique;
select * from GuideTouristique;

-- ---------------------------Table Activite
create table Activite (
    activite_id int auto_increment primary key,
    nom_activite varchar(100),
    description text,
    lieu varchar(100),
    prix decimal(10, 2),
    destination_id int,
    foreign key (destination_id) references Destinations(destination_id)
);
drop  table Activite;
select * from Activite;

