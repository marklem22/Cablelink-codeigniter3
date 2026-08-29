<?php
/**
 * Migrates legacy HTML or payment_instructions_v1 JSON into relational rows.
 * Safe to rerun: each partner/type pair is updated through its unique key.
 */

if (PHP_SAPI !== 'cli') exit("CLI only\n");

define('BASEPATH', __DIR__);
define('ENVIRONMENT', 'development');
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'application' . DIRECTORY_SEPARATOR . 'helpers' . DIRECTORY_SEPARATOR . 'payment_instructions_helper.php';

$active_group = 'default';
$query_builder = TRUE;
$db = array();
require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'application' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';
$config = isset($db[$active_group]) ? $db[$active_group] : array();

$connection = @new mysqli(
    isset($config['hostname']) ? $config['hostname'] : 'localhost',
    isset($config['username']) ? $config['username'] : '',
    isset($config['password']) ? $config['password'] : '',
    isset($config['database']) ? $config['database'] : ''
);
if ($connection->connect_errno) exit("Unable to connect to the configured database.\n");
$connection->set_charset('utf8mb4');

$schema_file = __DIR__ . DIRECTORY_SEPARATOR . '2026-08-28_add_payment_partner_instructions.sql';
$schema_sql = file_get_contents($schema_file);
if ($schema_sql === false || !$connection->multi_query($schema_sql)) exit("Unable to create the normalized instruction table.\n");
do {
    if ($result = $connection->store_result()) $result->free();
} while ($connection->more_results() && $connection->next_result());
if ($connection->errno) exit("The instruction table migration did not complete.\n");

$backup_table = 'payment_partners_legacy_backup_20260828';
if (!$connection->query("CREATE TABLE IF NOT EXISTS `{$backup_table}` AS SELECT * FROM payment_partners")) {
    exit("Unable to create the payment partner rollback snapshot.\n");
}

$partners = $connection->query("SELECT ID, instructions FROM payment_partners WHERE instructions IS NOT NULL AND instructions <> '' ORDER BY ID");
$upsert = $connection->prepare(
    'INSERT INTO payment_partner_instructions (payment_partner_id, instruction_type, content, enabled, display_order) '
    . 'VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE content=VALUES(content), enabled=VALUES(enabled), display_order=VALUES(display_order)'
);
$order = array('otc' => 1, 'online' => 2, 'atm' => 3);
$rows = 0;
while ($partner = $partners->fetch_assoc()) {
    $sections = payment_instruction_sections_from_content($partner['instructions']);
    foreach ($order as $type => $display_order) {
        $section = isset($sections[$type]) ? $sections[$type] : array('content' => '', 'enabled' => 0);
        $partner_id = (int)$partner['ID'];
        $content = isset($section['content']) ? (string)$section['content'] : '';
        $enabled = !empty($section['enabled']) ? 1 : 0;
        $upsert->bind_param('issii', $partner_id, $type, $content, $enabled, $display_order);
        if (!$upsert->execute()) exit("Unable to migrate payment partner {$partner_id}.\n");
        $rows++;
    }
}

if (!$connection->query("UPDATE payment_partners SET instructions = NULL WHERE instructions IS NOT NULL AND instructions <> ''")) {
    exit("Normalized rows were created, but the deprecated instruction payloads could not be cleared.\n");
}

echo "Migrated {$rows} normalized instruction rows.\n";
echo "Cleared deprecated payment_partners.instructions payloads.\n";
echo "Legacy rollback snapshot: {$backup_table}.\n";
