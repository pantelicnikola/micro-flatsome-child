# Flatsome Child — micro.rs

Child tema za Flatsome (WordPress + WooCommerce), za micro.rs — B2B prodavnicu računarske opreme. Lokalni razvoj preko LocalWP, trenutna grana: `homepage-redesign`.

## Pravila rada

- Ovo je **child tema**. Glavnu (parent) Flatsome temu (`wp-content/themes/flatsome`) **ne diramo** — nikakve izmene se ne prave direktno u njoj, jer ih update teme briše.
- Sve prilagođene izmene idu **ovde**, u `flatsome-child`:
  - CSS ide u `style.css`, ili u zaseban CSS fajl koji se enqueue-uje iz `functions.php` (vidi postojeći `wp_enqueue_style` poziv u `functions.php`, prioritet 100, da se učita posle parent stilova).
  - PHP funkcionalnost ide u `functions.php` (ili fajlove koje on uključuje).
- Pre nego što se nešto override-uje, provjeriti kako je implementirano u parent Flatsome temi (template-i, hook-ovi, klase) — pa override-ovati iz child teme (template override, hook, dodatni CSS), ne menjati parent fajlove.
- Interfejs (sve poruke, komentari u odgovorima korisniku) je na **latinici**, srpski jezik.
