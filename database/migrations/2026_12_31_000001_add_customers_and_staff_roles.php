<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('owner');
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('phone', 30)->nullable()->unique();
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('is_placeholder')->default(false);
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $table) => $table->dropConstrainedForeignId('customer_id'));
        Schema::dropIfExists('customers');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
    }
};
