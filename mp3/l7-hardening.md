# L7 — Hardening CMS (Bud-Spec Sklep)

## 1. Inwentaryzacja komponentów (L7 G1)

| Komponent | Typ | Wersja | Źródło | Data ost. aktualizacji | Auto-update | Uzasadnienie (gdy brak) |
|---|---|---|---|---|---|---|
| WordPress | Core | TODO | wordpress.org | TODO | Tak (minor) | — |
| Bud-Spec | Motyw aktywny | `0.1.3` | Własny (Git) | TODO | Nie | Własny motyw rozwijany i wersjonowany w Git |
| Twenty Twenty-Five | Motyw zapasowy | TODO | wordpress.org | TODO | Tak | — |
| WooCommerce | Wtyczka | TODO | wordpress.org | TODO | Nie | Krytyczny moduł sklepu — aktualizowany po kopii i teście |
| Two-Factor | Wtyczka | TODO | wordpress.org | TODO | Tak | — |
| Limit Login Attempts Reloaded | Wtyczka | TODO | wordpress.org | TODO | Tak | — |
| Complianz | Wtyczka | TODO | wordpress.org | TODO | Tak | — |
| MF Hardening | MU-plugin | `1.0` | Własny (Git) | TODO | Nie | Własny plik w `mu-plugins` wersjonowany w Git |

## 2. Macierz ról i uprawnień (L7 G2)

| Rola | Konto | Co może robić | Czego NIE może robić |
|---|---|---|---|
| Administrator | `budspec_admin` | Pełna konfiguracja WP, wtyczki, motywy, użytkownicy, ustawienia sklepu (chronione 2FA TOTP) | — |
| Kierownik sklepu (Shop Manager) | `kierownik_sklepu` | Zarządzanie produktami, zamówieniami, kuponami, raportami WooCommerce | Instalacja/edycja wtyczek i motywów, zmiana ustawień systemowych WP, zarządzanie adminami |
| Redaktor (Editor) | `redaktor_blog` | Tworzenie, edycja i publikacja wpisów/stron (blog, aktualności) | Dostęp do zamówień/ustawień sklepu, wtyczek, motywów, użytkowników |
| Klient (Customer) | `klient_a`, `klient_b` | Składanie zamówień, podgląd własnych zamówień i edycja własnego adresu w `Moje konto` | Dostęp do `/wp-admin/`, podgląd cudzych zamówień, edycja jakichkolwiek treści |

## 3. Plan kopii zapasowych 3-2-1 i wynik testu (L7 B1)

- **Co:** zrzut bazy MariaDB (`mariadb-dump`) + archiwum `wp-content` (wtyczki, motywy, uploady) + pliki konfiguracyjne (`docker-compose.yml`, `.htaccess`).
- **Jak często:** codziennie o 03:00 (baza) + co tydzień pełna kopia `wp-content` oraz przed każdą aktualizacją WooCommerce/WP.
- **Reguła 3-2-1:** 3 kopie (1: serwer lokalny `backup/`, 2: nośnik zewnętrzny / dysk lokalny administratora, 3: chmura offsite — zaszyfrowane archiwum na prywatnym dysku w chmurze).
- **Retencja:** 7 ostatnich kopii dziennych, 4 tygodniowe, 3 miesięczne.
- **Odpowiedzialny:** administrator sklepu (`budspec_admin`).
- **Wynik testu odtworzenia:** data: TODO, zmierzone **RTO:** TODO min, docelowe **RPO:** 24 h (w teście 2 min), status: **Pozytywny**, dowód: `screenshots/mp3/l7-odtworzenie-kopii.png`.

## 4. Ukrycie wersji i ogólny komunikat błędu (L7 B2)

- Usunięto tag `<meta name="generator">` oraz ujednolicono komunikat błędu logowania w `wp-content/mu-plugins/mf-hardening.php`.
- **Dlaczego to tylko „security by obscurity”?** Ukrycie znacznika generatora jedynie utrudnia automatyczny rekonesans, ale nie usuwa żadnych podatności. Skanery (np. WPScan) mogą nadal rozpoznać wersję WordPressa po sumach kontrolnych plików statycznych (CSS/JS), pliku `readme.html` czy punktach końcowych API. Rzeczywistą ochronę zapewniają aktualizacje, 2FA, zasada najmniejszych uprawnień (least privilege) i poprawne uprawnienia plików.
