#!/usr/bin/env bash

set -e

# Create database
mysql --user=root --password="$MYSQL_ROOT_PASSWORD" <<-EOSQL
    CREATE DATABASE IF NOT EXISTS testing;
EOSQL

# Create user with '%' host if it doesn't exist
# MySQL may have already created the user with a different host from environment variables
mysql --user=root --password="$MYSQL_ROOT_PASSWORD" <<-EOSQL
    CREATE USER IF NOT EXISTS '$MYSQL_USER'@'%' IDENTIFIED BY '$MYSQL_PASSWORD';
EOSQL

# Now grant privileges (user must exist before granting)
mysql --user=root --password="$MYSQL_ROOT_PASSWORD" <<-EOSQL
    GRANT ALL PRIVILEGES ON testing.* TO '$MYSQL_USER'@'%';
    GRANT ALL PRIVILEGES ON \`testing%\`.* TO '$MYSQL_USER'@'%';
    FLUSH PRIVILEGES;
EOSQL

