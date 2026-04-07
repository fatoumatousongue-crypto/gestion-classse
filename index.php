<?php
  $etudiant = [
  "Fanta Traoré","Fatoumatou Songué","Aichata Touré"
];
function calculerEffectif($liste) {
if (!is_array($liste)) {
    return 0;
   }
   return count($liste);
}
 $total = calculerEffectif($etudiant);

 echo "Rapport effectif de la classe";
echo "Effectif total : " .$total;
?>