import { useState } from 'react';
import { Check, ClipboardCheck, HeartPulse, MessageCircle, Pill, RotateCcw, Stethoscope } from 'lucide-react';
import { markCases } from './markCases';

const caseIcons = [Stethoscope, HeartPulse, Pill, ClipboardCheck];

function CaseSession({ scenario }) {
  const [completed, setCompleted] = useState([]);
  const [finished, setFinished] = useState(false);

  function restart() {
    setCompleted([]);
    setFinished(false);
  }

  return (
    <div className="case-session">
      <div className="case-session-head">
        <div>
          <p>{scenario.setting} · {scenario.person}</p>
          <h3>{scenario.name}</h3>
        </div>
        <button className="case-reset" type="button" onClick={restart} disabled={completed.length === 0} aria-label="Restart this scenario">
          <RotateCcw size={18} aria-hidden="true" />
        </button>
      </div>
      <p className="case-brief">{scenario.brief}</p>
      <div className="case-log" role="log" aria-label="Scenario conversation">
        <p className="said-by">{scenario.person}</p>
        <p className="case-message">{scenario.opening}</p>
        {completed.map(index => {
          const [question, reply] = scenario.actions[index];
          return (
            <div className="case-turn" key={question}>
              <p className="case-message learner-message">{question}</p>
              <p className="case-message">{reply}</p>
            </div>
          );
        })}
      </div>
      {!finished && (
        <div className="case-controls">
          <div className="case-options" role="group" aria-label="Choose your next action">
            {scenario.actions.map(([question], index) => (
                <button type="button" disabled={completed.includes(index)} onClick={() => setCompleted(previous => [...previous, index])} key={question}>
                {completed.includes(index) && <Check size={15} aria-hidden="true" />}
                {question}
              </button>
            ))}
          </div>
          <button className="button button-blue" type="button" disabled={completed.length === 0} onClick={() => setFinished(true)}>View debrief</button>
        </div>
      )}
      <div aria-live="polite">
        {finished && (
          <div className="case-debrief">
            <h4><ClipboardCheck size={19} aria-hidden="true" /> Debrief</h4>
            <p>{scenario.debrief}</p>
            {completed.length < scenario.actions.length && <p>Still to explore: {scenario.actions.filter((_, index) => !completed.includes(index)).map(([question]) => question.toLowerCase()).join(', ')}.</p>}
          </div>
        )}
      </div>
    </div>
  );
}

export function MarkCaseLab() {
  const [active, setActive] = useState(0);
  const scenario = markCases[active];

  return (
    <section className="case-lab" id="markai" aria-labelledby="case-lab-title">
      <div className="wrap">
        <div className="section-heading">
          <p className="eyebrow"><MessageCircle size={17} aria-hidden="true" /> MarkAI practice room</p>
          <h2 id="case-lab-title">Four encounters. <em>You take the lead.</em></h2>
          <p>Open a fictional case, choose what to ask or check, then review the debrief. These short walkthroughs use scripted replies.</p>
        </div>
        <div className="case-board">
          <div className="case-list" role="group" aria-label="MarkAI scenarios">
            {markCases.map((item, index) => {
              const Icon = caseIcons[index];
              return (
                <button type="button" key={item.id} onClick={() => setActive(index)} aria-pressed={index === active}>
                  <span className="case-icon"><Icon size={23} aria-hidden="true" /></span>
                  <span><small>{item.setting}</small><strong>{item.name}</strong></span>
                </button>
              );
            })}
          </div>
          <CaseSession key={scenario.id} scenario={scenario} />
        </div>
      </div>
    </section>
  );
}
