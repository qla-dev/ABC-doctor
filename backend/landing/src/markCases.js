export const markCases = [
  {
    id: 'abdominal', name: 'Abdominal pain', setting: 'Emergency assessment', person: 'Amina, 26',
    brief: 'Amina is sitting forward and holding her abdomen. Take a focused history and decide which information you need next.',
    opening: 'My stomach has been hurting since last night. It’s getting harder to move around.',
    actions: [
      ['Ask where the pain began', 'It started around my belly button. Now it’s mostly on the lower right. It hurts more when I move.'],
      ['Ask what happened first', 'The pain came before I threw up. I haven’t had much appetite since then.'],
      ['Request examination findings', 'Exam: 38.1 °C, pulse 102, and focal right lower abdominal tenderness with guarding.'],
    ],
    debrief: 'The change in location, sequence of symptoms, and focal findings support a working diagnosis of appendicitis. A complete encounter would also cover reproductive history and other causes of acute abdominal pain.',
  },
  {
    id: 'chest', name: 'Chest pressure', setting: 'Emergency assessment', person: 'Emir, 58',
    brief: 'Emir looks pale and sweaty. Practice recognizing a time-sensitive presentation and prioritizing information.',
    opening: 'There’s a heavy pressure in the middle of my chest. It started while I was sitting down.',
    actions: [
      ['Ask how long it has lasted', 'About 45 minutes. It hasn’t gone away, and I feel it in my left arm too.'],
      ['Ask about other symptoms', 'I feel sick, and I’ve been sweating since it started.'],
      ['Request the ECG', 'The ECG shows acute anterior ST elevation. The troponin result is still pending.'],
    ],
    debrief: 'Persistent pressure, radiation, and the ECG findings make urgency the main learning point. In this simulation, waiting for the pending troponin would delay escalation.',
  },
  {
    id: 'medication', name: 'Medication discussion', setting: 'Medication safety', person: 'Lejla, 30',
    brief: 'Lejla has already been assessed for an ankle sprain. Find out what she has taken before discussing a plan.',
    opening: 'My ankle still hurts. Can I take something for it?',
    actions: [
      ['Ask what she already took', 'I took a cold remedy this morning. I’m not sure how much was in it.'],
      ['Check the active ingredient', 'I have the package here. It lists paracetamol.'],
      ['Check what she understood', 'I’ll check the active ingredients before taking anything else and show you the package if I’m unsure.'],
    ],
    debrief: 'Asking about over-the-counter products uncovered a duplicate-ingredient risk. Checking the package and asking the patient to explain the plan back addressed two different safety gaps.',
  },
  {
    id: 'handover', name: 'Pneumonia handover', setting: 'Transfer of care', person: 'Receiving clinician',
    brief: 'You are handing over a patient admitted with pneumonia. Their oxygen saturation rose from 89% on room air to 94% on 2 L/min. Initial antibiotics have been given and cultures are pending.',
    opening: 'I’m the receiving clinician. What is the main issue I need to take over?',
    actions: [
      ['Summarize the reason for admission', 'Understood. Pneumonia with a new oxygen requirement. How have the observations changed?'],
      ['Report the response to oxygen', 'I have the trend: 89% on room air, now 94% on 2 litres. What is still pending?'],
      ['Agree who follows up cultures', 'I’ll take responsibility for following up cultures and reassessing the oxygen requirement.'],
    ],
    debrief: 'A useful handover gives the receiving team the current problem, what changed after the intervention, and who owns unresolved tasks. The receiver’s confirmation closes the loop.',
  },
];
