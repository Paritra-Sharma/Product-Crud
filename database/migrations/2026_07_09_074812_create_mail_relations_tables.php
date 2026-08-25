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
        // Pivot table for Mail and Users
    Schema::create('mail_user', function (Blueprint $table) {
        $table->id();
        $table->foreignId('mails_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
    });

    // Pivot table for Mail and Products
    Schema::create('mail_product', function (Blueprint $table) {
        $table->id();
        $table->foreignId('mails_id')->constrained()->onDelete('cascade');
        $table->foreignId('product_id')->constrained()->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_relations_tables');
    }
};