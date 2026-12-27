
#!/bin/bash

set -e

DB_NAME="circulos"
SQL_FILE="circulos.sql"

if [ -z "$SQL_FILE" ]; then
    echo "Uso: ./import-db.sh archivo.sql"
    exit 1
fi

if [ ! -f "$SQL_FILE" ]; then
    echo "Error: No existe el archivo $SQL_FILE"
    exit 1
fi

echo "Importando $SQL_FILE en $DB_NAME..."

docker compose exec -T db mysql \
    -uroot -pred \
    "$DB_NAME" < "$SQL_FILE"

echo "Importación completada."

