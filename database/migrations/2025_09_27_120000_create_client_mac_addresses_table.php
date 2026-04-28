<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_mac_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->string('mac_address')->index();
            $table->timestamps();
            $table->unique(['mac_address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_mac_addresses');
    }
};


