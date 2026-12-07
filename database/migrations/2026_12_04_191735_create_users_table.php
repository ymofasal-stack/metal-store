
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // اطلاعات هویتی
            $table->string('name', 150);
            $table->string('mobile', 20)->unique();
            $table->string('email', 255)->nullable();

            // اطلاعات ورود
            $table->string('password')->nullable();
            $table->rememberToken();

            // نوع و وضعیت حساب
            $table->enum('user_type', [
                'customer',
                'staff',
                'admin',
            ])->default('customer');

            $table->enum('status', [
                'active',
                'inactive',
                'blocked',
            ])->default('active');

            // تأیید اطلاعات تماس
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('mobile_verified_at')->nullable();

            // زمان‌ها
            $table->timestamps();
            $table->softDeletes();

            // ایمیل نرمال‌شده برای یکتایی
            $table->string('normalized_email', 255)
                ->nullable()
                ->storedAs("NULLIF(LOWER(TRIM(email)), '')");

            $table->unique('normalized_email', 'users_normalized_email_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
