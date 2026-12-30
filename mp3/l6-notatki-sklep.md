# L6 — Notatki z konfiguracji sklepu WooCommerce (Bud-Spec Sklep)

## 1. Konfiguracja sklepu (L6 G1–G5)

Sklep został uruchomiony na lokalnym środowisku Docker Compose (`mariadb:10.11` + `wordpress:latest`, port `8080`) na WordPressie `7.2` z wtyczką **WooCommerce `11.4.2`** oraz własnym motywem blokowym **Bud-Spec (`0.1.3`)**.

- **Ustawienia podstawowe:** kraj sprzedaży i wysyłki: Polska (`PL`), waluta: `PLN` (`zł`, po prawej ze spacją), bezpośrednie odnośniki ustawione na nazwę wpisu (`/%postname%/`).
- **Stawki VAT (ceny brutto B2C):** włączono obliczanie podatków, ceny wprowadzane i wyświetlane z podatkiem (brutto), a sumy podatków w podsumowaniu są rozbite na osobne pozycje (`VAT 23%`, `VAT 8%`, `VAT 5%`).
- **Kategorie produktów (3):**
  1. `Narzędzia i materiały`
  2. `Odzież i BHP`
  3. `Poradniki i usługi`

### Katalog produktów (4 proste + 2 wariantowe)

| Lp. | Produkt | Typ | Kategoria | SKU | Cena brutto | Klasa VAT |
|---|---|---|---|---|---:|---|
| 1 | Farba lateksowa biała 10L | Prosty | Narzędzia i materiały | `BS-MAT-001` | 149,00 zł | 23% (standardowa) |
| 2 | Poziomica aluminiowa 120 cm | Prosty | Narzędzia i materiały | `BS-NAR-002` | 89,00 zł (promocja: 69,00 zł) | 23% (standardowa) |
| 3 | Apteczka budowlana BHP (wyroby medyczne) | Prosty | Odzież i BHP | `BS-BHP-003` | 120,00 zł | 8% (`Stawka 8%`) |
| 4 | Poradnik: Remont mieszkania krok po kroku (książka) | Prosty | Poradniki i usługi | `BS-POR-004` | 49,00 zł | 5% (`Stawka 5%`) |
| 5 | Koszulka robocza Bud-Spec | Wariantowy (6 wariantów: S/M/L × Granatowy/Szary) | Odzież i BHP | `BS-KOSZ-S-GR` – `BS-KOSZ-L-SZ` | 69,00–79,00 zł | 23% (standardowa) |
| 6 | Rękawice robocze ochronne | Wariantowy (3 warianty: M/L/XL) | Odzież i BHP | `BS-REK-M` – `BS-REK-XL` | 29,00–35,00 zł | 23% (standardowa) |

Wszystkie produkty mają ustawione zarządzanie stanem magazynowym (w wariantowych osobno dla każdego wariantu) oraz zdjęcia z legalnych źródeł (Openverse / Unsplash — wykaz w `licencja.md`) z wypełnionymi opisami alternatywnymi (`alt`).

- **Wysyłka (strefa „Polska”):**
  - `Kurier` — stawka opodatkowana 23% VAT (`15,99 zł` netto / `19,67 zł` brutto),
  - `Odbiór osobisty` — `0,00 zł` (punkt odbioru Bud-Spec),
  - `Darmowa wysyłka` — od kwoty zamówienia `200,00 zł`.
- **Płatności testowe:** `Za pobraniem` (COD) oraz `Przelew bankowy` (z fikcyjnymi danymi i adnotacją edukacyjną, bez prawdziwych bramek i kart).
- **Strony prawne:** utworzono strony `Regulamin` (`/regulamin/`), `Polityka prywatności` (`/polityka-prywatnosci/`) oraz `Prawo odstąpienia od umowy` (`/odstapienie-od-umowy/`, z wzorem formularza). Linki zostały podpięte w stopce motywu (`wp-content/themes/budspec/parts/footer.html`) oraz w ustawieniach WordPressa i WooCommerce.
- **Zrzuty ścieżki zakupu:** `screenshots/mp3/l6-koszyk.png`, `screenshots/mp3/l6-checkout.png`, `screenshots/mp3/l6-potwierdzenie-zamowienia.png`.

