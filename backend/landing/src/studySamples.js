const formats = [
  { id: 'multiple', correct: 2 },
  { id: 'truefalse', correct: 1 },
  { id: 'open' },
  { id: 'flashcards' },
];

const examples = {
  bs: [
    ['Višestruki izbor', 'Odaberi jedan odgovor i odmah pogledaj objašnjenje.', 'Koji zalistak odvaja desnu pretkomoru od desne komore?', ['Mitralni', 'Pulmonalni', 'Trikuspidni', 'Aortni'], 'Trikuspidni zalistak propušta krv iz desne pretkomore u desnu komoru.'],
    ['Tačno ili netačno', 'Procijeni tvrdnju i provjeri zašto je tačna ili netačna.', 'Plućne vene dovode krv u desnu pretkomoru.', ['Tačno', 'Netačno'], 'Plućne vene dovode oksigeniranu krv u lijevu pretkomoru.'],
    ['Otvoreno pitanje', 'Napiši odgovor svojim riječima pa ga uporedi s primjerom iz aplikacije.', 'Zašto stijenka lijeve komore ima deblji mišićni sloj od desne?', null, 'Lijeva komora potiskuje krv kroz sistemsku cirkulaciju, koja zahtijeva viši pritisak od plućne cirkulacije.'],
    ['Kartice', 'Prisjeti se odgovora prije nego što okreneš karticu.', 'Koji nalaz na spirometriji podržava dijagnozu astme?', null, 'Reverzibilna opstrukcija disajnih puteva.'],
  ],
  en: [
    ['Multiple choice', 'Pick one answer and see the explanation straight away.', 'Which valve separates the right atrium from the right ventricle?', ['Mitral', 'Pulmonary', 'Tricuspid', 'Aortic'], 'The tricuspid valve lets blood flow from the right atrium into the right ventricle.'],
    ['True or false', 'Evaluate the statement and check the reasoning behind the answer.', 'The pulmonary veins carry blood into the right atrium.', ['True', 'False'], 'The pulmonary veins carry oxygenated blood into the left atrium.'],
    ['Open response', 'Answer in your own words, then compare with the app’s example.', 'Why does the left ventricle have a thicker muscular wall than the right ventricle?', null, 'The left ventricle pumps blood through the systemic circulation, which requires more pressure than the pulmonary circulation.'],
    ['Flashcards', 'Recall the answer before turning the card.', 'Which spirometry finding supports a diagnosis of asthma?', null, 'Reversible airway obstruction.'],
  ],
  de: [
    ['Multiple Choice', 'Wähle eine Antwort und lies direkt die Erklärung.', 'Welche Klappe trennt den rechten Vorhof von der rechten Herzkammer?', ['Mitralklappe', 'Pulmonalklappe', 'Trikuspidalklappe', 'Aortenklappe'], 'Die Trikuspidalklappe lässt Blut vom rechten Vorhof in die rechte Herzkammer fließen.'],
    ['Richtig oder falsch', 'Beurteile die Aussage und prüfe die Begründung.', 'Die Lungenvenen führen Blut in den rechten Vorhof.', ['Richtig', 'Falsch'], 'Die Lungenvenen transportieren sauerstoffreiches Blut in den linken Vorhof.'],
    ['Offene Frage', 'Antworte mit eigenen Worten und vergleiche deine Antwort mit dem Beispiel.', 'Warum ist die Muskelwand der linken Herzkammer dicker als die der rechten?', null, 'Die linke Herzkammer pumpt Blut in den Körperkreislauf, der einen höheren Druck als der Lungenkreislauf benötigt.'],
    ['Karteikarten', 'Rufe die Antwort ab, bevor du die Karte umdrehst.', 'Welcher spirometrische Befund stützt die Diagnose Asthma?', null, 'Eine reversible Atemwegsobstruktion.'],
  ],
};

export function studySamples(language) {
  return formats.map((format, index) => {
    const [title, description, question, options, answer] = examples[language][index];
    return { ...format, title, description, question, options, answer };
  });
}
