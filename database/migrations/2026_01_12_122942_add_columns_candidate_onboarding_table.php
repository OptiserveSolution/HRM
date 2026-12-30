<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private function dropForeignKeyForColumn(string $tableName, string $column): void
    {
        $foreignKey = collect(Schema::getForeignKeys($tableName))
            ->first(fn (array $foreignKey) => in_array($column, $foreignKey['columns'], true));

        if ($foreignKey) {
            Schema::table($tableName, function (Blueprint $table) use ($foreignKey) {
                $table->dropForeign($foreignKey['name'] ?? $foreignKey['columns']);
            });
        }
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('candidate_onboarding')) {
            $this->dropForeignKeyForColumn('candidate_onboarding', 'candidate_id');

            Schema::table('candidate_onboarding', function (Blueprint $table) {
                if (Schema::hasColumn('candidate_onboarding', 'candidate_id')) {
                    $table->unsignedBigInteger('candidate_id')->nullable()->change();
                }

                if (!Schema::hasColumn('candidate_onboarding', 'employee_id')) {
                    $table->unsignedBigInteger('employee_id')->nullable()->after('candidate_id');
                    $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('candidate_onboarding')) {
            $this->dropForeignKeyForColumn('candidate_onboarding', 'employee_id');

            Schema::table('candidate_onboarding', function (Blueprint $table) {
                if (Schema::hasColumn('candidate_onboarding', 'employee_id')) {
                    $table->dropColumn('employee_id');
                }

                if (Schema::hasColumn('candidate_onboarding', 'candidate_id')) {
                    $table->unsignedBigInteger('candidate_id')->nullable(false)->change();
                    $table->foreign('candidate_id')->references('id')->on('candidates')->onDelete('cascade');
                }
            });
        }
    }
};