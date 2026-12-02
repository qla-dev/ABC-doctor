import { useState } from 'react';
import { createRoot } from 'react-dom/client';
import {
  Activity, Bookmark, BookOpen, CalendarCheck, ChartNoAxesCombined, Check, ChevronDown,
  CircleHelp, ClipboardCheck, Clock, Crosshair, Ear, FlaskConical, HeartPulse, History, Layers,
  Menu, MessageCircle, Mic, Plus, ScanSearch, Siren, Sparkles, Stethoscope, X,
} from 'lucide-react';
import '@fontsource-variable/manrope/wght.css';
import '@fontsource-variable/newsreader/wght-italic.css';
import icon from './media/icon.png';
import desk from './media/study-desk-blue.webp';
import home from './media/home.webp';
import handbook from './media/handbook.webp';
import tests from './media/tests.webp';
import mark from './media/mark.webp';
import progress from './media/progress.webp';
import { MarkCaseLab } from './MarkCaseLab';
import './styles.css';

const studyModes = [
  {
    label: 'Handbook', title: 'Find the part you need to understand.', icon: BookOpen, screen: handbook,
    alt: 'ABC Doctor handbook with specialties and high-yield topics', tone: 'blue',
    text: 'Browse by specialty, read high-yield summaries, and save topics to revisit when you need them.',
    details: ['Specialty-based browsing', 'High-yield topic summaries', 'Bookmarks and notes'],
  },
  {
    label: 'Tests & flashcards', title: 'Find out what actually stuck.', icon: Layers, screen: tests,
    alt: 'ABC Doctor tests screen with flashcards and study modes', tone: 'sky',
    text: 'Give yourself a quick quiz, focus on a topic, or run a timed exam. Use flashcards to keep your recall sharp between sessions.',
    details: ['Quick-fire and topic tests', 'Timed exam practice', 'Flashcard review'],
  },
  {
    label: 'Practice with Mark', title: 'Think through a case out loud.', icon: MessageCircle, screen: mark,
    alt: 'ABC Doctor AI screen showing Mark’s available practice modes', tone: 'ice',
    text: 'Take a history with a simulated patient, ask follow-up questions, and get feedback on how you worked through the case.',
    details: ['Simulated patient conversations', 'Text and voice modes', 'Feedback on clinical reasoning'],
  },
];

const choices = ['Mitral', 'Pulmonary', 'Tricuspid', 'Aortic'];

const studyTools = [
  { icon: ScanSearch, title: 'Find a topic fast', text: 'Search the handbook by topic, finding, or drug. Browse by specialty or scan the high-yield summaries.' },
  { icon: Bookmark, title: 'Keep your own reference', text: 'Bookmark a topic and write a note beside it so your next review starts with what mattered to you.' },
  { icon: Siren, title: 'Review triage prompts', text: 'Browse common presenting complaints and study the red-flag questions associated with each one.' },
  { icon: ClipboardCheck, title: 'Choose your question format', text: 'Switch between flashcards, multiple choice, true or false, and open response.' },
  { icon: Clock, title: 'Prepare for exam timing', text: 'Use quick-fire for a short session, set up a timed exam, or build a custom test with the formats you need.' },
  { icon: Crosshair, title: 'Review weak spots', text: 'Revisit missed questions, target weaker topics, and replay saved sets to see what you remember.' },
  { icon: Layers, title: 'Bring flashcards back', text: 'Flip and grade flashcards as you go. Spaced review helps surface cards when they are due again.' },
  { icon: CalendarCheck, title: 'Do the Daily Challenge', text: 'Read the day’s topic, answer its questions, and revisit the explanations in your challenge history.' },
  { icon: History, title: 'Pick up where you left off', text: 'Resume an unfinished set from Home or return to a prior conversation in your study history.' },
];

