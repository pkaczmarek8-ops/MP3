# L7 — Hardening CMS (Bud-Spec Sklep)

## 1. Inwentaryzacja komponentów (L7 G1)

Nieużywane wtyczki domyślne (`Akismet Anti-spam`, `Hello Dolly`) oraz zbędne motywy zostały całkowicie usunięte z serwera (zamiast tylko wyłączone), ponieważ według danych Patchstack 91% podatności WordPressa dotyczy wtyczek, a pliki wyłączonej wtyczki nadal leżą na dysku. Został wyłącznie aktywny motyw `Bud-Spec` i jeden motyw zapasowy `Twenty Twenty-Five`.

| Komponent | Typ | Wersja | Źródło | Data ost. aktualizacji | Auto-update | Uzasadnienie (gdy brak) |
|---|---|---|---|---|---|---|
| WordPress | Core | `7.2` | wordpress.org | 2026-12-29 | Tak (minor) | — |
| Bud-Spec | Motyw aktywny | `0.1.3` | Własny (Git) | 2026-12-30 | Nie | Własny motyw rozwijany i wersjonowany w Git |
| Twenty Twenty-Five | Motyw zapasowy | `1.6` | wordpress.org | 2026-12-29 | Tak | — |
| WooCommerce | Wtyczka | `11.4.2` | wordpress.org | 2026-12-29 | Nie | Krytyczny moduł sklepu — aktualizowany ręcznie po kopii i teście |
| Two-Factor | Wtyczka | `0.17.0` | wordpress.org | 2026-12-30 | Tak | — |
| Limit Login Attempts Reloaded | Wtyczka | `3.4.14` | wordpress.org | 2026-12-30 | Tak | — |
| Complianz \| GDPR/CCPA Cookie Consent | Wtyczka | `7.5.10` | wordpress.org | 2026-12-30 | Tak | — |
| MF Hardening | MU-plugin | `1.0.0` | Własny (Git) | 2026-12-30 | Nie | Własny plik w `mu-plugins` wersjonowany w Git |

---

## 2. Macierz ról, 2FA i limit prób logowania (L7 G2)

Zastosowano zasadę najmniejszych uprawnień (least privilege): osobne konta dla redakcji bloga, obsługi sklepu i klientów testowych.

| Rola | Konto | Co może robić | Czego NIE może robić |
|---|---|---|---|
| Administrator | `admin` | Pełna konfiguracja WP, wtyczki, motywy, użytkownicy, ustawienia sklepu (chronione 2FA TOTP i limitem logowań; zmiana domyślnego loginu przed produkcją ujęta jako rekomendacja w raporcie L8) | — |
| Kierownik sklepu (Shop Manager) | `kierownik_sklepu` | Zarządzanie produktami, zamówieniami, kuponami, raportami WooCommerce | Instalacja/edycja wtyczek i motywów, zmiana ustawień systemowych WP, zarządzanie adminami |
| Redaktor (Editor) | `redaktor_blog` | Tworzenie, edycja i publikacja wpisów/stron (blog, aktualności) | Dostęp do zamówień/ustawień sklepu, wtyczek, motywów, użytkowników |
| Klient (Customer) | `klient_a`, `klient_b` | Składanie zamówień, podgląd własnych zamówień i edycja własnego adresu w `Moje konto` | Dostęp do `/wp-admin/`, podgląd cudzych zamówień, edycja jakichkolwiek treści |

- **2FA (TOTP):** włączono wtyczkę `Two-Factor` z aplikacją uwierzytelniającą TOTP oraz zapasowymi kodami jednorazowymi dla konta administratora (dowód: `screenshots/mp3/l7-2fa-aktywne.png` — bez widocznego kodu QR i klucza sekretnego).
- **Limit prób logowania:** włączono `Limit Login Attempts Reloaded` (`3` dozwolone próby, blokada na `15 min`). Przetestowano w oknie incognito na koncie `redaktor_blog` — po 3 błędnych próbach logowanie zostało zablokowane (dowód: `screenshots/mp3/l7-limit-logowan.png`).

---

## 3. Lista kontrolna hardeningu konfiguracji (L7 G3 i G4)

