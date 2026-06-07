<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('company_id')
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('role', [
                'admin',
                'manager',
                'employee'
            ])
            ->default('employee')
            ->after('password');

            $table->index([
                'company_id',
                'role'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex([
                    'company_id',
                    'role'
                ]);
                $table->dropForeign([
                    'company_id'
                ]);
                $table->dropColumn([
                    'company_id',
                    'role'
                ]);
            });
        }
    }
};