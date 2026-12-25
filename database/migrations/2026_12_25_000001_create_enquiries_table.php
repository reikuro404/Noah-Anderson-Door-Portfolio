<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 24)->default('contact'); // contact | audit
            $table->string('name', 120);
            $table->string('email', 160);
            $table->string('store_url', 255)->nullable();
            $table->string('service', 80)->nullable();
            $table->string('budget', 80)->nullable();
            $table->text('message');
            $table->string('status', 24)->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
