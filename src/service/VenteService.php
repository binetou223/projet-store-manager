<?php
class VenteService{
    public static function addPanier(array $ligneCommande):void{
        $produit=ProduitRepository::findById($ligneCommande['idAticle']);
        if ($produit->getQuantiteStock()>=$ligneCommande['quantite']) {
          $ligneCom= new LigneCommande($ligneCommande['quantite'],null,$produit);
         
        }

    }
}