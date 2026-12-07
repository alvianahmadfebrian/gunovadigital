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
        Schema::table('contact_inquiries', function (Blueprint $table): void {
            $table->string('service_type', 40)->nullable()->after('topic');
            $table->string('project_title', 160)->nullable()->after('product_interest');
            $table->string('reference_url', 255)->nullable()->after('project_title');
            $table->string('timeline', 60)->nullable()->after('message');
            $table->string('preferred_contact_time', 60)->nullable()->after('timeline');
            $table->string('source_context', 120)->nullable()->after('preferred_contact_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_inquiries', function (Blueprint $table): void {
            $table->dropColumn([
                'service_type',
                'project_title',
                'reference_url',
                'timeline',
                'preferred_contact_time',
                'source_context',
            ]);
        });
    }
};
