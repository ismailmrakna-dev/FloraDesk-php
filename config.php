<?php 
declare(strict_types=1);
$host= getevn('DB_HOST') ?: '127.0.0.1';
$port= getevn('DB_PORT') ?: '3307';
$dbname= getevn('DB_NAME') ?: 'mini_crud';
$user= getevn('DB_USER') ?: 'root';
$password= getevn('DB_PASSWORD') ?: 'root';
$charset=  'utf8mb4';

$dsn= "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

$options =[
    PDO::ATTR_ERRMODE   => PDO:: ERRMODE_EXCEPTION,
    PDO:: ATTR_DEFAULT_FETCH_MODE   => PDO:: FETCH_ASSOC,
    PDO:: ATTR_EMULATE_PREPARES  => false,
];
try{
   $pdo= new PDO($dsn, $user, $password, $options); 
}catch( PDO Exception $e) {
    $msg  = 'Erreur de connexion à la base de données.<br><br>';
    $msg .= '<strong>Message :</strong> ' . htmlspecialchars($e->getMessage()) . '<br><br>';
    $msg .= '<strong>DSN utilisé :</strong> ' . htmlspecialchars($dsn) . '<br>';
    $msg .= '<strong>User :</strong> ' . htmlspecialchars($user) . '<br><br>';
    $msg .= 'Vérifie que le conteneur MySQL est bien démarré :<br>';
    $msg .= '<code>docker compose ps</code> puis <code>docker compose logs db</code>';
    die ($msg)
}
