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

