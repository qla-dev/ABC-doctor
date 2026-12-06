<?php

return [
    'language' => 'Jezik stranice',
    'apple_eula' => 'Appleov standardni ugovor o licenci za aplikaciju',
    'apple_account' => 'Upravljaj prijavom putem Applea',
    'site' => [
        'title' => 'ABC Doctors · Uči klinički.',
        'description' => 'Uči uz priručnik koji pišu ljekari specijalisti, provjeri znanje i vježbaj sa simuliranim pacijentima.',
        'noscript' => 'Uključi JavaScript za interaktivni prikaz stranice ABC Doctors. Podrška i pravni dokumenti dostupni su ispod.',
    ],
    'pages' => [
        'privacy' => [
            'title' => 'Politika privatnosti',
            'intro' => 'Ova politika obuhvata aplikaciju i web stranicu ABC Doctors, obrazovnu uslugu qla.dev. Za zahtjeve u vezi s privatnošću piši na info@qla.dev.',
            'sections' => [
                'Račun i učenje' => [
                    'Ime, e-mail, identifikator računa i podatke o prijavi koristimo za prijavu, zaštitu i upravljanje računom. Google i Apple mogu dostaviti identifikator prijave i osnovne podatke. Ako koristiš Appleovu opciju skrivanja e-maila, možemo dobiti adresu za prosljeđivanje.',
                    'Čuvamo razgovore, poruke, transkripte, postavke i ocjene simulacija, pokušaje dnevnih izazova i sinhronizovane bodove. Na uređaju se čuvaju i postavke, nacrti, bilješke, oznake i dio historije učenja. Rang-lista prikazuje rezultate i prikazno ime drugim prijavljenim korisnicima.',
                ],
                'MarkAI, mikrofon i materijali' => [
                    'Kada pristaneš na AI obradu i koristiš MarkAI, OpenRouter i njegovi odabrani pružaoci AI modela obrađuju poslani tekst, kontekst razgovora i materijale radi podučavanja, generisanja zadataka i povratnih informacija. OpenAI obrađuje glasovne sesije i zvuk poslan za transkripciju. Odgovori i transkripti mogu ostati u historiji aplikacije.',
                    'Mikrofon se koristi kad odabereš glasovnu funkciju. Kamera i fotografije služe za odabir materijala za učenje gdje je ta opcija dostupna. Dozvole možeš promijeniti u postavkama uređaja, a pristanak za buduću AI obradu povući u profilu. Koristi izmišljene ili anonimizovane slučajeve i ne unosi identitet pacijenta ili povjerljivu dokumentaciju.',
                ],
                'Stručni doprinos i uloga MarkAI-ja' => [
                    'Teme, lekcije i tekstove priručnika priprema tim licenciranih ljekara specijalista s kliničkim iskustvom iz ABC-a u Sarajevu. Aplikacijom i web stranicom upravlja qla.dev.',
                    'MarkAI ti pomaže da provjeriš znanje i preoblikuje stručno pripremljeno gradivo u objašnjenja, kartice i pitanja za vježbu. Odgovori mogu biti nepotpuni ili pogrešni. Provjeri ih u priručniku ili kliničkoj literaturi. Za odluke o stvarnim pacijentima potraži savjet kvalifikovanog zdravstvenog radnika.',
                ],
                'Naplata, infrastruktura i web stranica' => [
                    'Apple, Google i RevenueCat obrađuju ili potvrđuju kupovine. Primamo identifikatore i status kupovine ili pretplate radi aktivacije i upravljanja saldom. Trgovine nam ne šalju puni broj platne kartice.',
                    'Pružaoci hostinga obrađuju zahtjeve i tehničke podatke poput IP adresa i zapisa grešaka radi rada i zaštite usluge. Web stranica lokalno čuva odabrani jezik. Od pružalaca koji obrađuju podatke u naše ime tražimo zaštitu u skladu s ovom politikom i primjenjivim propisima. Samostalni pružaoci primjenjuju i vlastita pravila privatnosti.',
                ],
                'Čuvanje podataka i tvoj izbor' => [
                    'Podatke o računu i učenju čuvamo dok su potrebni za pružanje usluge. Brisanje uklanja aktivni račun i povezane zapise iz ABC Doctors. Tehnički zapisi, sigurnosne kopije i zapisi pružalaca imaju zasebne rokove čuvanja. Podaci se mogu zadržati radi zakonskih, obračunskih ili sigurnosnih obaveza.',
                    'Na info@qla.dev možeš tražiti pristup, ispravku ili brisanje podataka. U aplikaciji otvori Profil → Izbriši račun ili slijedi upute na stranici za brisanje. Povlačenje AI pristanka zaustavlja buduća slanja iz aplikacije. Ranije sesije se time ne brišu.',
                ],
            ],
        ],
        'terms' => [
            'title' => 'Uslovi korištenja',
            'intro' => 'ABC Doctors služi za učenje, provjeru znanja i simuliranu kliničku praksu.',
            'sections' => [
                'Obrazovna namjena' => ['Priručnik, testovi i MarkAI služe za učenje. Usluga nije medicinsko sredstvo i ne dijagnosticira, ne prati, ne liječi i ne sprečava bolesti. Za medicinski savjet obrati se kvalifikovanom zdravstvenom radniku. Provjeri AI odgovore jer mogu biti nepotpuni ili pogrešni.'],
                'Račun i sadržaj' => ['Čuvaj podatke za prijavu. Šalji samo materijale za koje imaš dozvolu. Koristi izmišljene ili anonimizovane slučajeve.'],
                'Kupovine i pretplate' => ['Trgovina prikazuje cijenu, obračunski period i uslove obnove prije kupovine. Pretplatom upravljaš i otkazuješ je na Apple ili Google računu s kojeg je kupljena. Brisanje računa ABC Doctors ne otkazuje pretplatu u trgovini.'],
            ],
        ],
        'support' => [
            'title' => 'Podrška', 'intro' => 'Za pomoć s aplikacijom ABC Doctors na iPhoneu ili Androidu obrati se timu qla.dev.',
            'action' => 'Pošalji e-mail podršci', 'subject' => 'ABC Doctors podrška',
            'sections' => [
                'Ko priprema sadržaj' => [
                    'Priručnik pripremaju ljekari specijalisti s kliničkim iskustvom. MarkAI ti pomaže da provjeriš znanje i preoblikuje njihovo gradivo u objašnjenja, kartice i pitanja za vježbu.',
                    'Ako ti se objašnjenje ili pitanje čini netačnim, pošalji naziv teme i opiši šta si primijetio. AI odgovore provjeri u priručniku ili kliničkoj literaturi. Za odluke o stvarnim pacijentima obrati se kvalifikovanom zdravstvenom radniku.',
                ],
                'Šta navesti' => ['Opiši šta se dogodilo i navedi uređaj i verziju aplikacije. Ne šalji lozinke, brojeve kartica ni podatke o pacijentima.'],
                'Naplata i račun' => ['Historiju kupovina i otkazivanje provjeri na Apple ili Google računu. Upute za uklanjanje računa i podataka nalaze se na stranici za brisanje.'],
            ],
        ],
        'delete-account' => [
            'title' => 'Izbriši račun ABC Doctors', 'intro' => 'Račun možeš trajno izbrisati u aplikaciji ili poslati zahtjev ako aplikaciju više nemaš.',
            'action' => 'Pošalji zahtjev za brisanje', 'subject' => 'ABC Doctors zahtjev za brisanje računa',
            'sections' => [
                'U aplikaciji' => ['U profilu otvori Podaci, odaberi Izbriši račun i potvrdi. Time se odjavljuješ i uklanjaju se račun i povezani podaci o učenju.'],
                'Bez aplikacije' => ['Piši na info@qla.dev, navedi e-mail iz profila i zatraži brisanje računa i podataka. Ako koristiš skriveni Apple e-mail, navedi adresu za prosljeđivanje ako je znaš. Podrška potvrđuje vlasništvo prije obrade i javlja ishod. Ne šalji lozinku.'],
                'Šta se briše' => ['Brišemo profil, prijave, razgovore, transkripte, simulacije, pokušaje izazova, bodove i zapise kupovina u aplikaciji. Sigurnosne kopije, tehnički zapisi i zapisi vanjskih pružalaca mogu imati zasebne rokove čuvanja.'],
                'Pretplate i Apple prijava' => ['Pretplatu otkaži na Apple ili Google računu s kojeg je kupljena. Ako si se prijavio putem Applea, nakon brisanja možeš ukloniti ABC Doctors u Apple računu pod Prijava putem Applea.'],
            ],
        ],
    ],
];
