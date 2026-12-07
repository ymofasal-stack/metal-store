
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();

            $table->string('mobile', 20);
            $table->string('purpose', 50);
            $table->string('code_hash', 255);

            $table->dateTime('expires_at');
            $table->dateTime('used_at')->nullable();
            $table->dateTime('revoked_at')->nullable();

            $table->string('active_key', 80)
                ->nullable()
                ->storedAs(
                    "CASE
                        WHEN used_at IS NULL AND revoked_at IS NULL
                        THEN CONCAT(mobile, ':', purpose)
                        ELSE NULL
                    END"
                );

            $table->dateTime('created_at')->useCurrent();

            $table->unique('active_key', 'uq_otp_active_key');

            $table->index(
                ['mobile', 'created_at'],
                'idx_otp_mobile_created'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
    }
};
