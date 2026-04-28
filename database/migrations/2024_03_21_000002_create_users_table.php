<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('phone')->nullable();
            $table->string('role')->default('user')->comment('admin, manager, user');
            $table->string('status')->default('active'); // active, inactive
        });

        // Create default admin user
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@hireach.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    public function down()
    {
        // Remove default admin user
        DB::table('users')->where('email', 'admin@hireach.com')->delete();
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn(['client_id', 'phone', 'role', 'status']);
        });
    }
}; 