<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ImportSqlite extends Command
{
    protected $signature = 'db:import-sqlite {path : Chemin du fichier SQLite} {--fresh : Vider les tables cibles avant import}';

    protected $description = 'Copie les données d\'un fichier SQLite vers la base par défaut (PostgreSQL).';

    // Ordre respectant les clés étrangères.
    private array $tables = ['users', 'properties', 'options', 'option_property', 'property_pictures'];

    public function handle(): int
    {
        $path = $this->argument('path');
        if (! is_file($path)) {
            $this->error("Fichier introuvable : $path");
            return 1;
        }

        config(['database.connections.import_sqlite' => [
            'driver' => 'sqlite', 'database' => $path, 'foreign_key_constraints' => false,
        ]]);
        $src = DB::connection('import_sqlite');
        $dst = DB::connection();

        $fresh = (bool) $this->option('fresh');

        $dst->transaction(function () use ($src, $dst, $fresh) {
            // Suppression dans la même transaction : enfants avant parents (clés étrangères).
            // En cas d'erreur à l'import, tout est annulé, y compris la suppression.
            if ($fresh) {
                foreach (array_reverse($this->tables) as $t) {
                    $dst->table($t)->delete();
                }
            }

            foreach ($this->tables as $table) {
                if (! Schema::connection('import_sqlite')->hasTable($table)) {
                    $this->warn("$table : absente de SQLite, ignorée");
                    continue;
                }
                $n = 0;
                $src->table($table)->orderByRaw('1')->chunk(200, function ($rows) use ($dst, $table, &$n) {
                    $batch = $rows->map(fn ($r) => (array) $r)->all();
                    $dst->table($table)->insert($batch);
                    $n += count($batch);
                });
                // Resynchronise la séquence des ids.
                if ($dst->getDriverName() === 'pgsql' && Schema::hasColumn($table, 'id')) {
                    $dst->statement("SELECT setval(pg_get_serial_sequence('\"$table\"', 'id'), COALESCE((SELECT MAX(id) FROM \"$table\"), 1), (SELECT COUNT(*) > 0 FROM \"$table\"))");
                }
                $this->info("$table : $n lignes copiées (SQLite: {$src->table($table)->count()}, cible: {$dst->table($table)->count()})");
            }
        });

        return 0;
    }
}
