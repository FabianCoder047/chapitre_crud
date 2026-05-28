Vente(id,produit_id)
Importants
idProduit -- idCategorie, qteStock
Action de vente : 
INSERT INTO vente(1,2)id=1 produit_id=2
Requête de selection des données relatives à l'idProduit(qteStock)//fetch_assoc
$qteInitiale = dproduits['qteStock];
$qteAchetee = $post['qteAchetee];
$qteApresVente = $qteInitiale - $qteAchetee;
UPDATE produit SET qteStock=? HERE idProduit = 2
bind(i,qteApresVente)



Client, produit
commande(id,idclient,idproduit,datecommande,statut)

