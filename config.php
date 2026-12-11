<?php
session_start();
const CATEGORIES = ['Web Development', 'Mobile Applications', 'Artificial Intelligence', 'Database Systems', 'Cybersecurity', 'Robotics', 'Other'];
try {
    $pdo = new PDO('mysql:host=localhost;dbname=studenthub;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
} catch (PDOException $e) { http_response_code(500); exit('Database connection failed. Start MySQL, import database.sql, and check config.php.'); }
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function go($url) { header('Location: '.$url); exit; }
function require_login() { if (empty($_SESSION['user_id'])) go('login.php'); }
function csrf() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf() { if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Invalid request.'); } }
function project_input() {
    $data = [];
    foreach (['title','description','category','technologies','team_members','github_url'] as $field) $data[$field] = trim((string)($_POST[$field] ?? ''));
    if ($data['title']==='' || $data['description']==='' || !in_array($data['category'], CATEGORIES, true) || $data['technologies']==='' || $data['team_members']==='') throw new RuntimeException('Complete all required fields.');
    foreach (['title'=>150,'description'=>5000,'technologies'=>255,'team_members'=>255,'github_url'=>500] as $field=>$max) if (strlen($data[$field])>$max) throw new RuntimeException('One or more fields exceed the allowed length.');
    if ($data['github_url'] !== '' && (!filter_var($data['github_url'],FILTER_VALIDATE_URL) || parse_url($data['github_url'],PHP_URL_SCHEME)!=='https' || !in_array(strtolower((string)parse_url($data['github_url'],PHP_URL_HOST)),['github.com','www.github.com'],true))) throw new RuntimeException('Enter a valid HTTPS GitHub URL.');
    return $data;
}
function upload_image() {
    $file = $_FILES['image'] ?? null;
    if (!$file || $file['error']===UPLOAD_ERR_NO_FILE) return null;
    if ($file['error']!==UPLOAD_ERR_OK || $file['size']>2*1024*1024) throw new RuntimeException('Image must be no larger than 2 MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($types[$mime]) || !@getimagesize($file['tmp_name'])) throw new RuntimeException('Upload a JPG, PNG, or WebP image.');
    $name=bin2hex(random_bytes(16)).'.'.$types[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__.'/uploads/'.$name)) throw new RuntimeException('Unable to save the image.');
    return $name;
}
function remove_image($name) { if ($name && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D',$name) && is_file(__DIR__.'/uploads/'.$name)) unlink(__DIR__.'/uploads/'.$name); }
function owned_project($pdo, $id) { $s=$pdo->prepare('SELECT * FROM projects WHERE id=? AND user_id=?'); $s->execute([$id,$_SESSION['user_id']]); $p=$s->fetch(); if (!$p) { http_response_code(404); exit('Project not found.'); } return $p; }
