-- Recensement (2e mise à jour) : à exécuter UNE fois (phpMyAdmin > onglet SQL), en local puis sur le serveur,
-- AVANT de déployer le code correspondant.
-- Ajoute le téléphone du/de la chef(taine) d'unité adjoint.e (champ facultatif du formulaire).

ALTER TABLE `EncadrementUnite`
  ADD COLUMN `telephoneAdjoint` VARCHAR(255) NOT NULL DEFAULT '' AFTER `adjoint`;