---

## 2. Kupon rabatowy, promocja i dyrektywa Omnibus (L6 B1)

- **Kupon rabatowy:** utworzono kod `REMONT10` — rabat `-10%` ograniczony tylko do kategorii `Narzędzia i materiały`, z limitem `1` użycia na użytkownika.
- **Cena promocyjna:** dla produktu `Poziomica aluminiowa 120 cm` ustawiono cenę promocyjną `69,00 zł` (zamiast `89,00 zł`) z zaplanowaną datą zakończenia.
- **Obliczanie VAT po rabacie (dowód: `screenshots/mp3/l6-kupon-vat.png`):**
  - W koszyku z Poziomicą w promocji (`69,00 zł`, VAT 23%) oraz Apteczką (`120,00 zł`, VAT 8%) kupon `REMONT10` naliczył zniżkę `-6,90 zł` wyłącznie na Poziomicę (bo należy do objętej kuponem kategorii).
  - WooCommerce automatycznie przeliczył podatek VAT 23% od obniżonej ceny po rabacie (`15,29 zł` VAT 23% łącznie z kurierem), a VAT 8% dla Apteczki pozostał bez zmian (`8,89 zł`).
- **Dyrektywa Omnibus (najniższa cena z 30 dni):**
  - Czysty WooCommerce **nie wyświetla** automatycznie informacji o najniższej cenie z ostatnich 30 dni przed wprowadzeniem obniżki — przy cenie promocyjnej pokazuje jedynie przekreśloną cenę regularną i aktualną cenę promocyjną.
  - **Jak to rozwiązać:**
    1. Zainstalować gotową wtyczkę z repozytorium WordPress.org (np. *Omnibus — historia cen* / *Price History*), która zapisuje w bazie każdą zmianę ceny (`_price`) i automatycznie wyświetla najniższą cenę z 30 dni przy produktach w promocji, albo
    2. Dopisać prostą logikę w PHP (zapis historii cen z datą w polu meta produktu przez hook `woocommerce_update_product` i wyświetlenie komunikatu pod ceną za pomocą filtra `woocommerce_get_price_html`).

---

## 3. Porównanie WooCommerce vs PrestaShop 9 (L6 B2)

| Kryterium | WooCommerce | PrestaShop 9 |
|---|---|---|
| Architektura | Wtyczka e-commerce działająca wewnątrz WordPressa (PHP, hooki, bloki Gutenberga) | Samodzielna aplikacja sklepowa oparta na Symfony 6.4 LTS (min. PHP 8.1) |
| Środowisko lab | WordPress Playground (Blueprint) albo lokalny Docker Compose (WordPress + MariaDB) | GitHub Codespaces + Docker Compose (`prestashop:9.0` + MariaDB) |
| Warianty produktu | Produkt z wariantami (atrybuty + generowane warianty z osobnym SKU, ceną i stanem) | Kombinacje produktów wbudowane natywnie, lepiej znoszą bardzo duże katalogi |
| Motyw / checkout | Motywy blokowe (FSE) lub klasyczne; blokowy Koszyk i Zamówienie | Domyślny motyw Hummingbird (Bootstrap 5) z dedykowanym checkoutem sklepowym |
| API | REST API (`/wp-json/wc/v3/`) + publiczne Store API (`/wp-json/wc/store/v1/`) | Nowe Admin API oparte na API Platform (JSON-LD, JSON:API) + starsze Webservice |
| Rozszerzenia i koszty | Rdzeń darmowy (GPL); ogromna liczba wtyczek freemium, część w modelu subskrypcyjnym | Rdzeń darmowy (OSL 3.0); wiele potrzebnych modułów z Addons Marketplace jest płatnych |
| Treści / blog | Pełny, dojrzały CMS w standardzie (strony, wpisy, kategorie, edytor blokowy) | Podstawowe strony CMS; pełnoprawny blog wymaga dodatkowego modułu |
| Wymagania serwera | Niskie na start (zwykły hosting PHP + MariaDB/MySQL); przy dużym sklepie wymaga cache i optymalizacji bazy | Wyższe wymagania bazowe (Symfony, OPcache, pamięć RAM), ale lepsza skalowalność przy tysiącach produktów |

