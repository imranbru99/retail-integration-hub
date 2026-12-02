<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0078_party', function (Blueprint $table) {
            $table->id();
            $table->string('shopper_name');
            $table->string('loyalty_code');
            $table->unsignedInteger('visit_count')->default(0);
            $table->boolean('opted_in')->default(false);
            $table->string('account_name');
            $table->string('handler_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0078_party');
    }
};
