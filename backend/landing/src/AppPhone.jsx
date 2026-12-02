import { useEffect, useState } from 'react';
import { Bookmark, Check, ChevronLeft, ChevronRight, CircleHelp, Play, RotateCw, Search, X } from 'lucide-react';
import home from './media/home.webp';
import handbook from './media/handbook.webp';
import tests from './media/tests.webp';
import simulator from './media/simulator.webp';
import progress from './media/progress.webp';
import multiple from './media/example-multiple.webp';
import truefalse from './media/example-truefalse.webp';
import open from './media/example-open.webp';
import flashcards from './media/example-flashcards.webp';
import { studySamples } from './studySamples';
import { phoneCopy, topics } from './phoneCopy';
import { copy } from './copy';
import { markCases } from './markCases';
import { translateCases } from './caseTranslations';

const captures = { home, handbook, tests, simulator, progress, multiple, truefalse, open, flashcards };
const tabScreens = ['home', 'tests', 'handbook', 'simulator'];
const tabPositions = [[1, 91, 30, 8], [31, 91, 23, 8], [54, 91, 28, 8], [82, 91, 17, 8]];
const handbookRows = [23.3, 32.0, 40.6, 49.4, 58.2, 66.8, 75.6];
const quizRows = {
  multiple: [[8, 20.6, 84, 6.9], [8, 28.2, 84, 6.9], [8, 35.8, 84, 6.9], [8, 43.4, 84, 6.9]],
  truefalse: [[8, 20.6, 84, 6.9], [8, 28.2, 84, 6.9]],
};

function Hotspot({ box, label, action, state = '', pressed }) {
  const [left, top, width, height] = box;
  return <button className={`hotspot ${state}`} type="button" aria-label={label} aria-pressed={pressed} onClick={action}
    style={{ left: `${left}%`, top: `${top}%`, width: `${width}%`, height: `${height}%` }}>
    {state === 'right' && <Check size={17} aria-hidden="true" />}{state === 'wrong' && <X size={17} aria-hidden="true" />}
  </button>;
}

function Capture({ screen, children }) {
  return <div className="mock-capture"><img src={captures[screen]} alt="" loading={screen === 'home' ? 'eager' : 'lazy'} />{children}</div>;
}

function TabHotspots({ screen, labels, go }) {
  return tabScreens.map((tab, index) => (
    <Hotspot key={tab} box={tabPositions[index]} label={labels[tab === 'simulator' ? 'mark' : tab]} pressed={tab === screen} action={() => go(tab)} />
  ));
}

