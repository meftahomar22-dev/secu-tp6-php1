<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 2 - Monitoring de serveurs</title>
</head>
<body>

<?php
// (slide 58)
// Declare an associative array (slide 64)
$serveurs = array(
    "api-01" => array("cpu" => 45, "ram" => 60, "status" => 1),
    "api-02" => array("cpu" => 92, "ram" => 78, "status" => 1),
    "db-prod" => array("cpu" => 70, "ram" => 95, "status" => 1),
    "web-01" => array("cpu" => 30, "ram" => 40, "status" => 1),
    "web-02" => array("cpu" => 55, "ram" => 65, "status" => 0),
    "cache-01" => array("cpu" => 88, "ram" => 92, "status" => 1)
);

// Function (slides 71)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Function and if/elseif/else (slides  67, 71)
function determinerEtat($cpu, $ram, $score) {
    if ($cpu > 85 || $ram > 90) {
        return "CRITIQUE";
    } elseif ($score >= 50) {
        return "OK";
    } else {
        return "ATTENTION";
    }
}

$total_online_servers = 0;
$somme_scores = 0;
$meilleur_score = -1;
$best_serv = "";
?>

<table id="table1" border="1">
    <tr>
        <th>Serveur</th>
        <th>CPU%</th>
        <th>RAM%</th>
        <th>Status</th>
        <th>Score</th>
        <th>État</th>
    </tr>

    <?php
    // Iterate through using foreach (slide 69)
    foreach ($serveurs as $nomServeur => $infos) {
        $cpu = $infos["cpu"];
        $ram = $infos["ram"];
        $statusCode = $infos["status"];

        if ($statusCode == 1) {
            $statusLabel = "online";
            $total_online_servers++;
        } else {
            $statusLabel = "offline";
        }

        $score = calculerScore($cpu, $ram);
        $etat = determinerEtat($cpu, $ram, $score);

        $somme_scores = $somme_scores + $score;
        if ($score > $meilleur_score) {
            $meilleur_score = $score;
            $best_serv = $nomServeur;
        }

        if ($statusLabel == "offline") {
            $bgColor = "RGB(200,200,200)";
        } elseif ($etat == "CRITIQUE") {
            $bgColor = "RGB(255,180,180)";
        } elseif ($score >= 50) {
            $bgColor = "RGB(180,255,180)";
        } else {
            $bgColor = "RGB(255,220,150)";
        }

        // Print row and cells (slides 60)
        echo '<tr class="row" style="background-color: ' . $bgColor . ';">';
        echo '<td class="serveur">' . $nomServeur . '</td>';
        echo '<td class="cpu">' . $cpu . '</td>';
        echo '<td class="ram">' . $ram . '</td>';
        echo '<td class="status">' . $statusLabel . '</td>';
        echo '<td class="score">' . $score . '</td>';
        echo '<td class="etat">' . $etat . '</td>';
        echo '</tr>';
    }

    $moy_scores = $somme_scores / count($serveurs);
    ?>
</table>

<h2>Résumé</h2>
<p id="total_online_servers">Serveurs online: <?php echo $total_online_servers; ?></p>
<p id="moy_scores">Score moyen: <?php echo $moy_scores; ?></p>
<p id="best_serv">Meilleur serveur: <?php echo $best_serv . " (" . $meilleur_score . ")"; ?></p>

</body>
</html>