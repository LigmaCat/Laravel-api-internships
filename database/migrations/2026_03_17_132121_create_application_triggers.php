<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE TRIGGER after_application_insert
            AFTER INSERT ON applications
            FOR EACH ROW
            BEGIN
                INSERT INTO activity_logs (
                    user_id,
                    action,
                    entity_type,
                    entity_id,
                    data,
                    created_at
                ) VALUES (
                    NEW.users_id,
                    'created_application',
                    'Application',
                    NEW.id,
                    JSON_OBJECT(
                        'internship_id', NEW.internships_id,
                        'group_id', NEW.group_id
                    ),
                    NOW()
                );
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS after_application_insert");
    }
};