function Overview({ screen, labels, samples, go }) {
  const point = (label, box, action) => <Hotspot key={label} box={box} label={label} action={action} />;
  const sample = index => go(samples[index].id);

  return <Capture screen={screen}>
    {tabScreens.includes(screen) && screen !== 'simulator' && <TabHotspots screen={screen} labels={labels} go={go} />}
    {screen === 'home' && <>
      {point(labels.search, [4, 19.8, 92, 6.3], () => go('browse'))}
      {['Cardiology', 'Pulmonology', 'Internal Medicine'].map((name, index) => point(name, [4 + 29.5 * index, 27.7, 27, 12], () => go('browse', name)))}
      {point(samples[3].title, [4, 45, 27, 9.4], () => sample(3))}
      {point(labels.triage, [34, 45, 28, 9.4], () => go('triage'))}
      {point(labels.progress, [65, 45, 29, 9.4], () => go('progress'))}
      {topics.slice(0, 3).map((topic, index) => point(topic.title, [4, 59.6 + index * 10.1, 92, 8.9], () => go('topic', topic)))}
    </>}
    {screen === 'handbook' && <>
      {point(labels.search, [4, 8.3, 92, 6.8], () => go('browse'))}
      {point(labels.all, [3, 15, 15, 5], () => go('browse'))}
      {point('Cardiology', [19, 15, 30, 5], () => go('browse', 'Cardiology'))}
      {point('Pulmonology', [49, 15, 37, 5], () => go('browse', 'Pulmonology'))}
      {topics.map((topic, index) => point(topic.title, [3, handbookRows[index], 94, 8.2], () => go('topic', topic)))}
    </>}
    {screen === 'tests' && <>
      {point(labels.challenge, [3, 12, 94, 9], () => sample(0))}
      {point(samples[3].title, [3, 26.5, 39, 16], () => sample(3))}
      {point(samples[0].title, [43, 26.5, 42, 16], () => sample(0))}
      {point(samples[1].title, [86, 26.5, 13, 16], () => sample(1))}
      {point(labels.format, [3, 44, 94, 8.5], () => go('formats'))}
      {testModeRows(labels).map(([label, top]) => point(label, [3, top, 94, 8.7], () => go('formats', label)))}
    </>}
    {screen === 'simulator' && <>
      {point(labels.profile, [3, 7.5, 43, 8.5], () => go('setup', 'profile'))}
      {point(labels.age, [48, 7.5, 49, 8.5], () => go('setup', 'profile'))}
      {point(labels.help, [3, 21.5, 94, 11.2], () => go('setup', 'help'))}
      {point(labels.quick, [3, 33.7, 94, 11], () => go('encounter'))}
      {point(labels.timer, [3, 45.4, 94, 11.4], () => go('setup', 'timer'))}
      {point(labels.difficulty, [3, 57.3, 94, 11.4], () => go('setup', 'difficulty'))}
    </>}
    {screen === 'progress' && <>
      {point(labels.streak, [3, 27, 94, 9.3], () => go('metric', 0))}
      {point(labels.accuracy, [3, 37, 47, 10], () => go('metric', 1))}
      {point(labels.reviews, [51, 37, 46, 10], () => go('metric', 2))}
      {point(labels.challenge, [3, 51, 94, 7.2], () => sample(0))}
    </>}
  </Capture>;
}

function testModeRows(labels) {
  return labels.modes.slice(1, 5).map((label, index) => [label, [54, 64.7, 75.2, 85][index]]);
}

function PhonePage({ title, children }) {
  return <div className="mock-page"><h4>{title}</h4><div className="mock-page-body">{children}</div></div>;
}

function Row({ children, onClick }) {
  return <button className="mock-row" type="button" onClick={onClick}>{children}<ChevronRight size={16} aria-hidden="true" /></button>;
}

function TopicBrowser({ labels, filter, go }) {
  const [query, setQuery] = useState(filter ?? '');
  const visible = topics.filter(topic => `${topic.title} ${topic.specialty}`.toLowerCase().includes(query.trim().toLowerCase()));

  return <PhonePage title={labels.handbook}>
    <label className="mock-search"><Search size={16} aria-hidden="true" /><input type="search" value={query} onChange={event => setQuery(event.target.value)} placeholder={labels.search} aria-label={labels.search} /></label>
    {visible.length ? visible.map(topic => <Row key={topic.title} onClick={() => go('topic', topic)}><span>{topic.title}<small>{topic.specialty}</small></span></Row>) : <p>{labels.empty}</p>}
  </PhonePage>;
}

function Topic({ topic, labels, language, saved, toggleSaved, go }) {
  const localeIndex = ['bs', 'en', 'de'].indexOf(language);
  return <PhonePage title={labels.handbook}>
    <p className="mock-label">{topic.specialty}</p>
    <h5>{topic.title}</h5>
    <p>{topic.detail[localeIndex]}</p>
    <button className="mock-button" type="button" aria-pressed={saved} onClick={toggleSaved}><Bookmark size={16} />{saved ? labels.saved : labels.favorites}</button>
    {topic.title.startsWith('Asthma') && <Row onClick={() => go('flashcards')}>{studySamples(language)[3].title}</Row>}
  </PhonePage>;
}

