#!/bin/bash
# Supprime les fichiers inutilisés listés dans nettoyage/fichiers_inutilises.txt
# (fichiers qui ne correspondent à aucune ligne de la base, ou que le code ne charge jamais).
# A lancer depuis la racine du projet :  bash nettoyage/nettoyer_inutilises.sh
# Les fichiers suivis par git sont retirés avec "git rm" : ils restent récupérables dans l'historique.

cd "$(dirname "$0")/.." || exit 1
LISTE="nettoyage/fichiers_inutilises.txt"

if [ ! -f "index.php" ] || [ ! -d "application" ] || [ ! -f "$LISTE" ]; then
	echo "Lancez ce script depuis le projet web.scoutismebeninois."
	exit 1
fi

# Liste nettoyée (sans commentaires ni lignes vides), limitée aux fichiers présents
TMP=$(mktemp)
grep -v '^#' "$LISTE" | grep -v '^[[:space:]]*$' | while IFS= read -r f; do
	[ -f "$f" ] && printf '%s\n' "$f"
done > "$TMP"

NB=$(wc -l < "$TMP" | tr -d ' ')
if [ "$NB" -eq 0 ]; then
	echo "Aucun fichier à supprimer."
	rm -f "$TMP"; exit 0
fi
TAILLE=$(tr '\n' '\0' < "$TMP" | xargs -0 du -ck 2>/dev/null | tail -1 | cut -f1)

echo "Fichiers à supprimer : $NB (environ $((TAILLE / 1024)) Mo)"
echo "Détail par dossier :"
sed 's#/[^/]*$##' "$TMP" | sort | uniq -c | sort -rn | head -20
echo
read -r -p "Confirmer la suppression ? (o/n) " REPONSE
[ "$REPONSE" = "o" ] || { rm -f "$TMP"; exit 0; }

git rm -q --ignore-unmatch --pathspec-from-file="$TMP" 2>/dev/null
while IFS= read -r f; do
	rm -f -- "$f"
done < "$TMP"
rm -f "$TMP"

# Dossiers devenus vides
find assets teams -type d -empty -delete 2>/dev/null

echo
echo "Terminé. Vérifiez le site en local, puis :"
echo "  git status"
echo "  git add -A && git commit -m \"Suppression des fichiers inutilisés\""
