
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('carriers', function (Blueprint $table) {
            $table->string('service_type')->default('sea');
            $table->string('contact_email')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->boolean('is_hub')->default(false);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->foreignId('shipment_id')->nullable()
                ->constrained('shipments')->onDelete('cascade');
            $table->string('type')->default('info');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropColumn(['description', 'metadata']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['shipment_id']);
            $table->dropColumn(['shipment_id', 'type']);
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn(['city', 'country', 'is_hub']);
        });

        Schema::table('carriers', function (Blueprint $table) {
            $table->dropColumn([
                'service_type', 'contact_email', 'phone', 'is_active'
            ]);
        });
    }
};
