<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipt_slips', function (Blueprint $table) {
            $table->id();
            $table->string('merchant');
            $table->decimal('total', 12, 2)->default(0);
            $table->date('bought_on')->nullable();
            $table->text('bought')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipt_slips');
    }
};
