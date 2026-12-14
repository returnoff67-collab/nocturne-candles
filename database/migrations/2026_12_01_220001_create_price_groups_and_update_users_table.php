<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('type', 20)->default('person')->after('id'); // person, company
            $table->string('role', 30)->default('client')->after('type'); // client, manager, content_manager, admin
            $table->string('phone', 40)->nullable()->after('email_verified_at');
            $table->foreignId('price_group_id')->nullable()->after('password')->constrained('price_groups')->nullOnDelete();
            $table->boolean('is_blocked')->default(false)->after('price_group_id');
            $table->text('two_factor_secret')->nullable()->after('is_blocked');
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
            $table->json('notification_preferences')->nullable()->after('two_factor_confirmed_at');
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('legal_name');
            $table->string('unp_inn', 30)->index();
            $table->string('legal_address');
            $table->string('postal_address')->nullable();
            $table->string('iban', 50);
            $table->string('bank_name');
            $table->string('bic', 20);
            $table->string('contact_position')->nullable();
            $table->boolean('is_verified')->default(false)->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label')->nullable();
            $table->string('city');
            $table->string('address');
            $table->string('postcode', 20)->nullable();
            $table->text('comment')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('companies');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('price_group_id');
            $table->dropColumn([
                'type', 'role', 'phone', 'is_blocked',
                'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at',
                'notification_preferences',
            ]);
        });
        Schema::dropIfExists('price_groups');
    }
};
