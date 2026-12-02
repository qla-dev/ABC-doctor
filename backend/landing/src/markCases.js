export const markCases = [
  {
    id: 'abdominal', name: 'Abdominal pain', setting: 'Emergency assessment', person: 'Amina, 26',
    brief: 'Amina is sitting forward and holding her abdomen. Take a focused history and decide which information you need next.',
    opening: 'My stomach has been hurting since last night. It’s getting harder to move around.',
    focus: ['Follow the pain as it changes location', 'Put the symptoms in order', 'Compare the history with the exam'],
    actions: [
      ['Pain history', 'Where did the pain begin, and where is it now?', 'It started around my belly button. Now it’s mostly on the lower right. It hurts more when I move.', [['Started', 'Around the navel'], ['Now', 'Right lower abdomen'], ['Worse with', 'Movement']]],
      ['Symptom order', 'What happened first, the pain or the vomiting?', 'The pain came before I threw up. I haven’t had much appetite since then.', [['First symptom', 'Pain'], ['Followed by', 'Vomiting'], ['Appetite', 'Reduced']]],
      ['Exam findings', 'Show the examination findings.', 'There is focal right lower abdominal tenderness with guarding.', [['Temperature', '38.1 °C'], ['Pulse', '102 bpm'], ['Abdomen', 'Focal tenderness and guarding']]],
    ],
    debrief: 'The change in location, sequence of symptoms, and focal findings support a working diagnosis of appendicitis. A complete encounter would also cover reproductive history and other causes of acute abdominal pain.',
  },
  {
    id: 'chest', name: 'Chest pressure', setting: 'Emergency assessment', person: 'Emir, 58',
    brief: 'Emir looks pale and sweaty. Practice recognizing a time-sensitive presentation and prioritizing information.',
    opening: 'There’s a heavy pressure in the middle of my chest. It started while I was sitting down.',
    focus: ['Establish timing and radiation', 'Ask about associated symptoms', 'Review a finding while another result is pending'],
    actions: [
      ['Timing', 'How long has this been going on? Does the pressure move anywhere?', 'About 45 minutes. It hasn’t gone away, and I feel it in my left arm too.', [['Onset', 'At rest'], ['Duration', '45 minutes'], ['Radiation', 'Left arm']]],
      ['Other symptoms', 'Have you noticed anything else since the pressure started?', 'I feel sick, and I’ve been sweating since it started.', [['Associated symptoms', 'Nausea and sweating'], ['Pressure', 'Still present']]],
      ['ECG', 'Show the ECG and tell me which results are still pending.', 'The ECG shows acute anterior ST elevation. The troponin result is still pending.', [['ECG', 'Anterior ST elevation'], ['Troponin', 'Pending']]],
    ],
    debrief: 'Persistent pressure, radiation, and the ECG findings make urgency the main learning point. In this simulation, waiting for the pending troponin would delay escalation.',
  },
  {
    id: 'medication', name: 'Medication discussion', setting: 'Medication safety', person: 'Lejla, 30',
    brief: 'Lejla has already been assessed for an ankle sprain. Find out what she has taken before discussing a plan.',
    opening: 'My ankle still hurts. Can I take something for it?',
    focus: ['Ask about over-the-counter products', 'Check the active ingredient on the label', 'Hear the plan back in the patient’s words'],
    actions: [
      ['Recent medicines', 'Have you taken anything today, including a cold remedy or painkiller?', 'I took a cold remedy this morning. I’m not sure how much was in it.', [['Product', 'Cold remedy'], ['Taken', 'This morning'], ['Amount', 'Uncertain']]],
      ['Package label', 'Can we check the active ingredient on the package together?', 'I have the package here. It lists paracetamol.', [['Active ingredient', 'Paracetamol'], ['Safety check', 'Avoid duplication']]],
      ['Teach-back', 'Can you tell me what you’ll check before taking anything else?', 'I’ll check the active ingredients before taking anything else and show you the package if I’m unsure.', [['Understanding', 'Checks the label'], ['Uncertainty', 'Shows the package']]],
    ],
    debrief: 'Asking about over-the-counter products uncovered a duplicate-ingredient risk. Checking the package and asking the patient to explain the plan back addressed two different safety gaps.',
  },
  {
    id: 'handover', name: 'Pneumonia handover', setting: 'Transfer of care', person: 'Receiving clinician',
    brief: 'You are handing over a patient admitted with pneumonia. Their oxygen saturation rose from 89% on room air to 94% on 2 L/min. Initial antibiotics have been given and cultures are pending.',
    opening: 'I’m the receiving clinician. What is the main issue I need to take over?',
    focus: ['Lead with the reason for admission', 'Communicate a trend', 'Confirm who follows up outstanding results'],
    actions: [
      ['Situation', 'I’m handing over a patient with pneumonia and a new oxygen requirement.', 'Understood. Pneumonia with a new oxygen requirement. How have the observations changed?', [['Admission', 'Pneumonia'], ['Main concern', 'New oxygen requirement']]],
      ['Observation trend', 'Oxygen saturation was 89% on room air and is now 94% on 2 litres.', 'I have the trend. What is still pending?', [['On room air', '89%'], ['On 2 L/min oxygen', '94%']]],
      ['Follow-up', 'Blood cultures are pending. Can you confirm who will follow them up?', 'I’ll take responsibility for following up cultures and reassessing the oxygen requirement.', [['Pending', 'Cultures'], ['Follow-up', 'Receiving clinician']]],
    ],
    debrief: 'A useful handover gives the receiving team the current problem, what changed after the intervention, and who owns unresolved tasks. The receiver’s confirmation closes the loop.',
  },
];
