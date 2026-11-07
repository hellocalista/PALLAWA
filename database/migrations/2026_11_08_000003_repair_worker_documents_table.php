<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration {
    public function up(): void
    {
        // Older PALLAWA builds created `documents`, while WorkerDocument expects `worker_documents`.
        if (Schema::hasTable('documents') && ! Schema::hasTable('worker_documents')) {
            Schema::rename('documents', 'worker_documents');
            return;
        }

        if (! Schema::hasTable('worker_documents')) {
            Schema::create('worker_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('worker_id')->constrained('users')->cascadeOnDelete();
                $table->string('title');
                $table->string('type');
                $table->string('file_path');
                $table->string('mime_type')->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Intentionally retain worker documents during rollback to avoid accidental data loss.
    }
};
