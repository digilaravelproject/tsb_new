<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('user_addresses')) {
            Schema::create('user_addresses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('label', 50)->default('Home');
                $table->string('name', 120);
                $table->string('phone', 25);
                $table->string('email', 150)->nullable();
                $table->string('address', 500);
                $table->string('city', 100);
                $table->string('state', 100);
                $table->string('zip', 20);
                $table->string('country', 80)->default('India');
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_addresses');
    }
};
