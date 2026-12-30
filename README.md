# Karta MP1

**Firma:** Bud-Spec Usługi Budowlane  
**Branża:** Usługi budowlano-remontowe
**Oferta:** Remonty mieszkań, prace instalacyjne.  
**Grupa docelowa:** Właściciele mieszkań/domów w trakcie remontu oraz deweloperzy potrzebujący podwykonawców do konkretnych prac.

## Persony

**Klient indywidualny**
* **Cel:** Znalezienie ekipy remontowej do wykończenia mieszkania.
* **Problem:** Szuka firmy, która szybko odpowie na zapytanie o wycenę.
* **Urządzenie:** Smartfon w drodze do pracy, laptop.
* **Oczekiwana akcja:** Wypełnienie formularza kontaktowego "Poproś o wycenę".

**Inwestor**
* **Cel:** Sprawdzenie, czy firma ma doświadczenie w większych projektach.
* **Problem:** Potrzebuje konkretnych informacji o zakresie usług i terminach realizacji.
* **Urządzenie:** Laptop (szczegółowe przeglądanie galerii zdjęć i zakresu usług w czasie pracy).
* **Oczekiwana akcja:** Przejście do sekcji "Nasze Realizacje" / bezpośredni kontakt telefoniczny.

## Mapa

1. **Strona główna** (podsumowanie usług i najważniejsze zdjęcia)
2. **Nasze usługi** (podstrona z listą prac: remonty, wykończenia, instalacje)
3. **Realizacje** (galeria zdjęć z poprzednich prac)
4. **O nas** (informacje o ekipie i doświadczeniu)
5. **Kontakt** (formularz, mapa, numer telefonu)
6. **Polityka prywatności** (wymóg prawny)

## Uzasadnienie wyboru CMS

Wybór WordPress self-hosted:
1. **Kontrola i własność:** W przeciwieństwie do rozwiązań online (np. Wix), instalując WordPressa na własnym hostingu, mam pełną kontrolę nad plikami i danymi firmy, co jest ważne przy budowaniu profesjonalnego wizerunku.
2. **Rozbudowa i SEO:** WordPress posiada ogromną bazę wtyczek wspierających pozycjonowanie (SEO).
3. **Analiza rynku:** Według danych W3Techs, WordPress dominuje na rynku, co zapewnia łatwość w znalezieniu specjalistów, jeśli firma zdecyduje się na rozbudowę strony.

## L3 WebAIM: Contrast Chcker:

