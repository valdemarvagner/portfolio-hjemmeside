# Korsgaard Copenhagen

Valdemar Korsgaards portfolio til 1. semester på multimediedesignuddannelsen.
Otte implementerede sider på både dansk og engelsk: Forside, Projekter, Om Korsgaard, Kontakt, SKS, DMJU, The Herd Report og Braunstein. Dansk ligger i roden; de engelske sider ligger under `en/`.

## Se og redigér projektet

Åbn `index.html` via PhpStorms browserikon / indbyggede webserver. Alternativt fra projektets rod på macOS:

```sh
/usr/bin/python3 -m http.server 8765 --bind 127.0.0.1
```

Åbn derefter <http://127.0.0.1:8765/>. HTML, CSS, fonte og billeder fungerer også uden en buildserver. JavaScript forbedrer menu, carousel og marquee; navigation og indhold er tilgængelige uden JavaScript.

Ved første installation af udviklingsværktøjerne:

```sh
npm install
```

Mens du arbejder med Sass:

```sh
npm run sass
```

Byg CSS én gang før levering:

```sh
npm run build
```

Redigér `css/styles.scss`, ikke den genererede `css/styles.css`. Den kompilerede CSS versionsstyres, så et checkout og den fremtidige upload kan fungere uden Node på webhotellet. Builden er kontrolleret med Node 24.22.1 fra PhpStorms medfølgende runtime og Sass 1.78.0. PHP-formularen bruger PHPMailer via Composer; frontendens afhængigheder er bevaret.

## Filer og kodevalg

| Fil eller mappe | Formål |
| --- | --- |
| `index.html` | Hero, højrestillet præsentation, fire projekter i accordion/mobilcarousel, lys mail-CTA og marquee |
| `projekter.html` | Fire projektkort med billeder, kategorier og caseangivelse |
| `om-korsgaard.html` | Portræt, original præsentation, kontaktknap, værktøjer og kompetencer |
| `kontakt.html` | Kontaktkopi med syv billedpaneler, rigtig kontaktformular og kontaktlinks i footeren |
| `sks.html` | SKS-case med projektbeskrivelse, wireframe, mockup, farvepalette og Photoshop-bearbejdning |
| `dmju.html` | UX-redesign med før/efter-screenshots, flere skærmbilleder og visuelle designeksempler |
| `braunstein.html` | Wireframe, mockup, billedgalleri og original styleguide med logo og teksturer |
| `herd-report.html` | Eget addon-projekt med guild-interface, billedgalleri, visuel identitet og beskrivelse af AI's rolle |
| `en/` | Engelske udgaver af alle otte sider, inklusive `herd-report.html` |
| `css/styles.scss` | Lokale fonte, custom properties, mobile-first layouts, komponenter og animationer |
| `css/_bootstrapComponents.scss` | Udvalgte Bootstrap-imports: reset, containere og Flexbox-grid |
| `css/styles.css` | Genereret, komprimeret CSS til browseren |
| `js/main.js` | Navigationens farveskift, modal mobilmenu, responsiv projektvisning og marquee-pause |
| `assets/images/` | Responsive WebP-billeder og delingsbillede |
| `assets/icons/` | Originale Figma-logoer/værktøjsikoner, Font Awesome-ikoner, favicon og ikonlicens |
| `assets/fonts/` | Lokale WOFF2-fonte og SIL Open Font License for Archivo og Quicksand |
| `sitemap.xml`, `robots.txt` | De seksten planlagte offentlige URL'er og sitemap-henvisning |
| `.gitignore`, `package.json` | Versionsstyring af færdig CSS og en buildkommando uden watcher |

Navigation og footer står i hver HTML-fil, så de virker uden JavaScript eller serverincludes. De deler CSS og adfærd. Ved senere ændringer skal den fælles HTML opdateres på alle seksten sider; kun aktiv-sidemarkeringen og sprog varierer. Cases markerer Projekter som aktuel sektion med `aria-current="location"`.

Bootstrap bruges til reset og `.row`/responsive kolonner på Om-siden. Projektets eget layout og visuelle identitet styres af navngivne klasser og CSS custom properties. Desktopnavigationen får plads fra 1024 px; under denne bredde bruges mobilmenuen. Ved større bredder begrænses almindeligt indhold til 1320 px.

Mobilmenuen bruger `<dialog>`: browseren afgrænser fokus til menuen. JavaScript låser baggrundens scroll og gendanner position og fokus ved lukning. Bootstraps standard-smooth-scroll er slået fra, så den ikke modarbejder scrollgendannelsen. Intersection Observer skifter desktopnavigationens farver, når heroens bund når navigationens underkant.

Forsidens projektvisning deler ét sæt HTML med fire projekter: SKS, DMJU, The Herd Report og Braunstein. På skærme fra 1024 px med hover og præcis mus bruges billedaccordion; på mindre skærme og enheder uden hover bruges mobilcarousel. SKS er valgt fra starten. Hover eller tastaturfokus udvider et desktopprojekt over 600 ms; det senest valgte projekt bevares ved mouseleave og skift mellem visninger. Alle desktoplinks er tilgængelige med Tab. Et projekt med tastaturfokus foldes ikke sammen af musen.

Mobilcarousellen har et fast, lodret billedspor uden kloner eller automatisk skift. Navneknapper bruger `aria-pressed` og understøtter piletaster op/ned, Home og End uden at fortsætte rundt ved enderne. ResizeObserver genberegner billedvinduet ved størrelsesændringer og tekstforstørrelse. Kun det aktive mobilpanels link kan fokuseres; inaktive paneler får `inert` og `aria-hidden`. Desktop fjerner disse begrænsninger. Uden JavaScript vises alle fire billeder, titler og links som almindeligt indhold. Studieprojektangivelserne bevares, og The Herd Report vises som Eget projekt / Personal project.

Den tidligere lodrette desktopcarousel blev kontrolleret med tre projekter ved leveringen 7. december. Den er erstattet af Forsidekopi-løsningen beskrevet nedenfor; det lodrette spor bruges nu kun i mobil-/touchvisningen med fire projekter.

