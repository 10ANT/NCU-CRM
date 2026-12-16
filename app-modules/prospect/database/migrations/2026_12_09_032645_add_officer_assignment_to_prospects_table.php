<?php

use App\Features\ProspectOfficerAssignmentFeature;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Tpetry\PostgresqlEnhanced\Schema\Blueprint;
use Tpetry\PostgresqlEnhanced\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        DB::transaction(function (): void {
            Schema::table('prospects', function (Blueprint $table): void {
                $table->foreignUuid('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            });

            ProspectOfficerAssignmentFeature::activate();
        });
    }

    public function down(): void
    {
        DB::transaction(function (): void {
            ProspectOfficerAssignmentFeature::deactivate();

            Schema::table('prospects', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('assigned_officer_id');
            });
        });
    }
};