**Uzasadnienie wyboru platformy:**  
Małej firmie usługowej z blogiem (takiej jak Bud-Spec) polecam **WooCommerce**, ponieważ łączy rozbudowany CMS do prowadzenia strony firmowej i poradników z prostym w uruchomieniu sklepem w jednym panelu, przy minimalnym koszcie na start. Natomiast dla dużego sklepu z katalogiem ok. 5000 produktów lepszym wyborem będzie **PrestaShop 9**, ponieważ od podstaw powstał jako dedykowana platforma e-commerce (Symfony 6.4), natywnie radzi sobie z dużą liczbą kombinacji, stanów magazynowych i multistore bez narzutu typowego dla wtyczki do systemu blogowego.

---

## 4. Test dostępności checkoutu — WCAG 2.2 (L6 B3)

Ścieżkę zakupową (`/sklep/` → produkt → koszyk → `/zamowienie/`) przeszedłem klawiaturą (`Tab`, `Shift+Tab`, `Enter`, `Spacja`, strzałki). Po teście dopisałem poprawki CSS na końcu pliku `wp-content/themes/budspec/style.css` (wyraźny `:focus-visible` 3 px na polach, przyciskach i radio buttonach oraz kontrast i wysokość przycisków Koszyka i Zamówienia; zrzut: `screenshots/mp3/l6-checkout-fokus.png`).

### Znaleziska WCAG 2.2:
1. **WCAG 2.4.7 (Focus Visible):** kolejność przechodzenia `Tab`/`Shift+Tab` jest logiczna, ale domyślna ramka fokusu w blokowym checkoutcie WooCommerce na części kontrolek była słabo widoczna. Po dodaniu reguł `:focus-visible` w `style.css` fokus jest wyraźny m.in. na polach formularza, przycisku „Edytuj” oraz kartach wyboru dostawy i płatności.
2. **WCAG 1.4.3 (Contrast Minimum):** po poprawce w `style.css` główny przycisk „Kupuję i płacę” (`#0a546e` z białym tekstem, hover `#8a3b00`) ma kontrast powyżej 7:1 (poziom AAA). Drobne szare dopiski w podsumowaniu zamówienia (np. rozbicie VAT pod kwotą końcową) mają niższy kontrast domyślny z arkuszy WooCommerce i przy produkcji warto je przyciemnić do `#1a1a1a`.
3. **WCAG 2.5.8 (Target Size Minimum):** główny przycisk zamówienia po poprawce CSS ma `min-height: 44px` (ponad wymagane minimum `24×24 px`), podobnie linki nawigacji i checkboxy w motywie Bud-Spec (`min-width/min-height: 24px`). Mniejsze kontrolki generowane przez WooCommerce (np. krzyżyk usuwania kuponu `×` w pigułce kuponu) mają mniejszy obszar kliknięcia i w przyszłości warto zwiększyć ich padding.
4. **WCAG 3.3.1 / 3.3.2 (Error Identification / Labels or Instructions):** pola formularza zamówienia mają czytelne etykiety, a przy próbie wysłania pustych pól wymaganych blokowy checkout WooCommerce blokuje wysyłkę i podświetla brakujące pola komunikatami walidacji przy odpowiednich polach.