## Designreference og aftalte afvigelser

[Figma – Figmamockup](https://www.figma.com/design/hd4Ot0DNrCorFZ8nHUEkIV/1semester-eksamen?node-id=4-4), oprindeligt aflæst 7. december 2026 og genkontrolleret ved de enkelte opdateringer. Figma er ikke ændret.

- Forside: den aktuelle desktopreference er **Forsidekopi `471:2331`**, kontrolleret 13. december 2026. Den tidligere forside `72:323` og mobilreference `232:1103` dokumenterer den gamle projektvisning. Mobilcarousel med fire projekter er særskilt valgt til den nye forside. `Forsidekopi2` bruges ikke som reference.
- Projekter: desktop `118:735`, mobil `232:1321`.
- Om Korsgaard: desktop `127:874`, mobil `232:1430`.
- Kontakt: desktop **Kontaktkopi `492:3035`**, genkontrolleret 13. december 2026. Den gamle mobilframe `232:1611` har hverken ny hero eller formular; touch-udvidelse af billedrækken og stabling af formularen er særskilt godkendt.
- SKS: desktop `118:774`, genkontrolleret 9. december 2026. Ingen særskilt mobilcase-frame er verificeret; stabling efter portfolioens eksisterende mobilstil er godkendt.
- DMJU: desktop `171:1100`, kontrolleret 9. december 2026. Mobiltilpasning efter samme princip som SKS er godkendt; ingen særskilt mobilcase-frame findes i den undersøgte Figma-side.
- Braunstein: desktop `171:1178`, kontrolleret 9. december 2026. Samme mobilprincip som de øvrige cases; ingen særskilt mobilcase-frame er fundet.
- The Herd Report: desktop `171:1139`, kontrolleret 10. december 2026. Samme mobilprincip som de øvrige cases; ingen særskilt mobilcase-frame er fundet.
- Mobilmenu `236:1512`, carousel `103:60`, nav-hover `72:482`, knapper `183:1349` / `190:1397`, marquee `194:15` samt fælles footer er undersøgt.

Godkendte tilpasninger:

- Fast desktopnavigation, transparent med lyse elementer over heroen og off-white (`#F6F3F2`) med mørke elementer efter heroen. Farveskift tager 300 ms uden højdeskift. Mobilnavigation er fast og lys. Navigationens animerede understregninger er 3 px tykke og bordeauxrøde (`#5A0C17`).
- Figmas DK/EN-sprogvælger (`72:464`) er implementeret med klik og tastatur. Den aktuelle kode vises i triggeren, og dropdownen linker til den anden sprogversion af samme side. Trykfladerne er mindst 44 px høje. Dropdownvalgets synlige pille har samme højde på 26 px, bredde og 13 px hjørneradius som triggeren. Den ekstra klikflade er usynlig. Begge synlige piller bruger samme klasse, globusikon og farvetilstand, står uden mellemrum og har ingen særskilt hover-invertering. Dropdownens ekstra klikflade ligger under den synlige pille og dækker ikke triggerens synlige knap. Farver før/efter heroen, sprogskift og 3 px bordeaux-understregninger er kontrolleret på begge sprog ved 390 og 1440 px, inklusive mobilmenuen. Formen, hover og fokus er kontrolleret på begge sprog ved 320, 390 og 1440 px.
- Den aktuelle forside bruger rækkefølgen SKS → DMJU → The Herd Report → Braunstein. Mobilcarousellen har 600 ms overgang og 45 % opacitet på inaktive billeder; aktivt billede har 100 %. Desktop bruger Figmas panelbredder og billedtoning i stedet.
- Svag tekstkontrast er erstattet af `#6D6C6E`, cirka 4,73:1 på `#F6F3F2`. Aktivt projektnavn bruger `#121216`. Aktiv side markeres desuden med fed skrift og `aria-current`.
- En synlig pause/start-knap med mindst 44 px højde står umiddelbart over marqueens højre kant. Den ekstra betjening tilføjer højde til siden. Loopet er 20 sekunder per gentagelse; kopier er skjult for skærmlæsere. Reduced motion giver statisk, ombrudt tekst.
- Projektbilleder zoomer til 103 % over 300 ms med præcis mus; reduced motion deaktiverer effekten. Logoer er statiske, da ingen logoanimation blev verificeret.
- Forrige/næste-projektbilleder genbruger den samme zoom, varighed og ease-out som projektoversigten. Kun billedet zoomer inde i sin beskårne ramme; tekst og caseangivelse står stille. Reduced motion og touch giver ingen zoom.
- Fokusmarkeringer, springlink, tilstrækkelige trykflader og tekstombrydning ved zoom supplerer mockuppen. Layouts bruger dokumentflow frem for faste sidehøjder.

## Assets og SEO

Billeder, portræt, logoer og værktøjsikoner kommer fra Figma-eksporterne. WebP-filerne er optimerede udgaver af originalerne, ikke nygenererede billeder. `srcset` og `sizes` vælger billedstørrelse efter visningen. Under folden bruges lazy loading; hero og sidernes første centrale billede indlæses uden lazy loading. SVG'er bruges som eksterne filer.

Archivo og Quicksand er hentet fra Google Fonts' officielle repository, konverteret til WOFF2 og begrænset til relevante latinske tegn. Archivos breddeakse er fastholdt på 100 som i Figma, mens vægtaksen bevares. Font Awesome-ikoner matcher de navngivne ikoner i designet; deres licens ligger ved filerne. Favicon bruger det originale K-monogram på bordeaux. Delingsbilledet er et udsnit af heroens original.

Hver side har egen titel, beskrivelse, canonical og Open Graph-metadata. URL'erne er forberedt til `https://korsgaardcopenhagen.dk/` og undersider med `.html`. Sitemap indeholder de otte danske og otte engelske sider. Ingen `hreflang`, tracking eller tredjepartsscripts indlæses. Kontaktsiderne har nu en PHP-behandlet formular.

## Dansk og engelsk

| Dansk | Engelsk |
| --- | --- |
| `index.html` | `en/index.html` |
| `projekter.html` | `en/projects.html` |
| `om-korsgaard.html` | `en/about.html` |
| `kontakt.html` | `en/contact.html` |
| `sks.html` | `en/sks.html` |
| `dmju.html` | `en/dmju.html` |
| `braunstein.html` | `en/braunstein.html` |
| `herd-report.html` | `en/herd-report.html` |

Begge sprog har fuldt HTML-indhold. Sprogvælgeren er et native `<details>`/`<summary>`-element med et almindeligt link til samme side på det andet sprog. Den virker også uden JavaScript. JavaScript tilføjer lukning ved klik udenfor og Escape; inde i mobilmenuen lukker første Escape sprogvalget og næste Escape selve menuen. Projekt- og personnavne samt de eksisterende engelske brandtekster er bevaret.

Engelske sider har `lang="en"`, engelske titler, beskrivelser, alt-tekster, navigation og tilgængelige navne. `og:locale` er `en_GB`, og canonical-adresserne peger på `/en/` og de engelske `.html`-adresser. Assets, styling og JavaScript genbruges fra rodmapperne. `js/main.js` læser sidens sprog til den dynamiske marquee-knap: “Start animation” på dansk og “Resume animation” på engelsk. Ingen cookies, gemt sprogpræference eller automatisk omdirigering; den valgte URL bestemmer sproget. Navigationen holder brugeren i samme sprogversion.

Ved indholdsændringer skal begge sprogversioner opdateres i deres HTML-filer. Ingen oversættelsestjeneste, backend eller ny afhængighed er indført. Sprogvalgets udseende er sammenholdt med Figma-komponent `72:464`; Figma er ikke ændret.

Kontrol af sprogudvidelsen i Chrome den 7. december 2026:

- Alle otte sider ved 320, 390 og 1440 px uden vandret sidescroll; de engelske sider også ved 200 % tekstforstørrelse på 390 px.
- Sprogskift begge veje på alle fire sider i desktopnavigation og mobilmenu, samt uden JavaScript.
- Escape, klik udenfor og tilbagevenden til samme side i det andet sprog kontrolleret. Ingen fejlede requests eller JavaScript-fejl.
- Axe-core fandt ingen WCAG A/AA-fejl på de fire engelske sider ved 390 og 1440 px. Den danske sprogversions tidligere testresultater står nedenfor.
- Alle lokale links, billedadresser og `srcset`-kandidater på begge sprog findes. HTML på alle otte sider og den kompilerede CSS passerer Nu HTML Checker 26.11.28.
- Den engelske carousel og marquee-pause/start er afprøvet. Screenshots af de engelske sider ved 390 og 1440 px er gennemgået for tekstombrydning og layout.

## Gennemførte kontroller – 7. december 2026

Kontrollerne er udført lokalt i headless Google Chrome via Playwright. Testværktøjer er installeret midlertidigt uden for projektet og er ikke runtime-afhængigheder.

| Kontrol | Resultat |
| --- | --- |
| `npm run build` | Passerer |
| `node --check js/main.js` | Passerer |
| Nu HTML Checker 26.11.28 | Alle fire HTML-sider og den kompilerede CSS passerer uden fejl |
| Responsive layouts | Alle fire sider ved 320, 390, 768, 1024, 1440 og 1920 px uden vandret sidescroll |
| Tekstforstørrelse | 200 % tekst ved 390 px på alle fire sider uden vandret sidescroll |
| Axe-core 4.10.3 | Ingen fundne WCAG A/AA-fejl på de fire sider ved 390 og 1440 px |
| Browserkonsol / netværk | Ingen JavaScript-fejl eller fejlede lokale requests i browserrunden |
| Interne links og assets | Alle lokale href, src, srcset og ankre findes; ingen tomme assets; alle billeder afkodet i Chrome |
| Navigation | 122 px højde før/efter heroen; transparent → off-white → transparent kontrolleret |
| Mobilmenu | Åbn/luk, Escape, `aria-expanded`, fokusretur, menulinks, lukning ved desktopbredde og gendannet scrollposition kontrolleret |
| Carousel | Valg af tredje projekt, stop ved sidste projekt og Home til første projekt kontrolleret |
| Marquee | Pause/start, reduced motion og læsbart statisk indhold kontrolleret |
| Uden JavaScript | Mobilnavigation synlig, statisk marquee og ingen vandret sidescroll på forsiden |
| Visuel kontrol | Screenshots af alle fire sider ved 390 og 1440 px sammenholdt med Figma; særskilt kontrol af åben mobilmenu |
| Git | Diff kontrolleret; ingen push, publicering eller ændring af historik |

Lighthouse på **forsiden** via den lokale server:

| Profil | Performance | Accessibility | Best Practices | SEO |
| --- | --- | --- | --- | --- |
| Mobil | 92 | 100 | 100 | 100 |
| Desktop | 100 | 100 | 100 | 100 |

Mobilkørslen målte LCP 3,4 s, CLS 0 og Total Blocking Time 0 ms med Lighthouse-standardprofilen. Scores og tider varierer med maskine og hosting. Cache-headere kan først vurderes på den faktiske hosting. Automatisk scanning og Lighthouse dokumenterer ikke fuld WCAG-overholdelse eller brugertest med mennesker.

Heroens fulde bredde er desuden kontrolleret på begge sprog ved 390, 1024, 1440, 1920 og 2560 px. En eksplicit `width: 100%` sikrer, at den maksimale højde ikke begrænser heroens bredde. Billede og hero når begge kanter uden vandret sidescroll.

## Kontaktformular – opdateret 8. december 2026

Kontaktsiderne har nu navn, e-mail og besked, Send-knap, ekstra kontaktlinks og en PHP-backend med PHPMailer. Desktop følger den nye Figma-frame; på mobil stables indholdet efter godkendelse. Navbar, footer og øvrige sider er bevaret. Labels er tilgængelige uden at ændre placeholder-layoutet; placeholders bruger den tidligere godkendte kontrastfarve. Fejl og afsendelsesstatus tilføjes kun, når formularen bruges.

**Reel maillevering er ikke aktiveret endnu:** den private SMTP-konfiguration skal sættes på Simply, og levering til mailkontoen skal testes dér. Den lokale integration er testet mod en isoleret SMTP-testserver, ikke din rigtige mailkonto.

Se [opsætning, filer, testresultater og deploymenttrin](docs/contact-setup.md). PHP-serveren på <http://127.0.0.1:8766/kontakt.html> viser designet og et ærligt fejlsvar ved manglende privat konfiguration. Den tidligere Python-server kan stadig vise siderne, men kan ikke behandle PHP.

Nye filer omfatter `contact.php`, `server/contact-service.php`, `js/contact.js`, Composer-manifester, konfigurationsskabelon, CLI-tests og kontakt-setupvejledningen. Nye assets er det opdaterede K-logo fra Figma og det eksisterende Font Awesome-systems eksternt-link-ikon. Test og tekniske valg står samlet i vejledningen.

## SKS-case – afsluttet lokalt 9. december 2026

`sks.html` og `en/sks.html` følger den opdaterede desktop-frame med originalt tekst- og billedmateriale. På mobil stables sektionerne med 24 px sidekanter efter godkendelse. Designbilledet beskæres fra bunden med samme proportioner som wireframen (`392 / 586`), så den sorte footer fjernes og billedkanterne flugter på desktop. Toppen bevares, og beskæringen gælder også mobil og begge sprog. Relaterede kort linker nu til Braunstein og DMJU med forrige/næste-angivelser. Wireframen står efter den seneste rettelse til venstre og mockuppen med tekst til højre.

SKS kan åbnes fra projektoversigten og forsidens aktive carouselbillede på begge sprog. Metadata, delingsbillede, sitemap, navigation og sprogvælger er opdateret. SKS-layoutet genbruger fælles designværdier, og den gule caseaccent er afgrænset til casesiden. Relativ linjehøjde og ombrydning af lange fagord sikrer plads ved tekstforstørrelse.

Kontrolleret lokalt i headless Chrome via Playwright:

- Begge casesider ved 320, 390, 768, 1024, 1440 og 1920 px samt 200 % tekststørrelse ved 390 px: ingen vandret sidescroll.
- Axe-core 4.10.3: ingen fundne WCAG A/AA-fejl på begge casesider ved 390 og 1440 px. Det er ikke en attest på fuld WCAG-overholdelse.
- Mobilmenu, Escape, sprogskift til samme case og links fra oversigt/carousel fungerer. Inaktive carousel-links kan ikke fokuseres; navigation og SKS-link fungerer også uden JavaScript.
- Alle casebilleder indlæses og afkodes, også ved almindelig scroll til lazy-load-billederne. Screenshots ved 390 og 1440 px er gennemgået; desktop er sammenholdt med Figma. Designbilledets topjusterede beskæring og matchende højde med wireframen er kontrolleret på begge sprog ved 320, 390 og 1440 px. Sass-build og CSS-validering passerer efter beskæringen.
- Ingen JavaScript-fejl eller fejlede HTTP-requests i browserrunden. Alle ti siders 342 lokale href/src-referencer samt srcset-kandidater findes; sitemap har ti URL'er.
- `npm run build`, `node --check js/main.js` og `git diff --check` passerer. Nu HTML Checker 26.11.28 godkender de seks berørte HTML-filer og den kompilerede CSS uden meddelelser.

Berørte filer: nye `sks.html`, `en/sks.html` og SKS-billeder; opdaterede `index.html`, `en/index.html`, `projekter.html`, `en/projects.html`, `js/main.js`, `css/styles.scss`, genereret `css/styles.css`, `sitemap.xml`, denne README og `assets/README.md`. Eksisterende ændringer uden for SKS-opgaven er bevaret. Ingen nye afhængigheder, push eller publicering. Safari, fysiske mobilenheder og brugertest med mennesker er ikke afprøvet i denne kontrol. Billedopløsningens begrænsninger står i [assetoversigten](assets/README.md#sks-case).

## DMJU og SKS – opdateret 9. december 2026

DMJU er implementeret i `dmju.html` og `en/dmju.html` med Figma-indholdet: introduktion, før/efter-sektion, billedgalleri og “Et nyt visuelt spor”. SKS viser nu fotobearbejdning før typografi og farvepalette. De to billedtekster følger fotografierne efter godkendelse, selv om deres tekstlag stadig står ved den gamle placering i Figma.

Begge cases genbruger fælles navigation, footer, typografi og caseklasser. Casespecifikke ændringer afgrænses med `case-page--sks` og `case-page--dmju`. DMJU har egne blå/grå farver i de viste designeksempler; portfolioens bordeauxfarve bevares i fælles komponenter. Mobil stables med 24 px sidekanter, og tekst samt forrige/næste-angivelser kan ombrydes ved forstørrelse.

Desktopbillederne er eksporteret fra de konkrete billednoder i Figma, så beskæringen følger mockuppen. `<picture>` skifter ved 1024 px mellem disse udsnit og fulde screenshots på mobil. UI-eksemplerne er originale SVG-eksporter med konturkonverteret tekst og alt-tekster; de er statiske illustrationer uden falske knapper, links eller hover-betjening efter godkendelse. Den danske tekst inde i de originale screenshots og illustrationer bevares også på den engelske case. Typografiprøven er mærket “Inter” i Figma, men selve prøveteksten er sat med Archivo; den observerede udformning er bevaret, og ingen ekstra webfont er indført.

DMJU er tilgængelig fra projektoversigten, carouselbilledet og SKS. De to cases linker til hinanden med forrige/næste-angivelse. Braunstein og The Herd Report er tilføjet i de efterfølgende leverancer. Ingen nye afhængigheder eller ændringer af kontaktbackend er indført. Metadata, canonical, delingsbillede og sitemap blev opdateret til tolv URL'er i denne del-leverance.

Udførte kontroller i headless Google Chrome via Playwright:

- Alle fire case-/sprogkombinationer ved 320, 390, 768, 1024, 1440 og 1920 px: ingen vandret sidescroll. Også kontrolleret ved 200 % tekststørrelse på 320 og 390 px.
- Otte axe-core 4.10.3-scanninger ved 390 og 1440 px uden fundne WCAG A/AA-fejl. Automatiske scanninger dokumenterer ikke fuld WCAG-overholdelse.
- Mobilmenu, fokusretur, Escape og sprogskift til samme case på alle fire sider; links fra oversigt og carousel samt caselinks i begge retninger afprøvet. Inaktive carousel-links kan ikke fokuseres.
- DMJU-link, navigation, sprogskift og relateret SKS-link fungerer uden JavaScript. Alle fire casesider er også kontrolleret med reduced motion.
- Alle billeder er afkodet ved almindelig scroll. Korrekt valg af mobil-/desktopudsnit, SKS-beskæring og bevarede billedtekster er verificeret. Ingen JavaScript-fejl eller fejlede HTTP-requests i browserrunden.
- Screenshots af begge cases og sprog ved 390 og 1440 px er fremstillet; dansk desktop er sammenholdt med Figma, og mobil samt engelske tekstombrydninger er gennemgået.
- Alle tolv HTML-siders 424 lokale href/src-referencer samt srcset-kandidater findes. De fire nye SVG'er er XML-valide og har ingen scripts. Assetkilder og dimensioner står i [assetoversigten](assets/README.md#dmju-case).
- Sass-build og JavaScript-syntakskontrol passerer. Nu HTML Checker 26.11.28 godkender de otte berørte HTML-filer og den kompilerede CSS uden meddelelser. Git diff er kontrolleret for whitespacefejl.

Nye filer er DMJU-siderne, `case-dmju-*`-billeder/illustrationer og `dmju-share.jpg`. Ændrede filer er begge SKS-sider, begge forsider, begge projektoversigter, Sass og genereret CSS, sitemap samt README og assetoversigt. JavaScript genbruger den eksisterende carousel-/menuadfærd. Eksisterende ændringer uden for opgaven er bevaret. Ingen commit, push, publicering eller ændringer i Figma er foretaget. Safari, fysiske mobilenheder og brugertest med mennesker afventer fortsat.

## Braunstein og SKS-billedrækkefølge – 9. december 2026

Braunstein er implementeret i `braunstein.html` og `en/braunstein.html` ud fra frame `171:1178`: hero, introduktion, wireframe/mockup, den mørke gallerisektion og styleguide med de originale logo- og teksturlag. Casebeskrivelsen bevarer forskellen mellem gruppens koncept og den individuelle indsats med wireframes og mockups. Der er ikke tilføjet nye faglige påstande. Engelske tekster er oversat fra de danske kilder; original grafik og screenshots bevares på dansk.

På SKS er billederne byttet i selve HTML-rækkefølgen. Wireframen står til venstre og mockuppen til højre; teksten bliver under mockuppen. Mobil og skærmlæserrækkefølge er wireframe → mockup → tekst. Den topjusterede beskæring af mockuppen og de matchende billedhøjder er bevaret. `case-process-column` genbruges af SKS og Braunstein, så tekstkolonnen og billedrammen har hver sit ansvar.

Braunstein genbruger fælles navigation, footer, sprogskift og caselinks. Desktop følger de eksporterede Figma-udsnit. Mobil stables med 24 px sidekanter og fulde screenshots. Styleguiden vises som original grafik med logo og bygtekstur placeret i deres oprindelige forhold; ingen ekstra webfonte er indført. Heroens hover-zoom er verificeret i Figma-varianten `183:1361`: 104 % over 400 ms med ease-out, kun ved præcis mus og uden reduced motion. Der er ingen klikfunktion på heroen.

Forsidens tredje carouselbillede og projektoversigtens Braunstein-kort linker nu til casen. SKS linker til Braunstein som forrige projekt; Braunstein linker til SKS som næste projekt. The Herd Report var ved denne levering et statisk kort og blev aktiveret 10. december. Canonical, titel, beskrivelse, Open Graph, delingsbillede og sitemap blev opdateret til fjorten eksisterende sider i denne del-leverance.

Kontrolleret lokalt i headless Chrome via Playwright:

- Begge Braunstein- og SKS-sprogversioner ved 320, 390, 768, 1024, 1440 og 1920 px samt 200 % tekststørrelse ved 320 og 390 px: ingen vandret sidescroll.
- Otte axe-core-scanninger ved 390 og 1440 px uden fundne WCAG A/AA-fejl. Mobilmenu, fokusretur, Escape og sprogskift til samme case afprøvet.
- SKS-rækkefølge, billedhøjder og tekstens placering under højre billede verificeret. Braunsteins mobil-/desktopudsnit og styleguidens tre lag samt deres dimensioner kontrolleret.
- Heroens 104 % hover, 400 ms transition og deaktiverede zoom ved reduced motion afprøvet på begge sprog.
- Carouselens sidste valg stopper ved sidste projekt, aktive links virker, og inaktive links kan ikke fokuseres. Links fra projektoversigten og mellem cases er afprøvet. Navigation, sprogskift og Braunstein-/SKS-links fungerer også uden JavaScript.
- Billeder er afkodet ved almindelig scroll; ingen JavaScript-fejl eller fejlede HTTP-requests i browserrunden. Alle fjorten siders 504 lokale href/src-referencer samt srcset-kandidater findes.
- Screenshots ved 390 og 1440 px er gennemgået for layout og tekstombrydning; Braunstein-desktop er sammenholdt med Figma. Sass-build, JavaScript-syntakskontrol, HTML/CSS-validering af de otte berørte sider og genereret CSS samt Git-whitespacekontrol passerer.

Nye filer er Braunstein-siderne, `case-braunstein-*`-billeder og `braunstein-share.jpg`. Ændrede filer er begge SKS-sider, begge forsider, begge projektoversigter, Sass og genereret CSS, sitemap, README og assetoversigt. JavaScript og kontaktbackend er genbrugt uden ændringer. Billedkilder og opløsningsbegrænsninger står i [assetoversigten](assets/README.md#braunstein-case). Ingen nye afhængigheder, ændringer i Figma, commit, push eller publicering. Safari, fysiske mobilenheder og menneskelige brugertest er ikke dækket af disse tekniske kontroller.

## The Herd Report og fælles billedhover – 10. december 2026

`herd-report.html` og `en/herd-report.html` følger frame `171:1139`: guild-hero, introduktion, PvP/Fishing/achievement-galleri, “Et digitalt samlingspunkt”, identitetssektion med Faces-billede, fire farveprøver og teksten om AI som assisterende værktøj. Kildernes indhold om egen indsats og AI bevares uden nye påstande. Engelske tekster er oversat fra de danske kilder; originale addon-skærmbilleder er uændrede.

The Herd Report betegnes efter Valdemars valg som **Eget projekt / Personal project** på oversigten og de relaterede kort. Studieprojektangivelserne for SKS, DMJU og Braunstein bevares. Herd er tilgængelig fra projektoversigten og fra DMJU/Braunstein. Alle fire cases har nu fungerende forrige/næste-links i rækkefølgen SKS → DMJU → Herd → Braunstein → SKS. Forsidens carousel har fortsat kun SKS, DMJU og Braunstein.

Forrige/næste-billeder og projektoversigtens billeder deler CSS-regler for `transform`, 300 ms varighed, ease-out og 103 % zoom. `overflow: hidden` afgrænser zoom til billedrammen; tekst, caseangivelse og layout bevæger sig ikke. Hover gælder selve billedet ved præcis mus. Reduced motion deaktiverer både transformation og overgang. Der tilføjes ingen JavaScript eller nye afhængigheder til effekten.

Mobil følger de tidligere godkendte caseprincipper med 24 px sidekanter, stablede billeder og indholdsbestemte højder; der er ingen særskilt Herd-mobilframe i den undersøgte Figma-side. Heroen bruger det præcise eksporterede desktopudsnit fra 1024 px og det fulde guild-screenshot på mobil. Addonets viste UI forbliver screenshots. Metadata, canonical, Open Graph, sprogskift og sitemap er opdateret til seksten sider.

Udførte lokale kontroller i headless Google Chrome via Playwright:

- Begge Herd-sprogversioner ved 320, 390, 768, 1024, 1440 og 1920 px samt 200 % tekststørrelse ved 320 og 390 px: ingen vandret sidescroll. Billedrækkefølge og bevarede proportioner verificeret.
- Fire axe-core 4.10.3-scanninger ved 390 og 1440 px uden fundne WCAG A/AA-fejl. Mobilmenu, Escape, fokusretur og sprogskift til samme case afprøvet. Automatisk scanning dokumenterer ikke fuld WCAG-overholdelse.
- Samtlige 16 forrige/næste-billeder på de fire cases og begge sprog er sammenlignet med oversigtens beregnede hover-stil: 103 %, 300 ms og ease-out. Billedramme, overskrift og caseangivelse holder deres placering. Hover på teksten alene giver ingen zoom.
- Reduced motion og synligt tastaturfokus kontrolleret på alle caselinks. Touch-visning giver ingen vedvarende hover-zoom. Alle fire cases er desuden kontrolleret ved mobilbredde.
- Links fra oversigten og mellem cases er afprøvet, og de tre eksisterende carouselvalg er bevaret. Navigation, sprogskift og Herd-/DMJU-links fungerer også uden JavaScript.
- Alle Herd-billeder afkodes ved almindelig scroll. Ingen JavaScript-fejl eller fejlede HTTP-requests i browserrunden. Alle seksten siders 580 lokale href/src-referencer samt srcset-kandidater findes.
- Screenshots af Herd på begge sprog ved 390 og 1440 px er gennemgået; desktop er sammenholdt med Figma. Sass-build, JavaScript-syntakskontrol, HTML/CSS-validering af de otte berørte sider og genereret CSS samt Git-whitespacekontrol passerer.

Nye filer er Herd-siderne, `case-herd-*`-billeder og `herd-share.jpg`. Ændrede filer er begge projektoversigter, begge DMJU-sider, begge Braunstein-sider, Sass og genereret CSS, sitemap, README og assetoversigt. SKS genbruger hover-effekten gennem fælles CSS uden HTML-ændringer. [Assetoversigten](assets/README.md#the-herd-report) beskriver kilder, dimensioner og billedstørrelser. Eksisterende staged og øvrige brugerændringer er bevaret. Ingen ændringer i Figma, commit, push eller publicering. Safari, fysiske mobilenheder og menneskelige brugertest er ikke dækket af disse tekniske tests.

## Forsidekopi – 13. december 2026

Begge forsider følger nu præcis framen `471:2331` med nye lokale billedkilder, hero-beskæring, højrestillet “Creative by Nature”, fire projektpaneler og lys kontaktsektion. Kontaktsektionen står før marqueen og bruger baggrund `#F5F5F5`, mørk tekst og en sort konturknap, der bliver bordeaux med lys tekst ved hover. Den eksisterende mailadresse er bevaret som destination. Metadata og canonical-adresser er bevaret; kun forsiderne bruger det nye `home-share.jpg`. Sitemap og sideadresser er uændrede.

Desktopaccordionen følger komponenten `473:2369` og dens fire varianter. Ved 1320 px indholdsbredde er panelet 700 px højt, det aktive projekt 900 px bredt, de øvrige 132 px med 8 px mellemrum. Alle fire billeder, K-mærker, toninger, gradienter, titler, undertitler og pile er med. Figmas 600 ms ease-in-out er oversat til CSS-overgange i panelbredde og tekst-/toningsskift. Projektsektionen starter ved y=1493 og kontaktsektionen ved y=2347 i den danske 1440 px-visning, svarende til Figma. Højder er indholdsbestemte, så oversættelser og tekstforstørrelse kan ændre sidens længde.

`data-project-showcase` afgrænser den nye JavaScript-komponent. Ét aktivt indeks styrer begge visninger. Mobilknapper har `aria-pressed`, og almindelige links bruges til navigation. På desktop er alle fire links tilgængelige; på mobil kan skjulte projektlinks ikke fokuseres. Fokus prioriteres over pointerhover, og et tofarvet fokusomrids giver en synlig markering over både lyse og mørke billeder. Den gamle desktopcarousel og dens ubrugte CSS-/JavaScript-regler er fjernet. Ingen dependencies eller backend er ændret.

Godkendte tilpasninger og kendte forskelle: den eksisterende mobile forsideframe indeholder stadig tre projekter og bordeaux kontaktsektion. Den valgte tilpasning viser fire projektvalg og den nye lyse kontaktsektion. Fast navbar, farveskift efter heroen, sprogvalg og footer genbruges fra projektets fælles komponenter. Den synlige pausebetjening giver fortsat en ekstra 60 px række over marqueeteksten. Den eksisterende fælles footer er omkring 645 px høj ved 1440 px mod Figmas 662 px; denne tidligere forskel er ikke ændret i leverancen. Heroens eksisterende læsbarhedsgradient er bevaret. Reduced motion giver øjeblikkeligt projektskift og statisk, ombrudt marquee.

Gennemførte kontroller i headless Google Chrome via Playwright:

- Begge sprog ved 320, 390, 768, 1024, 1440, 1920 og 2560 px: ingen vandret sidescroll. Alle fire projekter er valgt og deres billeder afkodet ved hver bredde. Også kontrolleret ved 200 % tekststørrelse på 320 og 390 px med alle fire valg.
- Fire axe-core 4.10.3-scanninger ved 390 og 1440 px uden fundne WCAG A/AA-fejl. Det er ikke en attest på fuld WCAG-overholdelse.
- Hover og fokus på alle fire desktopprojekter, præcise 900/132/132/132 × 700 px panelmål, bevaret valg ved mouseleave, fokusprioritet og skift mellem desktop/mobil kontrolleret. Lineære piletaster, Home og End fungerer på mobil.
- Alle fire caselinks afprøvet på begge sprog. Skjulte mobilpanellinks kan ikke fokuseres, og fokus flyttes fra skjulte valgknapper til det valgte link ved skift til desktop. En touchtablet ved 1024 px bruger carousel og kan åbne Herd-casen.
- Fast navbar skifter transparent → off-white → transparent uden højdeskift. Mobilmenu, Escape, fokusretur, baggrundens scroll-lock, gendannet scrollposition og sprogskift til samme forside kontrolleret.
- Reduced motion, marquee-pause/start og kontaktknappens mailto-destination og bordeaux hover afprøvet. Uden JavaScript er alle fire kort med billedtekst og links tilgængelige på begge sprog.
- Ingen JavaScript-fejl eller fejlede HTTP-requests i browserrunden. Alle seksten siders 592 lokale href/src-referencer samt srcset-kandidater findes. Sitemap indeholder stadig seksten URL'er.
- Screenshots af begge sprog ved 390 og 1440 px er gennemgået, og desktop er sammenholdt med et nyt Figma-screenshot af Forsidekopi. Sass-build, JavaScript-syntakskontrol, Nu HTML Checker 26.12.12 for begge forsider og genereret CSS samt Git-whitespacekontrol passerer.

Ændrede filer er `index.html`, `en/index.html`, `js/main.js`, `css/styles.scss`, genereret `css/styles.css`, README og assetoversigt. Nye assets er `home-*`-billeder, `home-share.jpg` og to originale K-logoer; kilder og størrelser står i [assetoversigten](assets/README.md#forsidekopi). Eksisterende brugerændringer uden for forsiden er bevaret. Testværktøjer ligger midlertidigt uden for projektet. Ingen ændringer i Figma, commit, push eller publicering. Safari, fysiske mobilenheder og menneskelige brugertest er ikke dækket af kontrollen.

## Resterende arbejde

- Lad Valdemar afprøve centrale brugeropgaver og dokumentér reelle brugertest og iterationer til eksamen.
- Kontrollér Safari og faktiske mobile enheder. Den nuværende browserdækning er Chrome; mobilbredder er viewport-tests.
- Alle fire cases er kodet. Kontrollér til eksamen, at SKS, DMJU og Braunstein opfylder kravet om uddannelsescases med relevante beskrivelser og refleksioner; The Herd Report er et eget projekt. Antallet af kodede cases dokumenterer ikke i sig selv opfyldelse af alle indholdskrav.
- Gennemlæs gerne de engelske formuleringer, og indarbejd eventuelle sproglige præferencer. De er oversat fra det eksisterende danske indhold uden nye faglige påstande.
- Tilføj gensidige `hreflang`-referencer ved publicering, når begge sprogversioner er offentligt tilgængelige.
- Kontrollér offentlige links, canonical-URL'er, indeksering, HTTPS og cache/compression på Simply.com i forbindelse med en senere, særskilt godkendt publicering.
- Den private kontaktformular-konfiguration og rigtig SMTP-levering på Simply afventer opsætning og særskilt aftale om upload.
- Ingen commit, push eller publicering er foretaget i denne implementering.

## Kontaktkopi — opdatering 13. december 2026

Kontaktsiderne følger nu desktopframe `492:3035`. Heroen bruger syv originale billeder fra `496:2444` og komponenten `498:2949`. Ved 1440 px er heroen 1007 px høj, startbredderne er 205/205/205/205/205/205/210 px, og aktivt panel er 540 px med seks paneler på 150 px. Bogstaverne viser KONTAKT / CONTACT. Aktive tekster, billedudsnit og bordeauxfarvede bogstaver følger de individuelle Figma-varianter. Overgangen er 500 ms ease-in-out; der er ingen automatisk rotation.

Hover åbner et desktop-panel; mouseleave gendanner udgangspunktet, medmindre et panel har tastaturfokus. Fokus har prioritet over musen. Tab, venstre/højre, Home/End og Escape er understøttet. På mobil vælges et panel med tryk og lukkes med et nyt tryk. Den udvidede række kan scrolle inden for heroen, mens alle paneler bevarer mindst 44 px brede trykflader. JavaScript centrerer det valgte panel uden at flytte sidens lodrette position. Denne mobiltilpasning er særskilt godkendt; den gamle mobilframe `232:1611` viser ikke den nye hero. Reduced motion fjerner overgangene. Uden JavaScript er billedrækken statisk og formularen bruger almindelig POST.

Bordeauxfelt og formular begynder ved y≈1240 ved 1440 px; footeren begynder ved y≈1925. Den ekstra kontaktsektion er fjernet som i Kontaktkopi. Kontaktlinks findes fortsat i footeren. Mobilnavigation er fortsat lys; desktopnavigation genbruger det eksisterende Intersection Observer-farveskift. Den fælles footer er bevaret og er cirka 17 px kortere end Figmas 662 px; denne eksisterende forskel er ikke ændret. Formularens feltnavne, endpoint, validering, statusbeskeder og indvendige fokusmarkeringer er bevaret.

Berørte filer: `kontakt.html`, `en/contact.html`, `css/styles.scss`, genereret `css/styles.css`, `js/main.js`, `js/contact.js`, denne README, `assets/README.md` og 21 nye WebP-filer under `assets/images/contact-panel-*`.

Gennemførte kontroller i Chrome via Playwright:

- Begge sprog ved 320, 390, 768, 1024, 1440 og 1920 px, alle syv valg uden vandret sidescroll. Billeder og lokale destinationer findes og indlæses.
- Fire axe-core-scanninger ved 390/1440 px uden rapporterede WCAG A/AA-fejl. Dette er tekniske kontroller, ikke en brugertest eller fuld WCAG-attest.
- Hover, nulstilling, fokusprioritet, piletaster, Home/End, Escape, touch-åbning/lukning og synligt aktivt panel. Reduced motion og statisk visning uden JavaScript er kontrolleret.
- Navigationens farveskift uden højdeskift, mobilmenu, Escape og fokusretur. Header, dialog og footer er sammenlignet med kopierne før denne ændring og har uændret HTML-indhold.
- Formularens ugyldige felter og fokus samt simulerede HTTP-fejl/succes: feltindhold bevares ved fejl og nulstilles ved succes. Ingen mail er sendt i browserkontrollen.
- 200 % tekst ved 320 og 390 px på begge sprog. En fundet overskrifts-overløbsfejl ved 320 px er rettet med tekstombrydning.
- Visuel sammenligning med Figma-screenshot og aktive panelvarianter. Sass-build, JavaScript-syntaks, HTML/CSS-validering med VNU 26.12.12 og Git diff-kontrol passerer. Ingen konsolfejl eller HTTP-fejl under den afsluttende billed-/layoutkontrol.

PHP-backend er ikke ændret eller genkørt i denne opdatering; den tidligere PHP-testkørsel står i `docs/contact-setup.md`. Produktionens SMTP-konfiguration og rigtig Simply-maillevering mangler fortsat. Safari og fysisk mobil er ikke afprøvet her. Ingen push eller publicering er foretaget.

## Kontaktlinks og fjernet pauseknap — 14. december 2026

Efter Valdemars anmodning er pauseknappen og dens ekstra række fjernet fra begge forsider. Tilhørende JavaScript og ubrugt kontrol-/pause-CSS er fjernet. Marquee-sporet fortsætter med samme 20 sekunders loop og er stadig statisk ved `prefers-reduced-motion`. De tidligere beskrivelser af en pauseknap dokumenterer den gamle version; der er nu ingen særskilt pausekontrol.

Kontaktaccordionens panel 2, 4 og 6 er almindelige links til henholdsvis `mailto:contact@korsgaardcopenhagen.dk`, `tel:+4523985132` og den eksisterende LinkedIn-profil. Hele billedet er klikbart. Desktopklik og Enter følger linket; på touch udvider første tryk panelet, mens næste tryk følger linket i samme browserkontekst. Linkene virker direkte uden JavaScript. Øvrige paneler er fortsat knapper. Ingen knapper er indlejret i links; `aria-pressed` bruges kun på knapperne. Alle paneler har stabile `data-panel`-numre, og den fælles `.is-active`-klasse styrer udseendet, så blandingen af elementtyper ikke ændrer billedrækkefølge, forskydninger eller farver.

Ændret: `index.html`, `en/index.html`, `kontakt.html`, `en/contact.html`, `js/main.js`, `js/contact.js`, `css/styles.scss`, genereret `css/styles.css` og denne README. Formularen og backend er bevaret. Ingen assets er udskiftet.

Kontrolleret i Chrome via Playwright: alle fire sider ved 320, 390, 768, 1024, 1440 og 1920 px uden vandret sidescroll eller JavaScript-fejl; otte axe-scanninger ved 390/1440 px uden rapporterede fejl; marquee-animation og reduceret bevægelse; korrekte desktopbredder i hvile og aktiv tilstand; tastaturvalg og Escape. Alle tre links på begge sprog er afprøvet med desktopklik og med mobilens to tryk. Navigation blev opsnappet lokalt i testen, så der blev hverken åbnet mailprogram, ringet eller besøgt LinkedIn. Linkdestinationer uden JavaScript er kontrolleret. Sass-build, JavaScript-syntaks, HTML/CSS-validering og Git diff-kontrol passerer. Ingen push eller publicering.

Hoverrettelse 14. december 2026: `.contact-hero-panel:hover` fastholder den lyse tekstfarve og overstyrer den generelle `a:hover { color: inherit; }`, som fik kontaktlinkenes små tekster til at blive mørke. De store aktive bogstaver bevarer bordeauxfarven. Ændret i `css/styles.scss` og genbygget i `css/styles.css`. Hover og tastaturfokus på mail-, telefon- og LinkedIn-panelerne er kontrolleret i Chrome på begge sprog; Sass-build, CSS-validering og Git diff-kontrol passerer.
