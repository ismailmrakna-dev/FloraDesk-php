<?php
declare(strict_types=1);
require "categorieData.php"
require_once "config.php"
function validerPlant(array $data,PDO $pdo, int $excludeId=null): array
{
    $errors=[]
    $nom   = trim($data['nom'] ?? '');
    $prixVente   = trim($data['prixVente'] ?? '');
    $stock = trim($data['stock'] ?? '');
    $seuilAlerte  = trim($data['seuilAlerte'] ?? '');
    $categorie   = trim($data['categorie'] ?? ''); 
    if($nom===''){
        $errors[]='Le nom est obligatoire.'
    }
    elseif(mb_strlen($nom)<2 || mb_strlen($nom)>100){
        $errors[]='Le nom doit etre entre 2 et 100 characters.'
    }

    if($prixVente===''){
       $errors[]='Le prix de Vente est obligatoire.' 
    }
    elseif(!ctype_digit($prixVente)){
       $errors[]='Le prix de Vente doit etre un nombre.' 
    }
    elseif($prixVente<0){
       $errors[]='Le prix de Vente doit etre un nombre positive.' 
    }

    if($stock===''){
       $errors[]='Le stock est obligatoire.' 
    }
     elseif(!ctype_digit($stock)){
       $errors[]='Le stock doit etre un nombre.' 
    }
    elseif($stock<0){
       $errors[]='Le stock doit etre un nombre positive.' 
    }

    if($seuilAlerte===''){
       $errors[]='Le stock est obligatoire.' 
    }
     elseif(!ctype_digit($seuilAlerte)){
       $errors[]='Le stock doit etre un nombre.' 
    }
    elseif($seuilAlerte<0){
       $errors[]='Le stock doit etre un nombre positive.' 
    }

    if($categorie===''){
       $errors[]='La categorie est obligatoire.' 
    }
     elseif(mb_strlen($categorie)<2 || mb_strlen($categorie)>100){
       $errors[]='La categorie doit etre un nombre.' 
    }
    elseif(getCategorieByNom($pdo, $categorie)===null){
       $errors[]='La categorie Entree n\'existe pas.' 
    }
}