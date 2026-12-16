<?php

use App\Features\ProspectAdmissionsClassificationFeature;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Tpetry\PostgresqlEnhanced\Schema\Blueprint;
use Tpetry\PostgresqlEnhanced\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        DB::transaction(function (): void {
            Schema::table('prospects', function (Blueprint $table): void {
                $table->string('school_college')->nullable();
                $table->string('grade_form')->nullable();
            });

            ProspectAdmissionsClassificationFeature::activate();
        });
    }

    public function down(): void
    {
        DB::transaction(function (): void {
            ProspectAdmissionsClassificationFeature::deactivate();

            Schema::table('prospects', function (Blueprint $table): void {
                $table->dropColumn(['school_college', 'grade_form']);
            });
        });
    }
};
