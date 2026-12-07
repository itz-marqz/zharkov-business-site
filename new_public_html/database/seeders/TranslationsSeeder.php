<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TranslationsSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/translations.json');
        if (! is_file($path)) {
            return;
        }

        $payload = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $identityColumns = [
            'entries' => ['id', 'slug'],
            'pages' => ['id', 'slug'],
            'reviews' => ['id', 'author_name'],
            'sliders' => ['id'],
            'content_blocks' => ['id', 'key'],
        ];
        $allowedTables = array_keys($identityColumns);

        foreach (($payload['tables'] ?? []) as $table => $rows) {
            if (! in_array($table, $allowedTables, true)) {
                throw new RuntimeException("Unsupported translations table: {$table}");
            }

            foreach ($rows as $row) {
                $identity = $row['identity'] ?? [];
                $fields = $row['fields'] ?? [];
                $identityKey = array_key_first($identity);
                if (count($identity) !== 1 || ! in_array($identityKey, $identityColumns[$table], true)) {
                    continue;
                }

                $updates = [];
                foreach ($fields as $field => $translations) {
                    foreach (['ru', 'en'] as $locale) {
                        $column = "{$field}_{$locale}";
                        if (array_key_exists($locale, $translations) && is_string($translations[$locale]) && trim($translations[$locale]) !== '') {
                            $updates[$column] = $translations[$locale];
                        }
                    }
                }

                if ($updates !== []) {
                    DB::table($table)->where($identity)->update($updates);
                }
            }
        }
    }
}
