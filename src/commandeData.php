<?php

function getAllCommandes(PDO $pdo): array
{
    $sql = 'SELECT
                cmd.id_commande,
                cmd.date_commande,
                cmd.statut,
                cl.nom AS clientName,
                cl.ville AS clientVille,
                COALESCE(SUM(lc.quantite * lc.prix_unitaire), 0) AS totalCommande,
                COALESCE(SUM(lc.quantite), 0) AS totalQuantite,
                COUNT(lc.id_plante) AS totalType
            FROM commande cmd
            INNER JOIN client cl
                ON cl.id_client = cmd.id_client
            LEFT JOIN ligne_commande lc
                ON lc.id_commande = cmd.id_commande
            GROUP BY
                cmd.id_commande,
                cmd.date_commande,
                cmd.statut,
                cl.nom,
                cl.ville
            ORDER BY cmd.date_commande DESC, cmd.id_commande DESC';

    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function getCommandeById(PDO $pdo, int $id): ?array
{
    $sql = 'SELECT
                cmd.id_commande,
                cmd.date_commande,
                cmd.statut,
                cl.nom AS clientName,
                cl.ville AS clientVille,
                cl.telephone AS clientTelephone,
                cl.email AS clientEmail,
                COALESCE(SUM(lc.quantite * lc.prix_unitaire), 0) AS totalCommande
            FROM commande cmd
            INNER JOIN client cl
                ON cl.id_client = cmd.id_client
            LEFT JOIN ligne_commande lc
                ON lc.id_commande = cmd.id_commande
            WHERE cmd.id_commande = :id
            GROUP BY
                cmd.id_commande,
                cmd.date_commande,
                cmd.statut,
                cl.nom,
                cl.ville,
                cl.telephone,
                cl.email';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    $commande = $stmt->fetch(PDO::FETCH_ASSOC);

    return $commande ?: null;
}

function getLignesCommande(PDO $pdo, int $idCommande): array
{
    $sql = 'SELECT
                p.id_plante,
                p.nom AS planteName,
                c.nom AS categorie,
                lc.quantite,
                lc.prix_unitaire,
                (lc.quantite * lc.prix_unitaire) AS sousTotal
            FROM ligne_commande lc
            INNER JOIN plante p
                ON p.id_plante = lc.id_plante
            INNER JOIN categorie c
                ON c.id_categorie = p.id_categorie
            WHERE lc.id_commande = :id';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $idCommande]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}