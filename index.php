<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styl.css">
    <script defer src="script.js"></script>
</head>
<body>
    <aside>
        <img src="obraz.jpg" alt="notatki">
    </aside>
    
    <span>
        <header>
            <h2>Moje zadania</h2>
        </header>
        <nav>
            <form action="index.php" method="POST">
                <label for="text" id="labelka">
                    <input type="text" placeholder="Dodaj zadanie...">
                </label>
                <button name="przycisk-dodaj">Dodaj</button>
            </form>

            <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['przycisk-dodaj'])) {
                    $conn = mysqli_connect("localhost", "root", "", "lista_zadan");
                    $sql = "INSERT INTO `nazwa` VALUES ''";
                    $result = mysqli_query($conn, $sql); 
                }
            ?>
        </nav>
        <main>
            <?php
                echo "<ul id='lihihihi'>";

                $conn = mysqli_connect("localhost", "root", "", "lista_zadan");
                $sql = "SELECT `nazwa` from notatki where Osoby_id = 1 ORDER BY 'priorytet' ASC";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($result)){
                    $zadanie = $row['nazwa'];
                    echo "<li>$zadanie <button class='lihihihi-button'>Wykonane</button></li>";
                }

                echo "</ul>";
            ?>
        </main>
        <footer>
            <h3>Notatki: Sebastian Żukowski</h3>
        </footer>
    </span>

</body>
</html>