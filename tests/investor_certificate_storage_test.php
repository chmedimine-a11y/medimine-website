<?php
// Run explicitly with: php tests/investor_certificate_storage_test.php --database
// Uses temporary tables only; aborts if isolation cannot be established.
if (!in_array('--database', $argv, true)) { echo "Pass --database to run the isolated database storage checks.\n"; exit; }
define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
define('FCPATH', dirname(__DIR__) . '/');
define('ENVIRONMENT', 'production');
function log_message($level,$message) {}
function is_php($v) { return version_compare(PHP_VERSION,$v,'>='); }
function show_error($m) { throw new RuntimeException('Database initialization failed'); }
require APPPATH.'config/database.php';
require BASEPATH.'database/DB.php';
$c=$db['default'];$c['db_debug']=false;$connection=DB($c,true);
// Temporary tables shadow real names only on this connection. No investor records are changed.
$schema = $connection->query('SHOW CREATE TABLE investor_certificates')->row_array();
$ddl = str_replace('CREATE TABLE', 'CREATE TEMPORARY TABLE', $schema['Create Table']);
if (!$connection->query($ddl)) throw new RuntimeException('Temporary snapshot isolation failed');
if (!$connection->query('CREATE TEMPORARY TABLE entry_investment (id INT AUTO_INCREMENT PRIMARY KEY, staff_id INT, status VARCHAR(30), investment_amount DECIMAL(20,2), hospital_branch_id INT)')) throw new RuntimeException('Temporary investment isolation failed');
$connection->insert_batch('entry_investment',array(
 array('staff_id'=>42,'status'=>'Approved','investment_amount'=>'100000.25','hospital_branch_id'=>1),
 array('staff_id'=>42,'status'=>'Approved','investment_amount'=>'200000.50','hospital_branch_id'=>2),
 array('staff_id'=>42,'status'=>'Pending','investment_amount'=>'900000.00','hospital_branch_id'=>1),
 array('staff_id'=>99,'status'=>'Approved','investment_amount'=>'800000.00','hospital_branch_id'=>1)
));
require APPPATH.'libraries/Investor_certificates.php';require APPPATH.'libraries/Investment_acknowledgement_pdf.php';
$store=new Investor_certificates(array('db'=>$connection));$renderer=new Investment_acknowledgement_pdf();$person=array('name'=>'Sample','surname'=>'Investor');
$id=$store->generate(42,$person,$renderer);$one=$store->download(42,$id);
if($one['total_amount']!=='300000.75'||substr($one['pdf_content'],0,5)!=='%PDF-')throw new RuntimeException('Snapshot persistence failed');
if((int)$store->generate(42,$person,$renderer)!==(int)$id)throw new RuntimeException('Duplicate version');
$connection->insert('entry_investment',array('staff_id'=>42,'status'=>'Approved','investment_amount'=>'50000.00','hospital_branch_id'=>3));
$id2=$store->generate(42,$person,$renderer);$two=$store->download(42,$id2);
if((int)$two['version']!==2||$two['total_amount']!=='350000.75')throw new RuntimeException('Version increment failed: ' . json_encode(array('id'=>$id,'id2'=>$id2,'version'=>$two['version']??null,'total'=>$two['total_amount']??null,'summary'=>$store->summary(42))));
if($store->download(42,$id)['pdf_content']!==$one['pdf_content'])throw new RuntimeException('Old PDF changed');
if($store->download(99,$id))throw new RuntimeException('Ownership failure');
if(count($store->history(42))!==2||isset($store->history(42)[0]['pdf_content']))throw new RuntimeException('History must omit PDF blobs');
echo "Real CodeIgniter/MySQL checks passed: exact cross-branch total, binary PDF storage, deduplication, saved versions, ownership and blob-free history. Temporary tables only.\n";
