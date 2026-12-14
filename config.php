<?php
session_start();
const DB_HOST='localhost', DB_NAME='sang_bintang', DB_USER='root', DB_PASS='';
function db(){static $p=null;if(!$p)$p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);return $p;}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function money($v){return 'Rp'.number_format((float)$v,0,',','.');}
function token(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function check_token(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??''))exit('Sesi tidak valid. Muat ulang halaman.');}
function me(){return $_SESSION['user']??null;}
function login_required(){if(!me()){header('Location: login.php');exit;}}
function owner_required(){login_required();if(me()['role']!=='owner'){http_response_code(403);exit('Akses hanya untuk pemilik');}}
function msg($s){$_SESSION['msg']=$s;}