| Obszar | Co wykonano | Dowód / lokalizacja |
|---|---|---|
| Edytor plików w kokpicie | Ustawiono `define( 'DISALLOW_FILE_EDIT', true );` — edytor motywów/wtyczek zniknął z menu | `wp_data/wp-config.php` (poza Git) |
| Auto-aktualizacje core i tryb debug | Ustawiono `WP_AUTO_UPDATE_CORE = 'minor'`, `WP_DEBUG = false`, `WP_DEBUG_DISPLAY = false` | `wp_data/wp-config.php` |
| Klucze i sole sesji | Wygenerowano nowe 8 kluczy/soli (`api.wordpress.org/secret-key/1.1/salt/`), co automatycznie wylogowało wszystkie sesje | `wp_data/wp-config.php` (klucze niecommitowane) |
| `FORCE_SSL_ADMIN` | Włączane warunkowo tylko dla ruchu HTTPS w `docker-compose.yml` (`WORDPRESS_CONFIG_EXTRA`), żeby nie blokować lokalnego `http://localhost:8080` | `docker-compose.yml` |
| Główny `.htaccess` | Poza blokiem `# BEGIN WordPress` dodano blokadę `wp-config.php`, `xmlrpc.php` (`Require all denied`) oraz `Options -Indexes` | `wp_data/.htaccess` |
| Blokada PHP w `uploads` | Utworzono osobny `wp-content/uploads/.htaccess` blokujący wykonywanie `.php/.phtml/.phar/.php[0-9]` | `wp_data/wp-content/uploads/.htaccess` |
| Uprawnienia plików | Ustawiono katalogi `755`, pliki `644`, a `wp-config.php` na `640` (właściciel `www-data:www-data`) | `chmod` / `chown` w kontenerze |
| Test blokad (`curl`) | Wejście na `/wp-config.php`, `/xmlrpc.php` oraz `/wp-content/uploads/` zwraca `HTTP/1.1 403 Forbidden` | `screenshots/mp3/l7-htaccess-403.png` |

Zanonimizowany fragment konfiguracji dodanej w `wp-config.php`:
```php
define( 'DISALLOW_FILE_EDIT', true );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_DISPLAY', false );
// 8 nowych stałych AUTH_KEY..NONCE_SALT wygenerowanych z api.wordpress.org (ukryte)
```

---

## 4. Plan kopii zapasowych 3-2-1 i wynik testu odtworzenia (L7 B1)

- **Co archiwizujemy:** zrzut bazy MariaDB (`mariadb-dump`) + archiwum `wp-content` (wtyczki, motywy, uploady) + pliki konfiguracyjne (`docker-compose.yml`, `.htaccess`).
- **Jak często:** codziennie o 03:00 (baza) + co tydzień pełna kopia `wp-content` oraz każdorazowo przed aktualizacją WooCommerce/WordPressa.
- **Reguła 3-2-1:** 3 kopie (1: serwer lokalny `backup/`, 2: dysk zewnętrzny / lokalny dysk administratora, 3: chmura offsite — zaszyfrowane archiwum na prywatnym dysku w chmurze).
- **Retencja:** 7 ostatnich kopii dziennych, 4 tygodniowe, 3 miesięczne.
- **Odpowiedzialny:** administrator sklepu (`admin`).
- **Wykonana kopia (2026-12-30):** `backup/db-20261230-2034.sql` (1,4 MB) oraz `backup/wp-content-20261230-2034.tar.gz` (31 MB) — folder `backup/` jest ignorowany w `.gitignore`.
- **Wynik testu odtworzenia (czysta instancja Docker na porcie `8081`):**
  - **Data testu:** 2026-12-30
  - **Zmierzone RTO:** 58 s (przy gotowych poleceniach w terminalu; realistycznie w sytuacji awaryjnej ok. 3–5 min)
  - **RPO:** docelowo maks. 24 h przy kopii dobowej (w teście natychmiastowym ok. 0–2 min)
  - **Status:** Pozytywny — wszystkie 6 produktów, motyw i ekran logowania odtworzyły się poprawnie (dowód: `screenshots/mp3/l7-odtworzenie-kopii.png`). Po teście tymczasowa instancja została usunięta.

---

## 5. Ukrycie wersji i ogólny komunikat błędu logowania (L7 B2)

- Utworzono wtyczkę obowiązkową `wp-content/mu-plugins/mf-hardening.php` (wersjonowaną w Git i zamontowaną w `docker-compose.yml`), a na etapie L8 B1 rozszerzono ją dodatkowo o ograniczenie endpointu REST API `/wp-json/wp/v2/users` wyłącznie dla użytkowników z uprawnieniem `list_users`.
- **Sprawdzenie przed i po:**
  - Przed: `curl -s http://localhost:8080 | grep -i generator` zwracał znacznik `<meta name="generator" content="WordPress 7.2">` (obok tagu WooCommerce).
  - Po: znacznik generatora WordPressa zniknął ze źródła HTML i kanałów RSS, a próba logowania na nieistniejący login w `/wp-login.php` zwraca jednolity komunikat `Nieprawidłowe dane logowania.` (bez zdradzania, czy konto istnieje).
- **Dlaczego to tylko „security by obscurity”?**  
  Ukrycie znacznika generatora czy ujednolicenie błędu logowania jedynie utrudnia prosty rekonesans, ale nie usuwa żadnych podatności w kodzie. Narzędzia takie jak WPScan i tak potrafią ustalić wersję WordPressa np. po sumach kontrolnych plików statycznych (CSS/JS), pliku `readme.html` czy odpowiedziach API. Rzeczywistą ochroną są terminowe aktualizacje, 2FA, ograniczenie ról (least privilege), blokada wykonywania PHP w `uploads` i poprawne uprawnienia plików.
