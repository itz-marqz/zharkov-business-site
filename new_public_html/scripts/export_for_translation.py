#!/usr/bin/env python3
"""Export Ukrainian text values that have RU/EN columns for manual translation."""

import json
import sqlite3
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
DB_PATH = ROOT / "database" / "database.sqlite"
OUTPUT = ROOT / "scripts" / "source_uk.json"
TABLES = ("entries", "pages", "reviews", "sliders", "content_blocks")


def main() -> None:
    connection = sqlite3.connect(DB_PATH)
    connection.row_factory = sqlite3.Row
    records = []
    for table in TABLES:
        columns = {row["name"] for row in connection.execute(f"PRAGMA table_info({table})")}
        if "id" not in columns:
            continue
        fields = sorted(
            column[:-3]
            for column in columns
            if column.endswith("_ru")
            and f"{column[:-3]}_en" in columns
            and column[:-3] in columns
        )
        if not fields:
            continue
        projection = ", ".join(["id", *[f'"{field}"' for field in fields]])
        for row in connection.execute(f'SELECT {projection} FROM "{table}" ORDER BY id'):
            ukrainian = {field: row[field] for field in fields if isinstance(row[field], str) and row[field].strip()}
            if ukrainian:
                records.append({"table": table, "id": row["id"], "uk": ukrainian})
    connection.close()
    OUTPUT.write_text(
        json.dumps({"source_locale": "uk", "target_locales": ["ru", "en"], "records": records}, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    print(f"Exported {len(records)} records to {OUTPUT}")


if __name__ == "__main__":
    main()
