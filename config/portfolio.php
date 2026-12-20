<?php
return [
    'name'    => 'Joby Dee',        
    'title'   => 'Web Developer & Technology Enthusiast',
    'tagline' => 'Aspiring IT Professional | Web Developer | Data Enthusiast',
    'about'   => "I'm a BSIT student specializing in Systems Development, passionate about building web applications, managing databases, organizing information, and exploring technology-driven solutions. I enjoy learning new tools and using AI-assisted technologies to improve my productivity and development workflow.",
    'photo'   => 'images/jube.png',         // transparent PNG saved in public/images/

    // Phones and tablets show the same layout as the desktop, scaled to fit.
    // This is the smallest text size (in px) the page scales down to. Bigger = easier to read on a phone, but a bit more squeezed.
    'min_font_px' => 9,

    // Animations. Some computers have "reduce motion" switched on (on Windows: Settings > Accessibility >
    // Visual effects > Animation effects). With false, your animations play for everyone.
    // With true, visitors who turned reduce motion on get a calm, animation-free page.
    'respect_reduced_motion' => false,

    // Contact form messages are sent here. This address is NOT shown on the website.
    'email'   => 'jobydeework@gmail.com',

    // Page fonts: any name from https://fonts.google.com (spelling must match exactly)
    'fonts'   => ['heading' => 'Bricolage Grotesque', 'body' => 'IBM Plex Sans'],

    // Footer text. :year and :name are filled in automatically.
    'footer'  => ['left' => '© :year :name. All rights reserved.', 'right' => 'Built with Laravel'],

    'skills' => [
        ['name' => 'Laravel',    'icons' => ['laravel'],        'level' => 55],
        ['name' => 'React',      'icons' => ['react'],          'level' => 65],
        ['name' => 'PHP',        'icons' => ['php'],            'level' => 85], 
        ['name' => 'HTML / CSS', 'icons' => ['html5', 'css3'],  'level' => 90],
        ['name' => 'Java',       'icons' => ['java'],           'level' => 60],
        ['name' => 'JavaScript', 'icons' => ['javascript'],     'level' => 60],
        ['name' => 'SQL',        'icons' => ['mysql'],          'level' => 80],
        ['name' => 'Python',     'icons' => ['python'],         'level' => 70],
        ['name' => 'WordPress',  'icons' => ['wordpress'],      'level' => 95],
    ],

    // Tools: logo cards, no percentages. Use 'devicon' => name (devicon.dev) or 'simple' => name (simpleicons.org).
    'tools' => [
        ['name' => 'Node.js',   'devicon' => 'nodejs'],
        ['name' => 'Vite',      'devicon' => 'vitejs'],
        ['name' => 'Electron',  'devicon' => 'electron'],
        ['name' => 'Bootstrap', 'devicon' => 'bootstrap'],
        ['name' => 'SQLite',    'devicon' => 'sqlite'],
        ['name' => 'MySQL',     'devicon' => 'mysql'],
        ['name' => 'Composer',  'devicon' => 'composer'],
        ['name' => 'GitHub',    'devicon' => 'github'],
        ['name' => 'VS Code',   'devicon' => 'vscode'],
        ['name' => 'Postman',   'devicon' => 'postman'],
    ],

    'ai_note'  => 'I use AI tools to speed up drafting and debugging. I review, test and understand everything I ship.',
    'ai_tools' => [
        ['name' => 'Claude',         'simple' => 'claude'],
        ['name' => 'ChatGPT',        'simple' => 'openai'],
        ['name' => 'OpenAI',         'simple' => 'openai'],
        ['name' => 'GitHub Copilot', 'simple' => 'githubcopilot'],
    ],

    // type:     'web' (browser frame) | 'mobile' (phone frame) | 'desktop' (app window frame)
    // status:   optional badge, e.g. 'In progress'
    // image:    screenshot shown on the card (public/images/projects/)
    // features: the "parts" of the project, shown in the popup when a visitor clicks the card
    // gallery:  screenshots shown in the popup: [file, caption]. Missing files are skipped.
    // links:    buttons such as ['Live site', 'https://...'] ([] = none, e.g. private or client work)
    'projects' => [
        [
            'title' => 'ProtektaBite Clinic Management', 'type' => 'desktop',
            'description' => 'Windows desktop app for an animal bite treatment center: patient records, bite cases, vaccination schedules, appointments, internal messages and reports.',
            'image' => 'images/projects/protektabite-dashboard.png',
            'stack' => ['Electron', 'React', 'Vite', 'JavaScript'],
            'features' => [
                'Staff login with hashed passwords and a password change option',
                'Dashboard with live counts and charts: monthly bite cases, dog vs cat, severity category and vaccination status',
                'Patient registration with search, filters, editing and a full profile (notes, files, appointments, vaccines)',
                'Bite records with exposure category, wound site and treatment status',
                'Vaccination tracking: scheduled doses, mark doses as completed',
                'Appointment calendar and upcoming schedule',
                'Internal messages (inbox, sent, news) and a reminder queue',
                'Reports with CSV export, staff profiles, backup and restore',
            ],
            'gallery' => [
                ['images/projects/protektabite-dashboard.png', 'Dashboard'],
                ['images/projects/protektabite-patients.png', 'Patient records'],
                ['images/projects/protektabite-bite.png', 'Bite records'],
                ['images/projects/protektabite-vaccinations.png', 'Vaccinations'],
                ['images/projects/protektabite-appointments.png', 'Appointments'],
                ['images/projects/protektabite-login.png', 'Login'],
            ],
            'links' => [],
        ],
        [
            'title' => 'Lost and Found Management System', 'type' => 'web',
            'description' => 'Django web app where people post lost items with photos, location and contact details, then browse listings and open full item pages.',
            'image' => 'images/projects/lostfound-home.png',
            'stack' => ['Python', 'Django', 'SQLite', 'Bootstrap'],
            'features' => [
                'Post an item with a title, description, location, contact details and an optional photo',
                'Card grid that lists every posted item with its photo and location',
                'Item detail page with the full description and contact information',
                'Delete a post, which also removes its photo from storage',
                'Built with Django models, forms, views and templates on SQLite',
            ],
            'gallery' => [
                ['images/projects/lostfound-home.png', 'All items'],
                ['images/projects/lostfound-detail.png', 'Item details'],
                ['images/projects/lostfound-add.png', 'Add an item'],
            ],
            'links' => [], // e.g. [['Source code', 'https://github.com/you/lostfound']]
        ],
        [
            'title' => 'CLSU QAO Audit & Compliance System', 'type' => 'web', 'status' => 'In progress',
            'description' => 'Management system for the Quality Assurance Office of Central Luzon State University: audit scheduling, evidence uploads, findings and corrective actions, role-based access and a tamper-evident audit trail.',
            'image' => 'images/projects/clsu-qao-dashboard.png',
            'stack' => ['React', 'Node.js', 'SQLite', 'JWT'],
            'features' => [
                'Three roles (Administrator, Auditor, Document Controller) enforced on the server for every request',
                'Schedule audits by office, auditor and checklist template',
                'Upload evidence per checklist item, each file fingerprinted with SHA-256 and verifiable later',
                'Auditor evaluation, findings for non-compliance, corrective actions and verified closure',
                'Compliance rate calculation and a printable audit report',
                'Tamper-evident audit trail: every action is chained with SHA-256, so edits break the chain',
                'Notifications for each workflow step and an optional AI assistant for guidance',
            ],
            'gallery' => [
                ['images/projects/clsu-qao-dashboard.png', 'Dashboard'],
                ['images/projects/clsu-qao-audits.png', 'Audits'],
                ['images/projects/clsu-qao-checklist.png', 'Audit checklist and evidence'],
                ['images/projects/clsu-qao-trail.png', 'Audit trail'],
                ['images/projects/clsu-qao-login.png', 'Sign in'],
            ],
            'links' => [],
        ],
    ],
];
