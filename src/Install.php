<?php

declare(strict_types=1);

namespace Dotclear\Plugin\activityReport;

use Dotclear\App;
use Dotclear\Database\Statement\DropStatement;
use Dotclear\Database\Statement\SelectStatement;
use Dotclear\Database\Statement\TruncateStatement;
use Dotclear\Helper\Process\TraitProcess;
use Exception;

/**
 * @brief       activityReport install class.
 * @ingroup     activityReport
 *
 * @author      Jean-Christian Denis (author)
 * @copyright   GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */
class Install
{
    use TraitProcess;

    public static function init(): bool
    {
        return self::status(My::checkContext(My::INSTALL));
    }

    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        try {
            self::beforeGrowUp();

            $s = App::db()->structure();
            $s->table(My::ACTIVITY_TABLE_NAME)
                ->field('activity_id', 'bigint', 0, false)
                ->field('activity_type', 'varchar', 32, false, "'" . My::id() . "'")
                ->field('blog_id', 'varchar', 32, true)
                ->field('activity_group', 'varchar', 32, false)
                ->field('activity_action', 'varchar', 32, false)
                ->field('activity_logs', 'text', 0, false)
                ->field('activity_dt', 'timestamp', 0, false, 'now()')
                ->field('activity_status', 'smallint', 0, false, 0)

                ->primary('pk_activity', 'activity_id')
                ->index('idx_activity_type', 'btree', 'activity_type')
                ->index('idx_activity_blog_id', 'btree', 'blog_id')
                ->index('idx_activity_action', 'btree', 'activity_group', 'activity_action')
                ->index('idx_activity_status', 'btree', 'activity_status');

            App::db()->structure()->synchronize($s);

            self::cleanPasswords();

            return true;
        } catch (Exception $e) {
            App::error()->add($e->getMessage());

            return false;
        }
    }

    /**
     * Remove tried passwords from logs of protected entries, saved before 3.10.
     */
    private static function cleanPasswords(): void
    {
        $current = App::version()->getVersion(My::id());
        if ($current === '' || version_compare($current, '3.10', '>=')) {
            return;
        }

        $table = App::db()->con()->prefix() . My::ACTIVITY_TABLE_NAME;
        $sql   = new SelectStatement();
        $rs    = $sql->from($table)
            ->columns(['activity_id', 'activity_logs'])
            ->where('activity_group = ' . $sql->quote('post'))
            ->and('activity_action = ' . $sql->quote('protection'))
            ->select();

        while ($rs?->fetch()) {
            // Old logs are password then URL
            $logs = json_decode($rs->strField('activity_logs'), true);
            if (is_array($logs) && count($logs) > 1) {
                $cur = App::db()->con()->openCursor($table);
                $cur->setField('activity_logs', json_encode([end($logs)]));
                $cur->update('WHERE activity_id = ' . $rs->intField('activity_id'));
            }
        }
    }

    /**
     * Do some action on previous version before install.
     */
    private static function beforeGrowUp(): void
    {
        // sorry not sorry we restart from scratch
        if (App::version()->getVersion('activityReport') !== ''
            && version_compare(App::version()->getVersion('activityReport'), '3.0', '<')
        ) {
            $struct = App::db()->structure();

            if ($struct->tableExists('activity')) {
                (new TruncateStatement())->from(App::db()->con()->prefix() . 'activity')->truncate();
            }
            if ($struct->tableExists('activity_settings')) {
                (new TruncateStatement())->from(App::db()->con()->prefix() . 'activity_settings')->truncate();
                (new DropStatement())->from(App::db()->con()->prefix() . 'activity_settings')->drop();
            }
        }
    }
}
