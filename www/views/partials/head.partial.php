<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php foreach ($shared_styles as $style): ?>
        <link rel="stylesheet" href="/styles/<?= $style ?>.css">
    <?php endforeach ?>
    <title><?= $page_title ?></title>
</head>

<body>