
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('addresses')) {
            Schema::create('addresses', function (Blueprint $table) {
                $table->id();

                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->string('title', 100)->nullable();
                $table->string('province', 100);
                $table->string('city', 100);
                $table->string('postal_code', 10)->nullable();
                $table->text('address_line');
                $table->string('receiver_name', 150);
                $table->string('receiver_mobile', 15);

                $table->boolean('is_default')->default(false);
                $table->boolean('is_active')->default(true);

                $table->timestamps();

                $table->index('province', 'idx_addr_province');
                $table->index('city', 'idx_addr_city');
            });
        }

        if (!Schema::hasColumn('addresses', 'default_user_id')) {
            DB::statement("
                ALTER TABLE addresses
                ADD COLUMN default_user_id BIGINT UNSIGNED
                GENERATED ALWAYS AS (
                    CASE
                        WHEN is_default = 1 AND is_active = 1
                        THEN user_id
                        ELSE NULL
                    END
                ) VIRTUAL
            ");
        }

        $uniqueIndex = DB::select("
            SHOW INDEX FROM addresses
            WHERE Key_name = 'uq_addresses_default_user'
        ");

        if (empty($uniqueIndex)) {
            DB::statement("
                ALTER TABLE addresses
                ADD CONSTRAINT uq_addresses_default_user
                UNIQUE (default_user_id)
            ");
        }

        $checkConstraint = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'addresses'
              AND CONSTRAINT_NAME = 'chk_addresses_default_active'
              AND CONSTRAINT_TYPE = 'CHECK'
        ");

        if (empty($checkConstraint)) {
            DB::statement("
                ALTER TABLE addresses
                ADD CONSTRAINT chk_addresses_default_active
                CHECK (is_default = 0 OR is_active = 1)
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
