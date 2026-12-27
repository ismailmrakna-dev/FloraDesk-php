<?php 
   declare(strict_types=1);
function  getAllCategories(PDO $pdo): array 
{
    $sql='SELECT id_categorie, nom 
          FROM  categorie';
    $stmt =$pdo -> query($sql);    
    return $stmt->fetchAll();
}
function getCategorieByNom(PDO $pdo, string $nom): ?array
{
    $sql = 'SELECT  id_categorie, nom 
          FROM  categorie
          WHERE nom = :nom';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nom' => $nom]);
    $row = $stmt->fetch();
    return $row ?: null;
}