function Quiz({ sample, language, labels }) {
  const [selected, select] = useState(null);
  const [draft, setDraft] = useState('');
  const [revealed, reveal] = useState(false);
  const controls = copy[language].study.controls;
  const answerLabel = selected === sample.correct ? controls.correct : controls.explanation;
  const openForm = <form className="mock-answer-form" onSubmit={event => { event.preventDefault(); reveal(true); }}>
    <textarea rows={2} value={draft} onChange={event => { setDraft(event.target.value); reveal(false); }} aria-label={controls.yourAnswer} placeholder={controls.yourAnswer} maxLength={2000} />
    <button className="mock-button" type="submit" disabled={!draft.trim()}>{controls.compare}</button>
  </form>;

  if (language !== 'bs') return <PhonePage title={sample.title}>
    <h5>{sample.question}</h5>
    {sample.options?.map((option, index) => <Row key={option} onClick={() => select(index)}>{option}</Row>)}
    {sample.id === 'open' && openForm}
    {sample.id === 'flashcards' && <button className="mock-button" type="button" aria-pressed={revealed} onClick={() => reveal(value => !value)}>{revealed ? controls.back : controls.flip}</button>}
    {(revealed || selected !== null) && <div className="mock-feedback" role="status"><strong>{selected !== null ? answerLabel : controls.sampleAnswer}</strong><p>{sample.answer}</p></div>}
    {selected !== null && <button className="mock-button" type="button" onClick={() => select(null)}>{labels.reset}</button>}
  </PhonePage>;

  return <Capture screen={sample.id}>
    {sample.options?.map((option, index) => <Hotspot key={option} box={quizRows[sample.id][index]} label={option} action={() => select(index)} pressed={selected === index}
      state={selected === null ? '' : index === sample.correct ? 'right' : index === selected ? 'wrong' : ''} />)}
    {selected !== null && <div className={`mock-result mock-result-${sample.id}`} role="status"><strong>{answerLabel}</strong><p>{sample.answer}</p><button className="mock-button" type="button" onClick={() => select(null)}>{labels.reset}</button></div>}
    {sample.id === 'open' && <><div className="mock-open-overlay">{openForm}</div>{revealed && <div className="mock-result mock-result-open" role="status"><strong>{controls.sampleAnswer}</strong><p>{sample.answer}</p></div>}</>}
    {sample.id === 'flashcards' && <>
      <Hotspot box={[4, 14, 92, 77.5]} label={revealed ? controls.back : controls.flip} action={() => reveal(value => !value)} pressed={revealed} />
      {revealed && <p className="mock-flipped" role="status">{sample.answer}</p>}
      {revealed && <button className="mock-flip-done" type="button" onClick={() => reveal(false)}>{labels.done}</button>}
    </>}
  </Capture>;
}

function SimulatorSetup({ labels, section, go }) {
  const [timer, setTimer] = useState(3);
  const [difficulty, setDifficulty] = useState('medium');
  const [help, setHelp] = useState(false);
  const [caseIndex, setCaseIndex] = useState(0);
  return <PhonePage title={labels.simulator}>
    <p className="mock-label">{labels[section]}</p>
    {section === 'timer' && <div className="mock-choice-row">{[3, 5, 10].map(value => <button key={value} type="button" aria-pressed={value === timer} onClick={() => setTimer(value)}>{value} {labels.minutes}</button>)}</div>}
    {section === 'difficulty' && <div className="mock-choice-row">{['easy', 'medium', 'hard'].map(value => <button key={value} type="button" aria-pressed={value === difficulty} onClick={() => setDifficulty(value)}>{labels[value]}</button>)}</div>}
    {section === 'help' && <label className="mock-switch"><input type="checkbox" checked={help} onChange={event => setHelp(event.target.checked)} />{labels.help}</label>}
    {section === 'profile' && <div className="mock-choice-row">{[26, 58, 30].map((age, index) => <button key={age} type="button" aria-pressed={index === caseIndex} onClick={() => setCaseIndex(index)}>{age}</button>)}</div>}
    <button className="mock-button" type="button" onClick={() => go('encounter', { caseIndex, timer: section === 'timer' ? timer : null, difficulty: section === 'difficulty' ? difficulty : null, help })}><Play size={16} />{labels.start}</button>
  </PhonePage>;
}