const markTools = [
  { icon: Stethoscope, title: 'Patient Simulator', text: 'Ask questions, uncover the case, and work through a focused encounter.' },
  { icon: MessageCircle, title: 'Consultant', text: 'Talk through a study question or your reasoning on a case.' },
  { icon: Sparkles, title: 'Study Buddy', text: 'Break down a difficult topic and practice recall in a conversation.' },
  { icon: Mic, title: 'Dictaphone', text: 'Capture spoken notes and review their transcript.' },
  { icon: Ear, title: 'Whisperer', text: 'Use a listening-focused mode for a spoken session.' },
];

const questions = [
  ['Who is ABC Doctor for?', 'ABC Doctor is built for medical students who want to connect what they read with what they remember and how they reason through a case.'],
  ['How do simulated patients work?', 'Choose a practice scenario and take a history with Mark. You can ask follow-up questions and review your reasoning after the encounter.'],
  ['Can I take a quick quiz between classes?', 'Yes. Quick-fire tests are designed for a short study session. You can also choose a topic, set up an exam, or review flashcards.'],
  ['Can I pick up where I left off?', 'Yes. The app shows unfinished study sets on Home. You can also find earlier practice in your history and replay saved study sets.'],
  ['What does the progress screen track?', 'It brings together XP, your streak, quiz accuracy, flashcard reviews, and progress across handbook specialties.'],
  ['Can I use Mark for medical advice?', 'Mark supports education and simulated practice. For real patients and personal health questions, seek guidance from a qualified clinician.'],
];

function Brand() {
  return <a className="brand" href="#top" aria-label="ABC Doctor home"><img src={icon} alt="" width="39" height="39" />ABC<span>Doctor</span></a>;
}

function Phone({ src, alt, className = '', eager = false }) {
  return <div className={`phone ${className}`}><img src={src} alt={alt} width="780" height="1688" loading={eager ? 'eager' : 'lazy'} /></div>;
}

function Header({ adminUrl }) {
  const [open, setOpen] = useState(false);
  return (
    <header className="site-header wrap" id="top">
      <Brand />
      <button className="menu-toggle" type="button" aria-label={open ? 'Close menu' : 'Open menu'} aria-expanded={open} aria-controls="primary-nav" onClick={() => setOpen(!open)}>
        {open ? <X /> : <Menu />}
      </button>
      <nav id="primary-nav" className={open ? 'navigation is-open' : 'navigation'} aria-label="Main navigation">
        <a href="#features" onClick={() => setOpen(false)}>Features</a>
        <a href="#markai" onClick={() => setOpen(false)}>MarkAI cases</a>
        <a href="#study-tools" onClick={() => setOpen(false)}>Study tools</a>
        <a href="#faq" onClick={() => setOpen(false)}>FAQ</a>
      </nav>
      <a className="header-admin" href={adminUrl}>Admin</a>
    </header>
  );
}

function Hero() {
  return (
    <section className="hero wrap" aria-labelledby="hero-title">
      <div className="hero-content">
        <p className="eyebrow"><Activity size={17} aria-hidden="true" /> For medical students</p>
        <h1 id="hero-title">Learn medicine<br className="desktop-break" /> <em>by doing.</em></h1>
        <p className="hero-intro">Read the essentials, put your recall to the test, and talk through clinical cases with Mark. Your next study session starts here.</p>
        <div className="hero-actions">
          <a className="button button-blue" href="#markai">Try a MarkAI case</a>
          <a className="button button-light" href="#features">Explore the app</a>
        </div>
      </div>
      <div className="hero-art">
        <div className="orbit orbit-outer" aria-hidden="true" />
        <div className="orbit orbit-inner" aria-hidden="true" />
        <Sparkles className="hero-sparkle" size={56} strokeWidth={1.2} aria-hidden="true" />
        <Plus className="hero-plus" size={30} strokeWidth={1.3} aria-hidden="true" />
        <Phone src={tests} alt="" className="hero-phone-back" eager />
        <Phone src={home} alt="ABC Doctor home screen showing study tools and recent topics" className="hero-phone-front" eager />
        <div className="hero-note"><span><HeartPulse size={22} aria-hidden="true" /></span><div><strong>Daily Challenge</strong><small>Make recall a habit</small></div></div>
      </div>
    </section>
  );
}

