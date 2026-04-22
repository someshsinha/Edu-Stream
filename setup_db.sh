#!/bin/bash

# Setup script for Edu-Stream Database

DB_NAME="edu_stream"
SQL_FILE="database.sql"

echo "Checking for MySQL..."
if ! command -v mysql &> /dev/null
then
    echo "Error: MySQL is not installed. Please install it first."
    exit 1
fi

echo "Importing database schema from $SQL_FILE..."

# Attempt to import. This assumes 'root' user with no password.
# If a password is required, the user will be prompted.
mysql -u root -e "CREATE DATABASE IF NOT EXISTS $DB_NAME;" 2>/dev/null || read -sp "Enter MySQL password for root: " PASS

if [ -z "$PASS" ]; then
    mysql -u root $DB_NAME < $SQL_FILE
else
    mysql -u root -p"$PASS" $DB_NAME < $SQL_FILE
fi

if [ $? -eq 0 ]; then
    echo "Database '$DB_NAME' setup successfully!"
else
    echo "Failed to setup database. Please check your MySQL credentials and permissions."
    exit 1
fi
