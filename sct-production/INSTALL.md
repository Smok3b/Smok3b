# Instalacja motywu SCT Production (0.7.0)

To jest **nowy klasyczny motyw WordPress** `sct-production`. Nie jest motywem potomnym Operator Dossier. PR #1–#5 zostają w tej paczce; **PR #6** dokłada Insights (publikacje), szablon artykułu, kolaż My Story oraz automatyczne 2 najnowsze Production Stories. Karuzela gier z **0.5.1** (autoplay + swipe, bez strzałek/Pause) zostaje bez zmian. **0.7.0** dokłada layout Privacy Policy, szkic `/privacy-policy` i przygotowane (jeszcze nieprzełączone) linki specyfikacji.

## Czego nie robić

- **Nie usuwaj** motywu Operator Dossier. Zostaje na serwerze jako rollback.
- Nie wgrywaj zipa na produkcję bez zgody właściciela.
- Nie kasuj starych stron `/portfolio/`, Image Library ani danych Customizera.
- **Nie publikuj** szkicu Timberborn, eksperymentu AI ani treści Insights, dopóki nie przejdziesz review faktów / NDA / praw do artworku.
- Kapsuły Steam (portfolio + okładka artykułu Timberborn) są lokalnymi WebP z oficjalnych headerów — przed publikacją potwierdź prawo do użycia.
- Kolaż My Story: zachowaj przezroczystość i blur; **bez** białego tła / ramki; nie regeneruj i nie odsłaniaj twarzy.
- **Nie wymyślaj** treści Privacy Policy. Wklej zatwierdzony tekst prawny w edytorze strony Privacy.

## Wgranie zipa

1. Gotowy plik: `docs/sct-production.zip` (katalog `sct-production/` z `style.css` w środku).
2. WordPress: **Wygląd → Motywy → Dodaj nowy → Wyślij motyw na serwer** (albo zastąp folder motywem z zipa).
3. Zainstaluj, potem **Włącz**, gdy chcesz zobaczyć motyw na tej instalacji.
4. **Ustawienia → Bezpośrednie odnośniki**: włącz strukturę inną niż zwykła (np. Nazwa wpisu), potem **Zapisz** ponownie — potrzebne dla `/insights/{slug}/`, `/games/…`, `/contact`, `/privacy`, `/privacy-policy`.

Ścieżka: `wp-content/themes/sct-production/`.

## Po aktywacji / aktualizacji do 0.7.0

Motyw sam tworzy brakujące strony P0 przy przełączeniu motywu oraz przy pierwszym żądaniu po wgraniu nowej wersji. Istniejących stron nie nadpisuje.

