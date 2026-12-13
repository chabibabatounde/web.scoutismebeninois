-- Recensement des unités : à exécuter UNE fois (phpMyAdmin > onglet SQL), en local puis sur le serveur.
-- Les tables Unite et EncadrementUnite existent déjà ; on ajoute seulement :
--   - l'adjoint(e) du chef d'unité (champ du formulaire sans colonne dans la base)
--   - la date du recensement
-- Les unités déjà enregistrées ne sont pas modifiées.

ALTER TABLE `EncadrementUnite`
  ADD COLUMN `adjoint` VARCHAR(255) NOT NULL DEFAULT '' AFTER `chefUnite`;

ALTER TABLE `Unite`
  ADD COLUMN `dateRecensement` DATETIME NULL DEFAULT NULL AFTER `facebook`;
