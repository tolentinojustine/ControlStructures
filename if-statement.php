<?php
$name = 'Coco';
$greeting = 'Hello';

if ($name != '') {
  $greeting = 'Welcome back, ' . $name;
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Shirt Store</title>
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body>
    <div class="header">
      <h1>The Shirt Store</h1>
      
    </div>
    <h2><?php echo $greeting; ?></h2>
  </body>
</html>
