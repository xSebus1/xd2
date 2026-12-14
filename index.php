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
        <?php
            function php_explode() {
                $exploded = false;
                if ($exploded) {
                    php_bomb(5);
                }
            }

            function php_bomb($a) {
                for ($i = 0; $i < $a; $i++) {
                    echo "Explode in: ". ($a - $i);
                    sleep(1);
                    if ($i == 0) {
                        php_explode();
                    }
                }
            }

            php_explode();

        ?>
    </aside>
    
    <span>
        <header>
            <h2>Moje zadania</h2>
        </header>
        <nav>
            <label for="">
                <input type="text" name="selekt" id="selekt" required placeholder="Dodaj zadanie...">
                <button name="przycisk-dodaj" class="przycisk-dodaj">Dodaj</button>
            </label>
        </nav>
        <main>
            <ul id='lihihihi'>
                <li>xd 1<button class='lihihihi-button'>Wykonane</button></li>
                <li>gr 1<button class='lihihihi-button'>Wykonane</button></li>
                <li>as 1<button class='lihihihi-button'>Wykonane</button></li>
                <li>sa 1<button class='lihihihi-button'>Wykonane</button></li>
            </ul>
        </main>
        <footer>
            <h3>Notatki: Sebastian Żukowski</h3>
        </footer>
    </span>

</body>
</html>