<?php
// Run after migration 20261016_004: php database/migrate_investor_profile_documents.php --run
if (PHP_SAPI !== 'cli' || !in_array('--run',$argv??array(),true)) { http_response_code(404); exit; }
define('BASEPATH',dirname(__DIR__).'/system/');define('APPPATH',dirname(__DIR__).'/application/');define('FCPATH',dirname(__DIR__).'/');define('ENVIRONMENT','production');
function log_message($level,$message) {}
function is_php($version) { return version_compare(PHP_VERSION,$version,'>='); }
function show_error($message) { throw new RuntimeException('Could not initialize the document migration.'); }
require APPPATH.'config/database.php';require BASEPATH.'database/DB.php';require APPPATH.'libraries/Investor_accounts.php';
$config=$db['default'];$config['db_debug']=false;$connection=DB($config,true);$accounts=new Investor_accounts(array('db'=>$connection));$migrated=0;
while ($rows=$connection->select('id')->where('file_path',NULL)->where('file_content IS NOT NULL',NULL,FALSE)->limit(25)->get('investor_profile_documents')->result_array()) {
    foreach ($rows as$row) if ($accounts->migrate_legacy_document($row['id'])) $migrated++;
}
echo $migrated . " existing investor photo/document files moved to uploads/investor_documents/profiles.\n";
