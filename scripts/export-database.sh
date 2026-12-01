#!/usr/bin/env bash
#
# SkillLink Campus — database export for the capstone documentation.
#
# Produces two files in database/exports/:
#   skillink_campus_structure.sql        schema only (safe to commit)
#   skillink_campus_data_<date>.sql      schema + rows (git-ignored: contains
#                                        real accounts and password hashes)
#
# Usage (Git Bash on Windows):
#   bash scripts/export-database.sh
#
# Override the defaults with environment variables if your setup differs:
#   MYSQL_BIN=/c/xampp/mysql/bin DB_PASSWORD=secret bash scripts/export-database.sh
#
set -euo pipefail

MYSQL_BIN="${MYSQL_BIN:-/c/xampp/mysql/bin}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-3306}"
DB_NAME="${DB_NAME:-skillink_campus}"
DB_USER="${DB_USER:-root}"
DB_PASSWORD="${DB_PASSWORD:-}"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
OUT_DIR="$SCRIPT_DIR/../database/exports"
STAMP="$(date +%Y%m%d)"

MYSQLDUMP="$MYSQL_BIN/mysqldump"
if [ ! -x "$MYSQLDUMP" ] && [ ! -f "$MYSQLDUMP.exe" ]; then
    echo "mysqldump not found at $MYSQLDUMP" >&2
    echo "Set MYSQL_BIN to your MySQL bin folder, e.g. MYSQL_BIN=/c/xampp/mysql/bin" >&2
    exit 1
fi

# Blank root password on XAMPP: omit -p entirely rather than sending an empty one.
AUTH=(-u "$DB_USER")
if [ -n "$DB_PASSWORD" ]; then
    AUTH+=("-p$DB_PASSWORD")
fi

mkdir -p "$OUT_DIR"

# --databases is deliberately NOT used: the dump then contains no CREATE DATABASE
# or USE statement, so importing it can never drop or overwrite the wrong schema.
COMMON=(--host="$DB_HOST" --port="$DB_PORT" "${AUTH[@]}" --routines --triggers)

echo "Exporting schema of $DB_NAME ..."
"$MYSQLDUMP" "${COMMON[@]}" --no-data "$DB_NAME" > "$OUT_DIR/${DB_NAME}_structure.sql"

echo "Exporting schema + data of $DB_NAME ..."
"$MYSQLDUMP" "${COMMON[@]}" --single-transaction --quick "$DB_NAME" \
    > "$OUT_DIR/${DB_NAME}_data_${STAMP}.sql"

for f in "$OUT_DIR/${DB_NAME}_structure.sql" "$OUT_DIR/${DB_NAME}_data_${STAMP}.sql"; do
    printf '  %-52s %s tables, %s bytes\n' \
        "$(basename "$f")" \
        "$(grep -c 'CREATE TABLE' "$f")" \
        "$(wc -c < "$f" | tr -d ' ')"
done

echo
echo "Find the full dump (for submission only, never commit it):"
echo "  database/exports/${DB_NAME}_data_${STAMP}.sql"
