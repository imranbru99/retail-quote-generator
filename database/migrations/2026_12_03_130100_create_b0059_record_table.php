<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0059_record', function (Blueprint $table) {
            $table->id();
            $table->string('quote_no');
            $table->string('prospect_name');
            $table->date('valid_until')->nullable();
            $table->string('quote_state');
            $table->date('follow_up_on')->nullable();
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0059_record');
    }
};
