<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AddIsDeleteColumn extends Command
{
    protected $signature = 'make:add-isdelete-column';

    protected $description = 'Add isdelete column to all tables';

    public function handle()
    {
        $tables = DB::select('SHOW TABLES');
        $database = env('DB_DATABASE');

        foreach ($tables as $table) {
            $tableName = $table->{"Tables_in_{$database}"};

            // Skip the users table
            if ($tableName == 'users') {
                continue;
            }

            // Create migration
            $migrationName = 'add_isdelete_to_' . $tableName . '_table';
            $className = Str::studly($migrationName);
            $fileName = date('Y_m_d_His') . '_' . $migrationName . '.php';
            $filePath = database_path('migrations/' . $fileName);

            $migrationContent = "<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class {$className} extends Migration
{
    public function up()
    {
        Schema::table('{$tableName}', function (Blueprint \$table) {
            \$table->boolean('isdelete')->default(false);
        });
    }

    public function down()
    {
        Schema::table('{$tableName}', function (Blueprint \$table) {
            \$table->dropColumn('isdelete');
        });
    }
}
";

            File::put($filePath, $migrationContent);
            $this->info("Migration created for table {$tableName}");
        }

        $this->info('All migrations created successfully!');
    }
}
