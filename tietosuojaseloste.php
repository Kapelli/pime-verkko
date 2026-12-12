<?php
$privacy_updated = '12.12.2026';
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tietosuojaseloste - Pimeäverkko</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
</head>
<body class="privacy-page">
    <?php include 'include/nav.php'; ?>

    <main class="privacy-layout">
        <header class="privacy-header">
            <span class="privacy-kicker">Tietosuoja</span>
            <h1>Tietosuojaseloste</h1>
            <p>Pimeäverkko on kouluprojektina toteutettu keskustelusovellus. Tässä selosteessa kerrotaan, miten sovellus käsittelee henkilötietojasi.</p>
            <time class="privacy-updated" datetime="2026-12-12">Päivitetty <?= htmlspecialchars($privacy_updated, ENT_QUOTES, 'UTF-8') ?></time>
        </header>

        <div class="privacy-grid">
            <aside class="privacy-summary" aria-label="Tietosuojaselosteen yhteenveto">
                <h2>Tärkeää tietää</h2>
                <ul>
                    <li>Nimi ja sähköposti liitetään käyttäjätiliisi</li>
                    <li>Salasana tallennetaan suojattuna tiivisteenä</li>
                    <li>Ryhmät ja julkaisut ovat nähtävissä muille vierailijoille</li>
                    <li>Sivulla ei käytetä mainonta- tai seurantakäyntiä</li>
                </ul>
            </aside>

            <article class="privacy-content">
                <section>
                    <span class="privacy-number">01</span>
                    <h2>Rekisterinpitäjä</h2>
                    <p>Pimeäverkon rekisterinpitäjä ja henkilötietoja koskevien yhteydenottojen vastaanottaja on sovelluksen kehittäjä ja ylläpitäjä.</p>
                    <dl class="privacy-details">
                        <div><dt>Nimi</dt><dd>Kaapo Kivijärvi</dd></div>
                        <div><dt>Sähköposti</dt><dd><a href="mailto:Kaapok08@gmail.com">Kaapok08@gmail.com</a></dd></div>
                    </dl>
                </section>

                <section>
                    <span class="privacy-number">02</span>
                    <h2>Käsiteltävät henkilötiedot</h2>
                    <p>Käyttäjätilin luonnin ja käytön yhteydessä käsitellään seuraavia tietoja:</p>
                    <ul>
                        <li>käyttäjänimi;</li>
                        <li>sähköpostiosoite;</li>
                        <li>salasanasta muodostettu yksisuuntainen tiiviste;</li>
                        <li>käyttäjän luomat ryhmät ja ryhmien kuvaukset; sekä</li>
                        <li>käyttäjän julkaisut ja niiden luontiaika.</li>
                    </ul>
                    <p>Salasana tallennetaan PHP:n salausmenetelmällä luotuna tiivisteenä. Sovellus ei tallenna salasanaa selvätekstinä.</p>
                </section>

                <section>
                    <span class="privacy-number">03</span>
                    <h2>Mihin tarkoituksiin tietoja käytetään</h2>
                    <p>Henkilötietoja käytetään käyttäjätilin luomiseen ja hallintaan, kirjautumiseen, palvelun käyttöoikeuksien varmistamiseen sekä käyttäjän omien ryhmien ja julkaisujen näyttämiseen.</p>
                    <p>Käsittelyn oikeusperusteena on palvelusuhteen toteuttaminen käyttäjän rekisteröitymisestä ja kirjautumisesta sopiva palvelun käyttö sekä sovelluksen turvallisen toiminnan ylläpitäminen.</p>
                </section>

                <section>
                    <span class="privacy-number">04</span>
                    <h2>Muille näkyvät tiedot</h2>
                    <p>Muille käyttäjille ja sivuston kävijöille voivat näkyä käyttäjänimi, käyttäjän kirjoittamat julkaisut sekä käyttäjän luomien ryhmien nimet ja kuvaukset.</p>
                    <p>Sähköpostiosoite ei näy julkisesti muiden käyttäjien sivuilla. Salasanan tiiviste ei ole sivustolla näkyvissä. Käyttäjän sähköpostiosoite näkyy kirjautuneen käyttäjän omalla profiilisivulla.</p>
                    <p>Älä julkaise keskusteluissa henkilötunnuksia, kotiosoitteita, puhelinnumeroita, arkaluonteisia kuvia tai muita tarpeettomia henkilötietoja.</p>
                </section>

                <section>
                    <span class="privacy-number">05</span>
                    <h2>Evästeet ja istunnot</h2>
                    <p>Sovellus käyttää PHP-istuntoa kirjautuneen käyttäjän tunnistamiseen. Istunto käyttää selaimen istuntoevästettä, jonka avulla käyttäjä pysyy kirjautuneena sivustolla.</p>
                    <p>Sivusto ei käytä evästeitä mainosten kohdentamiseen eikä tällä hetkellä sisällä erillistä analytiikka- tai seurantakäyntiä.</p>
                </section>

                <section>
                    <span class="privacy-number">06</span>
                    <h2>Tietojen säilyttäminen ja poistaminen</h2>
                    <p>Käyttäjätiliin ja sen sisältöön liittyvät tiedot tallennetaan sovelluksen MySQL-tietokantaan. Tietoja säilytetään niin kauan kuin käyttäjätili on olemassa tai tietoja tarvitaan sovelluksen toimintaan.</p>
                    <p>Käyttäjä voi pyytää tilin, henkilötietojen, ryhmien tai julkaisujen poistamista ottamalla yhteyttä rekisterinpitäjään sähköpostitse. Pyynnössä on kerrottava se sähköposti, jolla tili on rekisteröity, sekä mahdollisuuksien mukaan tunnistettava poistettavat sisällöt.</p>
                </section>

                <section>
                    <span class="privacy-number">07</span>
                    <h2>Tietoturva</h2>
                    <p>Käyttäjätietoja käsitellään vain rekisterinpitäjän ylläpitämässä sovellusyhteydessä. Salasanat käsitellään yksisuuntaisin tiivistein. Sivulla toteutettu pääsynhallinta rajoittaa omaan käyttäjätiliin liittyvät muokkaus- ja poisto-oikeudet.</p>
                    <p>Käyttäjän tulee pitää kirjautumistietonsa salassa ja kirjautua ulos jaetulta laitteelta.</p>
                </section>

                <section>
                    <span class="privacy-number">08</span>
                    <h2>Tietojen luovuttaminen ja siirrot</h2>
                    <p>Henkilötietoja ei myydä eikä luovuteta markkinointiin tai kohdennettujen mainosten käyttöön. Sovellus ei luovuta tietoja kolmansille osapuolille, ellei laki tai viranomaismääräys sitä vaadi.</p>
                </section>

                <section>
                    <span class="privacy-number">09</span>
                    <h2>Rekisteröidyn oikeudet</h2>
                    <ul>
                        <li><strong>Tarkastusoikeus:</strong> voit pyytää tietoja sinua koskevasta tietojenkäsittelystä.</li>
                        <li><strong>Oikaisuoikeus:</strong> voit pyytää virheellisten tietojen korjaamista.</li>
                        <li><strong>Poisto-oikeus:</strong> voit pyytää henkilötietojesi poistamista soveltuvissa tilanteissa.</li>
                        <li><strong>Käsittelyn rajoittaminen:</strong> voit pyytää käsittelyn rajoittamista soveltuvissa tilanteissa.</li>
                        <li><strong>Vastustusoikeus:</strong> voit vastustaa tietojenkäsittelyä oikeutetun edun perusteella.</li>
                    </ul>
                    <p>Pyynnöt lähetetään rekisterinpitäjän yhteystietoon. Rekisterinpitäjä voi pyytää lisätietoja pyynnön todentamiseksi.</p>
                </section>
            </article>
        </div>
    </main>

    <?php include 'include/footer.php'; ?>
</body>
</html>
