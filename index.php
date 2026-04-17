<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="post">
        <textarea name="log" placeholder="Wpisz100raz(67)" required></textarea>
        <button type="submit">Kliknij</button>
    </form>
    <?php
    if (isset($_POST['log']) && !empty($_POST['log'])) {
        $log = htmlspecialchars($_POST['log']);
        $log = urldecode($log);
        $log = trim($log);

        echo 'Wynik: ' . $log;
        $myplik = fopen("log.txt", "a");
        fwrite($myplik, $log . "\n");
        fclose($myplik);
    } else {
        echo ('Nie wprowadzono żadnych danych...');
    }
    ?>
</body>

</html>