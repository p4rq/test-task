<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Удаляем все задачи перед изменением ENUM
        DB::table('tasks')->truncate();
        
        // Изменяем ENUM значения статуса
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('new', 'in_progress', 'done') NOT NULL DEFAULT 'new'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Удаляем все задачи
        DB::table('tasks')->truncate();
        
        // Откатываем к старым значениям
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('pending', 'in_progress', 'completed') NOT NULL DEFAULT 'pending'");
    }
};
