<?php
// Run: php tests/staff_roles_test.php. Uses the real model on an in-memory SQLite database.
if (PHP_SAPI !== 'cli') exit;
error_reporting(E_ALL & ~E_DEPRECATED);
define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
define('ENVIRONMENT', 'testing');
function log_message() {}
function show_error($m) { throw new RuntimeException(is_array($m) ? implode(' ', $m) : $m); }
function &get_instance() { static $ci; if (!$ci) $ci = new stdClass; return $ci; }
function load_class() { static $o; if (!$o) $o = new class { function __call($a, $b) { return null; } }; return $o; }
function is_php($v) { return version_compare(PHP_VERSION, $v, '>='); }
class CI_Model { public $db; }
class MY_Model extends CI_Model {}
require BASEPATH . 'database/DB.php';
require APPPATH . 'models/Staff_model.php';
require APPPATH . 'models/Staffroles_model.php';

$db = DB(array('dsn' => '', 'hostname' => '', 'username' => '', 'password' => '', 'database' => ':memory:', 'dbdriver' => 'sqlite3', 'dbprefix' => '', 'pconnect' => false, 'db_debug' => true, 'char_set' => 'utf8', 'dbcollat' => ''), true);
$db->query('CREATE TABLE staff (id INTEGER PRIMARY KEY, name TEXT, is_active INT)');
$db->query('CREATE TABLE roles (id INTEGER PRIMARY KEY, name TEXT)');
$db->query('CREATE TABLE staff_roles (id INTEGER PRIMARY KEY, role_id INT, staff_id INT)');
$db->query("INSERT INTO roles VALUES (1,'Admin'),(3,'Doctor'),(7,'Super Admin')");
$db->query("INSERT INTO staff VALUES (10,'Both',1),(11,'One',1)");

$staff = (new ReflectionClass('Staff_model'))->newInstanceWithoutConstructor();
$roles = (new ReflectionClass('Staffroles_model'))->newInstanceWithoutConstructor();
$staff->db = $roles->db = $db;

function check($label, $id, $new, $expected) {
    global $db, $staff, $roles;
    $db->query('DELETE FROM staff_roles');
    $db->query('INSERT INTO staff_roles VALUES (1,7,10),(2,3,10),(3,3,11)');
    $staff->update_role(array('staff_id' => $id, 'role_id' => $new));
    $got = array_map('intval', array_column($roles->getStaffRoles($id), 'role_id'));
    $other = $id == 10 ? 11 : 10;
    $kept = array_map('intval', array_column($roles->getStaffRoles($other), 'role_id'));
    $ok = $got === $expected && $kept === ($other == 10 ? array(7, 3) : array(3)) && (int) $staff->get($id)['role_id'] === $expected[0];
    echo ($ok ? 'PASS' : 'FAIL') . " $label: " . json_encode($got) . "\n";
    if (!$ok) exit(1);
}
check('saving unchanged keeps both roles', 10, '7', array(7, 3));
check('changing the main role keeps the extra one', 10, '1', array(1, 3));
check('choosing the extra role removes Super Admin', 10, '3', array(3));
check('single role unchanged', 11, '3', array(3));
check('single role changes as before', 11, '1', array(1));
