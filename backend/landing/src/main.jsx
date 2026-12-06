import { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { motion, MotionConfig, useReducedMotion, useScroll, useTransform } from 'motion/react';
import { Check, ChevronDown, Globe, Menu, X } from 'lucide-react';
import '@fontsource-variable/manrope/wght.css';
import icon from './media/icon.png';
import attending from './media/doctor-attending.webp';
import clinician from './media/doctor-clinician.webp';
import { AppPhone } from './AppPhone';
import { MarkCaseLab } from './MarkCaseLab';
import { Reveal } from './motion';
import { copy, languages } from './copy';
import { studySamples } from './studySamples';
import { phoneCopy } from './phoneCopy';
import './styles.css';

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
  return <a className="brand" href="#top" aria-label={label}><img src={icon} alt="" width="38" height="38" />ABC Doctors</a>;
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

function Artwork({ screen, language, figure, figureAlt, className = '' }) {
  const target = useRef(null);
  const reduced = useReducedMotion();
  const { scrollYProgress } = useScroll({ target, offset: ['start end', 'end start'] });
  const figureY = useTransform(scrollYProgress, [0, 1], [-16, 18]);

  return (
    <div className={`artwork ${className}`} ref={target}>
      {figure && <motion.img className="figure" src={figure} alt={figureAlt} loading="lazy" style={reduced ? undefined : { y: figureY }} />}
      <AppPhone initial={screen} language={language} />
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

function Hero({ labels, images, language }) {
  return (
    <section className="hero" aria-labelledby="hero-title">
      <div className="wrap hero-layout">
        <SectionCopy id="hero-title" labels={labels} titleElement="h1">
          <div className="hero-actions"><a className="primary-action" href="#study-tools">{labels[4]}</a><a className="text-link" href="#markai">{labels[5]}</a></div>
          <p className="phone-hint">{phoneCopy[language].hint}</p>
        </SectionCopy>
        <Artwork screen="home" language={language} figure={attending} figureAlt={images.doctor} className="hero-art" />
      </div>
    </section>
  );
}

function Notes({ items }) {
  return <ul className="section-notes">{items.map(item => <li key={item}><Check aria-hidden="true" size={16} />{item}</li>)}</ul>;
}

function FeatureSection({ id, labels, screen, language, figure, figureAlt, flipped, children }) {
  return (
    <section className={`feature ${flipped ? 'feature-flipped' : ''}`} id={id} aria-labelledby={`${id}-title`}>
      <div className="wrap feature-layout">
        <SectionCopy id={`${id}-title`} labels={labels}>{children}</SectionCopy>
        <Artwork screen={screen} language={language} figure={figure} figureAlt={figureAlt} />
      </div>
    </section>
  );
}

function StudyFormats({ language, labels, modes }) {
  const samples = studySamples(language);
  const { heading } = labels;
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
              <p className="example-question">{sample.question}</p>
              <p className="phone-hint">{phoneCopy[language].hint}</p>
            </Reveal>
            <Artwork className="study-art" screen={sample.id} language={language} />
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

const legalPages = {
  bs: { privacy: 'Privatnost', terms: 'Uslovi korištenja', support: 'Podrška', 'delete-account': 'Izbriši račun' },
  en: { privacy: 'Privacy', terms: 'Terms of use', support: 'Support', 'delete-account': 'Delete account' },
  de: { privacy: 'Datenschutz', terms: 'Nutzungsbedingungen', support: 'Support', 'delete-account': 'Konto löschen' },
};

function App({ adminUrl, homeUrls, initialLanguage, legacyLegalBase }) {
  const [language, setLanguage] = useState(() => languages.some(({ code }) => code === initialLanguage) ? initialLanguage : savedLanguage());
  const labels = copy[language];
  const selectLanguage = (code) => {
    if (homeUrls[code]) window.location.assign(homeUrls[code] + window.location.hash);
    else setLanguage(code);
  };

  useEffect(() => {
    document.documentElement.lang = language;
    document.title = `ABC Doctors · ${labels.hero[1]}`;
    try { localStorage.setItem(languageKey, language); } catch { /* The selection still works for this visit. */ }
  }, [language, labels.hero]);

  return (
    <MotionConfig reducedMotion="user">
      <a className="skip-link" href="#main">{labels.skip}</a>
      <Header labels={labels} language={language} setLanguage={selectLanguage} adminUrl={adminUrl} />
      <main id="main">
        <Hero labels={labels.hero} images={labels.image} language={language} />
        <FeatureSection id="features" labels={labels.handbook} screen="handbook" language={language}><Notes items={labels.handbook[4]} /></FeatureSection>
        <StudyFormats language={language} labels={labels.study} modes={labels.studyModes} />
        <FeatureSection id="simulator" labels={labels.mark} screen="simulator" language={language} figure={clinician} figureAlt={labels.image.clinician} flipped>
          <a className="text-link" href="#markai">{labels.mark[4]}</a>
          <ul className="inline-modes">{labels.mark[5].map(mode => <li key={mode}>{mode}</li>)}</ul>
        </FeatureSection>
        <MarkCaseLab labels={labels.cases} language={language} />
        <FeatureSection id="progress" labels={labels.progress} screen="progress" language={language} flipped><Notes items={labels.progress[4]} /></FeatureSection>
        <Faq data={labels.faq} />
      </main>
      <footer className="footer"><div className="wrap footer-inner"><Brand label={labels.home} /><p>{labels.footer}</p><nav className="footer-legal">
        {Object.entries(legalPages[language]).map(([page, label]) => (
          <a key={page} href={homeUrls[language] ? `${homeUrls[language]}/${page}` : `${legacyLegalBase}/${page}?lang=${language}`}>{label}</a>
        ))}
      </nav><a className="qla-wordmark" href="https://qla.dev/">qla<span>.dev</span></a><a href={adminUrl}>{labels.admin}</a></div></footer>
    </MotionConfig>
  );
}

const root = document.getElementById('root');
const homeUrls = JSON.parse(root.dataset.homeUrls ?? '{}');
const legacyLegalBase = (root.dataset.legalBase ?? '').replace(/\/$/, '');
createRoot(root).render(<App adminUrl={root.dataset.adminUrl} homeUrls={homeUrls} initialLanguage={root.dataset.language} legacyLegalBase={legacyLegalBase} />);