Tekst - Tło: 17.4:1 [https://webaim.org/resources/contrastchecker/?fcolor=1A1A1A&bcolor=FFFFFF]
Odnośnik - Tło: 7.34:1 [https://webaim.org/resources/contrastchecker/?fcolor=0B5D7A&bcolor=FFFFFF]
Przycisk (Tekst - Tło): 7.34:1 [https://webaim.org/resources/contrastchecker/?fcolor=FFFFFF&bcolor=0B5D7A]
Akcent - Tło: 7.75:1 [https://webaim.org/resources/contrastchecker/?fcolor=8A3B00&bcolor=FFFFFF]


## L3 B1

WCAG 3.3.8 (Accessible Authentication — Minimum): Formularz nie stosuje testów poznawczych (takich jak obrazkowe CAPTCHA z przepisywaniem znaków), umożliwia swobodne wklejanie danych ze schowka oraz wspiera autouzupełnianie przeglądarki dzięki atrybutom autocomplete:name i autocomplete:email.
WCAG 2.5.8 (Target Size — Minimum): Wszystkie elementy interaktywne formularza (pola tekstowe, checkbox zgody RODO ostylowany w CSS na min-width: 24px; min-height: 24px oraz przycisk wysyłania) mają obszar dotykowy równy lub większy niż minimalne 24x24.

## L3 B2 - Preferencje użytkownika i skip link

* Dodano w CSS obsługę `prefers-reduced-motion` (wyłączenie animacji), `forced-colors` (ramka przycisków w trybie wysokiego kontrastu) oraz widoczny po Tab link „Przejdź do treści” (`.skip-link:focus`).
* Zrzut z testu emulacji w DevTools: `L3 B2/Forced_colors.png`.

## L3 G3 - Audyt dostępności (Lighthouse i WAVE)

Raporty przed i po poprawkach (PDF/PNG) znajdują się w katalogu `L3 G3/`. Naprawiono:
* **WCAG 1.1.1 / 1.3.1:** jeden nagłówek H1 na stronie, poprawna kolejność nagłówków.
* **WCAG 1.4.3:** poprawiony kontrast kolorów i nakładki na zdjęciu (> 7:1).

## L3 G4 - Prawo i licencje

* Dodano stronę Polityka prywatności (link w stopce i formularzu).
* Czcionka Advent Pro jest hostowana lokalnie w WordPressie (zgodnie z RODO).
* Lista źródeł i licencji: licencja.md.

## Użycie AI

Narzędzie: **Gemini**. Zakres użycia:
* **`docker-compose.yml`:** Pomoc w naprawie konfiguracji dla Codespaces (domyślne instrukcje powodowały przekierowanie na `localhost` i utratę danych).
* **Planowanie strony:** Pomoc w rozpisaniu kolejności zadań i dopasowaniu treści do wymogów MP1.
* **Poprawki CSS:** Pomoc w poprawie kodu CSS dla dostępności, fokusu i widoku mobilnego (375 px).
* **Polityka prywatności:** Pomoc w napisaniu treści polityki prywatności pod fikcyjną firmę.


---

# Mini projekt 2 (MP2) - Motyw blokowy (L4) i motyw potomny (L5)

## Decyzje projektowe
W MP2 zrobiłem oba motywy dla firmy Bud-Spec Usługi Budowlane:
- Motyw blokowy (`wp-content/themes/budspec`, L4) - zbudowany od zera z `theme.json` na bazie kolorów i fontów z L3, z własnymi szablonami HTML, wzorcami PHP i wariantem ciemnym. Motyw wyeksportowałem przez Create Block Theme do `export/budspec.zip` i sprawdziłem w WordPress Playground.
- Motyw potomny (`wp-content/themes/mf-child`, L5) - oparty na motywie rodzica `twentytwentyone`, bez ruszania plików rodzica.

Do końcowego widoku strony wybrałem motyw potomny `mf-child`, bo daje bezpośrednią kontrolę w PHP (hooki, własny szablon strony i dynamiczny blok pobierający dane z WordPressa).

## Struktura plików
- `wp-content/themes/budspec/` - `style.css`, `theme.json`, części szablonu w `parts/` (`header.html`, `footer.html`), szablony w `templates/` (`index.html`, `single.html`, `page.html`, `archive.html`, `404.html`, `front-page.html`), wzorce w `patterns/` (`hero-cta.php`, `uslugi.php`, `opinie.php`) oraz tryb ciemny w `styles/ciemny.json`.
- `wp-content/themes/mf-child/` - `style.css`, `functions.php`, `page-o-nas.php` i katalog bloku `blocks/info-firmy/` (`block.json`, `index.js`, `index.asset.php`, `render.php`).
- `export/budspec.zip` - paczka ZIP wyeksportowana z Create Block Theme.

## Hierarchia szablonów (sprawdzone w WordPressie)
W motywie blokowym `budspec` (L4):
- Strona główna (`/`) - `templates/front-page.html`
- Strony (np. `/o-nas/`, `/kontakt/`) - `templates/page.html`
- Pojedynczy wpis - `templates/single.html`
- Lista wpisów (`/aktualnosci/`) - `templates/index.html`
- Archiwum kategorii (`/category/porady/`) - `templates/archive.html`
- Błąd 404 - `templates/404.html`

W motywie potomnym `mf-child` (L5):
- Strona „O nas” (`/o-nas/`) - `page-o-nas.php` z motywu potomnego (nadpisuje rodzica)
- Strona główna i pozostałe strony - `page.php` z rodzica (`twentytwentyone`)
- Pojedynczy wpis, lista wpisów, archiwum i 404 - odpowiednio `single.php`, `index.php`, `archive.php`, `404.php` z rodzica

## Użyte hooki w `mf-child/functions.php`
- `wp_enqueue_scripts` (`mf_child_enqueue_styles`) - podpięcie `style.css` motywu potomnego po arkuszu rodzica `twenty-twenty-one-style`.
- `after_setup_theme` (`mf_child_setup`) - załadowanie domeny tłumaczeń `mf-child`.
- `excerpt_length` (`mf_excerpt_length`) - skrócenie zajawki wpisów do 25 słów.
- `the_content` (`mf_add_note`) - dodanie notki z zaproszeniem do kontaktu pod treścią pojedynczego wpisu.
- `init` (`mf_register_block_styles`, `mf_register_custom_blocks`) - rejestracja stylów bloków `mf-cien` („Z cieniem” dla `core/button`) i `mf-karta` („Karta” dla `core/group`) oraz bloku `mf-child/info-firmy`.
- `enqueue_block_editor_assets` (`mf_enqueue_editor_ssr`) - załadowanie skryptu `wp-server-side-render` w edytorze bloków.

## Dlaczego blok `mf-child/info-firmy` jest dynamiczny?
Blok statyczny zapisuje gotowy HTML bezpośrednio w treści strony w bazie danych, więc przy zmianie numeru telefonu albo nazwy firmy trzeba by było ręcznie poprawiać każde miejsce, gdzie został wstawiony. Blok dynamiczny (`save` zwraca `null`, a HTML generuje `render.php`) pobiera dane na żywo z WordPressa (`get_bloginfo('name')`, `get_option('mf_telefon')`) z escapingiem `esc_html` i `esc_url`. Dzięki temu jedna zmiana danych aktualizuje blok jednocześnie na stronie „O nas” i w stopce.

## Dostępność i licencje
- Paleta jasna (`#ffffff`, `#1a1a1a`, `#0b5d7a`, `#8a3b00`), wariant ciemny (`#121212`, `#f2f2f2`, `#7cc4e0`, `#f4a261`) oraz style bloków `mf-cien` i `mf-karta` mają kontrast powyżej 7:1 (spełniają WCAG 2.2 AA i AAA).
- Zachowane zostały reguły `:focus-visible`, `prefers-reduced-motion` oraz `forced-colors`.
- Licencje: WordPress, Twenty Twenty-One oraz oba własne motywy są na GPLv2+. Czcionka Advent Pro (SIL OFL) jest hostowana lokalnie (zgodnie z RODO), a licencje zdjęć opisane są w pliku `licencja.md`.

## Zrzuty ekranu MP2
- `screenshots/mp2/l4-glowna-wzorce.png` - strona główna z wzorcami (L4)
- `screenshots/mp2/l4-tryb-ciemny.png` - wariant stylu ciemnego (L4)
- `screenshots/mp2/mp2-glowna.png` - strona główna na motywie potomnym (L5)
- `screenshots/mp2/mp2-o-nas.png` - strona „O nas” z szablonem `page-o-nas.php` i blokiem dynamicznym (L5)
- `screenshots/mp2/mp2-styl-bloku.png` - style bloków „Karta” i „Z cieniem” w edytorze (L5)
- `screenshots/mp2/mp2-mobile.png` - widok mobilny (L5)

## Użycie AI (MP2)
- Narzędzie: Gemini.
- Do czego użyte: pomoc w napisaniu plików `theme.json`, szablonów HTML, wzorców PHP, `functions.php`, plików bloku dynamicznego oraz wyłapaniu błędów składniowych / codespace / php, uporządkowanie readme

---

# Mini projekt 3 (MP3) — Sklep WooCommerce, hardening i audyt bezpieczeństwa

## Środowisko i założenia
Sklep firmy **Bud-Spec Usługi Budowlane** został zbudowany na bazie lokalnego środowiska Docker Compose (`docker-compose.yml`: `mariadb:10.11` + `wordpress:latest` na porcie `8080`) z WordPressem `7.2`, wtyczką **WooCommerce `11.4.2`** oraz własnym motywem blokowym **Bud-Spec (`0.1.3`)** z MP2.

## L6 — Sklep internetowy WooCommerce
Pełna dokumentacja znajduje się w pliku `mp3/l6-notatki-sklep.md`.
- **Katalog i VAT:** 3 kategorie (`Narzędzia i materiały`, `Odzież i BHP`, `Poradniki i usługi`), 6 produktów (4 proste i 2 wariantowe: koszulka w 6 wariantach oraz rękawice w 3 wariantach z osobnymi SKU, cenami i stanami magazynu), ceny brutto w PLN oraz polskie stawki VAT `23%`, `8%` i `5%` rozbite na pozycje.
- **Wysyłka i płatności:** strefa `Polska` z metodami Kurier (`19,67 zł` brutto), Odbiór osobisty (`0 zł`) i Darmowa wysyłka (od `200 zł`); płatności testowe: Za pobraniem i Przelew bankowy (z opisem edukacyjnym).
- **Strony prawne:** Regulamin, Polityka prywatności i Prawo odstąpienia od umowy (z wzorem formularza) — podpięte w stopce (`wp-content/themes/budspec/parts/footer.html`) i w ustawieniach sklepu.
- **Rozszerzenia (B1–B3):** kupon `REMONT10` (-10% na `Narzędzia i materiały`, limit 1 na klienta) + cena promocyjna z datą zakończenia i analiza dyrektywy Omnibus; tabela porównawcza WooCommerce vs PrestaShop 9 z uzasadnieniem wyboru; test dostępności checkoutu klawiaturą (WCAG 2.2) i poprawki `:focus-visible` oraz kontrastu w `wp-content/themes/budspec/style.css`.

## L7 — Hardening CMS
Pełna dokumentacja znajduje się w pliku `mp3/l7-hardening.md`.
- **Inwentaryzacja i aktualizacje:** usunięto zbędne wtyczki i motywy (został zapasowy `Twenty Twenty-Five`), spisano wersje i ustawienia auto-update wszystkich komponentów (w tym `WooCommerce 11.4.2`, `Two-Factor 0.17.0`, `Limit Login Attempts Reloaded 3.4.14`, `Complianz 7.5.10`).
- **Konta, role, 2FA i limit logowań:** utworzono role `Kierownik sklepu`, `Redaktor` oraz 2 konta klientów; włączono 2FA TOTP (`Two-Factor`) oraz blokadę po 3 błędnych próbach (`Limit Login Attempts Reloaded`).
- **Konfiguracja i uprawnienia:** utwardzono `wp-config.php` (`DISALLOW_FILE_EDIT`, `WP_AUTO_UPDATE_CORE`, `WP_DEBUG = false`, nowe klucze/sole), dodano reguły w głównym `.htaccess` (blokada `wp-config.php`, `xmlrpc.php`, `Options -Indexes`) i `wp-content/uploads/.htaccess` (blokada PHP), ustawiono uprawnienia `755 / 644 / 640` (zweryfikowane `403 Forbidden` przez `curl`).
- **Kopia 3-2-1 i `mu-plugin`:** opisano plan kopii 3-2-1 i wykonano test odtworzenia na czystej instancji Docker na porcie `8081` (zmierzone RTO: `58 s`, realistycznie 3–5 min); dodano `wp-content/mu-plugins/mf-hardening.php` (ukrycie znacznika generatora, ujednolicenie błędu logowania oraz ograniczenie `/wp-json/wp/v2/users`).

## L8 — Audyt bezpieczeństwa, OWASP i RODO
Pełny raport z audytu znajduje się w plikach `mp3/raport-audytu.html` oraz **`mp3/raport-audytu.pdf`**.
- **Skan automatyczny WPScan:** przeprowadzono skan własnego sklepu z tokenem WPScan DB API (`mp3/wpscan-raport.txt`) — 0 znanych podatności wtyczek/motywów, 0 kopii konfiguracji i zrzutów baz; wyniki informacyjne (enumeracja użytkowników, `readme.html`, `wp-cron.php`, nagłówki wersji) zweryfikowano ręcznie i opisano w raporcie.
- **Nagłówki bezpieczeństwa i CSP (G2, B2, B3):** włączono `mod_headers`, dodano nagłówki `Strict-Transport-Security` (warunkowo dla HTTPS), `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `X-Frame-Options: SAMEORIGIN`, `Permissions-Policy` oraz przełączono z `CSP-Report-Only` do egzekwującego `Content-Security-Policy` (`mp3/naglowki-przed.txt`, `mp3/naglowki-po.txt`). Skan na `securityheaders.com` zakończył się oceną **A** (`screenshots/mp3/l8-securityheaders.png`).
- **Test kontroli dostępu OWASP A01 i przegląd OWASP Top 10 (B1, G3):** na dwóch kontach klientów (`klient_a` i `klient_b`) potwierdzono brak dostępu do cudzego zamówienia (`Nieprawidłowe zamówienie.`), `/wp-admin/` i `/wp-json/wc/v3/orders` (`401`), zablokowano `/wp-json/wp/v2/users` dla nie-administratorów w `wp-content/mu-plugins/mf-hardening.php` oraz zweryfikowano odporność wyszukiwarki na XSS.
- **RODO i licencje (G3):** wdrożono baner cookies (`Complianz 7.5.10`) blokujący opcjonalne skrypty przed zgodą, zweryfikowano eksport danych osobowych klienta (`Narzędzia → Eksportuj dane osobowe`), sporządzono listę dostawców (DPA) i szkic rejestru czynności przetwarzania (art. 30 RODO) w raporcie audytu oraz zaktualizowano `licencja.md`.

## Zrzuty ekranu MP3 (L6–L8)
- `screenshots/mp3/l6-koszyk.png` – koszyk
- `screenshots/mp3/l6-checkout.png` – formularz zamówienia z rozbiciem VAT
- `screenshots/mp3/l6-potwierdzenie-zamowienia.png` – potwierdzenie zamówienia testowego
- `screenshots/mp3/l6-kupon-vat.png` – kupon `REMONT10`, cena promocyjna i przeliczenie VAT
- `screenshots/mp3/l6-checkout-fokus.png` – widoczny fokus po poprawkach CSS (WCAG 2.2)
- `screenshots/mp3/l7-2fa-aktywne.png` – aktywne uwierzytelnianie 2FA (TOTP + kody zapasowe)
- `screenshots/mp3/l7-limit-logowan.png` – blokada logowania po błędnych próbach
- `screenshots/mp3/l7-htaccess-403.png` – weryfikacja `403 Forbidden` przez `curl`
- `screenshots/mp3/l7-odtworzenie-kopii.png` – sklep odtworzony z kopii zapasowej na porcie `8081`
- `screenshots/mp3/l8-naglowki-przed.png` – nagłówki HTTP przed wdrożeniem
- `screenshots/mp3/l8-naglowki-po.png` – nagłówki HTTP po wdrożeniu (z egzekwującym CSP)
- `screenshots/mp3/l8-securityheaders.png` – wynik skanu na `securityheaders.com` (ocena A)
- `screenshots/mp3/l8-a01-cudze-zamowienie.png` – test A01 (odmowa dostępu do cudzego zamówienia)
- `screenshots/mp3/l8-baner-cookies.png` – baner zgód cookies (Complianz / RODO)
- `screenshots/mp3/l8-rodo-eksport.png` i `screenshots/mp3/l8-rodo-eksport2.png` – wygenerowany eksport danych osobowych klienta

## Użycie AI (MP3)
- **Narzędzie:** Gemini.
- **Do czego użyte:** pomoc w doborze reguł CSS pod WCAG 2.2, sprawdzenie poprawności reguł `.htaccess`, polityki CSP i `mu-plugin`, pomoc przy szkielecie raportu audytu HTML oraz końcowy audyt spójności i uporządkowanie dokumentacji (`l6-notatki-sklep.md`, `l7-hardening.md`, `raport-audytu.html`, `licencja.md`, `README.md`).
- **Co wykonałem i sprawdziłem ręcznie:** całą konfigurację WordPressa i WooCommerce w panelu (katalog, produkty wariantowe, VAT, wysyłkę, płatności, strony prawne, kupon), instalację i konfigurację wtyczek bezpieczeństwa i RODO (`Two-Factor`, `Limit Login Attempts Reloaded`, `Complianz`), edycję `wp-config.php` i `.htaccess`, wykonanie i test odtworzenia kopii zapasowej na porcie `8081`, uruchomienie skanów WPScan i `securityheaders.com`, testy A01/XSS/eksportu RODO oraz weryfikację wszystkich zrzutów i efektów w przeglądarce i terminalu.
