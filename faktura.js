// ===== Faktura VAT RR - dynamiczne przeliczanie, dodawanie i usuwanie pozycji =====
(function () {

    function init() {
        var tbody = document.getElementById('pozycje');

        // "1234.5" lub "1234,5" -> liczba
        function liczba(el) {
            var n = parseFloat(String(el.value).replace(',', '.'));
            return isNaN(n) ? 0 : n;
        }

        // 1234.5 -> "1 234,50 zł"
        function zl(n) {
            return n.toLocaleString('pl-PL', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' zł';
        }

        function zaokraglij(n) {
            return Math.round(n * 100) / 100;
        }

        // Przelicza wartości wierszy, numerację Lp. i podsumowanie
        function przelicz() {
            var netto = 0;
            var wiersze = tbody.rows;

            for (var i = 0; i < wiersze.length; i++) {
                var tr = wiersze[i];
                tr.querySelector('.lp').textContent = (i + 1) + '.';
                var wartosc = zaokraglij(liczba(tr.querySelector('.ilosc')) * liczba(tr.querySelector('.cena')));
                tr.querySelector('.wartosc').textContent = zl(wartosc);
                netto += wartosc;
            }
            netto = zaokraglij(netto);

            var stawka = liczba(document.getElementById('stawka'));
            var zwrot = zaokraglij(netto * stawka / 100);
            var brutto = zaokraglij(netto + zwrot);
            var fundusz = liczba(document.getElementById('fundusz'));
            var naleznosc = zaokraglij(brutto - fundusz);

            document.getElementById('netto').textContent = zl(netto);
            document.getElementById('zwrot').textContent = zl(zwrot);
            document.getElementById('brutto').textContent = zl(brutto);
            document.getElementById('naleznosc').textContent = zl(naleznosc);
        }

        // Nowy, pusty wiersz tabeli
        function dodajWiersz() {
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="lp"></td>' +
                '<td><input class="nazwa" placeholder="Nazwa produktu"></td>' +
                '<td><input class="klasa"></td>' +
                '<td><input class="ilosc" type="number" min="0" step="any" value="1"></td>' +
                '<td><input class="jm" value="kg"></td>' +
                '<td><input class="cena" type="number" min="0" step="0.01" value="0"></td>' +
                '<td class="wartosc"></td>' +
                '<td class="bez-druku"><button type="button" class="usun" title="Usuń pozycję">✕</button></td>';
            tbody.appendChild(tr);
            przelicz();
            tr.querySelector('.nazwa').focus();
        }

        // Każda zmiana w dowolnym polu -> przeliczenie
        document.addEventListener('input', przelicz);

        // Usuwanie wiersza (jeden nasłuchiwacz dla wszystkich przycisków ✕)
        tbody.addEventListener('click', function (e) {
            var przycisk = e.target.closest('.usun');
            if (przycisk) {
                przycisk.closest('tr').remove();
                przelicz();
            }
        });

        document.getElementById('dodaj').addEventListener('click', dodajWiersz);
        document.getElementById('drukuj').addEventListener('click', function () { window.print(); });

        przelicz();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