Dodatkowo (PR #6):

1. Tworzy kategorie: **Production Stories**, **Production Notes**, **Experiments** (jeśli brak).
2. **Seeduje szkic** wpisu Timberborn (slug `timberborn`) — status **Draft**, bez daty publikacji. Treść z `content/timberborn.md`. Jeśli wpis o tym samym slug/tytule już istnieje: odświeża treść tylko gdy **nie** jest opublikowany; **nie** tworzy duplikatu; **nie** zmienia published na draft.
3. Podpina lokalną okładkę `assets/images/portfolio/timberborn.webp` (featured image gdy media_sideload działa, inaczej meta ścieżki motywu).
4. Rewrite: kanoniczny URL artykułu = `/insights/{slug}/`.

| Ścieżka | Szablon | Uwagi |
| --- | --- | --- |
| `/games/` | strona-rodzic | MVP przekierowuje 301 na `/`. |
| `/games/founder-partnership` itd. | Service | Cztery usługi P0 |
| `/approach` | Approach | Diagram statyczny |
| `/my-story` | My Story | Kolaż Hero + Lessons (auto 2 Stories) + karuzela 5 gier |
| `/contact` | Contact | Formularz message + zakładka call |
| `/privacy` | Privacy | Obecny URL MVP; placeholder do czasu treści właściciela. **Nie** przekierowywać i **nie** zmieniać sluga przy wgraniu. |
| `/privacy-policy` | Privacy | URL ze specyfikacji. Motyw tworzy stronę jako **szkic** (niepubliczną). Publiczne 404, dopóki właściciel nie wklei zatwierdzonej treści i nie opublikuje. |
| `/insights` | Insights | Publiczne tylko przy ≥1 opublikowanym wpisie; inaczej 404 |
| `/insights/{slug}/` | `single.php` | Artykuł publikacji |

Home: hero, Customer Context, Solutions (`#services`), compact Approach, closing landscape CTA.

Fallback menu: **Services** → `/#services`, **Approach**, **My Story**, **Insights** tylko gdy ≥1 opublikowany wpis.

Stopka: SCT Production · Contact · Privacy Policy · LinkedIn · GitHub.

Privacy Policy **nie** trafia do głównego menu.

## Insights — model treści (właściciel w WP admin)

- Typ: natywne **Wpisy**.
- Kategorie: Production Stories / Production Notes / Experiments.
- **Excerpt** = summary (pytanie otwierające).
- Featured image = okładka (dla gier: kapsuła 460:215).
- Meta (opcjonalne): `_sct_takeaway`, `_sct_industry`, `_sct_repository_url`, `_sct_video_url`, `_sct_demo_url`.
- **My Story → Lessons from real production.**: automatycznie **2 najnowsze opublikowane Production Stories** (data publikacji ↓, ID ↓). Bez ręcznych flag „featured”. Notes/Experiments nigdy nie wchodzą. 0 stories → cała sekcja ukryta.
- **Insights**: lista **wszystkich** opublikowanych publikacji (wszystkie kategorie), newest first. Puste → nav ukryty + `/insights` = 404. Szkice nie są publiczne.
- Pola legacy „Featured on My Story” (jeśli kiedyś ACF) **nie** wpływają na wyświetlanie.

## Seed Timberborn — co zrobić na żywo

1. Po wgraniu 0.6.0 otwórz **Wpisy** — powinien być szkic *Shipping a game that's already out there.* (`timberborn`).
2. Sprawdź treść (4 sekcje + takeaway w meta / na dole szablonu), excerpt, kategorię Production Stories, okładkę.
3. **Nie publikuj**, dopóki: NDA / fakty / prawa do Steam header są OK.
4. Po **Opublikuj**: Insights pojawia się w nav; karta na Insights; (gdy to jedyna / najnowsza Story) karta na My Story.
5. Zapisz bezpośrednie odnośniki jeszcze raz, jeśli `/insights/timberborn/` daje 404.

## My Story — kolaż i portfolio

- Hero: `assets/images/my-story-collage.webp` (desktop) + `my-story-collage-mobile.webp` (≤767px). Bez białego tła/ramki.
- **Games I've worked on.**: karuzela 5 lokalnych WebP (Timberborn → Rogue Waters → Scythe → Solasta → Broken Roads), autoplay ~4.5s + swipe. Bez strzałek i Pause. Reduced motion = bez autoplay. **Nie ruszać** tej karuzeli przy kolejnych PR Insights.
- TikTok ukryty do weryfikacji URL. LinkedIn + GitHub widoczne.

## Contact / Privacy

`wp_mail` → `admin_email`; SMTP wymagane na hostingu bez maila. Treść polityki tylko z edytora WP — motyw jej nie wymyśla.

### `/privacy` vs `/privacy-policy` (decyzja właściciela przy wgraniu)

- Live MVP używa `/privacy/`. Motyw **nie** robi 301 i **nie** zmienia sluga istniejącej strony.
- Specyfikacja wymaga `/privacy-policy`. Po aktualizacji motywu powstaje szkic `privacy-policy`.
- Stopka i formularz Contact **nadal** wskazują `/privacy/`, dopóki `/privacy-policy` nie jest **opublikowana i niepusta**. Wtedy oba linki przełączają się na `/privacy-policy/`.
- Po aktywacji nowych linków właściciel decyduje, czy zostawić `/privacy/`, zrobić 301, czy ją odpublikować. Agent tego nie robi na produkcji.

Edycja: **Strony → Privacy Policy** (szkic `privacy-policy`) → wklej angielski dokument (kontroler, cele, cookies, podmioty trzecie, retencja, prawa, zmiany) → zaktualizuj treść (data „Last updated” bierze się z daty modyfikacji strony) → **Opublikuj** dopiero po akceptacji kompletnego tekstu.

## Rollback

**Wygląd → Motywy** → włącz z powrotem **Operator Dossier**.

## Uwagi 0.7.0

- Wersja **0.7.0**. Layout Privacy: C Light, jedna kolumna ~760 px, H1, data ostatniej aktualizacji, bez ilustracji / animacji / CTA sprzedażowych.
- `/privacy-policy` powstaje jako szkic. Nie publikować niekompletnej polityki.
- Linki publiczne specyfikacji aktywują się dopiero po publikacji kompletnego dokumentu. Do tego czasu zostaje obecny link `/privacy/`.
- Insights bez zmian (nadal WIP). Brak nowych wtyczek, analytics, pikseli.

## Uwagi 0.6.4

- Wersja **0.6.4**. Panel zamykający na My Story (`Let’s stay connected.`) używa tego samego tła landscape co homepage. Copy, karuzela i kolaż bez zmian.
- Contact, Insights, Privacy i 404 nie mają panelu closing CTA, więc nie dostają landscape. Przycisk **Explore our services** na homepage zostaje.

## Uwagi 0.6.3

- Wersja **0.6.3**. Closing CTA na Approach używa tego samego tła landscape co homepage (`sct-landscape-close`, baza `#2E403A`, obraz `.25`). Cztery strony usług bez zmian — już miały ten sam panel. Copy bez zmian.
- Przycisk **Explore our services** na homepage zostaje. Tagi podstron, nav usług w jednym rzędzie, karuzela, Insights i kolaż My Story bez zmian.

## Uwagi 0.6.2

- Wersja **0.6.2**. Na wszystkich stronach usług lewa i prawa nawigacja prev/next zostają w **jednym rzędzie**. Mobile: następny link wyrównany do prawej; strzałka zostaje przy etykiecie.
- Tagi sekcji z 0.6.1 bez zmian. Tagi homepage bez zmian.
- Quiet Motion 1–3 bez zmian. Landscape: Home, 4 usługi i (od 0.6.3) closing Approach. Karuzela gier, Insights i kolaż My Story bez zmian behawioralnych.

## Uwagi 0.6.1

- Wersja **0.6.1**. Na podstronach tagi sekcji (eyebrow) mają ten sam wygląd: uppercase, tracking, kolor muted, kreska przed etykietą. Tagi homepage bez zmian.
- Mobile: nawigacja „następna usługa” zostaje po prawej; strzałka nie spada do drugiej linii.

## Uwagi PR #6 / 0.6.0

- Wersja **0.6.0**. Quiet Motion 1–3 bez zmian. Landscape tylko Home + 4 usługi.
- ACF Free później; ten PR nie wymaga ACF do Insights/My Story.
- Brak automatycznego deployu na produkcję — właściciel wgrywa zip.
