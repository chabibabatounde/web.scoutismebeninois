-- =====================================================================================
-- Espace de validation du recensement (CDS / CSR)
-- À exécuter (phpMyAdmin > base scoutismebeninois > onglet SQL), en local puis sur le
-- serveur, AVANT de déployer le code (contrôleur Validation).
-- Ré-exécutable sans risque : les tables existantes sont conservées et un compte dont
-- l'identifiant existe déjà n'est ni recréé ni modifié (son mot de passe reste inchangé).
-- Prérequis : sql/recensement.sql et sql/recensement_2.sql déjà exécutés.
--
-- Crée :
--   1. ResponsableRecensement : comptes de connexion (1 CSR par région, 1 CDS par district)
--   2. ValidationUnite        : décision de chaque niveau (CDS, CSR) sur chaque unité
--                               (pas de ligne = « en attente »)
--   3. Les 54 comptes initiaux.
--
-- Les mots de passe sont stockés hachés (bcrypt). Les mots de passe en clair sont dans le
-- fichier sql/identifiants_validation_recensement.csv : il n'est PAS versionné dans git et ne
-- doit jamais être envoyé sur le serveur. Remettez à chaque responsable son identifiant.
--
-- Les comptes sont insérés par INSERT ... SELECT : si l'id d'un district ou d'une région
-- n'existe pas (ou pas dans la bonne région) sur le serveur, le compte n'est simplement
-- pas créé. Contrôle en fin de fichier.
-- =====================================================================================

