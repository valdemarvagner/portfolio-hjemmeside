# Assetkilder

Billeder, portræt, brandlogoer og værktøjsikoner er eksporteret fra Valdemars Figma-fil `hd4Ot0DNrCorFZ8nHUEkIV` den 7. december 2026. Kilde-frames og anvendelse er beskrevet i projektets README. Der er ikke indlæst midlertidige Figma-URL'er i hjemmesiden.

WebP-udgaverne er genereret i maksimalt 480, 960 og 1600 px bredde, hero op til 1920 px. Mindre originaler opskaleres ikke. Portrættets `960`-fil er derfor reelt 682 px bred; Herds `1600`-fil er reelt 1524 px. De faktiske bredder står i HTML-felternes `srcset`. `share.jpg` er et 1200 × 630 px udsnit af heroen. Originale billeder er ikke opbevaret dobbelt i repository; hent originalen fra Figma ved nye eksportbehov.

Fonte:

- [Archivo](https://github.com/google/fonts/tree/main/ofl/archivo), SIL Open Font License: `fonts/Archivo-OFL.txt`.
- [Quicksand](https://github.com/google/fonts/tree/main/ofl/quicksand), SIL Open Font License: `fonts/Quicksand-OFL.txt`.
- Begge er lokale WOFF2-udgaver med relevante latinske tegn. Archivo bruger bredde 100 og variabel vægt; Quicksand har variabel vægt.

[Font Awesome](https://github.com/FortAwesome/Font-Awesome): globe, bars og times fra version 5 samt chevron-right fra version 6. Ikonerne svarer til de navngivne Font Awesome-ikoner i Figma. Licens: `icons/Font-Awesome-LICENSE.txt` (SVG-ikoner under CC BY 4.0).

Brand- og projektmaterialets ophavsret er ikke selvstændigt undersøgt. Det er anvendt som projektets originale, brugerleverede designmateriale; font- og ikonlicenser er vedlagt.

Kontaktopdatering 8. december 2026: `icons/contact-k.svg` er eksporteret fra kontaktframens node `219:3293` (105 × 104 px). `icons/external-link.svg` er Font Awesome 6 `arrow-up-right-from-square`, som er navngivet i Figma-kontaktsektionen. Eksisterende ikonlicens gælder.

## SKS-case

Eksporteret fra SKS-frame `118:774` den 8. december 2026 og genkontrolleret mod Figma den 9. december. De fem billedkilder er hero `219:3296`, wireframe `219:3299`, færdigt design `219:3300` samt de to fotografier i billedbehandlingssektionen. Materialet er brugerleveret; der er ikke skabt nye billeder eller ændret billedindhold.

| Filnavn under `images/` | Original | WebP-bredder |
| --- | --- | --- |
| `case-sks-hero-*` | 1672 × 941 px | 480, 960 og 1600 px |
| `case-sks-design-*` | 624 × 1100 px | 480 og 624 px |
| `case-sks-wireframe-*` | 392 × 586 px | 392 px |
| `case-sks-original-*` | 763 × 1150 px | 480 og 763 px |
| `case-sks-edited-*` | 531 × 800 px | 480 og 531 px |

`sks-share.jpg` er et 1200 × 630 px udsnit af caseheroen til Open Graph. Braunstein- og DMJU-kortene genbruger projektoversigtens eksisterende billeder. Billedernes opløsning er begrænset af Figma-originalerne, især wireframens 392 px ved cirka 650 px visning på desktop. En skarpere eksport kræver en original i højere opløsning; ingen detaljer er kunstigt tilføjet. Wireframen vises i sine fulde proportioner. Efter den seneste godkendelse beskæres designbilledet fra bunden i CSS til samme proportioner som wireframen (`392 / 586`), så den sorte footer fjernes. Originalfilerne er bevaret.

## DMJU-case

Eksporteret 9. december 2026 fra DMJU-frame `171:1100` i samme Figma-fil. Ingen billeder er AI-genereret. Originale screenshots bruges på mobil, mens konkrete nodeeksporter bevarer Figmas desktopudsnit. WebP-varianter har højst 480, 960 og 1600 px bredde, begrænset til kildens størrelse; de faktiske bredder står i filnavne og `srcset`.

| Filnavn under `images/` | Kilde | Kildestørrelse |
| --- | --- | --- |
| `case-dmju-hero-*` | Node `379:3991`, skærmmockup | 1320 × 858 px |
| `case-dmju-original-*` | Originalt screenshot fra `379:3996` | 1352 × 1182 px |
| `case-dmju-redesign-*` | Originalt screenshot fra `379:3995` | 1444 × 1306 px |
| `case-dmju-before-desktop-*` | Renderet billedudsnit `379:3996` | 647 × 826 px |
| `case-dmju-after-desktop-*` | Renderet billedudsnit `379:3995` | 651 × 826 px |
| `case-dmju-overview-desktop-*` | Renderet billedudsnit `382:1459` | 1320 × 650 px |
| `case-dmju-clubs-*` | Originalt screenshot fra `382:1460` | 1440 × 1963 px |
| `case-dmju-clubs-desktop-*` | Renderet billedudsnit `382:1460` | 650 × 877 px |
| `case-dmju-membership-*` | Originalt screenshot fra `382:1461` | 1440 × 2113 px |
| `case-dmju-membership-desktop-*` | Renderet billedudsnit `382:1461` | 650 × 877 px |

UI-eksemplerne `case-dmju-card.svg`, `case-dmju-primary.svg`, `case-dmju-secondary.svg` og `case-dmju-send-label.svg` er native SVG-eksporter af noderne `382:1486`, `382:1504`, `382:1508` og `382:1513`. Teksten er konverteret til konturer af Figma, så Inter og Font Awesome fra designet gengives uden nye fontdownloads. SVG'ernes originale dimensioner og transparente baggrund er bevaret. De viste danske illustrationstekster oversættes ikke inde i originalgrafikken; den engelske side har engelske alt-tekster.

`dmju-share.jpg` er et 1200 × 630 px udsnit af caseheroen. SKS- og Herd-kortene genbruger eksisterende projektbilleder. Pakken med DMJU-assets består af 31 filer og fylder cirka 1,60 MiB inklusive alle responsive varianter og delingsbilledet; browseren henter kun de valgte varianter. Den største billedfil er cirka 140 KiB. Heroen prioriteres; øvrige casebilleder lazy-loades. Ingen kilde er opskaleret til nye billedfiler. Højere pixeltæthed på store skærme kræver skarpere originaler.

## Braunstein-case

Eksporteret 9. december 2026 fra Braunstein-frame `171:1178`. Mobil bruger de originale screenshots; desktop bruger eksporter af billednoderne med Figmas præcise udsnit. WebP-varianter har højst 480, 960 og 1600 px bredde og overskrider aldrig kildens størrelse. De faktiske bredder står i filnavne og `srcset`.

| Filnavn under `images/` | Kilde | Kildestørrelse |
| --- | --- | --- |
| `case-braunstein-hero-*` | Node `396:1776` | 1320 × 858 px |
| `case-braunstein-wireframe-*` | Originalt screenshot fra `400:1833` | 1440 × 1652 px |
| `case-braunstein-wireframe-desktop-*` | Node `400:1833` | 649 × 971 px |
| `case-braunstein-home-*` | Originalt screenshot fra `400:1834` | 1440 × 2036 px |
| `case-braunstein-design-desktop-*` | Node `400:1834` | 652 × 971 px |
| `case-braunstein-home-desktop-*` | Node `396:1819` | 1320 × 931 px |
| `case-braunstein-events-*` | Originalt screenshot fra `396:1820` | 1440 × 2047 px |
| `case-braunstein-events-desktop-*` | Node `396:1820` | 650 × 877 px |
| `case-braunstein-about-*` | Originalt screenshot fra `396:1821` | 1440 × 1880 px |
| `case-braunstein-about-desktop-*` | Node `396:1821` | 650 × 877 px |
| `case-braunstein-style-*` | Original styleguide fra `400:1826` | 1440 × 1024 px |
| `case-braunstein-logo-*` | Udsnit af logo fra `400:1827` | 202 × 200 px |
| `case-braunstein-texture-*` | Bygtekstur fra `400:1830` | 272 × 272 px |

Styleguidens tre lag bevares hver for sig og sammensættes med de samme proportioner som i Figma. Typografiprøverne er del af originalgrafikken, så der indlæses ingen ekstra fonte. Originale danske grafiktekster bevares på den engelske side med engelske alt-tekster. Heroens hover anvender samme billedkilde som standardvisningen; kun CSS-skalaen ændres.

`braunstein-share.jpg` er et 1200 × 630 px udsnit af heroen. De relaterede SKS- og Herd-billeder genbruges. De 32 nye assetfiler fylder cirka 3,08 MiB inklusive alle responsive varianter og delingsbilledet; browseren vælger kun den passende variant. Den største billedfil er cirka 332 KiB. Heroen prioriteres, mens resten lazy-loades. Der er ikke genereret eller opfundet nyt billedindhold, og højere opløsning kræver bedre originaler.

## The Herd Report

Eksporteret 10. december 2026 fra frame `171:1139` i samme Figma-fil. De originale screenshots er 2032 × 1644 px og viser addonets forskellige skærmbilleder. Det præcise desktopudsnit af heroen er eksporteret fra billednoden. WebP-varianter har 480, 960 og 1600 px bredde, begrænset til kildens størrelse; desktopheroens største variant er 1320 px. Ingen billedfiler er opskaleret.

| Filnavn under `images/` | Figma-node | Kildestørrelse |
| --- | --- | --- |
| `case-herd-guild-*` | `246:3885`, original guild-visning | 2032 × 1644 px |
| `case-herd-hero-desktop-*` | `246:3885`, eksporteret desktopudsnit | 1320 × 858 px |
| `case-herd-pvp-*` | `246:3891` | 2032 × 1644 px |
| `case-herd-fishing-*` | `246:3892` | 2032 × 1644 px |
| `case-herd-leaderboard-*` | `246:3898` | 2032 × 1644 px |
| `case-herd-achievements-*` | `246:3893` | 2032 × 1644 px |
| `case-herd-faces-*` | `246:3886` | 2032 × 1644 px |

`herd-share.jpg` er et 1200 × 630 px udsnit af heroen til Open Graph. DMJU- og Braunstein-kortene genbruger eksisterende projektbilleder. De 22 nye assetfiler fylder cirka 1,68 MiB inklusive alle responsive varianter og delingsbilledet; browseren henter kun de valgte varianter. Den største billedfil er cirka 179 KiB. Heroen prioriteres, og øvrige screenshots lazy-loades. Der er ikke genereret nye billeder eller ændret screenshot-indhold; billedmaterialet stammer fra det brugerleverede projekt i Figma.

## Forsidekopi

Eksporteret 13. december 2026 fra **Forsidekopi `471:2331`**, inklusive projektkomponenten `473:2369`. De fem billedkilder er hentet fra den konkrete designkontekst, så også de opdaterede udsnit og billedversioner bevares. Eksisterende billedfiler til andre sider er ikke erstattet.

| Filnavn under `images/` | Kilde | Original | WebP-bredder |
| --- | --- | --- | --- |
| `home-hero-*` | `471:2334`, butiksfacade | 4000 × 3000 px | 480, 960, 1440, 1920, 2560 px |
| `home-sks-*` | Projekt 1, billednode `473:2175` | 4000 × 3000 px | 480, 960, 1600 px |
| `home-dmju-*` | Projekt 2, billednode `473:2187` | 4096 × 3552 px | 480, 960, 1600 px |
| `home-herd-*` | Projekt 3, billednode `473:2199` | 1524 × 1048 px | 480, 960, 1524 px |
| `home-braunstein-*` | Projekt 4, billednode `473:2211` | 4000 × 3000 px | 480, 960, 1600 px |

`icons/home-project-k.svg` er det originale 26 × 25,7524 px K-mærke fra projektpanelerne. `icons/home-marquee-k.svg` er den originale 23,8411 × 25 px separator fra den aktuelle marquee. SVG'ernes rootdimensioner er bevaret. HTML-billedattributter er heltal, mens CSS bevarer projektmærkets præcise højde. Projektpilene genbruger det eksisterende Font Awesome-ikon `external-link.svg`; ikonlicensen i projektet gælder.

`home-share.jpg` er et 1200 × 630 px udsnit af den nye hero og bruges kun af forsiderne. De 20 nye assetfiler fylder cirka 2,36 MiB inklusive alle responsive varianter, de to SVG'er og delingsbilledet; dette er ikke sidens overførte størrelse, da browseren vælger varianter via `srcset`/`sizes`. Den største fil er 2560 px-heroen på cirka 662 KiB. Heroen prioriteres og er ikke lazy-loaded; projektbillederne lazy-loades. Ingen kilde er opskaleret til nye billedfiler, og der er ikke skabt nyt billedindhold.

## Kontaktkopi — 13. december 2026

De syv originale Photoshop-mockups er eksporteret fra Kontaktkopi `492:3035`, billedkilder `496:2444` i samme Figma-fil. Alle originaler er 4000 × 3000 px. Hvert billede har WebP-varianter på 480, 960 og 1600 px bredde, uden opskalering eller ændring af billedindhold.

| Filnavn under `images/` | Figma-billednode | Panel |
| --- | --- | --- |
| `contact-panel-1-*` | `496:2446` | K / C, visitkortstak |
| `contact-panel-2-*` | `496:2448` | O, mailadresse |
| `contact-panel-3-*` | `496:2450` | N, visitkort med QR-kode |
| `contact-panel-4-*` | `496:2452` | T, telefon |
| `contact-panel-5-*` | `496:2454` | A, brandtekst |
| `contact-panel-6-*` | `496:2456` | K / C, LinkedIn |
| `contact-panel-7-*` | `496:2458` | T, visitkortstak |

De 21 filer fylder cirka 644 KiB på disk inklusive alle varianter. Browseren vælger via `srcset`/`sizes`; heroens billeder lazy-loades ikke. Heroen genbruger Figma-billedernes fulde proportioner med CSS-beskæring og de individuelle vandrette forskydninger. `icons/contact-k.svg` og den eksisterende fælles footers logoer genbruges. Rettigheder følger det brugerleverede materiale; ingen nye billeder er genereret. Der er ingen midlertidige Figma-URL'er i HTML.
