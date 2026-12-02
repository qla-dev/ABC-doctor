export const languages = [
  { code: 'bs', label: 'Bosanski', flag: '🇧🇦' },
  { code: 'en', label: 'English', flag: '🇬🇧' },
  { code: 'de', label: 'Deutsch', flag: '🇩🇪' },
];

export const copy = {
  bs: {
    nav: ['Priručnik', 'Testovi', 'MarkAI', 'Napredak'], language: 'Jezik', menu: 'Meni', skip: 'Preskoči na sadržaj', home: 'Početna stranica ABC Doctor', admin: 'Administracija',
    hero: ['Za studente medicine', 'Uči klinički.', 'Misli kao ljekar.', 'Čitaj o bolestima, provjeri znanje kroz četiri vrste zadataka i razgovaraj sa simuliranim pacijentom.', 'Isprobaj test', 'Razgovaraj s Markom'],
    handbook: ['Priručnik', 'Pronađi temu.', 'Poveži znanje.', 'Pretraži teme, nalaze i lijekove ili odaberi specijalnost. Sačuvaj teme i zabilježi šta želiš ponoviti prije vježbi.', ['Pretraga i filteri po specijalnosti', 'Klinička slika, dijagnostika i liječenje', 'Bilješke, oznake i pitanja za vježbu']],
    study: {
      heading: ['Testovi i kartice', 'Provjeri šta znaš.', 'Vježbaj ciljano.', 'Isprobaj svaki format. Pored primjera je snimak istog zadatka iz aplikacije.'],
      controls: { flip: 'Okreni karticu', back: 'Vrati pitanje', yourAnswer: 'Tvoj odgovor', compare: 'Uporedi odgovor', sampleAnswer: 'Primjer odgovora', correct: 'Tačno', explanation: 'Objašnjenje', retry: 'Pokušaj ponovo', screenshot: 'Snimak iz aplikacije' },
    },
    studyModes: ['Načini vježbanja', 'Brzi test', 'Test po temi', 'Ispit s vremenom', 'Slabe tačke', 'Prilagođeni test', 'Dnevni izazov'],
    mark: ['Simulator pacijenta', 'Vodi razgovor.', 'Vježbaj klinički.', 'Odaberi pacijenta, oblast i težinu. Uzmi anamnezu glasom ili tekstom, pa pregledaj povratne informacije.', 'Isprobaj četiri slučaja', ['Simulator pacijenta', 'Konsultant', 'Drug za učenje', 'Diktafon', 'Tihi sufler']],
    cases: ['MarkAI u praksi', 'Četiri susreta.', 'Ti vodiš razgovor.', 'Odaberi pitanje ili postupak i pogledaj simulirani odgovor, nalaz i osvrt. Slučajevi su izmišljeni.', 'Odaberi slučaj', 'Pitanja za slučaj', 'u ulozi', 'Pročitaj osvrt'],
    progress: ['Napredak', 'Vidi kako', 'napreduješ.', 'Prati bodove, niz učenja, tačnost na testovima i ponovljene kartice. Nastavi započete setove i pregledaj istoriju dnevnih izazova.', ['Bodovi, nivoi i niz učenja', 'Tačnost i ponovljene kartice', 'Historija i rang-lista']],
    faq: ['Česta pitanja', [['Kome je namijenjen ABC Doctor?', 'Studentima medicine koji žele povezati čitanje, provjeru znanja i kliničko razmišljanje.'], ['Mogu li nastaviti gdje sam stao?', 'Početni ekran prikazuje nezavršene setove. Ranije sesije možeš pronaći u historiji.'], ['Mogu li koristiti Mark za medicinski savjet?', 'Mark služi za učenje i simulaciju. Za stvarnog pacijenta ili lične zdravstvene nedoumice obrati se kvalifikovanom zdravstvenom radniku.']]],
    footer: 'Medicinsko učenje i kliničke simulacije.', image: { home: 'Početni ekran aplikacije', tests: 'Postavke testa na iPhoneu', handbook: 'Priručnik s temama po specijalnostima', simulator: 'Postavke simulatora pacijenta', progress: 'Pregled bodova, tačnosti i niza učenja', doctor: 'Ljekarka koristi telefon', clinician: 'Zdravstvena radnica vježba uz telefon' },
  },
  en: {
    nav: ['Handbook', 'Tests', 'MarkAI', 'Progress'], language: 'Language', menu: 'Menu', skip: 'Skip to content', home: 'ABC Doctor home', admin: 'Admin',
    hero: ['For medical students', 'Study the case.', 'Think like a doctor.', 'Read up on conditions, check your knowledge with four study formats, and talk through a case with a simulated patient.', 'Try a test', 'Practice with Mark'],
    handbook: ['Handbook', 'Find the topic.', 'Connect the clues.', 'Search by topic, finding, or drug, or browse by specialty. Save topics and leave yourself a note before your next study session.', ['Search and filter by specialty', 'Presentation, diagnosis, and management', 'Notes, bookmarks, and practice questions']],
    study: {
      heading: ['Tests and flashcards', 'Test your recall.', 'Focus your practice.', 'Try each format. The screenshot beside each example shows the same exercise in the app.'],
      controls: { flip: 'Turn the card over', back: 'Back to the question', yourAnswer: 'Your answer', compare: 'Compare your answer', sampleAnswer: 'Sample answer', correct: 'Correct', explanation: 'Explanation', retry: 'Try again', screenshot: 'App screenshot' },
    },
    studyModes: ['Practice modes', 'Quick-fire', 'Topic test', 'Timed exam', 'Weak spots', 'Custom test', 'Daily Challenge'],
    mark: ['Patient simulator', 'Lead the conversation.', 'Practice a case.', 'Choose a patient, specialty, and difficulty. Take a history by voice or text, then review the feedback.', 'Try four encounters', ['Patient Simulator', 'Consultant', 'Study Buddy', 'Dictaphone', 'Whisperer']],
    cases: ['MarkAI in practice', 'Four encounters.', 'You take the lead.', 'Choose a question or action and see the simulated reply, findings, and debrief. These cases are fictional.', 'Choose a case', 'Prompts for', 'as', 'Read the debrief'],
    progress: ['Learning progress', 'See your work', 'add up.', 'Track points, streaks, quiz accuracy, and flashcard reviews. Resume unfinished sets and revisit your Daily Challenge history.', ['Points, levels, and learning streaks', 'Accuracy and flashcard reviews', 'Study history and leaderboard']],
    faq: ['Frequently asked questions', [['Who is ABC Doctor for?', 'Medical students who want to connect reading, recall, and clinical reasoning.'], ['Can I pick up where I left off?', 'Home shows unfinished sets. You can find previous sessions in your history.'], ['Can I use Mark for medical advice?', 'Mark is for education and simulation. Ask a qualified clinician about real patients or personal health concerns.']]],
    footer: 'Medical education and clinical simulation.', image: { home: 'ABC Doctor home screen', tests: 'Test setup on iPhone', handbook: 'Handbook with topics by specialty', simulator: 'Patient simulator setup', progress: 'Points, accuracy, and learning streaks', doctor: 'Doctor using a phone', clinician: 'Clinician practicing on a phone' },
  },
  de: {
    nav: ['Handbuch', 'Tests', 'MarkAI', 'Fortschritt'], language: 'Sprache', menu: 'Menü', skip: 'Zum Inhalt springen', home: 'ABC Doctor Startseite', admin: 'Verwaltung',
    hero: ['Für Medizinstudierende', 'Lerne am Fall.', 'Denke klinisch.', 'Lies über Krankheitsbilder, prüfe dein Wissen mit vier Lernformaten und führe ein Gespräch mit einem simulierten Patienten.', 'Test ausprobieren', 'Mit Mark üben'],
    handbook: ['Handbuch', 'Finde das Thema.', 'Verbinde die Hinweise.', 'Suche nach Themen, Befunden und Medikamenten oder stöbere nach Fachgebiet. Speichere Themen und ergänze eigene Notizen.', ['Suche und Filter nach Fachgebiet', 'Klinik, Diagnostik und Behandlung', 'Notizen, Lesezeichen und Übungsfragen']],
    study: {
      heading: ['Tests und Karteikarten', 'Prüfe dein Wissen.', 'Übe gezielt.', 'Probiere jedes Format aus. Der Screenshot neben dem Beispiel zeigt dieselbe Aufgabe in der App.'],
      controls: { flip: 'Karte umdrehen', back: 'Zurück zur Frage', yourAnswer: 'Deine Antwort', compare: 'Antwort vergleichen', sampleAnswer: 'Beispielantwort', correct: 'Richtig', explanation: 'Begründung', retry: 'Erneut versuchen', screenshot: 'Screenshot aus der App' },
    },
    studyModes: ['Übungsmodi', 'Schnelltest', 'Thementest', 'Prüfung auf Zeit', 'Schwachstellen', 'Eigener Test', 'Tagesaufgabe'],
    mark: ['Patientensimulation', 'Führe das Gespräch.', 'Übe klinische Fälle.', 'Wähle Patient, Fachgebiet und Schwierigkeit. Führe die Anamnese per Sprache oder Text und lies danach das Feedback.', 'Vier Fälle ausprobieren', ['Patientensimulation', 'Konsultation', 'Lernpartner', 'Diktiergerät', 'Flüsterassistent']],
    cases: ['MarkAI in der Praxis', 'Vier Begegnungen.', 'Du führst das Gespräch.', 'Wähle eine Frage oder Handlung und sieh dir Antwort, Befunde und Nachbesprechung an. Die Fälle sind fiktiv.', 'Fall auswählen', 'Fragen zu', 'als', 'Nachbesprechung lesen'],
    progress: ['Lernfortschritt', 'Sieh, wie du', 'vorankommst.', 'Verfolge Punkte, Lernserien, Quiz-Ergebnisse und wiederholte Karten. Setze begonnene Aufgaben fort und sieh dir frühere Tagesaufgaben an.', ['Punkte, Level und Lernserien', 'Quiz-Ergebnisse und wiederholte Karten', 'Lernverlauf und Rangliste']],
    faq: ['Häufige Fragen', [['Für wen ist ABC Doctor gedacht?', 'Für Medizinstudierende, die Lesen, Erinnern und klinisches Denken verbinden möchten.'], ['Kann ich dort weitermachen, wo ich aufgehört habe?', 'Auf der Startseite siehst du begonnene Aufgaben. Frühere Einheiten findest du im Verlauf.'], ['Kann ich Mark für medizinischen Rat verwenden?', 'Mark dient dem Lernen und der Simulation. Wende dich bei echten Patienten oder persönlichen Gesundheitsfragen an medizinisches Fachpersonal.']]],
    footer: 'Medizinisches Lernen und klinische Simulation.', image: { home: 'Startseite von ABC Doctor', tests: 'Test-Einstellungen auf dem iPhone', handbook: 'Handbuch mit Themen nach Fachgebiet', simulator: 'Einstellungen für die Patientensimulation', progress: 'Punkte, Quiz-Ergebnisse und Lernserien', doctor: 'Ärztin mit Smartphone', clinician: 'Medizinische Fachkraft übt am Smartphone' },
  },
};
