<?php
// 2.uzd.
// Izveidojiet funkciju "printName" ar vienu parametru $name, kas izvada ekrānā padoto argumentu.
// Izsauciet funkciju 3 reizes ar sekojošiem argumentiem: "Anna", "Jānis" un "Antra".
// Papildiniet "printName" funkciju tā, lai izvades formāts būtu sekojošs: "Vārds: Anna".
function printName($name)
{
    echo "Vārds:" . $name . "\n";
}

printName("Anna");
printName("Jānis");
printName("Antra");




?>