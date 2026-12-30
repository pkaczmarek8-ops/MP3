Test dostepnosci checkoutu (/zamowienie/) - WCAG 2.2 (L6 B3):
- WCAG 2.4.7 (Focus Visible): nawigacja klawiatura (Tab/Shift+Tab) dziala logicznie; po dopisaniu regul do style.css dobrze widac ramke fokusu m.in. na przycisku "Edytuj" oraz na aktywnych kartach dostawy i platnosci.
- WCAG 1.4.3 (Contrast Minimum): przycisk "Kupuje i place" (#0a546e z bialym tekstem) jest czytelny, warto jeszcze sprawdzic kontrast drobnych dopiskow w podsumowaniu (rozbicie VAT, etykieta znizki).
- WCAG 2.5.8 (Target Size Minimum): glowny przycisk ma min. 44 px po poprawce CSS, ale mniejsze kontrolki (np. "Edytuj", usuwanie kuponu) warto jeszcze zmierzyc w DevTools.
- WCAG 3.3.1 / 3.3.2 (Error Identification & Labels): pola maja etykiety; przy probie wysylki pustych pol wymaganych trzeba jeszcze potwierdzic powiazanie z aria-invalid="true" i przeniesienie fokusu na pierwszy blad.
