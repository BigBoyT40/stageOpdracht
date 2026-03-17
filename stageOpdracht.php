<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['volledigeNaam'], $_POST['mail'], $_POST['biermerken'])) {
    $volledigeNaam = htmlspecialchars(trim($_POST['volledigeNaam']));
    $email = htmlspecialchars(trim($_POST['mail']));
    // biermerken in een lijst veranderen en alfabtissch orderen
    $biermerken_str = htmlspecialchars(trim($_POST['biermerken']));
    $biermerken_array = array_map('trim', explode(',', $biermerken_str)); // biermerken van string naar lijst
    sort($biermerken_array); // biermerken sorteren
    $biermerken = implode(', ', $biermerken_array); // biermerken tot een string maken


    echo "Volledige Naam: $volledigeNaam<br>";
    echo "Email: $email<br>";
    echo "Biermerken: $biermerken<br>";

} else {
    echo "Het formulier is niet goed in gevuld";
}