function Features({ active, setActive }) {
  const current = studyModes[active];
  return (
    <section className="features wrap" id="features" aria-labelledby="features-title">
      <div className="section-heading">
        <p className="eyebrow"><Sparkles size={17} aria-hidden="true" /> Inside the app</p>
        <h2 id="features-title">Read it. Recall it. <em>Apply it.</em></h2>
        <p>Move between reading, retrieval practice, and clinical reasoning as your confidence grows.</p>
      </div>
      <div className="mode-nav" role="group" aria-label="Explore study tools">
        {studyModes.map(({ label, icon: Icon }, index) => (
          <button key={label} type="button" aria-pressed={index === active} onClick={() => setActive(index)}>
            <Icon size={19} aria-hidden="true" />{label}
          </button>
        ))}
      </div>
      <div className={`feature-panel tone-${current.tone}`} aria-live="polite">
        <div className="feature-copy" key={current.label}>
          <div className="feature-icon"><current.icon size={27} aria-hidden="true" /></div>
          <h3>{current.title}</h3>
          <p>{current.text}</p>
          <ul>{current.details.map(detail => <li key={detail}><Check size={17} aria-hidden="true" />{detail}</li>)}</ul>
        </div>
        <div className="feature-art">
          <div className="feature-orbit" aria-hidden="true" />
          <Phone key={current.screen} src={current.screen} alt={current.alt} />
        </div>
      </div>
    </section>
  );
}

function Demo() {
  const [answer, setAnswer] = useState(null);
  return (
    <section id="demo" className="demo" aria-labelledby="demo-title">
      <div className="wrap demo-grid">
        <div className="demo-copy">
          <p className="eyebrow"><FlaskConical size={17} aria-hidden="true" /> Quick-fire demo</p>
          <h2 id="demo-title">A little practice<br /><em>goes a long way.</em></h2>
          <p>Try a sample question. Choose an answer to see the explanation, just like a quick recall session.</p>
          <Activity className="demo-decoration" size={170} strokeWidth={0.7} aria-hidden="true" />
        </div>
        <div className="quiz-card">
          <div className="quiz-label"><ClipboardCheck size={19} aria-hidden="true" /> Cardiology · Anatomy</div>
          <h3>Which valve separates the right atrium from the right ventricle?</h3>
          <div className="quiz-choices" role="group" aria-label="Answer choices">
            {choices.map((choice, index) => (
              <button key={choice} type="button" aria-pressed={answer === choice} onClick={() => setAnswer(choice)}>
                <span className="choice-number" aria-hidden="true">{String.fromCharCode(65 + index)}</span>{choice}
                {answer === choice && (choice === 'Tricuspid' ? <Check size={18} aria-hidden="true" /> : <X size={18} aria-hidden="true" />)}
              </button>
            ))}
          </div>
          <div className="quiz-feedback" aria-live="polite">
            {answer && <><strong>{answer === 'Tricuspid' ? 'Correct.' : 'The answer is tricuspid.'}</strong> The tricuspid valve opens to let blood flow from the right atrium into the right ventricle.</>}
          </div>
          {answer && <button type="button" className="reset" onClick={() => setAnswer(null)}>Reset question</button>}
        </div>
      </div>
    </section>
  );
}

