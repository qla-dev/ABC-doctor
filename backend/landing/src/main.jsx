import { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { motion, MotionConfig, useReducedMotion, useScroll, useTransform } from 'motion/react';
import { Check, ChevronDown, Globe, Menu, RotateCw, X } from 'lucide-react';
import '@fontsource-variable/manrope/wght.css';
import icon from './media/icon.png';
import attending from './media/doctor-attending.webp';
import clinician from './media/doctor-clinician.webp';
import home from './media/home.webp';
import handbook from './media/handbook.webp';
import tests from './media/tests.webp';
import progress from './media/progress.webp';
import simulator from './media/simulator.webp';
import multiple from './media/example-multiple.webp';
import truefalse from './media/example-truefalse.webp';
import open from './media/example-open.webp';
import flashcards from './media/example-flashcards.webp';
import { MarkCaseLab } from './MarkCaseLab';
import { Reveal } from './motion';
import { copy, languages } from './copy';
import { studySamples } from './studySamples';
import './styles.css';

const screenshots = { multiple, truefalse, open, flashcards };
const languageKey = 'abc_doctor_language_v1';
const sections = ['features', 'study-tools', 'markai', 'progress'];

function savedLanguage() {
  try {
    const saved = localStorage.getItem(languageKey);
    return languages.some(({ code }) => code === saved) ? saved : 'bs';
  } catch {
    return 'bs';
  }
}

function Brand({ label }) {
  return <a className="brand" href="#top" aria-label={label}><img src={icon} alt="" width="38" height="38" />ABC Doctor</a>;
}

function Header({ labels, language, setLanguage, adminUrl }) {
  const [expanded, setExpanded] = useState(false);
  return (
    <header className="site-header wrap" id="top">
      <Brand label={labels.home} />
      <button className="menu-toggle" type="button" aria-label={labels.menu} aria-expanded={expanded} aria-controls="primary-nav" onClick={() => setExpanded(value => !value)}>
        {expanded ? <X /> : <Menu />}
      </button>
      <nav id="primary-nav" className={expanded ? 'navigation expanded' : 'navigation'}>
        {sections.map((section, index) => <a href={`#${section}`} key={section} onClick={() => setExpanded(false)}>{labels.nav[index]}</a>)}
      </nav>
      <div className="header-controls">
        <label className="language"><Globe size={17} aria-hidden="true" />
          <select aria-label={labels.language} value={language} onChange={event => setLanguage(event.target.value)}>
            {languages.map(({ code, label, flag }) => <option key={code} value={code} lang={code}>{flag} {label}</option>)}
          </select>
          <ChevronDown size={15} aria-hidden="true" />
        </label>
        <a className="header-admin" href={adminUrl}>{labels.admin}</a>
      </div>
    </header>
  );
}

function Phone({ src, alt, className = '', style, eager = false }) {
  return <motion.div className={`phone ${className}`} style={style}><img src={src} alt={alt} loading={eager ? 'eager' : 'lazy'} /></motion.div>;
}

function Artwork({ src, alt, figure, figureAlt, className = '' }) {
  const target = useRef(null);
  const reduced = useReducedMotion();
  const { scrollYProgress } = useScroll({ target, offset: ['start end', 'end start'] });
  const y = useTransform(scrollYProgress, [0, 1], [28, -36]);
  const figureY = useTransform(scrollYProgress, [0, 1], [-16, 18]);

  return (
    <div className={`artwork ${className}`} ref={target}>
      <Phone src={src} alt={alt} style={reduced ? undefined : { y }} />
      {figure && <motion.img className="figure" src={figure} alt={figureAlt} loading="lazy" style={reduced ? undefined : { y: figureY }} />}
    </div>
  );
}

function SectionCopy({ id, labels, titleElement: Heading = 'h2', children }) {
  const [eyebrow, first, accent, description] = labels;
  return (
    <Reveal className="section-copy">
      <p className="eyebrow">{eyebrow}</p>
      <Heading id={id}>{first}<br /><em>{accent}</em></Heading>
      <p className="intro">{description}</p>
      {children}
    </Reveal>
  );
}

function Hero({ labels, images }) {
  const target = useRef(null);
  const reduced = useReducedMotion();
  const { scrollYProgress } = useScroll({ target, offset: ['start 9%', 'end start'] });
  const frontY = useTransform(scrollYProgress, [0, 1], [0, -82]);
  const rearY = useTransform(scrollYProgress, [0, 1], [0, 74]);
  const doctorY = useTransform(scrollYProgress, [0, 1], [0, -29]);
  return (
    <section className="hero" ref={target} aria-labelledby="hero-title">
      <div className="wrap hero-layout">
        <SectionCopy id="hero-title" labels={labels} titleElement="h1">
          <div className="hero-actions"><a className="primary-action" href="#study-tools">{labels[4]}</a><a className="text-link" href="#markai">{labels[5]}</a></div>
        </SectionCopy>
        <div className="hero-art">
          <Phone src={tests} alt={images.tests} className="hero-rear" style={reduced ? undefined : { y: rearY }} eager />
          <Phone src={home} alt={images.home} className="hero-front" style={reduced ? undefined : { y: frontY }} eager />
          <motion.img className="hero-doctor" src={attending} alt={images.doctor} style={reduced ? undefined : { y: doctorY }} />
        </div>
      </div>
    </section>
  );
}

function Notes({ items }) {
  return <ul className="section-notes">{items.map(item => <li key={item}><Check aria-hidden="true" size={16} />{item}</li>)}</ul>;
}

function FeatureSection({ id, labels, src, alt, figure, figureAlt, flipped, children }) {
  return (
    <section className={`feature ${flipped ? 'feature-flipped' : ''}`} id={id} aria-labelledby={`${id}-title`}>
      <div className="wrap feature-layout">
        <SectionCopy id={`${id}-title`} labels={labels}>{children}</SectionCopy>
        <Artwork src={src} alt={alt} figure={figure} figureAlt={figureAlt} />
      </div>
    </section>
  );
}

function AnswerChoices({ sample, labels }) {
  const [selected, select] = useState(null);
  return (
    <>
      <div className="answer-options" role="group" aria-label={sample.question}>
        {sample.options.map((option, index) => {
          const state = selected === null ? '' : index === sample.correct ? 'correct' : index === selected ? 'incorrect' : '';
          return <button key={option} className={state} type="button" aria-pressed={selected === index} onClick={() => select(index)}>
            <span aria-hidden="true">{String.fromCharCode(65 + index)}</span>{option}{state === 'correct' && <Check size={18} aria-hidden="true" />}{state === 'incorrect' && <X size={18} aria-hidden="true" />}
          </button>;
        })}
      </div>
      <div aria-live="polite">{selected !== null && <p className="study-feedback"><strong>{selected === sample.correct ? labels.correct : labels.explanation}</strong>{sample.answer}</p>}</div>
      {selected !== null && <button className="text-link" type="button" onClick={() => select(null)}>{labels.retry}</button>}
    </>
  );
}

function OpenAnswer({ sample, labels }) {
  const [draft, setDraft] = useState('');
  const [submitted, setSubmitted] = useState(false);
  return (
    <form className="open-answer" onSubmit={event => { event.preventDefault(); setSubmitted(true); }}>
      <label htmlFor="study-answer">{labels.yourAnswer}</label>
      <textarea id="study-answer" rows={3} maxLength={2000} value={draft} onChange={event => { setDraft(event.target.value); setSubmitted(false); }} />
      <button className="text-link" type="submit" disabled={!draft.trim()}>{labels.compare}</button>
      <div aria-live="polite">{submitted && <p className="study-feedback"><strong>{labels.sampleAnswer}</strong>{sample.answer}</p>}</div>
    </form>
  );
}

function Flashcard({ sample, labels }) {
  const [flipped, setFlipped] = useState(false);
  return (
    <div className="flip-example">
      <p className="flip-text" aria-live="polite">{flipped ? sample.answer : sample.question}</p>
      <button className="text-link" type="button" aria-pressed={flipped} onClick={() => setFlipped(value => !value)}><RotateCw size={17} aria-hidden="true" />{flipped ? labels.back : labels.flip}</button>
    </div>
  );
}

function StudyFormats({ language, labels, modes }) {
  const samples = studySamples(language);
  const { heading, controls } = labels;
  return (
    <section className="study-formats" id="study-tools" aria-labelledby="study-title">
      <div className="wrap">
        <SectionCopy id="study-title" labels={heading} />
        <nav className="study-jump" aria-label={heading[0]}>{samples.map(({ id, title }) => <a href={`#example-${id}`} key={id}>{title}</a>)}</nav>
        {samples.map(sample => (
          <article className="study-row" id={`example-${sample.id}`} aria-labelledby={`study-${sample.id}`} key={sample.id}>
            <Reveal className="example-copy">
              <h3 id={`study-${sample.id}`}>{sample.title}</h3>
              <p className="example-intro">{sample.description}</p>
              {sample.id !== 'flashcards' && <p className="example-question">{sample.question}</p>}
              {sample.options && <AnswerChoices key={language} sample={sample} labels={controls} />}
              {sample.id === 'open' && <OpenAnswer key={language} sample={sample} labels={controls} />}
              {sample.id === 'flashcards' && <Flashcard key={language} sample={sample} labels={controls} />}
            </Reveal>
            <Artwork className="study-art" src={screenshots[sample.id]} alt={`${controls.screenshot}: ${sample.title}`} />
          </article>
        ))}
        <Reveal className="mode-line"><h3>{modes[0]}</h3><ul>{modes.slice(1).map(mode => <li key={mode}>{mode}</li>)}</ul></Reveal>
      </div>
    </section>
  );
}

function Faq({ data }) {
  return (
    <section className="faq wrap" aria-labelledby="faq-title">
      <Reveal><h2 id="faq-title">{data[0]}</h2></Reveal>
      <Reveal className="faq-list">{data[1].map(([question, answer]) => <details key={question}><summary>{question}<ChevronDown size={18} aria-hidden="true" /></summary><p>{answer}</p></details>)}</Reveal>
    </section>
  );
}

function App({ adminUrl }) {
  const [language, setLanguage] = useState(savedLanguage);
  const labels = copy[language];

  useEffect(() => {
    document.documentElement.lang = language;
    document.title = `ABC Doctor · ${labels.hero[1]}`;
    try { localStorage.setItem(languageKey, language); } catch { /* The selection still works for this visit. */ }
  }, [language, labels.hero]);

  return (
    <MotionConfig reducedMotion="user">
      <a className="skip-link" href="#main">{labels.skip}</a>
      <Header labels={labels} language={language} setLanguage={setLanguage} adminUrl={adminUrl} />
      <main id="main">
        <Hero labels={labels.hero} images={labels.image} />
        <FeatureSection id="features" labels={labels.handbook} src={handbook} alt={labels.image.handbook}><Notes items={labels.handbook[4]} /></FeatureSection>
        <StudyFormats language={language} labels={labels.study} modes={labels.studyModes} />
        <FeatureSection id="simulator" labels={labels.mark} src={simulator} alt={labels.image.simulator} figure={clinician} figureAlt={labels.image.clinician} flipped>
          <a className="text-link" href="#markai">{labels.mark[4]}</a>
          <ul className="inline-modes">{labels.mark[5].map(mode => <li key={mode}>{mode}</li>)}</ul>
        </FeatureSection>
        <MarkCaseLab labels={labels.cases} language={language} />
        <FeatureSection id="progress" labels={labels.progress} src={progress} alt={labels.image.progress} flipped><Notes items={labels.progress[4]} /></FeatureSection>
        <Faq data={labels.faq} />
      </main>
      <footer className="footer"><div className="wrap footer-inner"><Brand label={labels.home} /><p>{labels.footer}</p><a href={adminUrl}>{labels.admin}</a></div></footer>
    </MotionConfig>
  );
}

const root = document.getElementById('root');
createRoot(root).render(<App adminUrl={root.dataset.adminUrl} />);
