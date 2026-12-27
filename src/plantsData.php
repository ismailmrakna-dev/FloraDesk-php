<?php 
function getAllPlants(PDO $pdo): array
{
    $sql = 'SELECT
                p.id_plante,
                p.nom,
                p.prix_vente,
                p.stock,
                p.seuil_alerte,
                c.nom AS categorie
            FROM plante p
            INNER JOIN categorie c
                ON c.id_categorie = p.id_categorie';

    return $pdo->query($sql)->fetchAll();
}
function getPlantById(PDO $pdo, int $id): ?array
{
    $sql = 'SELECT p.id_plante, p.nom, p.prix_vente, p.stock, p.seuil_alerte, c.id_categorie, c.nom AS "catrgorie"
          FROM plante p
          INNER JOIN categorie c
          ON c.id_categorie= p.id_categorie
          WHERE id_plante = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}
function createPlant(PDO $pdo,string $nom, int $prixVente, int $stock, int $seuilAlerte, int $idCategorie) : int 
{
   $sql='INSERT into plante(nom, prix_vente, stock, seuil_alerte, id_categorie) Values
          (:nom, :prixVente, :stock, :seuilAlerte, :idCategorie)';
    $stmt =$pdo -> prepare($sql);   
    $stmt->execute([
        'nom'   => $nom,
        'prixVente'   => $prixVente,
        'stock' => $stock,
        'seuilAlerte' => $seuilAlerte,
        'idCategorie' => $idCategorie,
    ]);
    return (int) $pdo->lastInsertId();
}	
	
function updatePlant(PDO $pdo,int $id, string $nom, int $prixVente, int $stock, int $seuilAlerte, int $idCategorie)	: bool 
{
    $sql='UPDATE  plante
          SET   nom=:nom, prix_vente=:prixVente, stock=:stock, seuil_alerte=:seuilAlerte, id_categorie=:idCategorie 
            WHERE id_plante = :id';
    $stmt =$pdo -> prepare($sql);   
    return $stmt->execute([
        'id'    =>   $id,
        'nom'   => $nom,
        'prixVente'   => $prixVente,
        'stock' => $stock,
        'seuilAlerte' => $seuilAlerte,
        'idCategorie' => $idCategorie,
    ]);
}	
function deletePlant(PDO $pdo, int $id): bool
{
    $sql = 'DELETE FROM plante WHERE id_plante = :id';

    $stmt = $pdo->prepare($sql);

    return $stmt->execute(['id' => $id]);
}
function refBoard(PDO $pdo): array
{
    $sql = 'SELECT COUNT(*) AS "references" ,
            COALESCE(SUM(stock)) as "stock"
            FROM plante';
    return $pdo->query($sql)->fetch();
}

function chiffBoard(PDO $pdo): array
{
    $sql = 'SELECT COALESCE(SUM(quantite * prix_unitaire), 0) AS "totalChiffre",
            COALESCE(SUM(quantite)) AS "totalQuantite" 
            FROM ligne_commande';
    return $pdo->query($sql)->fetch();
}

