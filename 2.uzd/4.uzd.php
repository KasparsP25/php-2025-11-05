<?php
// 3.uzd.
// Izveidojiet funkciju "printIntegers", kas izvada ekrāna skaitļus no 1 līdz 10.
// Izvadiet katru skaitli jaunā rindā.
//Izsauciet funkciju 2 reizes ar sekojošiem argumentiem: 1 un 10, 3 un 7

function printIntigers($first, $last){
    $i = $first;
            while ($i <= $last) {
           echo $i . "\n";
           $i++;
}
}
echo printIntigers(1,10);
echo ("===" . "\n");
echo printIntigers(3,7);
?>