<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('job_vacancies') && !Schema::hasColumn('job_vacancies', 'required_workers')) {
            Schema::table('job_vacancies', function (Blueprint $table) {
                $table->unsignedInteger('required_workers')->default(1)->after('job_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('job_vacancies') && Schema::hasColumn('job_vacancies', 'required_workers')) {
            Schema::table('job_vacancies', function (Blueprint $table) {
                $table->dropColumn('required_workers');
            });
        }
    }
};
