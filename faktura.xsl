<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <xsl:output method="html" encoding="UTF-8" indent="yes"/>

    <!-- Polski format liczb: przecinek dziesiętny, spacja jako separator tysięcy -->
    <xsl:decimal-format name="pl" decimal-separator="," grouping-separator=" "/>

    <!-- Stawka zryczałtowanego zwrotu podatku -->
    <xsl:variable name="stawka" select="7"/>

    <!-- ===== OBLICZENIA (dynamiczne) ===== -->

    <!-- Suma wartości wszystkich pozycji (ilość * cena) - rekurencja, bo w XSLT 1.0
         sum() nie umie zsumować iloczynów -->
    <xsl:template name="sumaWartosci">
        <xsl:param name="produkty"/>
        <xsl:param name="suma" select="0"/>
        <xsl:choose>
            <xsl:when test="$produkty">
                <xsl:variable name="p" select="$produkty[1]"/>
                <xsl:call-template name="sumaWartosci">
                    <xsl:with-param name="produkty" select="$produkty[position() &gt; 1]"/>
                    <xsl:with-param name="suma"
                        select="$suma + round($p/ilosc * $p/cena * 100) div 100"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:otherwise>
                <xsl:value-of select="$suma"/>
            </xsl:otherwise>
        </xsl:choose>
    </xsl:template>

    <xsl:variable name="wartoscNetto">
        <xsl:call-template name="sumaWartosci">
            <xsl:with-param name="produkty" select="/faktura/produkty/produkt"/>
        </xsl:call-template>
    </xsl:variable>
    <xsl:variable name="kwotaZwrotu" select="round($wartoscNetto * $stawka) div 100"/>
    <xsl:variable name="wartoscBrutto" select="$wartoscNetto + $kwotaZwrotu"/>
    <xsl:variable name="fundusz" select="number(concat('0', /faktura/funduszPromocji))"/>
    <xsl:variable name="naleznosc" select="$wartoscBrutto - $fundusz"/>

    <!-- Kwota rozbita na kolumny zł | gr -->
    <xsl:template name="zlGr">
        <xsl:param name="kwota"/>
        <xsl:variable name="grosze" select="round($kwota * 100)"/>
        <td class="num zl"><xsl:value-of select="format-number(floor($grosze div 100), '# ##0', 'pl')"/></td>
        <td class="num gr"><xsl:value-of select="format-number($grosze mod 100, '00', 'pl')"/></td>
    </xsl:template>

    <!-- ===== STRONA ===== -->
    <xsl:template match="/faktura">
        <html lang="pl">
        <head>
            <meta charset="UTF-8"/>
            <title>Faktura VAT RR <xsl:value-of select="numer"/></title>
            <style>
                body { font-family: Arial, Helvetica, sans-serif; background: #ddd; margin: 0; padding: 20px; }
                .kartka { background: #f2fbe9; width: 1100px; margin: 0 auto; padding: 25px 30px;
                          border-left: 18px solid #5b4cc4; box-shadow: 0 2px 10px rgba(0,0,0,.25); color: #222; }
                table { border-collapse: collapse; width: 100%; }
                td, th { border: 1px solid #5b4cc4; padding: 4px 6px; font-size: 13px; vertical-align: top; }
                th, .naglowek { background: #c9c3f0; color: #3a2f9c; font-weight: bold; text-align: center; }
                .etykieta { margin-right: 6px; color: #3a2f9c; font-weight: bold; font-size: 12px; }
                .wartosc { font-family: "Courier New", monospace; font-size: 14px; }
                .tytul { background: #c9c3f0; color: #4a3db5; text-align: center; }
                .tytul h1 { margin: 0; font-size: 34px; }
                .tytul span { font-weight: bold; }
                .num { text-align: right; font-family: "Courier New", monospace; white-space: nowrap; }
                .gr { width: 28px; }
                .produkty td { height: 22px; }
                .podsumowanie td { font-size: 12px; }
                .razem td { font-weight: bold; font-size: 15px; }
                .razem .naglowek { font-size: 14px; }
                .dol { margin-top: 20px; display: flex; justify-content: space-between; font-size: 13px; }
                .podpis { width: 30%; border-top: 1px dotted #555; text-align: center; font-size: 10px;
                          padding-top: 3px; margin-top: 45px; color: #555; }
                .oswiadczenie { font-size: 12px; font-weight: bold; color: #3a2f9c; width: 35%; }
            </style>
        </head>
        <body>
        <div class="kartka">

            <!-- Nagłówek: sprzedawca / nabywca / daty -->
            <table>
                <tr>
                    <th style="width:42%">SPRZEDAWCA – ROLNIK RYCZAŁTOWY</th>
                    <th style="width:38%">NABYWCA</th>
                    <th>Data wystawienia faktury:</th>
                </tr>
                <tr>
                    <td rowspan="4">
                        <span class="etykieta">Imię i nazwisko:</span>
                        <span class="wartosc"><xsl:value-of select="sprzedawca/nazwa"/></span><br/>
                        <span class="etykieta">Adres:</span>
                        <span class="wartosc"><xsl:value-of select="sprzedawca/adres"/></span><br/>
                        <span class="etykieta">NIP lub PESEL:</span>
                        <span class="wartosc"><xsl:value-of select="sprzedawca/nip"/></span>
                        <div class="naglowek" style="margin:6px -6px; font-size:11px;">
                            DOKUMENT STWIERDZAJĄCY TOŻSAMOŚĆ
                        </div>
                        <span class="etykieta">Dowód osobisty / inny:</span>
                        <span class="wartosc"><xsl:value-of select="sprzedawca/dokument/rodzaj"/></span><br/>
                        <span class="etykieta">Seria:</span>
                        <span class="wartosc"><xsl:value-of select="sprzedawca/dokument/seria"/></span>&#160;
                        <span class="etykieta">Nr:</span>
                        <span class="wartosc"><xsl:value-of select="sprzedawca/dokument/nr"/></span>&#160;
                        <span class="etykieta">Wydany dnia:</span>
                        <span class="wartosc"><xsl:value-of select="sprzedawca/dokument/wydanyDnia"/></span><br/>
                        <span class="etykieta">przez:</span>
                        <span class="wartosc"><xsl:value-of select="sprzedawca/dokument/przez"/></span>
                    </td>
                    <td rowspan="3">
                        <span class="etykieta">Firma:</span>
                        <span class="wartosc"><xsl:value-of select="nabywca/firma"/></span><br/><br/>
                        <span class="etykieta">Adres:</span>
                        <span class="wartosc"><xsl:value-of select="nabywca/adres"/></span><br/><br/>
                        <span class="etykieta">NIP:</span>
                        <span class="wartosc"><xsl:value-of select="nabywca/nip"/></span>
                    </td>
                    <td class="wartosc" style="text-align:center"><xsl:value-of select="dataWystawienia"/> r.</td>
                </tr>
                <tr>
                    <td class="naglowek" style="height:1px">Data dokonania zakupu:</td>
                </tr>
                <tr>
                    <td class="wartosc" style="text-align:center"><xsl:value-of select="dataZakupu"/> r.</td>
                </tr>
                <tr>
                    <td colspan="2" class="tytul">
                        <h1>FAKTURA VAT RR &#160; Nr <span class="wartosc"><xsl:value-of select="numer"/></span></h1>
                        <span>ORYGINAŁ</span>
                    </td>
                </tr>
            </table>


            <!-- Tabela produktów - generowana dynamicznie -->
            <table class="produkty" style="margin-top:6px">
                <tr>
                    <th rowspan="2" style="width:30px">Lp.</th>
                    <th rowspan="2">Nazwa zakupionych produktów rolnych</th>
                    <th rowspan="2">Oznaczenie (opis) klasy lub jakości produktów</th>
                    <th rowspan="2">Ilość</th>
                    <th rowspan="2">Symb. J.m.</th>
                    <th colspan="2">Cena jednostk. bez kwoty zryczałtowanego zwrotu podatku</th>
                    <th colspan="2">Wartość bez kwoty zryczałtowanego zwrotu podatku</th>
                    <th rowspan="2" style="width:60px">Stawka zryczałt. zwrotu podatku %</th>
                </tr>
                <tr>
                    <th>zł</th><th>gr</th><th>zł</th><th>gr</th>
                </tr>
                <xsl:for-each select="produkty/produkt">
                    <tr>
                        <td class="num"><xsl:value-of select="position()"/>.</td>
                        <td><xsl:value-of select="nazwa"/></td>
                        <td style="text-align:center"><xsl:value-of select="klasa"/></td>
                        <td class="num"><xsl:value-of select="format-number(ilosc, '# ##0,###', 'pl')"/></td>
                        <td style="text-align:center"><xsl:value-of select="jm"/></td>
                        <xsl:call-template name="zlGr">
                            <xsl:with-param name="kwota" select="cena"/>
                        </xsl:call-template>
                        <xsl:call-template name="zlGr">
                            <xsl:with-param name="kwota" select="round(ilosc * cena * 100) div 100"/>
                        </xsl:call-template>
                        <td style="text-align:center"><xsl:value-of select="$stawka"/></td>
                    </tr>
                </xsl:for-each>
            </table>

            <!-- Podsumowanie -->
            <table style="margin-top:-1px">
                <tr>
                    <td rowspan="7" style="width:45%; border:none; padding-top:12px; font-size:14px">
                        <p><span class="etykieta">Należność ogółem:</span>
                           <span class="wartosc">
                               <xsl:value-of select="format-number(floor(round($naleznosc*100) div 100), '# ##0', 'pl')"/> zł
                               <xsl:value-of select="format-number(round($naleznosc*100) mod 100, '00', 'pl')"/> gr
                           </span></p>
                        <p><span class="etykieta">Do przelania w terminie:</span>
                           <span class="wartosc"><xsl:value-of select="terminPlatnosci"/></span>
                           <span class="etykieta"> na rachunek rolnika ryczałtowego</span></p>
                        <p><span class="etykieta">w Banku:</span>
                           <span class="wartosc"><xsl:value-of select="sprzedawca/bank"/></span></p>
                        <p><span class="etykieta">Nr konta:</span>
                           <span class="wartosc"><xsl:value-of select="sprzedawca/konto"/></span></p>
                    </td>
                </tr>
                <tr class="podsumowanie">
                    <td class="etykieta">Wartość zakupionych produktów rolnych bez kwoty zryczałtowanego zwrotu podatku</td>
                    <xsl:call-template name="zlGr"><xsl:with-param name="kwota" select="$wartoscNetto"/></xsl:call-template>
                    <td rowspan="2" style="text-align:center; vertical-align:middle; font-size:18px; width:60px">
                        <xsl:value-of select="$stawka"/>%
                    </td>
                </tr>
                <tr class="podsumowanie">
                    <td class="etykieta">Kwota zryczałtowanego zwrotu podatku od wartości zakupionych produktów rolnych</td>
                    <xsl:call-template name="zlGr"><xsl:with-param name="kwota" select="$kwotaZwrotu"/></xsl:call-template>
                </tr>
                <tr class="podsumowanie">
                    <td class="etykieta">Wartość zakupionych produktów rolnych wraz z kwotą zryczałtowanego zwrotu podatku</td>
                    <xsl:call-template name="zlGr"><xsl:with-param name="kwota" select="$wartoscBrutto"/></xsl:call-template>
                    <td></td>
                </tr>
                <tr class="podsumowanie">
                    <td class="etykieta">Wartość produktów rolnych, za które nie przysługuje zwrot zryczałtowanego podatku</td>
                    <xsl:call-template name="zlGr"><xsl:with-param name="kwota" select="0"/></xsl:call-template>
                    <td style="text-align:center; font-size:18px">X</td>
                </tr>
                <tr class="podsumowanie">
                    <td class="etykieta">Kwota wpłaty na fundusz(e) promocji produktów rolno-spożywczych<br/>
                        <span style="font-weight:normal">Fundusz promocji: <xsl:value-of select="funduszPromocji/@nazwa"/></span></td>
                    <xsl:call-template name="zlGr"><xsl:with-param name="kwota" select="$fundusz"/></xsl:call-template>
                    <td></td>
                </tr>
                <tr class="razem">
                    <td class="naglowek">KWOTA NALEŻNOŚCI OGÓŁEM:</td>
                    <xsl:call-template name="zlGr"><xsl:with-param name="kwota" select="$naleznosc"/></xsl:call-template>
                    <td style="border:none"></td>
                </tr>
            </table>

            <!-- Stopka -->
            <div class="dol">
                <div class="oswiadczenie">
                    Oświadczam, że jestem rolnikiem ryczałtowym zwolnionym od podatku od towarów i usług
                    na podst. art. 43 ust. 1 pkt 3 ustawy o podatku od towarów i usług.
                </div>
                <div class="podpis">imię, nazwisko i podpis osoby uprawnionej (upoważnionej)<br/>do odbioru faktury i złożenia oświadczenia</div>
                <div class="podpis">imię, nazwisko i podpis osoby uprawnionej (upoważnionej)<br/>do wystawienia faktury</div>
            </div>
        </div>
        </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
