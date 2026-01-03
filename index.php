

<?php
$conn = mysqli_connect('localhost','root','','examen_s2_2016');
if(!$conn){ die('Erreur connexion'); }
?><!DOCTYPE html><html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des ventes</title>
<style>
body{font-family:Arial}
fieldset{margin:15px 0;padding:15px;border:1px solid #000}
legend{font-weight:bold}
.row{display:flex;gap:20px;margin-bottom:10px}
label{width:120px}
input[type=text],input[type=number],input[type=date]{width:200px}
.readonly{background:#ccc}
button{padding:5px 15px}
.table{border-collapse:collapse;width:100%;margin-top:10px}
.table th,.table td{border:1px solid #000;padding:5px;text-align:center}
</style>
</head>
<body><!-- 1. Recherche article --><fieldset>
<legend>Recherche</legend>
<form method="post">
<div class="row">
<label>Code article</label>
<input type="text" name="code">
<button name="rech_article">Rechercher</button>
</div>
</form>
</fieldset><?php
if(isset($_POST['rech_article'])){
 $code=$_POST['code'];
 $res=mysqli_query($conn,"SELECT * FROM Article WHERE code='$code'");
 $art=mysqli_fetch_assoc($res);
 if($art && $art['qteStock']>0){
?><!-- 2. Saisie quantité --><fieldset>
<legend>Saisie de la quantité</legend>
<form method="post">
<div class="row">
<label>Code</label>
<input class="readonly" readonly value="<?= $art['code'] ?>">
<label>Nom</label>
<input class="readonly" readonly value="<?= $art['nom'] ?>">
</div>
<div class="row">
<label>Quantité stock</label>
<input class="readonly" readonly value="<?= $art['qteStock'] ?>">
<label>Quantité vente</label>
<input type="number" name="qte">
</div>
<input type="hidden" name="idArt" value="<?= $art['id'] ?>">
<button name="ajouter">Ajouter à la vente</button>
</form>
<a href="?fin=1">Terminer la vente</a>
</fieldset><?php } else { echo "<p>Produit introuvable ou stock nul</p>"; }} ?><?php if(isset($_GET['fin'])){ ?><!-- 3. Infos sur la vente --><fieldset>
<legend>Infos sur la vente</legend>
<form method="post">
<div class="row"><label>Date</label><input type="date" name="date"></div>
<div class="row"><label>Nom</label><input type="text" name="nom"></div>
<div class="row"><label>Adresse</label><input type="text" name="adresse"></div>
<button name="valider">Valider</button>
</form>
</fieldset>
<?php } ?><!-- 4. Recherche d'une vente --><fieldset>
<legend>Recherche d'une vente</legend>
<form method="post">
<div class="row">
<label>Numéro</label>
<input type="number" name="num">
<button name="rech_vente">Recherche</button>
</div>
</form>
</fieldset></body>
</html>
