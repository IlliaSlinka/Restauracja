<!DOCTYPE html>
<html lang="pl-PL">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aeterna</title>
    <link rel="icon" href="/img/aeterna1.png">
</head>

<body>
    <header>
        <h1>Aeterna</h1>
        <button>Dom</button>
        <a href="samochody.html" id="samochod">
            <button>Samochody-Arenda</button>
        </a>
        <select name="kontakt" id="kontakt">
            <!-- skrypt1 php -->
        </select>
        <a href="konto.html" id="konto">
            <button>
                Moje konto
            </button>
        </a>
    </header>

    <div id="content">
        <div id="opis">
            <h2>Restauracja Premium Classa, <br />tylko w Krakowie</h2>
            <p>Restauracja dań morskich, mięsa, napoje, lux-samochody</p>
            <button>Galeria zdjęć</button>
        </div>

        <main>
            <section id="sekcjaGorna">
                <h2>Zrobić rezerwacje</h2>
                <div id="rezerwacja">
                    <label for="imie">Imie:</label>
                    <input type="text" id="imie"> <br>

                    <label for="email">Email:</label>
                    <input type="text" id="email"> <br>

                    <label for="telefon">Telefon:</label>
                    <input type="text" id="telefon"> <br>

                    <label for="data">P:</label>
                    <input type="text" id="data"> <br>
                </div>
            </section>

            <section id="sekcjaDolna"></section>
        </main>
    </div>

    <footer>
        <div id="stopka1"></div>
        <div id="stopka2"></div>
        <div id="stopka3"></div>
    </footer>

</body>

</html>