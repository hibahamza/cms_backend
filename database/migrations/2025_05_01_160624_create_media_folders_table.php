<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('media_folders')) {
            Schema::create('media_folders', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->foreign('parent_id')->references('id')->on('media_folders')->onDelete('cascade');
                $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('cascade');
                $table->foreignId('player_id')->nullable()->constrained('players')->onDelete('cascade');
                $table->string('path')->nullable();
                $table->string('type')->default('folder'); // folder, client, player
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('media_folders');
    }
};
