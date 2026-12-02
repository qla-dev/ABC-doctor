import { useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { motion, MotionConfig, useReducedMotion, useScroll, useTransform } from 'motion/react';
import {
  Activity, Bookmark, BookOpen, CalendarCheck, ChartNoAxesCombined, Check, ChevronDown,
  CircleHelp, ClipboardCheck, Clock, Crosshair, Ear, FlaskConical, HeartPulse, History, Layers,
  Menu, MessageCircle, Mic, ScanSearch, Siren, Sparkles, Stethoscope, X,
} from 'lucide-react';
import '@fontsource-variable/manrope/wght.css';
import '@fontsource-variable/newsreader/wght-italic.css';
import icon from './media/icon.png';
import attending from './media/doctor-attending.webp';
import clinician from './media/doctor-clinician.webp';
import handbookArt from './media/editorial-handbook.webp';
import simulatorArt from './media/editorial-simulator.webp';
import cardsArt from './media/editorial-cards.webp';
import home from './media/home.webp';
import handbook from './media/handbook.webp';
import tests from './media/tests.webp';
import mark from './media/mark.webp';
import progress from './media/progress.webp';
import simulator from './media/simulator.webp';
import { MarkCaseLab } from './MarkCaseLab';
import { Reveal } from './motion';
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

const editorialScreens = [
  { image: handbookArt, title: 'Read the clinical handbook', detail: 'Browse specialties and find a topic before rounds.' },
  { image: simulatorArt, title: 'Practice an encounter', detail: 'Open a patient scenario and take the history.' },
  { image: cardsArt, title: 'Review with flashcards', detail: 'Recall an answer, flip the card, then rate your recall.' },
];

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

function Phone({ src, alt, className = '', eager = false, style }) {
  return <motion.div className={`phone ${className}`} style={style}><img src={src} alt={alt} width="760" height="1645" loading={eager ? 'eager' : 'lazy'} /></motion.div>;
}

function PhoneStage({ src, alt, className }) {
  const target = useRef(null);
  const reduced = useReducedMotion();
  const { scrollYProgress } = useScroll({ target, offset: ['start end', 'end start'] });
  const y = useTransform(scrollYProgress, [0, 1], [24, -38]);
  const rotate = useTransform(scrollYProgress, [0, 1], [10, -6]);

  return (
    <div className={className} ref={target}>
      <div className="feature-orbit" aria-hidden="true" />
      <Phone key={src} src={src} alt={alt} style={reduced ? {} : { y, rotate }} />
    </div>
  );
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
  const target = useRef(null);
  const reduced = useReducedMotion();
  const { scrollYProgress } = useScroll({ target, offset: ['start 5%', 'end start'] });
  const frontY = useTransform(scrollYProgress, [0, 1], [0, -74]);
  const rearY = useTransform(scrollYProgress, [0, 1], [0, 82]);
  const frontRotate = useTransform(scrollYProgress, [0, 1], [-11, -22]);
  const rearRotate = useTransform(scrollYProgress, [0, 1], [12, 23]);
  const figureY = useTransform(scrollYProgress, [0, 1], [0, -32]);

  return (
    <section className="hero wrap" aria-labelledby="hero-title" ref={target}>
      <Reveal className="hero-content">
        <p className="eyebrow"><Activity size={17} aria-hidden="true" /> For medical students</p>
        <h1 id="hero-title">Learn medicine<br className="desktop-break" /> <em>by doing.</em></h1>
        <p className="hero-intro">Read the essentials, put your recall to the test, and talk through clinical cases with Mark. Your next study session starts here.</p>
        <div className="hero-actions">
          <a className="button button-blue" href="#markai">Try a MarkAI case</a>
          <a className="button button-light" href="#features">Explore the app</a>
        </div>
      </Reveal>
      <div className="hero-art">
        <div className="orbit orbit-outer" aria-hidden="true" />
        <div className="orbit orbit-inner" aria-hidden="true" />
        <Phone src={tests} alt="ABC Doctor test setup on iPhone" className="hero-phone-back" eager style={reduced ? {} : { y: rearY, rotate: rearRotate }} />
        <Phone src={home} alt="ABC Doctor home screen showing study tools and recent topics" className="hero-phone-front" eager style={reduced ? {} : { y: frontY, rotate: frontRotate }} />
        <motion.img className="hero-doctor" src={attending} alt="Doctor in a white coat using a phone" loading="eager" style={reduced ? {} : { y: figureY }} />
        <div className="hero-note"><span><HeartPulse size={22} aria-hidden="true" /></span><div><strong>Daily Challenge</strong><small>Make recall a habit</small></div></div>
      </div>
    </section>
  );
}

function EditorialGallery() {
  return (
    <section className="editorial wrap" aria-labelledby="editorial-title">
      <Reveal className="editorial-heading">
        <p className="eyebrow"><Layers size={17} aria-hidden="true" /> ABC Doctor for iPhone</p>
        <h2 id="editorial-title">From studying to <em>thinking clinically.</em></h2>
      </Reveal>
      <div className="editorial-grid">
        {editorialScreens.map(({ image, title, detail }, index) => (
          <Reveal as={motion.figure} className="editorial-card" delay={index * 0.09} key={title}>
            <div className="editorial-image"><img src={image} alt="" loading="lazy" /></div>
            <figcaption><strong>{title}</strong><span>{detail}</span></figcaption>
          </Reveal>
        ))}
      </div>
    </section>
  );
}

function Features({ active, setActive }) {
  const current = studyModes[active];
  return (
    <section className="features wrap" id="features" aria-labelledby="features-title">
      <Reveal className="section-heading">
        <p className="eyebrow"><Sparkles size={17} aria-hidden="true" /> Inside the app</p>
        <h2 id="features-title">Read it. Recall it. <em>Apply it.</em></h2>
        <p>Move between reading, retrieval practice, and clinical reasoning as your confidence grows.</p>
      </Reveal>
      <div className="mode-nav" role="group" aria-label="Explore study tools">
        {studyModes.map(({ label, icon: Icon }, index) => (
          <button key={label} type="button" aria-pressed={index === active} onClick={() => setActive(index)}>
            <Icon size={19} aria-hidden="true" />{label}
          </button>
        ))}
      </div>
      <Reveal className={`feature-panel tone-${current.tone}`} aria-live="polite">
        <div className="feature-copy" key={current.label}>
          <div className="feature-icon"><current.icon size={27} aria-hidden="true" /></div>
          <h3>{current.title}</h3>
          <p>{current.text}</p>
          <ul>{current.details.map(detail => <li key={detail}><Check size={17} aria-hidden="true" />{detail}</li>)}</ul>
        </div>
        <PhoneStage className="feature-art" src={current.screen} alt={current.alt} />
      </Reveal>
    </section>
  );
}

function Demo() {
  const [answer, setAnswer] = useState(null);
  return (
    <section id="demo" className="demo" aria-labelledby="demo-title">
      <div className="wrap demo-grid">
        <Reveal className="demo-copy" direction="left">
          <p className="eyebrow"><FlaskConical size={17} aria-hidden="true" /> Quick-fire demo</p>
          <h2 id="demo-title">A little practice<br /><em>goes a long way.</em></h2>
          <p>Try a sample question. Choose an answer to see the explanation, just like a quick recall session.</p>
          <Activity className="demo-decoration" size={170} strokeWidth={0.7} aria-hidden="true" />
        </Reveal>
        <Reveal className="quiz-card" direction="right" delay={0.1}>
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
        </Reveal>
      </div>
    </section>
  );
}

function MarkSection() {
  return (
    <section className="mark-section wrap" aria-labelledby="mark-title">
      <Reveal className="mark-art" direction="left">
        <PhoneStage className="mark-phone-stage" src={simulator} alt="Native ABC Doctor patient simulator screen" />
        <img className="mark-doctor" src={clinician} alt="Clinician in scrubs reviewing a phone" loading="lazy" />
        <div className="voice-note"><Mic size={20} aria-hidden="true" /><span>Practice by voice</span><i aria-hidden="true" /></div>
      </Reveal>
      <Reveal className="mark-copy" direction="right" delay={0.08}>
        <p className="eyebrow"><MessageCircle size={17} aria-hidden="true" /> Meet Mark</p>
        <h2 id="mark-title">Your first conversation starts <em>with a question.</em></h2>
        <p>A patient arrives with a concern. What do you ask first? In ABC Doctor you can practice taking a history with a simulated patient, then reflect on the clues you picked up and the questions you missed.</p>
        <a className="text-link" href="#markai">Try a simulated encounter</a>
      </Reveal>
      <Reveal className="mark-tool-list" aria-label="MarkAI modes">
        {markTools.map(({ icon: Icon, title, text }) => <div key={title}><Icon size={21} aria-hidden="true" /><h3>{title}</h3><p>{text}</p></div>)}
      </Reveal>
    </section>
  );
}

function StudyToolkit() {
  return (
    <section className="toolkit wrap" id="study-tools" aria-labelledby="toolkit-title">
      <Reveal className="section-heading">
        <p className="eyebrow"><BookOpen size={17} aria-hidden="true" /> Study tools</p>
        <h2 id="toolkit-title">A study session <em>that fits your day.</em></h2>
        <p>Look something up on rounds, refresh yesterday’s flashcards, or sit down for a full exam practice session.</p>
      </Reveal>
      <div className="tool-grid">
        {studyTools.map(({ icon: Icon, title, text }, index) => (
          <Reveal as={motion.article} delay={(index % 3) * 0.07} key={title}>
            <span className="tool-icon"><Icon size={24} aria-hidden="true" /></span>
            <h3>{title}</h3>
            <p>{text}</p>
          </Reveal>
        ))}
      </div>
      <a className="text-link" href="#demo">Try a sample quiz question</a>
    </section>
  );
}

function ProgressSection() {
  return (
    <section className="progress-section wrap" aria-labelledby="progress-title">
      <PhoneStage className="progress-art" src={progress} alt="ABC Doctor progress screen showing XP, streak, quiz accuracy and flashcard reviews" />
      <Reveal className="progress-copy" direction="right">
        <p className="eyebrow"><ChartNoAxesCombined size={17} aria-hidden="true" /> Learning progress</p>
        <h2 id="progress-title">See your work <em>add up.</em></h2>
        <p>Open Progress to see what you’ve reviewed, how your quiz accuracy is changing, and how much of each specialty you’ve explored.</p>
        <ul>
          <li><Check size={17} aria-hidden="true" />Follow daily XP, levels, and study streaks</li>
          <li><Check size={17} aria-hidden="true" />Track quiz accuracy and flashcard reviews</li>
          <li><Check size={17} aria-hidden="true" />Compare streaks and levels on the leaderboard</li>
          <li><Check size={17} aria-hidden="true" />Resume unfinished sets from Home</li>
        </ul>
      </Reveal>
    </section>
  );
}

function Faq() {
  return (
    <section className="faq wrap" id="faq" aria-labelledby="faq-title">
      <Reveal>
        <p className="eyebrow"><CircleHelp size={17} aria-hidden="true" /> FAQ</p>
        <h2 id="faq-title">Good <em>questions.</em></h2>
      </Reveal>
      <Reveal className="faq-list" delay={0.1}>
        {questions.map(([question, answer]) => (
          <details key={question}>
            <summary>{question}<ChevronDown size={20} aria-hidden="true" /></summary>
            <p>{answer}</p>
          </details>
        ))}
      </Reveal>
    </section>
  );
}

function App({ adminUrl }) {
  const [activeMode, setActiveMode] = useState(0);

  return (
    <MotionConfig reducedMotion="user">
      <a className="skip-link" href="#main">Skip to content</a>
      <Header adminUrl={adminUrl} />
      <main id="main">
        <Hero />
        <EditorialGallery />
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
    </MotionConfig>
  );
}

const root = document.getElementById('root');
createRoot(root).render(<App adminUrl={root.dataset.adminUrl} />);
