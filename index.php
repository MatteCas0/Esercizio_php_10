<?php
    session_start();

    if(!isset($_SESSION['destroy']))
        $_SESSION['destroy'] = false;

    if($_SESSION['destroy'])
        session_destroy();
    
    if(!isset($_SESSION['tentativo']))
        $_SESSION['tentativo'] = 1;
    
    if(!isset($_SESSION['esito']))
        $_SESSION['esito'] = 0;
    
    if(!isset($_SESSION['random']))
        $_SESSION['random'] = rand(1, 100);
    
    $tentativo = $_SESSION['tentativo'];
    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if($tentativo >= 5){
            $_SESSION['esito'] = 4;
            header("location:index.php");
        }else{
            if($_POST['number'] > $_SESSION['random']){
                $_SESSION['esito'] = 1;
                $_SESSION['tentativo'] ++;
                header("location:index.php");
            }
            else if($_POST['number'] < $_SESSION['random']){
                $_SESSION['esito'] = 2;
                $_SESSION['tentativo'] ++;
                header("location:index.php");
            }
            else if($_POST['number'] == $_SESSION['random']){
                $_SESSION['esito'] = 3;
                header("location:index.php");
            }
        }
    }
    
    if($_SESSION['esito'] == 1)
        echo "<h4 style='color: blue'>Il numero è più piccolo</h4>";
    else if($_SESSION['esito'] == 2)
        echo "<h4 style='color: blue'>Il numero è più grande</h4>";
    else if($_SESSION['esito'] == 3) {
        echo "<h4 style='color: green'>Hai indovinato!!!</h4>";
        $_SESSION['destroy'] = true;
    }else if($_SESSION['esito'] == 4) {
        echo "<h4 style='color: red'>Hai finito i tentativi D:</h4>";
        $_SESSION['destroy'] = true;
    }

    $random = $_SESSION['random'];
    echo "<script>console.log($random)</script>";
    ?>

<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if($_SESSION['destroy'] == false){
            echo <<<EOL
                <h3>Benvenuto giocatore!</h3>
                <h4>Tenta la fortuna! Hai 5 tentativi per indovinare un numero casuale da 1 a 100</h4>
                <form action="" method="post">
                <label for="number">Tentativo n.$tentativo</label>
                <input type="number" name="number" id="number">
                <input type="submit" value="Tenta">
            EOL;
        }else {
            echo <<<EOL
                <form action="" method="get">
                    <input type="submit" value="Rigioca">
                </form>
            EOL;
        }
    ?>
    
    </form>
</body>
</html>