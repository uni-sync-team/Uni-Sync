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
        Schema::table('user_roles', function (Blueprint $table) {
            // Drop the old foreign key that references 'utilisateurs'
            $table->dropForeign('user_roles_user_id_foreign');
        });

        // Add the correct foreign key referencing 'users'
        Schema::table('user_roles', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_roles', function (Blueprint $table) {
            $table->dropForeign('user_roles_user_id_foreign');
        });

        Schema::table('user_roles', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('utilisateurs')
                ->cascadeOnDelete();
        });
    }
};
