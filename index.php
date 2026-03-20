<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notatki</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST">
    <div id="menu">
        <button type="submit" name="notatki" value="show">Wyświetl Wszystkie Notatki</button>
        <button type="submit" name="notatki" value="delete">Usuń Wszystkie Notatki</button>
        <button type="submit" name="notatki" value="end">Zakończ Program</button>
    </div>

    <div id="operation">
        <div id="op">
            <button type="submit" name="notatki" value="add" id="op-button">Dodaj Nową Notatkę</button>
            <input type="text" name="tresc" id="notatka" placeholder="twoja notatka....">
        </div>
    </div>
</form>
    <?php 

    if(isset($_POST['notatki'])){
        $przycisk = $_POST['notatki'];

        if($przycisk == 'add'){
            if(!empty($_POST['tresc'])){
                $tresc = $_POST['tresc'];
                $data = date("Y-m-d H:i");

                $linia = "[$data] $tresc\n";
                file_put_contents("notatki.txt", $linia, FILE_APPEND);
            }
        }
        elseif($przycisk == 'show'){
            if(file_exists("notatki.txt")){
            $linie = file("notatki.txt");

            foreach ($linie as $linia) {
                if (preg_match('/\[(.*?)\]\s*(.*)/', $linia, $dopasowanie)) {
                    $data = $dopasowanie[1];
                    $tresc = $dopasowanie[2];

                    echo '<div class="notatka">';
                    echo '<h3>' . htmlspecialchars($data) . '</h3>';
                    echo '<h4>' . htmlspecialchars($tresc) . '</h4>';
                    echo '</div>';
                }
            }
        }
        }
        elseif($przycisk == 'delete'){
            file_put_contents("notatki.txt", "");
        }
        elseif($przycisk == 'end'){
            
        }
    }
    
    ?>
</body>
</html>