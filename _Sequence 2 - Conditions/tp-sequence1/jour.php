<?php 
echo "Aujourd'hui nous sommes le " . date("d/m/Y");
echo "\n"; 

if (date("N") == 6) {
    echo "Je vous souhaite un bon week-end";
}
elseif (date("N") == 7){
    echo "Je vous souhaite un bon dimanche";
}
else {
    echo "Je vous souhaite une bonne journée";
}
?> 