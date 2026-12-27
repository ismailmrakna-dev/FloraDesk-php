<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/plantsData.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
    
    $_SESSION['message'] = 'Identifiant invalide.';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}
$plant = getPlantById($pdo, $id);
if ($plant === null) {
    $_SESSION['message'] = 'Cette plante n\'existe pas.';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}


deletePlant($pdo, $id);
$_SESSION['message'] = 'La personne « ' . $plant['nom'] . ' » a été supprimée.';
$_SESSION['message_type'] = 'success';
header('Location: index.php');
exit;
