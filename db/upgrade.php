<?php
/**
 * Upgrade steps for logstore_socialflow.
 *
 * @package    logstore_socialflow
 */

defined('MOODLE_INTERNAL') || die();

function xmldb_logstore_socialflow_upgrade($oldversion) {
    global $DB;

    if ($oldversion < 2026122900) {
        // Fix the module name of the mod_h5pactivity events.
        $DB->set_field('logstore_socialflow_evts', 'moduletable', 'h5pactivity',
            ['moduletable' => 'h5p']);

        upgrade_plugin_savepoint(true, 2026122900, 'logstore', 'socialflow');
    }

    return true;
}