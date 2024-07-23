<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AddUpdateByColumn extends Command
{
    protected $signature = 'make:add-update-by-column';

    protected $description = 'Add update_by column to all tables';

    public function handle()
    {
        $tables = DB::select('SHOW TABLES');
        $database = env('DB_DATABASE');

        foreach ($tables as $table) {
            $tableName = $table->{"Tables_in_{$database}"};

            // Skip the users table
            if ($tableName == 'users' || $tableName == 'personnel_infos') {
                continue;
            }

            // Create migration
            $migrationName = 'add_update_by_to_' . $tableName . '_table';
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
            \$table->unsignedBigInteger('update_by')->nullable();
            \$table->foreign('update_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('{$tableName}', function (Blueprint \$table) {
            \$table->dropForeign(['update_by']);
            \$table->dropColumn('update_by');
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
