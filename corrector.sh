#!/bin/bash

DB_USER="coursero_app"
DB_PASS="coursero2026"
DB_NAME="coursero"

# Récupérer les soumissions en attente
mysql -u $DB_USER -D $DB_NAME -e "SELECT id, filepath, language FROM submissions WHERE status='awaiting correction';" | while read ID FILEPATH LANG; do
    
    # Ignorer la ligne d'en-tête de MySQL
    if [ "$ID" == "id" ]; then continue; fi

    USER_OUTPUT="/tmp/output_$ID.txt"
    REF_OUTPUT="/var/www/reference_output.txt"
    
    # Création du fichier de référence pour l'exercice 1
    echo "Bonjour le monde" > $REF_OUTPUT

    if [ "$LANG" == "Python" ]; then
        # Exécuter le code Python avec une limite de temps et de mémoire
        ulimit -t 2
        ulimit -v 50000
        python3 $FILEPATH > $USER_OUTPUT 2>&1
    elif [ "$LANG" == "C" ]; then
        gcc $FILEPATH -o /tmp/prog_$ID
        if [ $? -eq 0 ]; then
            /tmp/prog_$ID > $USER_OUTPUT 2>&1
        else
            echo "Erreur de compilation" > $USER_OUTPUT
        fi
    fi

    # Comparaison souple (ignore les espaces et les sauts de ligne Windows/Linux)
    if diff -qw $USER_OUTPUT $REF_OUTPUT > /dev/null; then
        GRADE=100
    else
        GRADE=0
        cp $USER_OUTPUT /tmp/derniere_erreur_etudiant.txt
    fi

    # Mettre à jour la base de données
    mysql -u $DB_USER -D $DB_NAME -e "UPDATE submissions SET status='scored', grade=$GRADE WHERE id=$ID;"

    # Nettoyer les traces
    rm -f $FILEPATH $USER_OUTPUT /tmp/prog_$ID
done