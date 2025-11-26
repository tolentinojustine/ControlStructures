<?php
$packs = 5;
$price = 10.99;
?>
<link rel="stylesheet" href="css/styles.css">

<h2> Prices for Multiple Packs</h2>
<p>
    <?php
    do {
        echo $packs;
        echo ' packs cost $';
        echo $price * $packs;
        echo '<br>';
        $packs--;
    } while ($packs > 0);
    ?>
</p>