<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('legal_name', 160);
            $table->string('trade_name', 160);
            $table->string('slug', 100)->unique();
            $table->string('tax_identifier', 100)->nullable();
            $table->string('status', 24)->default('trial')->index();
            $table->string('timezone', 64)->default('America/Guatemala');
            $table->char('currency', 3)->default('GTQ');
            $table->char('country_code', 2)->default('GT');
            $table->string('locale', 10)->default('es');
            $table->timestamp('suspended_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['country_code', 'tax_identifier']);
        });

        Schema::create('tenant_domains', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('host', 253)->unique();
            $table->boolean('is_primary')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'is_primary']);
        });

        Schema::create('tenant_brandings', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('tenant_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('logo_path')->nullable();
            $table->string('light_logo_path')->nullable();
            $table->string('dark_logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('primary_color', 9)->default('#2563EB');
            $table->string('secondary_color', 9)->default('#0F172A');
            $table->string('accent_color', 9)->default('#14B8A6');
            $table->string('success_color', 9)->default('#16A34A');
            $table->string('warning_color', 9)->default('#D97706');
            $table->string('error_color', 9)->default('#DC2626');
            $table->string('font_family', 100)->default('Inter');
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('tenant_id')->constrained()->restrictOnDelete();
            $table->string('name', 160);
            $table->string('code', 40);
            $table->string('timezone', 64);
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('address_line')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'code']);
            $table->unique(['tenant_id', 'id']);
            $table->index(['tenant_id', 'is_active']);
        });

        Schema::create('staff_memberships', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('tenant_id')->constrained()->restrictOnDelete();
            $table->foreignUlid('user_id')->constrained()->restrictOnDelete();
            $table->foreignUlid('home_branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('status', 24)->default('invited')->index();
            $table->string('job_title', 120)->nullable();
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'user_id']);
            $table->index(['tenant_id', 'home_branch_id', 'status'], 'staff_tenant_branch_status_index');
            $table->foreign(['tenant_id', 'home_branch_id'], 'staff_tenant_home_branch_foreign')
                ->references(['tenant_id', 'id'])
                ->on('branches')
                ->restrictOnDelete();
        });

        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('tenant_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUlid('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUlid('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('action', 120);
            $table->string('subject_type', 160)->nullable();
            $table->string('subject_id', 64)->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('correlation_id', 128)->nullable();
            $table->boolean('is_impersonating')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['tenant_id', 'created_at']);
            $table->index(['tenant_id', 'subject_type', 'subject_id'], 'audit_tenant_subject_index');
            $table->index('correlation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('staff_memberships');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('tenant_brandings');
        Schema::dropIfExists('tenant_domains');
        Schema::dropIfExists('tenants');
    }
};
