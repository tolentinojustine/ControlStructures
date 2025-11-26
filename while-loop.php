<?php
$counter = 1;
$packs = 5;
$price = 10.99;
?>
<link rel="stylesheet" href="css/styles.css">

<h2> Prices for Multiple Packs</h2>
<p>
    <?php
    while ($counter <= $packs) {
        echo $counter;
        echo ' packs cost $';
        echo $price * $counter;
        echo '<br>';
        $counter++;
    }
    ?>
</p>