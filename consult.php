<?php

// for ($i = 1; $i <= 10; $i++) {
//     // if ($i > 10) {
//     //     break;
//     // }
//     echo $i;
// }

// $i = 1;

// while ($i <= 10):
//     echo $i;
//     $i++;
// endwhile;

// function numberGen($k) {
//     for ($i = 1; $i <= $k; $i++) {
//         echo "$i \n";
//     }
// }

// $k = readline("Ievadi skaitli: ");
// numberGen($k);
// Ieliekot for ciklu funkcijā, ir vairākas priekšrocības:
// 1. Atkārtojuma izvairīšanās: Ja tev ir nepieciešams veikt to pašu darbību vairākas reizes (piemēram, izvadīt skaitļus vairākās vietās programmā), tad, izmantojot funkciju, tev nav jāraksta tas pats cikls atkārtoti. Tu vari vienkārši izsaukt funkciju ar dažādiem parametriem, kas ļauj izvairīties no koda atkārtošanas un padara to vieglāk pārvaldāmu.
// 2. Lasāmība un organizētība: Funkcijas palīdz strukturēt kodu un padara to vieglāk saprotamu. Ja visi cikli un loģika ir izdalīti funkcijās, tad koda plūsma kļūst skaidrāka. Programma ir mazāk "pārblīvēta" un vieglāk uztverama.
// 3. Modularitāte: Ja vēlāk vajag mainīt for cikla loģiku (piemēram, mainīt izvadītos skaitļus vai veikt papildu darbības ciklā), to var viegli izdarīt vienā vietā (funkcijā), nevis meklēt un mainīt visus ciklus visā programmā. Tā ir arī laba prakse lielākos projektos, kur kods var augt un kļūt sarežģītāks.
// 4. Atkārtota izmantošana: Funkcijas ļauj vienu un to pašu loģiku izmantot vairākās vietās. Ja tev jāizvada skaitļi vairākos vietās vai jāpārveido loģika, tu vari izmantot šo funkciju un vienkārši mainīt argumentus, ko tu nodod funkcijai, bez nepieciešamības pārkopt kodu.
// 5. Testējamība: Funkcijas ir vieglāk testējamas nekā liels koda bloks. Ja tu funkcijā veic specifisku darbību, to var izolēt un pārbaudīt neatkarīgi no pārējā koda, tādējādi uzlabojot koda kvalitāti un uzticamību.
// Ieliekot for ciklu funkcijā ar parametru (piemēram, $k), tu iegūsti iespēju to pašu ciklu izsaukt ar dažādiem argumentiem, cik vien bieži vēlies.
function numberGen($start, $end) {
    for ($i = $start; $i <= $end; $i++) {
        echo "$i \n";
    }
}

numberGen(1, 5);  // Izvada: 1, 2, 3, 4, 5
numberGen(10, 15); // Izvada: 10 līdz 15

?>