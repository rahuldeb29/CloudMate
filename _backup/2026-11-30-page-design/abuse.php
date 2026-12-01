<?php

/*
| Report Abuse page (/abuse): the report types and fields from www.cloudmate.in/abuse.
| Every type also asks for the reporter's name, email and signature.
| 'fields': [name, label, kind (text, tel or area)]. Labels are used in the email too.
*/

$evidence = ['evidence', 'Evidence URLs', 'area'];

return [

    // Where reports are emailed.
    'to' => env('ABUSE_EMAIL', 'support@cloudmate.in'),

    'types' => [
        'dmca' => [
            'name' => 'DMCA takedown', 'icon' => 'fa-solid fa-copyright',
            'text' => 'For copyright holders reporting copied material. DMCA is a US federal law that protects copyright owners.',
            'fields' => [['owner', 'Copyright owner\'s full name', 'text'], ['address', 'Address', 'text'], ['phone', 'Phone number', 'tel'], ['infringing', 'URLs or description of the infringing content', 'area'], ['original', 'URLs or description of the original content', 'area']],
            'statement' => 'I attest, under penalty of perjury, that (1) I have a good faith belief that use of the material in this report is not authorised by the copyright owner, its agent or the law; (2) I am the copyright owner or authorised to act on their behalf; and (3) I understand that, under 17 U.S.C. § 512(f), I may be liable for damages, including costs and attorneys\' fees, if I knowingly misrepresent that the material is infringing.',
        ],
        'trademark' => [
            'name' => 'Trademark infringement', 'icon' => 'fa-solid fa-trademark',
            'text' => 'Use of a trademark in a way that is likely to confuse people about where goods or services come from.',
            'fields' => [['address', 'Address', 'text'], ['phone', 'Phone number', 'tel'], ['mark', 'Trademarked word or symbol', 'text'], ['registration', 'Registration office and country', 'text'], ['infringing', 'URLs or description of the infringing content', 'area'], ['comments', 'Comments', 'area']],
        ],
        'spam' => [
            'name' => 'Spam', 'icon' => 'fa-solid fa-envelope-circle-check',
            'text' => 'Unsolicited bulk email sent to people who did not agree to receive it.',
            'fields' => [['headers', 'Headers from the email', 'area'], ['message', 'Message body', 'area'], ['evidence', 'URLs advertised in the email', 'area']],
        ],
        'phishing' => [
            'name' => 'Phishing', 'icon' => 'fa-solid fa-fish',
            'text' => 'Messages or pages that pretend to be a trusted company to get personal information.',
            'fields' => [['target', 'Who the phishing pretends to be', 'text'], $evidence, ['logs', 'Additional evidence or logs', 'area']],
        ],
        'malware' => [
            'name' => 'Malware', 'icon' => 'fa-solid fa-virus',
            'text' => 'Software made to damage or disable computers.',
            'fields' => [$evidence, ['logs', 'Additional evidence or logs', 'area']],
        ],
        'botnet' => [
            'name' => 'Botnet', 'icon' => 'fa-solid fa-network-wired',
            'text' => 'A network of infected computers controlled without their owners\' knowledge.',
            'fields' => [$evidence],
        ],
        'intrusion' => [
            'name' => 'Intrusion attempts', 'icon' => 'fa-solid fa-user-secret',
            'text' => 'Brute force, scans and other attempts to break into machines.',
            'fields' => [['logs', 'Evidence or logs showing the source IP', 'area'], ['timezone', 'Your server\'s time zone', 'text']],
        ],
        'child-abuse' => [
            'name' => 'Child abuse', 'icon' => 'fa-solid fa-child-reaching',
            'text' => 'Give us the address of the content only. Do not download, copy or send any images. If a child is in danger, contact the police. In India you can also report it at cybercrime.gov.in.',
            'fields' => [$evidence],
        ],
        'threats' => [
            'name' => 'Threats and harassment', 'icon' => 'fa-solid fa-triangle-exclamation',
            'text' => 'Content that threatens to harm someone or is meant to cause distress. If someone is in immediate danger, contact the police first.',
            'fields' => [$evidence, ['details', 'Additional information', 'area']],
        ],
        'other' => [
            'name' => 'Something else', 'icon' => 'fa-solid fa-flag',
            'text' => 'Any other abuse of our services.',
            'fields' => [['issue', 'Description of the issue', 'area'], $evidence, ['comments', 'Comments', 'area']],
        ],
    ],

    'statement' => 'I confirm that this information is true and accurate, and I understand it may be passed to the customer while the report is being resolved.',

];
