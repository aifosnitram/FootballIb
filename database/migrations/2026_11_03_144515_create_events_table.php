<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->date('day_of_match');
            $table->time('match_hour');
            $table->integer(('total_score'));
            $table->integer('count_score');
            $table->foreignId('local_team_id')->constrained('teams')->onUpdate('restrict')->onDelete('restrict');
            $table->foreignId('visitor_team_id')->constrained('teams')->onUpdate('restrict')->onDelete('restrict');
            $table->integer('local_team_goals');
            $table->integer('visitor_team_goals'); 
            $table->foreignId('matchday_id')->constrained()->onUpdate('restrict')->onDelete('restrict');
            $table->unique(['matchday_id', 'local_team_id', 'visitor_team_id'], 'uq_events_matchday_fixture');
            $table->timestamps();
        });

        DB::statement('
            CREATE TRIGGER update_scores_after_update_events
            AFTER UPDATE ON events
            FOR EACH ROW
            BEGIN
                IF (NEW.total_score != OLD.total_score) OR (NEW.count_score != OLD.count_score) THEN
                    UPDATE matchdays
                    SET total_score = (
                            SELECT IFNULL(SUM(total_score / count_score), 0)
                            FROM events
                            WHERE matchday_id = NEW.matchday_id AND count_score > 0
                        ),
                        count_score = (
                            SELECT COUNT(*)
                            FROM events
                            WHERE matchday_id = NEW.matchday_id AND count_score > 0
                        ),
                        updated_at = NOW()
                    WHERE id = NEW.matchday_id;
                END IF;
            END;
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    DB::statement('DROP TRIGGER IF EXISTS update_scores_after_update_events');    
    Schema::dropIfExists('events');
    }
};
