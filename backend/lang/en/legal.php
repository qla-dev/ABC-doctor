<?php

return [
    'language' => 'Page language',
    'apple_eula' => 'Apple’s standard app license agreement',
    'apple_account' => 'Manage Sign in with Apple',
    'site' => [
        'title' => 'ABC Doctors · Study the case.',
        'description' => 'Study with a handbook written by specialist physicians, check your knowledge, and practice with simulated patients.',
        'noscript' => 'Enable JavaScript for the interactive ABC Doctors site. Support and policy pages are available below.',
    ],
    'pages' => [
        'privacy' => [
            'title' => 'Privacy policy',
            'intro' => 'This policy covers the ABC Doctors app and website. ABC Doctors is a qla.dev medical education service. For privacy requests, write to info@qla.dev.',
            'sections' => [
                'Account and study data' => [
                    'We use your name, email, account ID and sign-in information to authenticate you, protect the service and manage your account. Google or Apple can provide a sign-in identifier and basic account information. If you use Apple’s private relay, the app can receive the relay address.',
                    'The service stores your study conversations, messages, transcripts, practice settings and evaluations, challenge attempts, and synced learning points so you can continue your studies across sessions. The app also stores preferences, drafts, notes, bookmarks and some learning history on your device. The leaderboard shows learning results and a display alias to other signed-in learners.',
                ],
                'MarkAI, microphone and study images' => [
                    'If you agree to AI processing and use MarkAI, we send relevant text, conversation context and materials you submit to OpenRouter and its selected model providers for tutoring, generated study sets and practice feedback. OpenAI processes voice sessions and audio you submit for transcription. AI replies and transcripts can be saved in your ABC Doctors history.',
                    'The microphone is used when you choose voice features. Camera and photo access are for selecting study materials in features that offer them. You can change device permissions in system settings and withdraw permission for future AI processing in your profile. Use fictional or de-identified study material and do not enter patient identifiers or confidential medical records.',
                ],
                'Billing, hosting and website' => [
                    'Apple, Google and RevenueCat process or verify in-app purchases. We receive identifiers and purchase or subscription status to unlock features and manage balances. We do not receive your full card number from these stores.',
                    'Hosting and infrastructure providers process requests and technical information, such as IP addresses and error logs, to deliver and secure the service. The public website saves your language selection locally. We require providers processing personal data on our behalf to protect it in line with this policy and applicable law. Providers acting independently also apply their own privacy terms.',
                ],
                'Clinical input and the role of MarkAI' => [
                    'A team of licensed specialist physicians with clinical experience at ABC in Sarajevo prepares the handbook topics, lessons and texts. qla.dev operates the app and website.',
                    'MarkAI helps you check your understanding and reshapes the team’s curated material into explanations, flashcards and practice questions. AI outputs can be incomplete or incorrect. Check them against the handbook or a clinical reference, and consult a qualified health professional for decisions about real patients.',
                ],
                'Retention and your choices' => [
                    'Account and study data are kept while needed to provide your account. Deleting your account removes the active account and associated records from ABC Doctors. Technical logs, backups and provider records follow separate retention schedules and records may be retained as required for legal, billing or security purposes.',
                    'You can ask to access, correct or delete your information at info@qla.dev. To delete your account, use Profile → Delete account in the app or follow the instructions on the Delete account page. Withdrawing AI consent stops future submissions from the app and does not erase earlier sessions.',
                ],
            ],
        ],
        'terms' => [
            'title' => 'Terms of use',
            'intro' => 'ABC Doctors is for learning, self-assessment and simulated clinical practice.',
            'sections' => [
                'Educational use' => ['Use the handbook, tests and MarkAI to study. This service is not a medical device and does not diagnose, monitor, treat or prevent disease. Consult a qualified clinician for medical advice. AI outputs can be incomplete or incorrect and must be checked before relying on them.'],
                'Accounts and materials' => ['Keep your sign-in credentials private. Only submit study materials you are authorized to use. Use fictional or de-identified cases and do not upload identifiable patient information.'],
                'Purchases and subscriptions' => ['The store displays the price, billing period, and renewal terms before purchase. Manage and cancel a subscription in the Apple or Google account used to buy it. Deleting your ABC Doctors account does not cancel a store subscription. Store refund and billing rules apply.'],
            ],
        ],
        'support' => [
            'title' => 'Support',
            'intro' => 'Contact qla.dev for help with ABC Doctors on iPhone or Android.',
            'action' => 'Email support', 'subject' => 'ABC Doctors support',
            'sections' => [
                'Who prepares the content' => [
                    'The handbook is prepared by specialist physicians with clinical experience. MarkAI helps you check your understanding and turns the team’s material into explanations, flashcards and practice questions.',
                    'If an explanation or question seems inaccurate, email the topic title and describe what you noticed. Use the handbook or a clinical reference to verify AI answers. Contact a qualified clinician for decisions about real patients.',
                ],
                'What to include' => ['Tell us which device and app version you use and what happened. Keep passwords, payment card details and patient information out of your message.'],
                'Subscriptions and account help' => ['For purchase history and cancellation, use the Apple or Google account where you bought the subscription. The Delete account page has instructions for removing your ABC Doctors account and study data.'],
            ],
        ],
        'delete-account' => [
            'title' => 'Delete your ABC Doctors account',
            'intro' => 'You can permanently delete your account from the app or request deletion even if you have uninstalled it.',
            'action' => 'Email an account deletion request', 'subject' => 'ABC Doctors account deletion request',
            'sections' => [
                'In the app' => ['Open Profile, go to Data, then choose Delete account and confirm. This signs you out and removes the account and its associated study data.'],
                'Without the app' => ['Email info@qla.dev with the address shown on your ABC Doctors profile and say that you want your account and data deleted. If you used Hide My Email, include the relay address if you know it. Support verifies ownership before processing and confirms the outcome. Never send your password.'],
                'What is deleted' => ['We remove your profile, sign-in sessions, study conversations and transcripts, simulation records, challenge attempts, learning points and app-side purchase records. Technical backups, security logs and records held by payment or sign-in providers can follow separate retention schedules.'],
                'Subscriptions and Apple sign-in' => ['Cancel recurring billing in the Apple or Google account where you subscribed. If you signed in with Apple, you can remove ABC Doctors in your Apple Account under Sign in with Apple after deleting your ABC Doctors account.'],
            ],
        ],
    ],
];
