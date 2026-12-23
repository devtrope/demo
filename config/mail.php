<?php

return [

    // Workaround : aucun serveur SMTP n'est configuré pour l'instant, les
    // e-mails sont journalisés (voir App\Service\MailerService)
    'from' => env('MAIL_FROM', 'noreply@dontatune.local'),
    'from_name' => env('MAIL_FROM_NAME', 'DONTATUNE'),

];
