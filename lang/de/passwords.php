<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Password Reset Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are the default lines which match reasons
    | that are given by the password broker for a password update attempt
    | has failed, such as for an invalid token or invalid new password.
    |
    */

    'reset' => 'Ihr Passwort wurde zurückgesetzt.',
    'sent' => 'Wir haben Ihnen den Link zum Zurücksetzen des Passworts per E-Mail gesendet.',
    'throttled' => 'Bitte warten Sie, bevor Sie es erneut versuchen.',
    'token' => 'Dieses Passwort-Reset-Token ist ungültig.',
    'user' => 'Wir können keinen Benutzer mit dieser E-Mail-Adresse finden.',

    // Custom password messages
    'forgot' => [
        'title' => 'Passwort Vergessen?',
        'description' => 'Kein Problem. Teilen Sie uns einfach Ihre E-Mail-Adresse mit und wir senden Ihnen einen Link zum Zurücksetzen des Passworts per E-Mail, mit dem Sie ein neues auswählen können.',
        'send_link' => 'Link zum Zurücksetzen Senden',
        'success' => 'Der Link zum Zurücksetzen des Passworts wurde an Ihre E-Mail gesendet.',
    ],

    'reset_form' => [
        'title' => 'Passwort Zurücksetzen',
        'description' => 'Bitte geben Sie Ihr neues Passwort ein',
        'password' => 'Passwort',
        'password_confirmation' => 'Passwort Bestätigen',
        'submit' => 'Passwort Zurücksetzen',
        'success' => 'Ihr Passwort wurde erfolgreich zurückgesetzt. Sie können sich jetzt mit Ihrem neuen Passwort anmelden.',
    ],

    'requirements' => [
        'min' => 'Mindestens :min Zeichen',
        'mixed_case' => 'Groß- und Kleinbuchstaben enthalten',
        'numbers' => 'Mindestens eine Zahl enthalten',
        'symbols' => 'Mindestens ein Symbol enthalten',
        'uncompromised' => 'Nicht in bekannten Datenlecks gefunden',
    ],

    'change' => [
        'title' => 'Passwort Ändern',
        'current' => 'Aktuelles Passwort',
        'new' => 'Neues Passwort',
        'confirm' => 'Neues Passwort Bestätigen',
        'submit' => 'Passwort Ändern',
        'success' => 'Ihr Passwort wurde erfolgreich geändert.',
        'error' => 'Das aktuelle Passwort ist falsch.',
    ],
];
