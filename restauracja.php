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
        <h1>Premium restauracja - Aeterna</h1>
        <button>Dom</button>
        <a href="samochody.html" id="samochod">
            <button>Samochody-Arenda</button>
        </a>
        <select name="kontakt" id="kontakt">
            <!-- skrypt1 PHP -->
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
                <form action="restauracja.php" method="post">
                <div id="rezerwacja">
                    <label for="imie">Imie:</label>
                    <input type="text" id="imie"> <br>

                    <label for="email">Email:</label>
                    <input type="email" id="email"> <br>

                    <label for="telefon">Telefon:</label>
                    <input type="tel" id="telefon"> <br>

                    <label for="data">P:</label>
                    <input type="date" id="data"> <br>

                    <!-- skrypt2 PHP -->
                    <button>Zarezerwuj stolik</button>
                    </form>
                    <label for="kalkulator">Kalkulator miejsc</label>
                    <!-- skrypt1 JS -->
                </div>
            </section>

            <section id="sekcjaDolna">
                <div id="lewy">
                    <img src="/img/mersedes.png" alt="mersedes">
                    <h4>Premium samochody</h4>
                    <p>Duży wybór samochodów</p>
                </div>
                <div id="srodkowy">
                    <img src="/img/ludzi.png" alt="ludzi">
                    <h4>Piękne wieczory</h4>
                    <p>Spotkania z luksowym jedzeniem</p>
                </div>
                <div id="prawy">
                    <img src="/img/assistent.png" alt="assistent">
                    <h4>Personal assistent</h4>
                    <p>Pomóc w pytaniach</p>
                </div>
                <button>Zobacz Nasz Service</button>
            </section>
        </main>
    </div>

    <footer>
        <div id="stopka1">
            <h3>Premium restauracja - Aeterna</h3> <br>
            <p>Restauracja przedstawia usługi pozagastronomiczne, eleganski personal,prawdziwy ogień w środku</p>
        </div>
        <div id="stopka2">
            <h3>kontakt do właścicela</h3> <br>
            <p><img src="/img/telefon.png" alt="telefon" style="width: 10px; height: 15px;">  +48 123 456 789</p>
            <p><img src="/img/email.png" alt="email">infoAeterna@gmail.com</p>
        </div>
        <hr class="vertical">
        <div id="stopka3">
            <h3>Znajdż nas na:</h3> <br>
            <img src="/img/facebook.png" alt="facebook" style="width: 10px; height: 15px;">
            <img src="/img/tik-tok.png" alt="tik-tok" style="width: 10px; height: 15px;">
            <img src="/img/instagram.png" alt="instagram" style="width: 10px; height: 15px;">
            <p>&#169 2026 Restauracja Aeterna zawsze z wami</p>
        </div>
    </footer>

</body>

</html>