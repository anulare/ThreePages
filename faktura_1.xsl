<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <xsl:output method="html" encoding="UTF-8" indent="yes"/>
    <!-- Login zalogowanego użytkownika (przekazuje faktura.php) -->
    <xsl:param name="uzytkownik" select="''"/>

    <xsl:decimal-format name="pl" decimal-separator="," grouping-separator=" "/>

    <!-- ===== OBLICZENIA W XSL (wartości początkowe; potem liczy faktura.js) ===== -->

    <!-- Suma ilość * cena dla wszystkich produktów (rekurencja - XSLT 1.0) -->
    <xsl:template name="sumaWartosci">
        <xsl:param name="produkty"/>
        <xsl:param name="suma" select="0"/>
        <xsl:choose>
            <xsl:when test="$produkty">
                <xsl:call-template name="sumaWartosci">
                    <xsl:with-param name="produkty" select="$produkty[position() &gt; 1]"/>
                    <xsl:with-param name="suma"
                        select="$suma + round($produkty[1]/ilosc * $produkty[1]/cena * 100) div 100"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:otherwise><xsl:value-of select="$suma"/></xsl:otherwise>
        </xsl:choose>
    </xsl:template>

    <xsl:variable name="netto">
        <xsl:call-template name="sumaWartosci">
            <xsl:with-param name="produkty" select="/faktura/produkty/produkt"/>
        </xsl:call-template>
    </xsl:variable>
    <xsl:variable name="stawka" select="number(/faktura/stawka)"/>
    <xsl:variable name="zwrot" select="round($netto * $stawka) div 100"/>
    <xsl:variable name="brutto" select="$netto + $zwrot"/>
    <xsl:variable name="fundusz" select="number(concat('0', /faktura/funduszPromocji))"/>
    <xsl:variable name="naleznosc" select="$brutto - $fundusz"/>

    <xsl:template name="kwota">
        <xsl:param name="x"/>
        <xsl:value-of select="format-number($x, '# ##0,00', 'pl')"/> zł
    </xsl:template>

    <!-- ===== STRONA ===== -->
    <xsl:template match="/faktura">
        <html lang="pl">
        <head>
            <meta charset="UTF-8"/>
            <title>Faktura VAT RR</title>
            <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&amp;display=swap"/>
            <link rel="stylesheet" href="faktura.css"/>
        </head>
        <body>
        <xsl:if test="$uzytkownik != ''">
            <div class="pasek bez-druku">
                Zalogowano jako <b><xsl:value-of select="$uzytkownik"/></b>
                <form method="post" action="panel.php">
                    <button type="submit" name="logout" class="przycisk jasny">Wyloguj</button>
                </form>
            </div>
        </xsl:if>
        <div class="faktura">

            <div class="tytul">
                <h1>FAKTURA VAT RR</h1>
                <label>Nr <input id="numer" value="{numer}"/></label>
                <span class="oryginal">ORYGINAŁ</span>
            </div>

            <!-- Strony faktury -->
            <div class="strony">
                <fieldset>
                    <legend>Sprzedawca – rolnik ryczałtowy</legend>
                    <label>Imię i nazwisko <input value="{sprzedawca/nazwa}"/></label>
                    <label>Adres <input value="{sprzedawca/adres}"/></label>
                    <label>NIP lub PESEL <input value="{sprzedawca/nip}"/></label>
                    <p class="podtytul">Dokument stwierdzający tożsamość</p>
                    <label>Rodzaj dokumentu <input value="{sprzedawca/dokument/rodzaj}"/></label>
                    <div class="rzad">
                        <label>Seria <input value="{sprzedawca/dokument/seria}"/></label>
                        <label>Nr <input value="{sprzedawca/dokument/nr}"/></label>
                        <label>Wydany dnia <input type="date" value="{sprzedawca/dokument/wydanyDnia}"/></label>
                    </div>
                    <label>Wydany przez <input value="{sprzedawca/dokument/przez}"/></label>
                </fieldset>

                <fieldset>
                    <legend>Nabywca</legend>
                    <label>Firma <input value="{nabywca/firma}"/></label>
                    <label>Adres <input value="{nabywca/adres}"/></label>
                    <label>NIP <input value="{nabywca/nip}"/></label>
                    <p class="podtytul">Daty</p>
                    <div class="rzad">
                        <label>Data wystawienia <input type="date" value="{dataWystawienia}"/></label>
                        <label>Data zakupu <input type="date" value="{dataZakupu}"/></label>
                    </div>
                </fieldset>
            </div>

            <!-- Produkty -->
            <table class="produkty">
                <thead>
                    <tr>
                        <th>Lp.</th>
                        <th>Nazwa produktu rolnego</th>
                        <th>Klasa / jakość</th>
                        <th>Ilość</th>
                        <th>J.m.</th>
                        <th>Cena jedn. [zł]</th>
                        <th>Wartość</th>
                        <th class="bez-druku"></th>
                    </tr>
                </thead>
                <tbody id="pozycje">
                    <xsl:for-each select="produkty/produkt">
                        <tr>
                            <td class="lp"><xsl:value-of select="position()"/>.</td>
                            <td><input class="nazwa" value="{nazwa}"/></td>
                            <td><input class="klasa" value="{klasa}"/></td>
                            <td><input class="ilosc" type="number" min="0" step="any" value="{ilosc}"/></td>
                            <td><input class="jm" value="{jm}"/></td>
                            <td><input class="cena" type="number" min="0" step="0.01" value="{cena}"/></td>
                            <td class="wartosc">
                                <xsl:call-template name="kwota">
                                    <xsl:with-param name="x" select="round(ilosc * cena * 100) div 100"/>
                                </xsl:call-template>
                            </td>
                            <td class="bez-druku"><button type="button" class="usun" title="Usuń pozycję">✕</button></td>
                        </tr>
                    </xsl:for-each>
                </tbody>
            </table>
            <button type="button" id="dodaj" class="przycisk bez-druku">+ Dodaj pozycję</button>

            <!-- Płatność i podsumowanie -->
            <div class="dol">
                <fieldset>
                    <legend>Płatność</legend>
                    <label>Termin płatności <input value="{terminPlatnosci}"/></label>
                    <label>Bank <input value="{sprzedawca/bank}"/></label>
                    <label>Nr rachunku rolnika <input value="{sprzedawca/konto}"/></label>
                </fieldset>

                <table class="suma">
                    <tr>
                        <td>Wartość produktów bez zryczałtowanego zwrotu podatku</td>
                        <td id="netto"><xsl:call-template name="kwota"><xsl:with-param name="x" select="$netto"/></xsl:call-template></td>
                    </tr>
                    <tr>
                        <td>Zryczałtowany zwrot podatku
                            <input id="stawka" type="number" min="0" step="0.1" value="{stawka}"/> %</td>
                        <td id="zwrot"><xsl:call-template name="kwota"><xsl:with-param name="x" select="$zwrot"/></xsl:call-template></td>
                    </tr>
                    <tr>
                        <td>Wartość wraz ze zwrotem podatku</td>
                        <td id="brutto"><xsl:call-template name="kwota"><xsl:with-param name="x" select="$brutto"/></xsl:call-template></td>
                    </tr>
                    <tr>
                        <td>Wpłata na fundusz promocji [zł]</td>
                        <td><input id="fundusz" type="number" min="0" step="0.01" value="{$fundusz}"/></td>
                    </tr>
                    <tr class="razem">
                        <td>KWOTA NALEŻNOŚCI OGÓŁEM</td>
                        <td id="naleznosc"><xsl:call-template name="kwota"><xsl:with-param name="x" select="$naleznosc"/></xsl:call-template></td>
                    </tr>
                </table>
            </div>

            <p class="oswiadczenie">
                Oświadczam, że jestem rolnikiem ryczałtowym zwolnionym od podatku od towarów i usług
                na podst. art. 43 ust. 1 pkt 3 ustawy o podatku od towarów i usług.
            </p>

            <div class="podpisy">
                <div>podpis osoby upoważnionej do odbioru faktury</div>
                <div>podpis osoby upoważnionej do wystawienia faktury</div>
            </div>

            <div class="akcje bez-druku">
                <a href="index.html" class="przycisk jasny">← Strona główna</a>
                <button type="button" id="drukuj" class="przycisk">Drukuj</button>
            </div>
        </div>
        <script src="faktura.js"></script>
        </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
