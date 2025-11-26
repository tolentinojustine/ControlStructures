<?php
$products = [
    'Crewneck' => 10.99,
    'Vneck' => 9.99,
    'Long Sleeves' => 15.99,
];
?>

<link rel="stylesheet" href="css/styles.css">

<h2> Prices List</h2>
<table>
    <tr>
        <th>Item</th>
        <th>Price</th>
    </tr>
    <?php foreach ($products as $item => $price) {  ?>
        <tr>
            <td><?= $item ?></td>
            <td>$<?= $price ?></td>
        </tr>
    <?php }  ?>
</table>