<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Picerija Deset Zvezd – restavracija in rezervacija mize.">
    <title>Restavracija in rezervacije | Picerija Deset Zvezd</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="domov.html">PICERIJA DESET ZVEZD</a>
        <nav aria-label="Glavna navigacija" class="navigation">
            <a href="domov.html">DOMOV</a>
            <a href="meni.html">MENI</a>
            <a href="#rezervacija" aria-current="page">REZERVACIJA</a>
            <a href="kontakt.html">KONTAKT</a>
        </nav>
    </header>

    <main class="page">
        <section class="feature">
            <img alt="Notranjost restavracije z mizami in velikimi okni" src="slike/restavracija.jpg">
            <div class="feature-copy small">
                Restavracija 10 zvezd je namišljena restavracija, ki navdušuje z vrhunsko hrano,
                prijetnim ambientom in prijazno postrežbo. Ponuja raznolike jedi, od slastnih
                pic do okusnih testenin in vrhunskih sladic. Njena posebnost so kakovostne
                sestavine, ustvarjalni recepti in nepozabno kulinarično doživetje.
                V restavraciji 10 zvezd se vsak gost počuti posebno! 🍕✨
            </div>
        </section>

        <section class="content-center" id="rezervacija">
            <div class="white-card contact-card">
                <h1 class="reservation-title">Rezervacija mize</h1>
                <p class="reservation-intro">Izpolnite obrazec in shranite rezervacijo.</p>
                <?php if (isset($_GET['status']) && $_GET['status'] === 'napaka'): ?>
                    <p role="alert" style="color:#a40000;">Preverite vnesene podatke in poskusite znova.</p>
                <?php endif; ?>
                <form action="/add.php" method="post" id="reservationForm">
                    <div class="form-field">
                        <label for="res-name">Ime in priimek</label>
                        <input id="res-name" name="ime_priimek" maxlength="100" placeholder="Janez Novak" required>
                    </div>
                    <div class="form-field">
                        <label for="res-email">Email</label>
                        <input id="res-email" name="email" maxlength="254" placeholder="janez.novak@gmail.com" type="email" required>
                    </div>
                    <div class="form-field">
                        <label for="res-date">Datum</label>
                        <input id="res-date" name="datum" type="date" required>
                    </div>
                    <div class="form-field">
                        <label for="res-time">Ura</label>
                        <input id="res-time" name="ura" type="time" required>
                    </div>
                    <div class="form-field">
                        <label for="res-people">Število oseb</label>
                        <input id="res-people" name="stevilo_oseb" type="number" min="1" max="30" value="2" required>
                    </div>
                    <button class="submit" type="submit">Shrani rezervacijo</button>
                </form>
            </div>
        </section>
    </main>
    <footer class="site-footer">
        <span>pizzerija deset zvezd d.o.o.</span>
        <span>Vse pravice pridržane</span>
    </footer>
<script src="piskotki.js"></script>
</body>
</html>