function Encounter({ labels, language, settings }) {
  const scenario = translateCases(markCases, language)[settings?.caseIndex ?? 0];
  const [selected, select] = useState(null);
  const [done, finish] = useState(false);
  const [deadline] = useState(() => settings?.timer ? Date.now() + settings.timer * 60000 : null);
  const [seconds, setSeconds] = useState(() => settings?.timer ? settings.timer * 60 : null);
  const complete = done || seconds === 0;

  useEffect(() => {
    if (deadline === null || complete) return;
    const interval = window.setInterval(() => setSeconds(Math.max(0, Math.ceil((deadline - Date.now()) / 1000))), 250);
    return () => window.clearInterval(interval);
  }, [deadline, complete]);

  const countdown = seconds === null ? '' : ` · ${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`;
  return <PhonePage title={labels.simulator}>
    <p className="mock-label">{scenario.person}{countdown}{settings?.difficulty ? ` · ${labels[settings.difficulty]}` : ''}</p>
    <h5>{scenario.name}</h5><p>{scenario.opening}</p>
    {settings?.help && <p className="mock-feedback">{scenario.focus[0]}</p>}
    {!complete && scenario.actions.map(([option], index) => <Row onClick={() => select(index)} key={option}>{option}</Row>)}
    {selected !== null && <div className="mock-feedback" role="status"><strong>{labels.reply}</strong><p>{scenario.actions[selected][2]}</p></div>}
    {complete ? <div className="mock-feedback" role="status"><strong>{labels.debrief}</strong><p>{scenario.debrief}</p></div> : <button className="mock-button" type="button" onClick={() => finish(true)}>{labels.finish}</button>}
  </PhonePage>;
}

export function AppPhone({ initial, language }) {
  const labels = { ...phoneCopy[language], modes: copy[language].studyModes };
  const samples = studySamples(language);
  const [history, setHistory] = useState([{ screen: initial }]);
  const [bookmarks, setBookmarks] = useState([]);
  const { screen, data } = history.at(-1);
  const sample = samples.find(({ id }) => id === screen);
  function go(next, info) {
    if (next !== screen) setHistory(previous => [...previous, { screen: next, data: info }]);
  }

  const returnToStart = () => setHistory([{ screen: initial }]);
  const toggleBookmark = () => setBookmarks(previous => previous.includes(data.title) ? previous.filter(title => title !== data.title) : [...previous, data.title]);
  const metricLabels = [labels.streak, labels.accuracy, labels.reviews];
  return (
    <div className="app-mockup" role="group" aria-label={labels.demo}>
      <div className="mock-toolbar">
        {history.length > 1 && <button type="button" onClick={() => setHistory(previous => previous.slice(0, -1))}><ChevronLeft size={16} />{labels.back}</button>}
        <span>{labels.demo}</span>
        {history.length > 1 && <button type="button" onClick={returnToStart} aria-label={labels.reset}><RotateCw size={15} /></button>}
      </div>
      <div className="mock-frame"><div className="mock-screen" key={screen}>
        {sample ? <Quiz key={language} sample={sample} language={language} labels={labels} /> : captures[screen] && <Overview screen={screen} labels={labels} samples={samples} go={go} />}
        {screen === 'browse' && <TopicBrowser labels={labels} filter={data} go={go} />}
        {screen === 'topic' && <Topic topic={data} labels={labels} language={language} saved={bookmarks.includes(data.title)} toggleSaved={toggleBookmark} go={go} />}
        {screen === 'formats' && <PhonePage title={data ?? labels.format}>{samples.map(({ id, title }) => <Row key={id} onClick={() => go(id)}>{title}</Row>)}</PhonePage>}
        {screen === 'setup' && <SimulatorSetup labels={labels} section={data} go={go} />}
        {screen === 'encounter' && <Encounter language={language} labels={labels} settings={data} />}
        {screen === 'metric' && <PhonePage title={metricLabels[data]}><p>{labels.progressFacts[data]}</p>{data === 1 && <Row onClick={() => go('multiple')}>{samples[0].title}</Row>}{data === 2 && <Row onClick={() => go('flashcards')}>{samples[3].title}</Row>}</PhonePage>}
        {screen === 'triage' && <PhonePage title={labels.triage}><p>{labels.triageHint}</p><button className="mock-button" type="button" onClick={() => go('encounter', { caseIndex: 1 })}><CircleHelp size={16} />{labels.start}</button></PhonePage>}
      </div></div>
    </div>
  );
}
