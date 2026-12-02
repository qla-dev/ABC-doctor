export const phoneCopy = {
  bs: {
    demo: 'Isprobaj aplikaciju', hint: 'Dodirni stavku na ekranu.', home: 'Početna', tests: 'Testovi', handbook: 'Priručnik', mark: 'MarkAI', back: 'Nazad',
    search: 'Pretraži teme, nalaze, lijekove', all: 'Sve', favorites: 'Sačuvaj temu', saved: 'Tema je sačuvana', empty: 'Nema tema koje odgovaraju pretrazi.',
    triage: 'Trijaža', triageHint: 'U vježbi prepoznaj znakove zbog kojih pacijent može trebati hitnu procjenu.', challenge: 'Dnevni izazov', format: 'Izaberi vrstu zadatka',
    simulator: 'Simulator pacijenta', profile: 'Pacijent', age: 'Dobna skupina', help: 'Pomoć', random: 'Nasumično', quick: 'Brzi početak', timer: 'Timer', difficulty: 'Težina',
    easy: 'Lako', medium: 'Srednje', hard: 'Teško', minutes: 'min', start: 'Pokreni simulaciju', finish: 'Završi simulaciju', debrief: 'Osvrt',
    progress: 'Napredak', streak: 'Niz učenja', accuracy: 'Tačnost', reviews: 'Ponavljanja', level: 'Nivo 2', progressFacts: ['5 dana zaredom', '1 od 1 tačnih odgovora u ovom primjeru', 'Ponovi karticu da provjeriš koliko pamtiš.'],
    reset: 'Ponovo', done: 'Gotovo', reply: 'Odgovor',
  },
  en: {
    demo: 'Try the app', hint: 'Tap an item on the screen.', home: 'Home', tests: 'Tests', handbook: 'Handbook', mark: 'MarkAI', back: 'Back',
    search: 'Search topics, findings, drugs', all: 'All', favorites: 'Save topic', saved: 'Topic saved', empty: 'No matching topics.',
    triage: 'Triage', triageHint: 'Practice recognizing signs that a patient may need urgent assessment.', challenge: 'Daily Challenge', format: 'Choose a study format',
    simulator: 'Patient Simulator', profile: 'Patient', age: 'Age group', help: 'Hints', random: 'Random', quick: 'Quick start', timer: 'Timer', difficulty: 'Difficulty',
    easy: 'Easy', medium: 'Medium', hard: 'Hard', minutes: 'min', start: 'Start simulation', finish: 'Finish simulation', debrief: 'Debrief',
    progress: 'Progress', streak: 'Learning streak', accuracy: 'Accuracy', reviews: 'Reviews', level: 'Level 2', progressFacts: ['5 days in a row', '1 of 1 answers correct in this example', 'Review a flashcard to check what you remember.'],
    reset: 'Try again', done: 'Done', reply: 'Answer',
  },
  de: {
    demo: 'App ausprobieren', hint: 'Tippe auf ein Element auf dem Bildschirm.', home: 'Start', tests: 'Tests', handbook: 'Handbuch', mark: 'MarkAI', back: 'Zurück',
    search: 'Themen, Befunde und Medikamente suchen', all: 'Alle', favorites: 'Thema speichern', saved: 'Thema gespeichert', empty: 'Keine passenden Themen.',
    triage: 'Triage', triageHint: 'Übe, Anzeichen zu erkennen, die eine dringende Beurteilung erfordern können.', challenge: 'Tagesaufgabe', format: 'Wähle ein Lernformat',
    simulator: 'Patientensimulation', profile: 'Patient', age: 'Altersgruppe', help: 'Hinweise', random: 'Zufällig', quick: 'Schnellstart', timer: 'Timer', difficulty: 'Schwierigkeit',
    easy: 'Leicht', medium: 'Mittel', hard: 'Schwer', minutes: 'Min.', start: 'Simulation starten', finish: 'Simulation beenden', debrief: 'Nachbesprechung',
    progress: 'Fortschritt', streak: 'Lernserie', accuracy: 'Genauigkeit', reviews: 'Wiederholungen', level: 'Level 2', progressFacts: ['5 Tage in Folge', '1 von 1 Antworten in diesem Beispiel richtig', 'Wiederhole eine Karteikarte, um dein Wissen zu prüfen.'],
    reset: 'Erneut versuchen', done: 'Fertig', reply: 'Antwort',
  },
};

export const topics = [
  { title: 'Acute Myocardial Infarction', specialty: 'Cardiology', detail: ['Poveži simptome ishemije s EKG-om i srčanim biomarkerima.', 'Connect signs of ischemia with the ECG and cardiac biomarkers.', 'Verbinde Ischämiezeichen mit EKG und kardialen Biomarkern.'] },
  { title: 'Congestive Heart Failure', specialty: 'Cardiology', detail: ['Uporedi simptome zastoja s nalazima na pregledu i ehokardiografiji.', 'Compare symptoms of congestion with exam and echocardiography findings.', 'Vergleiche Stauungssymptome mit Untersuchung und Echokardiografie.'] },
  { title: 'Asthma & Acute Exacerbation', specialty: 'Pulmonology', detail: ['Ponovi vezu između promjenjivih simptoma i reverzibilne opstrukcije disajnih puteva.', 'Review how variable symptoms relate to reversible airway obstruction.', 'Wiederhole den Zusammenhang zwischen variablen Symptomen und reversibler Atemwegsobstruktion.'] },
  { title: 'Community-Acquired Pneumonia', specialty: 'Internal Medicine', detail: ['Uporedi anamnezu i kliničke nalaze s nalazom snimanja pluća.', 'Compare the history and clinical findings with chest imaging.', 'Vergleiche Anamnese und klinische Befunde mit der Thoraxbildgebung.'] },
  { title: 'Acute Ischemic Stroke', specialty: 'Neurology', detail: ['Poveži naglo nastale neurološke simptome s vremenom početka i nalazima snimanja.', 'Connect sudden neurological symptoms with onset time and imaging findings.', 'Verbinde plötzlich auftretende neurologische Symptome mit Beginn und Bildgebung.'] },
  { title: 'Acute Appendicitis', specialty: 'Surgery', detail: ['Ponovi kako promjena mjesta bola i nalaz pregleda utiču na radnu dijagnozu.', 'Review how pain migration and examination findings inform a working diagnosis.', 'Wiederhole, wie Schmerzverlagerung und Untersuchung die Arbeitsdiagnose stützen.'] },
  { title: 'Type 2 Diabetes & Acute Crises', specialty: 'Internal Medicine', detail: ['Uporedi metaboličke nalaze u dva akutna hiperglikemijska stanja.', 'Compare metabolic findings in two acute hyperglycemic states.', 'Vergleiche metabolische Befunde bei zwei akuten hyperglykämischen Zuständen.'] },
];