function MarkSection() {
  return (
    <section className="mark-section wrap" aria-labelledby="mark-title">
      <div className="desk-art">
        <img src={desk} alt="An open anatomy textbook and a stethoscope on a blue study desk" width="1200" height="800" loading="lazy" />
        <div className="voice-note"><Mic size={20} aria-hidden="true" /><span>Practice by voice</span><i aria-hidden="true" /></div>
      </div>
      <div className="mark-copy">
        <p className="eyebrow"><MessageCircle size={17} aria-hidden="true" /> Meet Mark</p>
        <h2 id="mark-title">Your first conversation starts <em>with a question.</em></h2>
        <p>A patient arrives with a concern. What do you ask first? In ABC Doctor you can practice taking a history with a simulated patient, then reflect on the clues you picked up and the questions you missed.</p>
        <a className="text-link" href="#markai">Try a simulated encounter</a>
      </div>
      <div className="mark-tool-list" aria-label="MarkAI modes">
        {markTools.map(({ icon: Icon, title, text }) => <div key={title}><Icon size={21} aria-hidden="true" /><h3>{title}</h3><p>{text}</p></div>)}
      </div>
    </section>
  );
}

function StudyToolkit() {
  return (
    <section className="toolkit wrap" id="study-tools" aria-labelledby="toolkit-title">
      <div className="section-heading">
        <p className="eyebrow"><BookOpen size={17} aria-hidden="true" /> Study tools</p>
        <h2 id="toolkit-title">A study session <em>that fits your day.</em></h2>
        <p>Look something up on rounds, refresh yesterday’s flashcards, or sit down for a full exam practice session.</p>
      </div>
      <div className="tool-grid">
        {studyTools.map(({ icon: Icon, title, text }) => (
          <article key={title}>
            <span className="tool-icon"><Icon size={24} aria-hidden="true" /></span>
            <h3>{title}</h3>
            <p>{text}</p>
          </article>
        ))}
      </div>
      <a className="text-link" href="#demo">Try a sample quiz question</a>
    </section>
  );
}

function ProgressSection() {
  return (
    <section className="progress-section wrap" aria-labelledby="progress-title">
      <div className="progress-art">
        <Phone src={progress} alt="ABC Doctor progress screen showing XP, streak, quiz accuracy and flashcard reviews" />
      </div>
      <div className="progress-copy">
        <p className="eyebrow"><ChartNoAxesCombined size={17} aria-hidden="true" /> Learning progress</p>
        <h2 id="progress-title">See your work <em>add up.</em></h2>
        <p>Open Progress to see what you’ve reviewed, how your quiz accuracy is changing, and how much of each specialty you’ve explored.</p>
        <ul>
          <li><Check size={17} aria-hidden="true" />Follow daily XP, levels, and study streaks</li>
          <li><Check size={17} aria-hidden="true" />Track quiz accuracy and flashcard reviews</li>
          <li><Check size={17} aria-hidden="true" />Compare streaks and levels on the leaderboard</li>
          <li><Check size={17} aria-hidden="true" />Resume unfinished sets from Home</li>
        </ul>
      </div>
    </section>
  );
}

function Faq() {
  return (
    <section className="faq wrap" id="faq" aria-labelledby="faq-title">
      <div>
        <p className="eyebrow"><CircleHelp size={17} aria-hidden="true" /> FAQ</p>
        <h2 id="faq-title">Good <em>questions.</em></h2>
      </div>
      <div className="faq-list">
        {questions.map(([question, answer]) => (
          <details key={question}>
            <summary>{question}<ChevronDown size={20} aria-hidden="true" /></summary>
            <p>{answer}</p>
          </details>
        ))}
      </div>
    </section>
  );
}

function App({ adminUrl }) {
  const [activeMode, setActiveMode] = useState(0);

  return (
    <>
      <a className="skip-link" href="#main">Skip to content</a>
      <Header adminUrl={adminUrl} />
      <main id="main">
        <Hero />
        <Features active={activeMode} setActive={setActiveMode} />
        <MarkCaseLab />
        <MarkSection />
        <StudyToolkit />
        <Demo />
        <ProgressSection />
        <Faq />
      </main>
      <footer className="footer">
        <div className="wrap footer-inner">
          <Brand />
          <p>Medical education and simulated practice.</p>
          <a href={adminUrl}>Admin panel</a>
        </div>
      </footer>
    </>
  );
}

const root = document.getElementById('root');
createRoot(root).render(<App adminUrl={root.dataset.adminUrl} />);