CREATE TABLE IF NOT EXISTS `ResponsableRecensement` (
  `idResponsable` int(11) NOT NULL AUTO_INCREMENT,
  `login` varchar(100) NOT NULL,
  `motDePasse` varchar(255) NOT NULL COMMENT 'hachage password_hash()',
  `type` enum('CDS','CSR') NOT NULL COMMENT 'CDS = district, CSR = région',
  `region` int(11) NOT NULL,
  `district` int(11) DEFAULT NULL COMMENT 'NULL pour un CSR',
  `libelle` varchar(255) NOT NULL COMMENT 'nom du district ou de la région',
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `echecs` int(11) NOT NULL DEFAULT 0,
  `bloqueJusqua` datetime DEFAULT NULL,
  `derniereConnexion` datetime DEFAULT NULL,
  PRIMARY KEY (`idResponsable`),
  UNIQUE KEY `login` (`login`),
  KEY `region` (`region`),
  KEY `district` (`district`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `ValidationUnite` (
  `idValidation` int(11) NOT NULL AUTO_INCREMENT,
  `unite` int(11) NOT NULL,
  `niveau` enum('CDS','CSR') NOT NULL,
  `statut` enum('valide','rejete','inconnu') NOT NULL,
  `commentaire` varchar(500) NOT NULL DEFAULT '',
  `responsable` int(11) NOT NULL,
  `dateValidation` datetime NOT NULL,
  PRIMARY KEY (`idValidation`),
  UNIQUE KEY `unite_niveau` (`unite`, `niveau`),
  KEY `responsable` (`responsable`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------- CSR : un compte par région ----------
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'csr-atacora-donga', '$2y$10$k68f2QTc4iCaVJ9BAPOQD.3X.4GRhy11xB89OppqMk3zCd2rj8ePi', 'CSR', `idRegion`, NULL, TRIM(`nomRegion`) FROM `Region` WHERE `idRegion` = 1;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'csr-atlantique-littoral', '$2y$10$SxTQVfmU6FNjMeW9KvwYi.MzFTsfgtL.AdyZww.TQD4fB3IwSyQ56', 'CSR', `idRegion`, NULL, TRIM(`nomRegion`) FROM `Region` WHERE `idRegion` = 2;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'csr-borgou-alibori', '$2y$10$BAayO/I7e47l80aistcDdOuiLQPnMjqM8bGfcwHR9GmZ.Rf3yBsb.', 'CSR', `idRegion`, NULL, TRIM(`nomRegion`) FROM `Region` WHERE `idRegion` = 3;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'csr-mono-couffo', '$2y$10$Ot3T3oLrRyqVjtPv7u32fejTik1pJF1iMQAxg4vJQcOrT9mtApgU2', 'CSR', `idRegion`, NULL, TRIM(`nomRegion`) FROM `Region` WHERE `idRegion` = 4;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'csr-oueme-plateau', '$2y$10$F03FjG6XzFm5Fc5FjKzXMetw6LoTpBKokpgeTtn4w5hLlyy.yovZq', 'CSR', `idRegion`, NULL, TRIM(`nomRegion`) FROM `Region` WHERE `idRegion` = 5;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'csr-universite-d-abomey-calavi', '$2y$10$T.eFbIBu/nwMKatMGbK7X.nQey0WDeju4YmlVQojW4akTWvAFPe52', 'CSR', `idRegion`, NULL, TRIM(`nomRegion`) FROM `Region` WHERE `idRegion` = 6;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'csr-zou-collines', '$2y$10$B98F6YAs.I995I9cCn4Xd.eCK00EiMfFaPWmuo5ea3uAlm8tIkQcG', 'CSR', `idRegion`, NULL, TRIM(`nomRegion`) FROM `Region` WHERE `idRegion` = 7;

-- ---------- CDS : districts de la région Atacora-Donga ----------
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-bassila', '$2y$10$HBgnAtJjOdZl4n6THBpzBuleR/vRtdtq9R5ujZuqb1w1hGXpxwblG', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 1 AND `region` = 1;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-boukoumbe', '$2y$10$qRDOyo6Id1S6inGgdvzGwejec38.M29H4idfhgisSjUIeEXvXwT2G', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 2 AND `region` = 1;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-cobly', '$2y$10$rQOW18cmHfYLb/kWLjtSAOWc7cfEaNswIlKi/gGsnh.GucCTJf9p2', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 3 AND `region` = 1;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-djougou', '$2y$10$sRM3SIAyHMbBU/DxYIEG/emQTHhd8P5YG30yd/I9W5Zqt5lhr9bby', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 4 AND `region` = 1;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-kouande', '$2y$10$rI8BcJITqonhbPU9DnWBle3NPZd8AO5XqkkhHZLCwg9wlqm8fCRMS', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 5 AND `region` = 1;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-natitingou', '$2y$10$iCfU306.6vuT2yO97ct5qu7sNVWa5K0eIw2MzKOZMX.EzR/qUPnwC', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 6 AND `region` = 1;

-- ---------- CDS : districts de la région Atlantique-Littoral ----------
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-abomey-calavi-centre', '$2y$10$sfp37dIkIsPcvZ5tRknHmeo.g4gHcXEy7nggGpP1vMB/vduat3UYy', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 7 AND `region` = 2;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-allada-toffo-ze-les-palmiers', '$2y$10$DebaFphNrJndYkKgz5bpgetq7OSit7aYZorAAxyrU/VHsg1CvFvOi', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 46 AND `region` = 2;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-cotonou-centre', '$2y$10$HB3xcgfYqcsiu2tjQBkY4eDDhYWVFAiyMLcr/jAGU/u7sUicz5eDW', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 8 AND `region` = 2;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-cotonou-lagune', '$2y$10$eeCTkBtNU8vRIoHC5Fid9.6x5982yq93jevQAFluueQNJUxVnXD8y', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 9 AND `region` = 2;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-cotonou-maritime', '$2y$10$tM7MvQBMzp9kOOFiITgTIONRuh4dFzIOUcJa3dLxT9Sxa27.FhRvm', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 10 AND `region` = 2;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-cotonou-ocean', '$2y$10$PQezJQ9YGcswiQRVuMXh5edRAdmKyxFcucblr62P30wIiysaX9xqC', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 11 AND `region` = 2;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-ouidah-lac-toho', '$2y$10$e89aV3Up/YJnsDMD.gNBtuFYjDxeVhOIJ8MyUwzlAsHRdurHYobV.', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 12 AND `region` = 2;

-- ---------- CDS : districts de la région Borgou-Alibori ----------
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-banikoara', '$2y$10$zxWggkZjRZFNis3eS1.m3u9pbBskDkSHoUQzCni.skBwVgaOpXMZa', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 13 AND `region` = 3;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-bembereke', '$2y$10$Hj6uRj/W6HT5CpUuufNnfupgokS28mM1b.elAvJKprDJh7xXODktq', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 14 AND `region` = 3;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-gogounou', '$2y$10$V1cDNAfo4KDnrPBXiw2hpufm1iIn0SolT6VJNyCAeVPy8Q/TGBojm', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 15 AND `region` = 3;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-n-dali', '$2y$10$h.8pu67N6bZpP0xj6L4uz.akstHw9hfZ3bpEEWLXWml1fJv/KrjzW', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 16 AND `region` = 3;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-nikki', '$2y$10$/ntmoHhSekjX0n6SJXpI4ubsNqIqkjYuu8jkqKlDBW72vyfWiyvOO', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 17 AND `region` = 3;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-parakou', '$2y$10$vlRaKeY1rOr8HxtZmNFs5OkR38F98sQHLAMDgFvtCiNh7jF7mFnvq', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 18 AND `region` = 3;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-tchaourou', '$2y$10$BAFoYCNfakZXuudzQWALWufTwOOS4fECsIdLAoVwkgmOmKM9IB3zi', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 19 AND `region` = 3;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-universite-de-parakou', '$2y$10$Xcf2obpvfme.4a2yfmPnZefkixdFDARu21mPEkVwfbIxmdz1C46/i', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 47 AND `region` = 3;

-- ---------- CDS : districts de la région Mono-Couffo ----------
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-athieme', '$2y$10$.RmzpzdFRP7PnbUyysDTJODmTaa2/XVJw0zZeDpPQ15SWkxG4vIwy', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 20 AND `region` = 4;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-bopa', '$2y$10$N0Y6DEpEKd1N98HcEimEp.df9zI6UK48qCKX7g.4hyCeaBekIYKB.', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 21 AND `region` = 4;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-come', '$2y$10$x3.egjD5mb5RFUZ1Vt6avumV/0nfVZL0wATLdo1wpI7bUPBKB9U6S', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 22 AND `region` = 4;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-cul', '$2y$10$iqcRfp1Sc4Us6.kUzRDVk.uP.KvJdtMTkz7R3sC3OtSy0XRfNgfOy', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 34 AND `region` = 4;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-houeyogbe', '$2y$10$MgtUO7dVPNW1nQ7XkNYsHOnqy6Pob6Cgw2alrRLkDUvJMDjaL0FyS', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 23 AND `region` = 4;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-lokossa-nord', '$2y$10$SAlsMrYVe9Mjfw4XltBIIesT7YsbcA2cMQh9W9n.GjE8pBvk.t/qu', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 24 AND `region` = 4;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-lokossa-sud', '$2y$10$J1rTV1wU0A7Ch9ZqoT6iDeyr9gf9ZLaCOOmiDMkz9L.LIRJdTUiEG', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 25 AND `region` = 4;

-- ---------- CDS : districts de la région Ouémé-Plateau ----------
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-adjara', '$2y$10$qneK2COqtGS94R0rJt5Bpu8XI1DBDzr9gpj3tNEuYQAvE/S8/My7m', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 26 AND `region` = 5;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-akpro-misserete', '$2y$10$w1JSuBxLgrsj5l/cpsd/Zuq21Cda7nsCtfwolRX.gpFG8qdjuegqm', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 27 AND `region` = 5;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-avrankou', '$2y$10$1ePZGb7HLpHoczwShQSnSuLXMSHH4ovN3BmTJlL1.nJ1Ip7Ory3jC', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 28 AND `region` = 5;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-cup', '$2y$10$Jtzc/mLP9NlsdTY8btLGieKx2tmUm2PHECRSe09wDT2Ph2nPvg0Wa', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 35 AND `region` = 5;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-dangbo', '$2y$10$PgnZ/fbwIic4j4T3hXfqFuYxuLsTkaaYxYheVaNt3ad39yuOxQYOm', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 29 AND `region` = 5;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-ifangni-sakete', '$2y$10$YMotU908HxJoUNTLdQ9sVOHhhZ5ZnaZeyK5zYNcmCh7Kh6FflNMCG', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 30 AND `region` = 5;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-pobe', '$2y$10$mt5alBQTB4V5YbwJ135IMuWcFX600oZduIDuHDqPzrACNM/ctmZwW', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 31 AND `region` = 5;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-porto-novo', '$2y$10$hfosNr8fLqXsrYLiES60aekag3e8TX9oytk4k5kItaPQwpRZtVtCu', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 32 AND `region` = 5;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-seme-podji', '$2y$10$bC7BtQTTI9lhppKfzBLwuOqreH9uXc3kPWzoNo5/bbYXRs/xH764S', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 33 AND `region` = 5;

-- ---------- CDS : districts de la région Université d'Abomey-Calavi ----------
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-fadesp-faseg-fsa-enam', '$2y$10$INluAOqkW6ECs4yfqwzz5ux3zC58hBeS/IpJR1lwTjh77OhIIHL0G', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 37 AND `region` = 6;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-fast-epac-eneam', '$2y$10$aRY3nAM2lSku4ViY5n1pUe6UFk6grPAYQv0BPBA2y9eDvCmM0Vhz.', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 38 AND `region` = 6;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-fllac-fashs', '$2y$10$sD5ur.mGukAIu5oTuHkrSe4ti7n9v4PmT/dKrF5YLBWSrskz6j1Tm', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 39 AND `region` = 6;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-injeps', '$2y$10$7x9RmCtYBw4rd7h.ANRMxeDAyMHPhCny8vaGCPru0Cv3HT01zVqpq', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 36 AND `region` = 6;

-- ---------- CDS : districts de la région Zou-Collines ----------
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-abomey', '$2y$10$yZztIwkIXBe41kWiduVI0ejERXfje3Qj4E4IHSuswixt1XwrHQZZW', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 40 AND `region` = 7;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-bohicon', '$2y$10$caTdMpKQ6OlHVN70onO3teYqOrzTsHdhHsJUm81Q8/ZuDQ34da/Ze', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 41 AND `region` = 7;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-cove', '$2y$10$A3YtCVe9cmKJWwGDLQsrTOPOneP1Le7CIcoV6T5Sx2Rzo5gsbzbb.', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 42 AND `region` = 7;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-dassa', '$2y$10$9wfIZ1HTKUrmO0STflt8eeCTu9FmtbaRw0zfnYa/o5NbB/7/n0i1y', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 43 AND `region` = 7;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-djidja', '$2y$10$NGS5cz/V326QSJYqYFUAtug.zjJGgoYbbHiidvGSPoWU4R0qI39Xe', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 44 AND `region` = 7;
INSERT IGNORE INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
  SELECT 'cds-savalou', '$2y$10$4yo7eerisQuuIczPBtE2i.X/1ddessqQF/GnswVFw9b8Vuq4UokD.', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = 45 AND `region` = 7;

-- ---------- Contrôle : doit afficher CDS = 47 et CSR = 7 ----------
SELECT `type`, COUNT(*) AS comptes FROM `ResponsableRecensement` GROUP BY `type`;

-- =====================================================================================
-- Aide-mémoire (à ne PAS exécuter tel quel)
-- -------------------------------------------------------------------------------------
-- Nouveau district (remplacer les valeurs ; le hachage se génère avec
--   php -r "echo password_hash('LeMotDePasse', PASSWORD_BCRYPT);" ) :
-- INSERT INTO `ResponsableRecensement` (`login`, `motDePasse`, `type`, `region`, `district`, `libelle`)
--   SELECT 'cds-nouveau', '<hachage>', 'CDS', `region`, `idDistrict`, TRIM(`nomDistrict`) FROM `District` WHERE `idDistrict` = <id>;
-- Changer un mot de passe :
-- UPDATE `ResponsableRecensement` SET `motDePasse` = '<hachage>' WHERE `login` = 'cds-parakou';
-- Désactiver un compte :
-- UPDATE `ResponsableRecensement` SET `actif` = 0 WHERE `login` = 'cds-parakou';
-- Débloquer un compte après trop d'échecs :
-- UPDATE `ResponsableRecensement` SET `echecs` = 0, `bloqueJusqua` = NULL WHERE `login` = 'cds-parakou';
-- =====================================================================================
