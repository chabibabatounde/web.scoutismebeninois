#!/bin/bash
# Supprime du dépôt les fichiers malveillants trouvés pendant l'audit du 13/12/2026.
# A lancer depuis la racine du projet :  bash nettoyage/nettoyer.sh
# Les fichiers sont retirés avec "git rm" : ils restent récupérables dans l'historique git.

cd "$(dirname "$0")/.." || exit 1
LISTE="nettoyage/fichiers_malveillants.txt"

if [ ! -f "index.php" ] || [ ! -d "application" ] || [ ! -f "$LISTE" ]; then
	echo "Lancez ce script depuis le projet web.scoutismebeninois."
	exit 1
fi

NB=$(grep -c . "$LISTE")
echo "$NB fichiers malveillants vont être supprimés (dossier assets/ + 2 php.ini)."
read -r -p "Continuer ? (o/n) " REPONSE
[ "$REPONSE" = "o" ] || exit 0

git rm -q --ignore-unmatch --pathspec-from-file="$LISTE"

# Fichiers éventuellement présents sur le disque mais non suivis par git
while IFS= read -r f; do
	[ -n "$f" ] && [ -e "$f" ] && rm -f -- "$f"
done < "$LISTE"
rm -rf assets/scss/otv5ntdy assets/scss/crzihg

echo
echo "Terminé. Vérifiez avec : git status"
echo "Puis validez :  git add -A && git commit -m \"Suppression des fichiers malveillants + corrections de sécurité\""
