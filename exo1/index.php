<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 1 - Etudiants-Note</title>
</head>
<body>

<?php //(slide 58)

// Declare an associative array (slide 64)
$etudiantsNote = array("JOHN" => 9, "BOB" => 15.5,"RAYANE" => 7,"ROSIE" => 13);

// Function with parameter and return value using comparison and if/else (slides 67, 71)
function estAdmissible($note) {
    return $note>=10;
}
?>

<table id="table1" border="1">
    <?php
    // Loop with foreach (slide 69)
    foreach ($etudiantsNote as $etudiant => $note) {
        if (estAdmissible($note) == "Vrai") {
            $couleurFond = "RGB(136,248,136)";
        } else {
            $couleurFond = "RGB(251,173,173)";
        }

        // Output using echo (slides 61)
        echo '<tr class="row" style="background-color: ' . $couleurFond . ';">';
        echo '<td class="etud">' . $etudiant . '</td>';
        echo '<td class="note">' . $note . '</td>';
        echo '</tr>';
    }
    ?>
</table>

</body>
</html>