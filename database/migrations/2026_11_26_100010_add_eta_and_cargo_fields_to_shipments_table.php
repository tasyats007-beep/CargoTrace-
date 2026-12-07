
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('cargo_type')->default('General Cargo');
            $table->decimal('volume_cbm', 8, 2)->nullable();
            $table->timestamp('expected_departure')->nullable();
            $table->timestamp('expected_arrival')->nullable();
            $table->timestamp('estimated_arrival')->nullable();
            $table->boolean('is_delayed')->default(false);
            $table->integer('delay_hours')->default(0);
            $table->string('delay_reason')->nullable();
            $table->timestamp('delivered_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'cargo_type',
                'volume_cbm',
                'expected_departure',
                'expected_arrival',
                'estimated_arrival',
                'is_delayed',
                'delay_hours',
                'delay_reason',
                'delivered_at',
            ]);
        });
    }
};
