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
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->cascadeOnDelete();

            $table->string('channel')->default('log');      // log|email|sms|whatsapp
            $table->string('type')->default('confirmation'); // confirmation|reminder
            $table->string('status')->default('queued')->index(); // queued|sent|failed

            $table->text('payload')->nullable();  // what we intended to send
            $table->text('provider_response')->nullable();
            $table->timestamp('sent_at')->nullable();

            $table->timestamps();

            $table->index(['reservation_id', 'type', 'status']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
