<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0454_record', function (Blueprint $table) {
            $table->id();
            $table->string('stop_name');
            $table->string('route_code');
            $table->unsignedInteger('stop_seq')->default(0);
            $table->decimal('trip_cost', 12, 2)->default(0);
            $table->dateTime('departed_at')->nullable();
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0454_record');
    }
};
