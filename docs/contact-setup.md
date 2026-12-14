# Kontaktformular: opsætning og kontrol

Layout og formular findes på `kontakt.html` og `en/contact.html`. De sender til den fælles `contact.php`. JavaScript i `js/contact.js` viser fejl og afsendelsesstatus uden sideskift; uden JavaScript returnerer PHP en statusside med returlink.

## Krav

- PHP 8.2 eller nyere med `mbstring` og `openssl`.
- Composer til at installere den versionslåste PHPMailer-afhængighed. Composer behøver ikke køre på webhotellet: den færdige `vendor/`-mappe kan uploades sammen med hjemmesiden.
- Den eksisterende mailkonto `contact@korsgaardcopenhagen.dk` hos Simply.
- En privat mappe uden for den offentlige webmappe til konfiguration og midlertidige rate-limit-filer.

Installér serverafhængigheden fra projektets rod:

```sh
composer install --no-dev --prefer-dist --optimize-autoloader
```

`vendor/` er ignoreret i Git, men skal være til stede på serveren. `composer.json` og `composer.lock` skal versionsstyres. Den låste version ved implementeringen er PHPMailer 7.5.0. Ingen frontendafhængighed er tilføjet.

## Privat SMTP-konfiguration på Simply

**Der er endnu ikke oprettet en produktionskonfiguration eller sendt mail gennem Simply.**

1. Find den offentlige webmappe i webhotellets filstruktur. Opret mappen `korsgaard-private` på niveauet **over** denne mappe. Den må ikke kunne åbnes gennem en webadresse.
2. Kopiér indholdet af `config/contact.example.php` til `korsgaard-private/contact.php`.
3. Indsæt mailkontoens adgangskode i **den private kopi**. Brug aldrig chat, HTML, JavaScript, Git eller en offentligt tilgængelig konfigurationsfil til adgangskoden.
4. Generér en tilfældig rate-limit-nøgle og indsæt den i `rate_key`:

   ```sh
   php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
   ```

5. Bevar `smtp_host` som `websmtp.simply.com`, port `587`, og brug den fulde mailadresse som brugernavn. Backend’en kræver STARTTLS og login; certifikatkontrol slås ikke fra.
6. Bevar `allowed_origins` som `https://korsgaardcopenhagen.dk`. Tilføj kun en anden præcis origin, hvis hjemmesiden faktisk skal benyttes på denne adresse. Brug ikke wildcard.
7. Sørg for, at PHP kan skrive til den private mappe. Rate-limit-mappen oprettes med ejeradgang; den indeholder kun HMAC-baserede filnavne og op til fem tidsstempler per aktiv nøgle. Ældre filer ryddes automatisk efter 15 minutter ved efterfølgende indsendelser.

Endpointen finder som standard konfigurationen i `../korsgaard-private/contact.php`, relativt til hjemmesidens rod. Hvis webhotellets struktur kræver en anden placering, kan miljøvariablen `CONTACT_CONFIG` pege på en absolut privat filsti. Loaderen afviser konfiguration og rate-opbevaring i selve den offentlige projektmappe. `config/contact.example.php` indeholder kun tomme pladser, og `config/` samt `server/` har desuden en Apache-adgangsblokering; PHP kan stadig inkludere filerne internt.

Simplys officielle vejledning anbefaler `websmtp.simply.com` til hjemmesidescripts frem for PHP `mail()`. Serveren er kun tilgængelig fra Simplys webservere, så den endelige leveringstest skal udføres dér efter en særskilt aftale om upload/publicering:

