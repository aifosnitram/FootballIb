<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Manté events.totalScore i events.countScore al dia a partir dels comentaris aprovats
 * (status = 'y'). Tres triggers: alta, modificació i esborrat.
 *
 * Es fa aquí i no en un fitxer .sql solt perquè `migrate:fresh` esborra la base de dades
 * sencera, i amb ella els triggers: així tornen a existir cada cop que es reconstrueix.
 *
 * El projecte corre en SQLite durant el desenvolupament i el DDL del professor és MySQL,
 * així que hi ha les dues versions. La lògica és la mateixa: el que compta és la diferència
 * entre l'estat anterior i el nou, no el valor absolut.
 */
return new class extends Migration
{
    private array $triggers = [
        'trg_comments_insert_scores',
        'trg_comments_update_scores',
        'trg_comments_delete_scores',
    ];

    public function up(): void
    {
        foreach ($this->triggers as $name) {
            DB::unprepared('DROP TRIGGER IF EXISTS ' . $name);
        }

        foreach ($this->sql(DB::connection()->getDriverName()) as $statement) {
            DB::unprepared($statement);
        }
    }

    public function down(): void
    {
        foreach ($this->triggers as $name) {
            DB::unprepared('DROP TRIGGER IF EXISTS ' . $name);
        }
    }

    private function sql(string $driver): array
    {
        return match ($driver) {
            'sqlite' => $this->sqlite(),
            'mysql', 'mariadb' => $this->mysql(),
            default => throw new RuntimeException(
                "Triggers de puntuació no definits per al driver [$driver]."
            ),
        };
    }

    private function sqlite(): array
    {
        return [
            <<<'SQL'
            CREATE TRIGGER trg_comments_insert_scores
            AFTER INSERT ON comments
            FOR EACH ROW
            WHEN NEW.status = 'y'
            BEGIN
                UPDATE events
                SET totalScore = COALESCE(totalScore, 0) + COALESCE(NEW.score, 0),
                    countScore = countScore + 1,
                    updated_at = datetime('now')
                WHERE id = NEW.event_id;
            END
            SQL,

            <<<'SQL'
            CREATE TRIGGER trg_comments_update_scores
            AFTER UPDATE ON comments
            FOR EACH ROW
            BEGIN
                UPDATE events
                SET totalScore = COALESCE(totalScore, 0)
                        + CASE WHEN NEW.status = 'y' THEN COALESCE(NEW.score, 0) ELSE 0 END
                        - CASE WHEN OLD.status = 'y' THEN COALESCE(OLD.score, 0) ELSE 0 END,
                    countScore = countScore
                        + CASE WHEN NEW.status = 'y' THEN 1 ELSE 0 END
                        - CASE WHEN OLD.status = 'y' THEN 1 ELSE 0 END,
                    updated_at = datetime('now')
                WHERE id = NEW.event_id;
            END
            SQL,

            <<<'SQL'
            CREATE TRIGGER trg_comments_delete_scores
            AFTER DELETE ON comments
            FOR EACH ROW
            WHEN OLD.status = 'y'
            BEGIN
                UPDATE events
                SET totalScore = COALESCE(totalScore, 0) - COALESCE(OLD.score, 0),
                    countScore = countScore - 1,
                    updated_at = datetime('now')
                WHERE id = OLD.event_id;
            END
            SQL,
        ];
    }

    private function mysql(): array
    {
        return [
            <<<'SQL'
            CREATE TRIGGER trg_comments_insert_scores
            AFTER INSERT ON comments
            FOR EACH ROW
            BEGIN
                IF NEW.status = 'y' THEN
                    UPDATE events
                    SET totalScore = IFNULL(totalScore, 0) + IFNULL(NEW.score, 0),
                        countScore = countScore + 1,
                        updated_at = NOW()
                    WHERE id = NEW.event_id;
                END IF;
            END
            SQL,

            <<<'SQL'
            CREATE TRIGGER trg_comments_update_scores
            AFTER UPDATE ON comments
            FOR EACH ROW
            BEGIN
                UPDATE events
                SET totalScore = IFNULL(totalScore, 0)
                        + IF(NEW.status = 'y', IFNULL(NEW.score, 0), 0)
                        - IF(OLD.status = 'y', IFNULL(OLD.score, 0), 0),
                    countScore = countScore
                        + IF(NEW.status = 'y', 1, 0)
                        - IF(OLD.status = 'y', 1, 0),
                    updated_at = NOW()
                WHERE id = NEW.event_id;
            END
            SQL,

            <<<'SQL'
            CREATE TRIGGER trg_comments_delete_scores
            AFTER DELETE ON comments
            FOR EACH ROW
            BEGIN
                IF OLD.status = 'y' THEN
                    UPDATE events
                    SET totalScore = IFNULL(totalScore, 0) - IFNULL(OLD.score, 0),
                        countScore = countScore - 1,
                        updated_at = NOW()
                    WHERE id = OLD.event_id;
                END IF;
            END
            SQL,
        ];
    }
};
