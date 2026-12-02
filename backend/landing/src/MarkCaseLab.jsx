import { useState } from 'react';
import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import { Activity, Check, ClipboardCheck, HeartPulse, MessageCircle, Pill, Sparkles, Stethoscope } from 'lucide-react';
import { markCases } from './markCases';
import { translateCases } from './caseTranslations';
import { Reveal } from './motion';

const caseIcons = [Stethoscope, HeartPulse, Pill, ClipboardCheck];

function CaseConversation({ scenario, labels }) {
  const [selected, setSelected] = useState(0);
  const reduced = useReducedMotion();
  const [label, prompt, reply, findings] = scenario.actions[selected];

  return (
    <Reveal className="case-conversation" direction="right" delay={0.12}>
      <div className="case-context">
        <span><Activity size={15} aria-hidden="true" /> {scenario.person}</span>
        <p>{scenario.opening}</p>
      </div>
      <div aria-live="polite">
        <AnimatePresence initial={false} mode="wait">
          <motion.div key={label} className="case-exchange-content" initial={reduced ? false : { opacity: 0, y: 9 }}
            animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0 }} transition={{ duration: reduced ? 0 : 0.19 }}>
            <p className="case-prompt">{prompt}</p>
            <div className="case-reply">
              <span><Sparkles size={15} aria-hidden="true" /> MarkAI <small>{labels[6]} {scenario.person}</small></span>
              <p>{reply}</p>
            </div>
          </motion.div>
        </AnimatePresence>
      </div>
      <div className="case-options" role="group" aria-label={`${labels[5]} ${scenario.name}`}>
        {scenario.actions.map(([option], index) => (
          <button type="button" key={option} aria-pressed={selected === index} onClick={() => setSelected(index)}>{option}</button>
        ))}
      </div>
      <div className="case-findings" aria-live="polite">
        <h4><ClipboardCheck size={19} aria-hidden="true" /> {label}</h4>
        <dl>{findings.map(([term, value]) => <div key={term}><dt>{term}</dt><dd>{value}</dd></div>)}</dl>
      </div>
      <details className="case-debrief">
        <summary><ClipboardCheck size={17} aria-hidden="true" /> {labels[7]}</summary>
        <p>{scenario.debrief}</p>
      </details>
    </Reveal>
  );
}

export function MarkCaseLab({ language, labels }) {
  const cases = translateCases(markCases, language);

  return (
    <section className="case-lab" id="markai" aria-labelledby="case-lab-title">
      <div className="wrap">
        <Reveal className="section-heading">
          <p className="eyebrow"><MessageCircle size={17} aria-hidden="true" /> {labels[0]}</p>
          <h2 id="case-lab-title">{labels[1]} <em>{labels[2]}</em></h2>
          <p>{labels[3]}</p>
        </Reveal>
        <nav className="case-jump" aria-label={labels[4]}>
          {cases.map(({ id, name }) => <a key={id} href={`#case-${id}`}>{name}</a>)}
        </nav>
        <div className="case-scenarios">
          {cases.map((scenario, index) => {
            const Icon = caseIcons[index];
            return (
              <article id={`case-${scenario.id}`} aria-labelledby={`case-title-${scenario.id}`} className="case-scenario" key={scenario.id}>
                <Reveal className="case-copy" direction={index % 2 ? 'right' : 'left'}>
                  <p className="case-kicker"><Icon size={18} aria-hidden="true" /> {scenario.setting}</p>
                  <h3 id={`case-title-${scenario.id}`}>{scenario.name}</h3>
                  <p className="case-brief">{scenario.brief}</p>
                  <ul>{scenario.focus.map(item => <li key={item}><Check size={15} aria-hidden="true" /> {item}</li>)}</ul>
                </Reveal>
                <CaseConversation scenario={scenario} labels={labels} />
              </article>
            );
          })}
        </div>
      </div>
    </section>
  );
}
