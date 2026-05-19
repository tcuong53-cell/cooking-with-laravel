<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'Deze logingegevens komen niet voor in het systeem.',
    'incorrect_password' => 'Het ingevulde wachtwoord is onjuist.',
    'throttle' => 'Te veel mislukte login pogingen. Probeer het over :seconds seconden nog eens.',
    'verified' => 'Je e-mailadres is succesvol geverifieerd. Je kan nu aan de slag!',
    'register' => 'Registreren',
    'register_waitinglist' => 'Registreren voor de wachtlijst',
    'email' => 'E-mailadres',
    'password' => 'Wachtwoord',
    'remember_me' => 'Onthoud mij',
    'name' => 'Naam',
    'confirm_password' => 'Bevestig je wachtwoord',
    'already_registered' => 'Ben je al geregistreerd? Log dan in.',
    'verify_email_title' => 'E-mail verificatie',
    'verify_email_description' => 'Voordat je begint, kun je je e-mailadres verifiëren door op de link te klikken die we je zojuist hebben gemaild. Als je de e-mail niet hebt ontvangen, sturen we je graag een andere.',
    'verification_link_sent' => 'Er is een nieuwe verificatielink naar het e-mailadres gestuurd dat je hebt opgegeven tijdens het registreren.',
    'resend_verification_email' => 'Verificatie e-mail opnieuw versturen',
    'logout' => 'Uitloggen',
    'confirm_password_title' => 'Bevestig je wachtwoord',
    'confirm_password_description' => 'Dit is een beveiligd gedeelte van de website. Bevestig je wachtwoord voordat je doorgaat.',
    'confirm_password_button' => 'Bevestig',
    'agree_terms' => 'Door je te registreren ga je akkoord met onze',
    'terms' => 'voorwaarden',
    'welcome' => 'Welkom!',
    'register_text' => 'Registreer je en begin direct met het verzamelen en koken van je favoriete gerechten.',
    'welcome_back' => 'Welkom terug!',
    'already_registered_text' => 'Ben je al geregistreerd? Log dan in en begin direct met het verzamelen en koken van je favoriete gerechten.',
    'registration_successful' => 'Bedankt voor je registratie! We hebben je een verificatie-e-mail gestuurd. Je kan aan de slag zodra je je e-mailadres hebt geverifieerd.',
    'waitinglist_registration_successful' => 'Bedankt voor het aanmelden! Je bent toegevoegd aan onze wachtlijst. We sturen je een e-mail zodra je account geactiveerd wordt.',
    'waitinglist_not_activated' => 'Je account staat nog op de wachtlijst. Je ontvangt een e-mail zodra je account geactiveerd wordt.',
    'early_access_description' => ':app is in actieve ontwikkeling. Je kunt vroegtijdige toegang krijgen door je te registreren voor de wachtlijst.',

    'forgot_password' => [
        'title' => 'Wachtwoord vergeten',
        'description' => 'Wachtwoord vergeten? Geen probleem. Laat je e-mailadres achter en we sturen je een wachtwoord herstel link waarmee je een nieuw wachtwoord kunt aanmaken.',
        'send_password_reset_link' => 'Wachtwoord herstel link sturen',
    ],
    'back_to_login' => 'Terug naar inloggen',
    'login' => [
        'forgot_password' => 'Wachtwoord vergeten?',
        'title' => 'Inloggen',
    ],

    'reset_password' => [
        'title' => 'Reset je wachtwoord',
        'email' => 'E-mailadres',
        'password' => 'Wachtwoord',
        'confirm_password' => 'Bevestig je wachtwoord',
        'button' => 'Reset je wachtwoord',
    ],

    'emails' => [
        'verify_email' => [
            'subject' => 'Verifieer je e-mailadres',
            'line_1' => 'Klik op de knop hieronder om je e-mailadres te verifiëren.',
            'action' => 'Verifieer je e-mailadres',
            'line_2' => 'Deze link voor e-mailverificatie verloopt over :count minuten.',
            'line_3' => 'Als je geen account hebt aangemaakt, is geen verdere actie vereist.',
        ],
        'reset_password' => [
            'subject' => 'Wachtwoordherstel melding',
            'line_1' => 'Je ontvangt deze e-mail omdat we een wachtwoordherstelverzoek voor jouw account hebben ontvangen.',
            'action' => 'Wachtwoord herstellen',
            'line_2' => 'Deze link voor wachtwoordherstel verloopt over :count minuten.',
            'line_3' => 'Als je geen wachtwoordherstel hebt aangevraagd, is geen verdere actie vereist.',
        ],
        'user_created' => [
            'subject' => 'Jouw account op :app',
            'line_1' => 'Er is een account voor je aangemaakt op :app. Je moet je wachtwoord resetten voordat je je account kunt gebruiken en al je favoriete recepten kunt verzamelen.',
            'action' => 'Herstel je wachtwoord',
            'line_2' => 'Deze link voor wachtwoordherstel verloopt over :count minuten.',
            'line_3' => 'Als je geen account hebt aangevraagd, is geen verdere actie vereist.',
        ],
        'waitinglist_confirmation' => [
            'subject' => 'Je staat op de wachtlijst voor :app',
            'line_1' => 'Bedankt voor het aanmelden bij :app!',
            'line_2' => 'Je account is toegevoegd aan onze wachtlijst. We sturen je een e-mail zodra je account geactiveerd wordt.',
            'line_3' => 'We waarderen je patience en kijken ernaar uit om je te verwelkomen.',
        ],
        'account_accepted' => [
            'subject' => 'Je :app account is geactiveerd!',
            'line_1' => 'Goed nieuws! Je account op :app is geactiveerd.',
            'line_2' => 'Je kunt nu inloggen en beginnen met het verzamelen van je favoriete recepten.',
            'action' => 'Inloggen',
        ],
        'account_denied' => [
            'subject' => 'Je :app aanmelding',
            'line_1' => 'Helaas is je aanmelding voor :app niet geaccepteerd.',
            'line_2' => 'Reden: :reason',
            'line_3' => 'Je account is verwijderd uit ons systeem.',
        ],
        'admin_waitinglist_signup' => [
            'subject' => 'Nieuwe aanmelding voor de wachtlijst op :app',
            'line_1' => 'Een nieuwe gebruiker heeft zich aangemeld voor de wachtlijst: :name (:email).',
            'action' => 'Beheer wachtlijst',
            'line_2' => 'Je kunt deze gebruiker accepteren of weigeren in het beheerderspaneel.',
        ],
        'general' => [
            'hello' => 'Hi!',
            'regards' => 'Groeten,',
            'thanks' => 'Bedankt,',
            'all_rights_reserved' => 'Alle rechten voorbehouden.',
            'trouble_clicking' => 'Als je problemen hebt met het klikken op de ":actionText" knop, kopieer en plak de onderstaande link dan in je webbrowser:',
        ],
    ],
];