[Simply – Outgoing mail server for scripts](https://www.simply.com/en/support/faq/mail/23-outgoing-mail-server-for-scripts/)

## Afsendelsesforløb

1. Browseren kontrollerer felterne. PHP kontrollerer dem igen uafhængigt af JavaScript.
2. PHP accepterer kun formular-POST fra en tilladt origin, højst 64 KiB, med tomt honeypot-felt.
3. Højst fem forsøg accepteres per 15 minutter per HMAC-nøgle af forbindelsens IP-adresse. En fillås beskytter optællingen mod samtidige forespørgsler. Klientens `X-Forwarded-For` bruges ikke.
4. Navn er obligatorisk og højst 100 tegn. E-mail skal være gyldig og højst 254 tegn. Besked er obligatorisk og højst 5.000 tegn. Arrays, ugyldig UTF-8 og nulbytes afvises; linjeskift i navn/e-mail afvises for at beskytte mailheaders.
5. PHPMailer sender en almindelig UTF-8-tekstmail. Afsender og modtager er fastlåst til `contact@korsgaardcopenhagen.dk`; kun Reply-To sættes til besøgendes validerede e-mail og navn.
6. Succes vises først efter SMTP-accept. Det dokumenterer serverens accept, ikke en garanti for placering i indbakken. Ingen automatisk kvitteringsmail eller vedhæftninger.

Indsendt navn, mail og besked gemmes ikke af applikationen i filer, database eller logs. Beskeden sendes til kontaktkontoens mailboks. Rate-limit-nøgler er tekniske, kortvarige pseudonymer, ikke en dokumentation for fuld anonymitet. Der indføres ingen tracking, CAPTCHA eller tredjepartsformularservice.

## Svar og fejl

JSON vælges med `Accept: application/json`. Requesten er en almindelig URL-encoded POST med `name`, `email`, `message`, `language` (`da`/`en`) og tomt `website`.

| HTTP-status | Betydning |
| --- | --- |
| 200 | SMTP-serveren har accepteret beskeden |
| 400 / 403 / 415 | Honeypot, forkert origin eller forkert indholdstype |
| 405 | Endpointen kræver POST |
| 413 | Forespørgslen er for stor |
| 422 | Feltfejl med lokale beskeder per felt |
| 429 | For mange forsøg; `Retry-After: 900` |
| 502 | Afsendelse kunne ikke bekræftes |
| 503 | Privat konfiguration, rate-opbevaring eller serverafhængigheder er utilgængelige |

JavaScript bevarer felterne ved fejl og forhindrer dobbeltklik, mens afsendelsen kører. Ved timeout eller netværksfejl foretages intet automatisk genforsøg: serveren kan have modtaget beskeden, selv om browseren ikke fik svaret. Statusmeldinger findes på dansk og engelsk. SMTP-detaljer og råt brugerinput vises ikke i svarene. Den almindelige POST-statusside har `noindex` og er ikke en ny side i sitemap.

## Lokal udvikling og tests

Statisk browserpreview og Python-serveren kan vise designet, men **kan ikke behandle PHP-formularen**. Brug en PHP-server til afsendelsesforløbet:

```sh
php -S 127.0.0.1:8766 -t .
```

Til en privat lokal testkonfiguration tilføjes den præcise lokale origin, fx `http://127.0.0.1:8766`, i den private konfigurationsfil. Tilføj ikke localhost til produktionskonfigurationen. Rigtig Simply-SMTP kan ikke benyttes fra den lokale server.

Kør projektets backendkontroller:

```sh
php -l contact.php
php -l server/contact-service.php
php tests/contact-test.php
composer audit
npm run build
```

Testfilen kan kun køres fra CLI, bruger en midlertidig mappe uden for projektet og sender ingen mails. Den kontrollerer inputgrænser, ugyldig UTF-8, headerinjektion, arrays, honeypot, origin, indholdstype, størrelsesgrænse, rate limit/udløb, afsendelsesfejl, privat konfiguration og begge sprog.

Kontrolleret **8. december 2026**:

- LinkedIn-symbolet er efterfølgende fjernet på begge sprog; profillink og skærmlæsertekst om ny fane er bevaret. Kontakt-knappen på Korsgaard-siden bruger bordeaux hovertekst. Begge ændringer er kontrolleret i Chrome; HTML/CSS-validering og build passerer.
- Formularfelternes 3 px fokusmarkering ligger inden for boksene med `outline-offset: -3px`. Klik, tastaturfokus, fejlkanter og uændrede feltdimensioner er kontrolleret på begge sprog ved 390 og 1440 px.
- 38 backendkontroller passerer. PHP-syntakskontrol, Composer-validering og audit passerer; ingen kendte sårbarheder blev rapporteret for den installerede afhængighed. Composer bemærker alene, at projektet ikke har en angivet licens.
- Lokal integration mod en isoleret SMTP-testserver med verificeret testcertifikat, STARTTLS og login. Afsender, modtager, Reply-To og UTF-8 er kontrolleret. En tilsigtet SMTP-afvisning giver 502 og ingen succesmelding.
- Browserkontrol af succes, fejl, bevaret feltindhold, ugyldige felter/fokus, manglende privat konfiguration, almindelig POST uden JavaScript og sprogskift via mobilmenuen.
- Begge sprog ved 320, 390, 768, 1024, 1440 og 1920 px uden vandret sidescroll, samt 200 % tekst på mobil. Screenshots ved 390 og 1440 px er sammenholdt med det opdaterede Figma-layout.
- Axe-core finder ingen WCAG A/AA-fejl på kontaktsiderne ved 390 og 1440 px. HTML, CSS og JavaScript-syntaks passerer. Ingen JavaScript-fejl i browserrunden.
- Det isolerede lokale PHP-miljø brugte FrankenPHP 1.14.1 / PHP 8.6.0; Composer løser afhængigheder til PHP 8.2.0. Der er ikke installeret en global PHP-runtime. PHP 8.2 er ikke separat eksekveret i denne session.

## Mangler før reel drift

Indsæt den private produktionskonfiguration på Simply, upload de færdige filer og `vendor/` efter særskilt aftale, og send derefter en konkret testbesked. Kontrollér både modtagelse og Reply-To i mailboksen, fejlvisning og HTTPS. Test også Safari og en fysisk mobil. Der er ikke gennemført en live Simply-test, push eller publicering i denne opgave.
