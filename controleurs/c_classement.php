<?php addLog('controleurs/c_classement.php');
?><?php
$leClassement = $pdo->getClassement($_SESSION['nc'],$num);
$typeClassement['score']='Classement par scores';
$typeClassement['temps']='Classement par temps';
$typeClassement['nbpartie']='Classement par nombre de parties';
$titre=$typeClassement[$num];
$vueChoisie = 'v_classement';
