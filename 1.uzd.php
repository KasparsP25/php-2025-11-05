<?php
// 8.uzdevums: problēmas risinājums
// Klubs uztur biedru sarakstu. Katrs biedrs tiek attēlots kā objekts ar četrām īpašībām: vārds, uzvārds, loma un stundas. Lomas var būt "leader" (vadītājs) vai "member" (biedrs). Stundas nosaka brīvprātīgo stundu skaitu mēnesī katram biedram.

// Izveidojiet testa datus, lai jūsu izveidotā programma spētu veikt uzdevumu.
// Ir jāizveido saraksts, kurā ir 2 vadītāji un 5 biedri.

// Programmai jāsniedz atbildes uz trim jautājumiem:
// 1. Kas ir vadītāji?
// Izdrukājiett konsolē visus biedrus, kuriem ir loma "leader".

// 2. Cik liels ir kopējais brīvprātīgo stundu skaits?
// Aprēķiniet un izvadiet summu visiem biedriem kopā.

// 3. Kuri saņems balvu “Zvaigžņu brīvprātīgais”?
// Balvu saņem biedrs, kuram ir vismaz 20 stundas un kurš nav vadītājs.
// Izdrukājiet konsolē šo biedru vārdus.
// Ja balvu nesaņem neviens, tad izmainiet testa datus, lai būtu vismaz viens biedrs, kurš atbilst kritērijiem.
$member = [
[ "ID" => 1, "firstName" => "Jānis","lastName" => "Bērziņš", "role" =>"leader", "hours" => 8], 
    [ "ID" => 2,"firstName" => "Antra","lastName" => "Vāgnere", "role" =>"member", "hours" => 24], 
    [ "ID" => 3,"firstName" => "Elons","lastName" => "Masks", "role" =>"member", "hours" => 30], 

];
//var_dump($member); (rāda info)
// $sum = 0;
echo "-------testing for------" . "\n";
for ($i = 0; $i < count($member); $i++) {
    // print_r($member[$i]['firstName']);
    //echo $i . "--" . "\n";
    $mem = $member[$i];
    print_r ($i+1 . ". " . $mem['firstName'] . " " . $mem['lastName'] . "\n");
    
}

//Izvadīt katra biedra datus vinā rindā

echo "-----testing foreach----" . "\n";

//$i = 0;
foreach ($member as $person){
   // $i++;
    //$value = $value + 0;
 print_r($person['ID'] . "." . $person['firstName'] . " " . $person['lastName'] . "\n");}
echo "------------------------";
?>
