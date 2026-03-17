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
            DROP PROCEDURE IF EXISTS create_application;

            CREATE PROCEDURE create_application(
                IN p_user_id BIGINT,
                IN p_internship_id BIGINT,
                IN p_group_id BIGINT,
                IN p_motivation TEXT
            )
            BEGIN
                DECLARE user_count INT;
                DECLARE internship_count INT;
                DECLARE already_exists INT;

                START TRANSACTION;

                SELECT COUNT(*) INTO user_count FROM users WHERE id = p_user_id;
                IF user_count = 0 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'User not found';
                END IF;

                SELECT COUNT(*) INTO internship_count FROM internships WHERE id = p_internship_id;
                IF internship_count = 0 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Internship not found';
                END IF;

                SELECT COUNT(*) INTO already_exists
                FROM applications
                WHERE users_id = p_user_id
                  AND internships_id = p_internship_id
                  AND group_id = p_group_id;

                IF already_exists > 0 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Already applied';
                END IF;

                INSERT INTO applications (
                    users_id,
                    internships_id,
                    group_id,
                    motivation_letter,
                    created_at,
                    updated_at
                ) VALUES (
                    p_user_id,
                    p_internship_id,
                    p_group_id,
                    p_motivation,
                    NOW(),
                    NOW()
                );

                COMMIT;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP PROCEDURE IF EXISTS create_application");
    }
};
