# AGENTS.md — Korsgaard Copenhagen

## Formål og samarbejde

Hjælp Valdemar Korsgaard med at kode og dokumentere sin personlige portfolio til 1. semester på multimediedesigneruddannelsen. Domænet er `korsgaardcopenhagen.dk`. Projektet skal vise Valdemars arbejde og være så overskueligt, at han selv kan forklare kode, designvalg og proces til eksamen.

Svar på konkret dansk. Forklar kort hvad du ændrer, hvorfor og hvordan det kontrolleres. Arbejd i små, gennemskuelige trin. Denne fil skal ligge som `AGENTS.md` i roden af det faktiske PhpStorm-projekt.

## Kilder og status

Kontrolleret 7. december 2026:

1. **Primær eksamenskilde:** `Eksamensopgave, 1. semester - E2026 - 001.pdf`, “En knivskarp portfolio”, tre sider. Originalvedhæftningen er læst fra samtalen [Lav eksamensprompt](chatgpt-conversation://6b0d427a-9a38-83eb-a01f-61de577d7c0e). Henvisninger nedenfor gælder PDF'ens sider, ikke tidligere AI-opsummeringer. Find PDF'en i projektmaterialet ved senere tvivl; opfind ikke krav eller sidetal.
2. **Aktuelt design:** [Figma — Figmamockup](https://www.figma.com/design/hd4Ot0DNrCorFZ8nHUEkIV/?node-id=4-4), fileKey `hd4Ot0DNrCorFZ8nHUEkIV`, side `Figmamockup` (`4:4`). Frames, udvalgte egenskaber og screenshots er læst uden designændringer.
3. **Supplerende kontekst:** [Eksamensportfolio planlægning](chatgpt-conversation://6b0d43cd-c0d4-83ed-8942-3a2df1e601c1). Tidligere layoutidéer er forslag og må ikke overtrumfe aktuelle Figma-frames.

Betegnelser i denne fil:

- **Eksamenskrav:** dokumenteret i originalopgaven.
- **Designobservation:** observeret i Figma på kontroldatoen; genkontroller før implementering.
- **Arbejdsregel:** Valdemars instruktion til agenten.
- **Forslag:** teknisk eller faglig anbefaling, ikke et ekstra eksamenskrav.

## Dokumenterede eksamenskrav

Fra side 2:

- Personlig portfolio med forside, personlig profilside og faglige kompetencer, mindst tre cases fra uddannelsen samt kontaktinformation.
- Cases skal have relevante billeder, beskrivelser og refleksioner over arbejdet. **Tre cases og tre kodede sider er forskellige krav.** Fire hovedsider opfylder ikke i sig selv casekravet.
- Personlig, sammenhængende visuel identitet dokumenteret i moodboard og Style Guide med farver, typografi, billedstil og eventuelle grafiske elementer. Bevidst arbejde med layout, hierarki og designprincipper.
- Designproces med Double Diamond, målgruppeundersøgelse, research af eksisterende portfolios og brugerrejse. Faglige valg dokumenteres, og løsningen forbedres gennem brugertest og iteration.
- Wireframes og mockups til både mobil og desktop samt en interaktiv, klikbar Figma-prototype. Struktureret Figma-fil med Components, Color Styles og Text Styles.
- Responsivt website med **mindst tre kodede sider i HTML og CSS**, semantisk kode, **Mobile First og Flexbox**.
- Versionsstyring med Git og GitHub samt publicering på eget domæne.
- Bootstrap er udtrykkeligt en mulighed, ikke et krav. JavaScript kan understøtte interaktioner, men erstatter ikke HTML/CSS-kravene.

Aflevering og dokumentation, side 2–3:

- Arbejdsperiode 30. november–18. december 2026. Aflevering i WISEflow **18. december 2026 kl. 12.00**, dansk tid.
- Synopsis som PDF, højst **4.800 tegn inklusive mellemrum**. Forside, litteraturliste, billeder, screenshots og bilag tæller ikke med.
- Forsiden skal vise navn og fungerende, offentligt tilgængelige links til publiceret website, Figma og GitHub-repository.
- Vigtig dokumentation skal stå i selve synopsen; gennemlæsning af bilag og ekstramateriale kan ikke forventes.
- Mundtlig præsentation på 10 minutter efterfulgt af 10 minutters eksamination.
- PDF'ens foreslåede synopsisdisposition er et indholdsforslag, ikke en obligatorisk kapitelstruktur.

## Inspicer projektet før enhver kodeændring

**Arbejdsregel:** Start med at læse filstruktur, eksisterende AGENTS-filer, README, relevante HTML/CSS/JS-filer, assets, eventuelle konfigurationsfiler og Git-status. Undersøg faktisk start- og testmetode. Rapportér kort hvad der findes, og hvad der mangler.

- PhpStorm er en editor; antag ikke PHP, server, database, CMS, React, Vite, npm eller anden teknologistak.
- Bevar eksisterende navngivning og struktur, når den fungerer. Overskriv aldrig brugerens ændringer eller flyt assets uden aftale.
- Den mappe, hvor denne vejledning blev lavet, indeholdt `brandmoenster/`, `double-diamond/`, `skills-logoer/` og `skills-logoer.zip`, men ingen hjemmesidekode eller Git-mappe. Det dokumenterer **ikke** indholdet af et andet PhpStorm-projekt.
- Undersøg billeder, SVG'er, fonte og rettigheder før brug. Lokale brandmønstre er ikke automatisk det valgte logo i de aktuelle frames.
- Opret ikke frameworks, afhængigheder, build-system eller backend alene for at komme i gang. Ved et tomt projekt er almindelig HTML/CSS med lidt JavaScript et forslag, der først begrundes over for Valdemar.

## Inspicer Figma før kodning

**Arbejdsregel:** Åbn de faktiske desktop- og mobilframes og relevante komponenter før hver side implementeres. Brug de nødvendige Figma-skills og læseværktøjer. Se både struktur/egenskaber og screenshot; et framenavn beviser ikke, at siden er færdig. Undersøg tekst, billedudsnit, synlighed, states, prototypelinks og interaktioner. Ændr ikke Figma uden en særskilt anmodning.

### Verificerede hovedframes

| Side | Desktop, 1440 px | Mobil, 390 px | Observeret indhold |
| --- | --- | --- | --- |
| Forside | `72:323` | `232:1103` | Butiksfoto som hero, “Digital Design Studio”, “Precision / Craftsmanship / Identity”, “Creative by Nature”, udvalgte projekter, marquee, kontakt-CTA og footer |
| Projekter | `118:735` | `232:1321` | “Udvalgte projekter”, SKS, Dansk Modeljernbane Union, The Herd Report og Braunstein med eksisterende billeder, kategorier og caseangivelse |
| Om Korsgaard | `127:874` | `232:1430` | “Om mig”, portræt, præsentation, kontaktknap, værktøjer og kompetencer |
| Kontakt | `171:1217` | `232:1611` | “Kontakt”, bordeauxfelt med “Det næste kreative kapitel”, K-monogram og fælles footer |

De fire hovedsider har reelle desktop- og mobilmockups. Det er ikke en attest på, at alle indholdspunkter og prototypetilstande er færdiggjort. Kontakt er sparsom: desktop har et tomt område ved siden af bordeauxfeltet, og kontaktoplysningerne står i footeren. Tilføj ikke en formular, CV-download eller ny kontakttekst som om den fandtes i designet.

Mobilmenuens åbne frame er `236:1512` (“Mobil · Burgermenu åben”), med Forside, Projekter, Korsgaard og Kontakt. Mobilnavbar `232:1024`; mobilfooter `232:1061`.

### Cases og afgrænsning

- Projektoversigten viser SKS, Dansk Modeljernbane Union, The Herd Report og Braunstein. Forsidens carousel har tre projekter: SKS, Dansk Modeljernbane Union og Braunstein. Tilføj ikke automatisk et fjerde carousel-element.
- Bevar den synlige angivelse **“Fiktiv case · Studieprojekt”** fra designet. Omtal ikke studieprojekter som betalte kundeopgaver. Afklar konkrete uoverensstemmelser, hvis Valdemars kilder dokumenterer en anden rolle.
- SKS-frame `118:774` har indhold, men også ufærdig placering af materiale; flere projektbilleder ligger uden for selve framen. Der er ikke verificeret en tilsvarende mobilcaseside. Betragt den som arbejde under udvikling.
- `171:1100` (“DMJU”), `171:1139` (“Herd report”) og `171:1178` (“Braunstein”) er overvejende skaller med navigation og footer. Opret ikke færdige casesider ud fra navnene.
- Bevar den dokumenterede individuelle rolle og adskil den fra gruppens arbejde. SKS-teksten nævner Figma-design, Photoshop, HTML/CSS samt research og test som del af gruppens løsning; det er designtekst, ikke dokumentation for konkrete testresultater.
- Opfind aldrig interviews, citater, researchfund, brugertest, effektmålinger, kunder, links, erfaringer eller refleksioner. Bed om manglende materiale, og markér huller i arbejdsoversigten. Publicér ikke påfund som indhold.
- Afklar, hvilke mindst tre cases der opfylder kravet om cases fra uddannelsen. Antag ikke, at et addon fra egen praksis alene kan erstatte dette krav.

## Faktiske designværdier

**Designobservationer**, aflæst fra aktuelle noder. CSS-navnene nedenfor er forslag; der er ikke verificeret en komplet variabelbaseret tokenstruktur. `Style Tile` (`14:42042`) indeholder primært rasterbilleder; den dokumenterer ikke i sig selv redigerbare Color/Text Styles.

| Rolle / foreslået token | Observeret værdi og anvendelse |
| --- | --- |
| `--color-background` | `#F6F3F2`, hovedbaggrund |
| `--color-accent` | `#5A0C17`, marquee og mobilfooter; gennemgående bordeauxudtryk |
| `--color-ink` | `#121216`, bl.a. sektionsoverskrifter og metadata |
| Sort / hvid | `#000000` og `#FFFFFF` i tekst og grafik |
| Lys tekst | `#F5F5F5` i bl.a. forsidens CTA/hero-undertekst |
| Displayfont | Archivo; hovedsidetitler ExtraLight, vægt 200 |
| Tekstfont | Quicksand; Regular 400, Medium 500, SemiBold 600 og Bold 700 afhængigt af rolle |
| Sidetitel | Archivo ExtraLight 128 px desktop / 52 px mobil |
| Sektionsoverskrift | Quicksand Medium 48 px desktop / typisk 30 px mobil |
| Præsentation, Om | Archivo Regular 36 px desktop / 28 px mobil |
| Kontaktbudskab | Archivo Medium 64 px desktop / 48 px mobil |
| Om-brødtekst | Quicksand Regular 20 px desktop / 18 px mobil |
| Værktøjer/kompetencer | 24 px desktop; mobil typisk titel 20 px Bold og beskrivelse 17 px Regular |
| Projektmetadata | Desktop 14 px Medium; mobil 13 px Medium. Caseangivelse 12 px |
| Footer | Quicksand, primært 16 px; mindre bundtekst på mobil |
| Mobil linjehøjde | Mange tekstlag er 140 %; hero har også 100 % og 125 %. Kontroller den konkrete rolle |
| Navbar | 122 px desktop / 76 px mobil; desktoplogo ca. 203 × 35 px |
| Sidekanter | Typisk 60 px desktop ved 1440 px / 24 px mobil ved 390 px |
| Desktop indhold | 1320 px ved 1440 px; to projektkolonner på 650 px med 20 px mellemrum |
| Marquee | 120 px høj desktop / 60 px mobiludsnit; Archivo Medium 36 px i desktopkomponenten |

Brug CSS custom properties til genbrug. Bevar firkantede projektbilleder og redaktionel luft; giv ikke alle elementer runde hjørner. Knapper og sprogvalg har deres egne afrundede former. Aflæs præcise radius-, spacing- og hoverværdier på de relevante komponenter, frem for at opfinde en universel skala.

Nogle metadata bruger 50–60 % opacity. Det er en designobservation, ikke en godkendelse af kontrasten. Kontroller den resulterende farve på baggrunden og foreslå en konkret tilgængelig rettelse ved fejl.

## Komponenter og adfærd

Genbrug fælles HTML-struktur og CSS-klasser for navigation, footer, projektkort, knapper, sprogvælger og marquee inden for projektets eksisterende teknik.

- Desktopnavbar: `90:528`, nav-states i `72:482`; footer: `206:2689`. Aktiv side vises visuelt og med `aria-current="page"`. Logo linker til forsiden.
- Case Carousel: `103:60`, tre varianter. Vis både billed- og tekstskift som i den aktuelle prototype. Brug knapper til valg, links til navigation, og sørg for tastaturbetjening. Automatisk rotation må ikke antages uden verificeret adfærd.
- Knapvarianter: `183:1349` og `190:1397`. Undersøg default/hover samt en synlig fokus-state i implementationen.
- Mobilmenu: rigtig knap med tilgængeligt navn, `aria-expanded` og `aria-controls`; luk via lukknap, Escape og sidevalg. Skjulte links må ikke kunne fokuseres. Bevar fokus fornuftigt, og returnér det til menuknappen ved lukning. Brug kun fokusfælde, hvis menuen faktisk implementeres som modal.
- Kontaktoplysninger i Figma: `contact@korsgaardcopenhagen.dk` og `23 98 51 32`; brug `mailto:` og `tel:+4523985132`. LinkedIn er vist, men destinationsadressen skal verificeres i eksisterende materiale. Opfind ikke URL eller CV-fil.

### Navbar ved scroll

**Dokumenteret i Figma:** Forsiden `72:323` har vertikal prototypescroll og én fast child. De øvrige syv hovedframes har ingen fast child i den aflæste frameopsætning. Forsidens screenshot viser navigation hen over heroen; øvrige sider har lys navbar.

**Ikke dokumenteret:** En fuldstændig hide-on-scroll/show-on-scroll-regel, scrolltærskel eller fælles sticky-adfærd for alle sider. Lov ikke, at disse detaljer er verificeret.

**Forslag, kræver godkendelse før indførelse:** En navbar, der er synlig øverst, skjules ved scroll ned og vises ved scroll op; altid synlig ved tastaturfokus og åben mobilmenu, og med læsbar baggrund efter heroen. Afklar først ønsket adfærd og præcise tilstande med Valdemar. Hvis fast position anvendes, undgå indholdsspring, overlappede ankre og skjult fokus. Brug kun begrænset JavaScript til scrolltilstande og respekter reduceret bevægelse.

### Marquee

**Dokumenteret:** `194:15` er “Marquee / Kontinuerligt loop”. Start `194:16` skifter lineært til slut `194:34` over 20 sekunder og nulstiller derefter uden transition. `194:11` indeholder fagord adskilt af K-logoer: VISUEL IDENTITET, DIGITALT DESIGN, BRANDING, KONCEPTUDVIKLING, DESIGN, IMPLEMENTERING, TYPOGRAFI, KOMPOSITION og INTERAKTION.

Implementér et sømløst CSS-loop med genbrugt logo og målt sporbredde. Kopiér ikke Figmas pixelkoordinater som web-layout. Hold dublerede spor ude af tilgængelighedstræet med `aria-hidden="true"`, og læs indholdet én gang. Brug ikke HTML-elementet `<marquee>`. Tilbyd pause/stop for vedvarende bevægelse og statisk visning ved `prefers-reduced-motion: reduce`. Hoverpause alene er ikke nok til touch- og tastaturbrugere.

## Responsiv implementering

**Arbejdsregel:** Mobile-first CSS og Flexbox til relevante layouts. Brug naturligt dokumentflow, fleksible bredder og indholdsbestemt højde; reproducer ikke hele frames med absolut positionering eller faste sidehøjder.

- Mobil er reference ved 390 px, desktop ved 1440 px. Siden skal også fungere imellem og uden for disse mål.
- Mobilprojekter står i én kolonne i rækkefølgen SKS, Dansk Modeljernbane Union, The Herd Report, Braunstein. Desktop kombinerer fuld bredde med to forskelligt høje projektkort i midten.
- Om-sidens portræt og præsentation stables på mobil; værktøjer og kompetencer følger de eksisterende mobillister.
- Bevar samme tekster, billeder, logoer og indhold på tværs af enheder. Tilpas beskæring med `object-fit`/`object-position` efter de faktiske mobilframes. Skær ikke vigtig tekst i mockupbilleder væk uden kontrol.
- Vælg breakpoints efter det punkt, hvor indhold og navigation ikke længere passer. Eksempelvis 768/1024 px er forslag, ikke Figma- eller eksamenskrav.
- Brug relative enheder og eventuelt `clamp()` mellem observerede typografistørrelser. Undgå utilsigtet horisontal sidescroll, afklippet e-mail og overlap ved zoom.
- Optimer eksisterende billeder, angiv dimensioner/aspect-ratio, og lazy-load billeder under folden. Prioritér heroen; lazy-load ikke ukritisk det vigtigste første billede.

## Sprog

**Designobservation:** Sprogvælger `72:464` har DK/EN-tilstande. Dansk indhold og enkelte engelske brandtekster er verificeret; en komplet engelsk version er ikke verificeret. Tosprogethed er ikke et dokumenteret eksamenskrav.

Brug `lang="da"` på danske sider og `lang="en"` på faktiske engelske sider. Bevar godkendte brandtekster. Indfør ikke en falsk sprogvælger, der ikke skifter indhold. Hvis EN skal aktiveres, afklar oversættelser og URL-struktur med Valdemar og oversæt også navigation, metadata, alt-tekster og tilgængelige navne. Brug kun `hreflang`, når de tilsvarende offentlige sider findes.

## Kvalitet: tilgængelighed, SEO og sikkerhed

Følgende er arbejdsregler og anbefalet kvalitetsniveau; den konkrete WCAG-version og SEO-pakke er ikke angivet som særskilte eksamenskrav i PDF'en.

- Arbejd efter WCAG-principperne: opfattelig, anvendelig, forståelig og robust. Sigt mod WCAG 2.2 AA som kvalitetsmål.
- Brug `header`, `nav`, `main`, `section`/`article` og `footer` efter betydning. Én tydelig hovedoverskrift per side og logisk overskriftshierarki. Tilføj spring-til-indhold-link.
- Links navigerer; knapper udfører handlinger. Alle funktioner skal virke med tastatur og have tydeligt fokus. Undgå hover som eneste adgang til indhold.
- Kontroller tekstkontrast, normalt mindst 4,5:1 og stor tekst mindst 3:1, samt relevante kontroller og fokusmarkeringer. Brug ikke farve alene som signal.
- Giv meningsfulde billeder konkret alt-tekst; dekorative billeder har tom alt-tekst. Beskriv ikke et mockupbillede som et fungerende website. Logoer og ikoner skal have navn, når de er eneste betjening.
- Sigt mod 44 × 44 px trykflader som i mobilmenuen; kontroller også zoom, tekstforstørrelse og reduced motion. En automatisk scanning beviser ikke fuld tilgængelighed.
- SEO: unikke og præcise sidetitler og beskrivelser, læsbare URL'er, korrekt viewport og UTF-8. Brug faktisk indhold, favicon og eksisterende delingsbillede. Canonical og sitemap skal pege på de reelle offentlige adresser ved publicering.
- Opfind ikke anmeldelser, kunder, adresser eller strukturerede data. Tilføj ikke tracking eller tredjepartsscripts uden aftale.
- Gem aldrig passwords, tokens eller hostingoplysninger i HTML, JavaScript, Git eller denne fil. Undersøg eksisterende ignore-regler. Del ikke `.env` eller private kontaktdata i logs.
- Bevar HTTPS og korrekte eksterne links; brug passende `rel` ved nye faner. Ingen evalueret brugerinput eller usikker indsættelse via `innerHTML`.
- En kontaktformular kræver særskilt godkendelse og reel serverbehandling, validering og spam-/misbrugsbeskyttelse. Vis aldrig en falsk “sendt”-bekræftelse. Den nuværende kontaktmockup kræver ikke en backend.

## Foreslået struktur ved et tomt projekt

Kun et forslag efter inspektion og godkendelse; ændr ikke en fungerende eksisterende struktur for at matche det:

```text
AGENTS.md
index.html
projekter.html
om-korsgaard.html
kontakt.html
assets/
  css/style.css
  js/main.js
  images/
  icons/
  fonts/
README.md
```

Opret kun mapper og filer, der bliver brugt. Casesider tilføjes, når deres design og indhold er afklaret. Brug ikke PHP-includes alene fordi editoren er PhpStorm. En delt komponentløsning skal passe til den faktiske hosting og teknik.

## Trinvis arbejdsform og godkendelse

1. **Kortlæg:** Inspicer projekt og Git-status, læs opgaven, kontroller relevante Figma-frames og eksisterende assets. Angiv mangler og foreslå en lille konkret opgave.
2. **Grundlag:** Aftal struktur og teknik ved et tomt projekt. Udled genbrugelige farver, typografi og komponenter fra designet.
3. **Fælles dele:** Implementér og vis navigation, mobilmenu, footer og knapper. Kontroller tastatur og mobilbredde.
4. **Sider:** Byg én side ad gangen, først mobil og derefter desktop. Foreslå rækkefølgen Forside → Projekter → Om Korsgaard → Kontakt. Vis resultatet og kontroller mod begge frames.
5. **Interaktion:** Tilføj carousel, marquee og eventuelt aftalt navbar-scroll. Afklar EN og ufærdige cases separat.
6. **Kvalitet:** Test den leverede del, ret fejl og dokumentér reelle resultater. Lad Valdemar afprøve centrale brugeropgaver.
7. **Aflevering:** Kontroller casekrav, links, GitHub, domæne og offentlig adgang. Publicér kun efter konkret aftale om den færdige leverance.

**Indhent Valdemars godkendelse før større ændringer:** ny teknologistak eller afhængigheder, omfattende filflytning, ændret informationsarkitektur, nye sider eller væsentligt nyt indhold, redesign, ny scrolladfærd, backend, tracking samt publicering. Beskriv konkret hvad der foreslås og konsekvensen. Fortsæt med allerede aftalte små implementeringer og rettelser uden gentagne godkendelser. Omskriv eller slet ikke Git-historik uden udtrykkelig tilladelse.

## Kontrol før en del meldes færdig

- Kør eksisterende relevante checks, hvis projektet har dem. Opfind ikke en testkommando eller påstå, at en test er kørt.
- Kontroller HTML/CSS-validering, browserkonsol, manglende filer og ødelagte links.
- Sammenlign visuelt med Figma ved 390 og 1440 px. Kontroller også fx 320, 768 og 1024 px som foreslåede ekstra bredder, plus zoom/tekstforstørrelse.
- Afprøv mobilmenu, fokus, Escape, aktiv navigation, carousel, sprogvalg hvis implementeret, mail/telefon og marquee-pause/reduced motion.
- Brug relevante browsere, herunder mobilvisning og gerne Safari og Chromium. Notér hvad der faktisk er afprøvet; lov ikke browserdækning uden kontrol.
- Udfør en enkel tilgængeligheds- og performancekontrol, suppleret med manuel gennemgang. Lighthouse/axe er forslag, hvis tilgængelige; en score erstatter ikke brugertest.
- Brug Git diff til at kontrollere opgavens omfang og utilsigtede ændringer. Lav små beskrivende commits efter projektets aftalte praksis; push og publicering følger Valdemars aftale.
- Rapportér kort: ændring, begrundelse, berørte filer, udførte kontroller og resterende mangler. Forklar centrale kodevalg, så Valdemar kan redegøre for dem.
- Dokumentér kun faktisk gennemført research, brugertest og iteration. Hold tekniske tests adskilt fra eksamenskravet om brugertest med mennesker.

**Definition på færdig:** Den aftalte del matcher det verificerede design inden for godkendte afvigelser, fungerer responsivt og med tastatur, har ægte indhold og links samt dokumenterede kontroller. Manglende indhold eller uafklarede funktioner skal fremgå tydeligt og må ikke skjules af en “færdig”-melding.
