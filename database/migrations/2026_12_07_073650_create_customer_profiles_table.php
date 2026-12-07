
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->unique('user_id', 'uq_profile_user');

            $table->string('national_code', 10)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender', 10)->nullable();

            $table->boolean('marketing_consent')->default(false);

            $table->timestamps();
        });

        DB::statement(
            "ALTER TABLE customer_profiles
             ADD CONSTRAINT chk_customer_profiles_gender
             CHECK (gender IS NULL OR gender IN ('male', 'female', 'other'))"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_profiles');
    }
};
