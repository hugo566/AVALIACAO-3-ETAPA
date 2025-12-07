<?php
// $host = 'sql100.infinityfree.com';       
// $db   = 'if0_40620831_rede';            
// $user = 'if0_40620831';            
// $pass = '5GsGAQwjB0F0wT2';               
$charset = 'utf8mb4';


$host='127.0.0.1';
$db='rede';
$user='root';
$pass='';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    exit('Erro ao conectar ao banco: ' . $e->getMessage());
}
?>
