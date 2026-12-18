<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('involvement_requests', function (Blueprint $table) {
            $table->id();
            $table->string('type')->index(); // App\Enums\InvolvementType
            $table->string('name');
            $table->string('email');
            $table->string('phone', 40);
            $table->string('district')->nullable();
            $table->string('organisation')->nullable();
            $table->text('message');
            $table->string('status')->default('new')->index();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 40)->nullable();
            $table->string('subject');
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('donation_pledges', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 40);
            $table->unsignedBigInteger('amount'); // UGX
            $table->string('method'); // App\Enums\PaymentMethod
            $table->string('campaign_slug')->nullable(); // matches App\Support\Campaigns
            $table->text('message')->nullable();
            $table->string('status')->default('pending')->index();
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('donation_pledges');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('involvement_requests');
    }
};
