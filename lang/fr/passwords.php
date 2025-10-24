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

    'reset' => 'Votre mot de passe a été réinitialisé.',
    'sent' => 'Nous vous avons envoyé par email le lien de réinitialisation de mot de passe.',
    'throttled' => 'Veuillez patienter avant de réessayer.',
    'token' => 'Ce jeton de réinitialisation de mot de passe est invalide.',
    'user' => 'Nous ne trouvons aucun utilisateur avec cette adresse email.',

    // Custom password messages
    'forgot' => [
        'title' => 'Mot de Passe Oublié ?',
        'description' => 'Aucun problème. Indiquez-nous simplement votre adresse email et nous vous enverrons par email un lien de réinitialisation de mot de passe qui vous permettra d\'en choisir un nouveau.',
        'send_link' => 'Envoyer le Lien de Réinitialisation',
        'success' => 'Le lien de réinitialisation du mot de passe a été envoyé à votre email.',
    ],

    'reset_form' => [
        'title' => 'Réinitialiser le Mot de Passe',
        'description' => 'Veuillez entrer votre nouveau mot de passe',
        'password' => 'Mot de Passe',
        'password_confirmation' => 'Confirmer le Mot de Passe',
        'submit' => 'Réinitialiser le Mot de Passe',
        'success' => 'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter avec votre nouveau mot de passe.',
    ],

    'requirements' => [
        'min' => 'Au moins :min caractères',
        'mixed_case' => 'Inclure des lettres majuscules et minuscules',
        'numbers' => 'Inclure au moins un chiffre',
        'symbols' => 'Inclure au moins un symbole',
        'uncompromised' => 'Ne pas apparaître dans des fuites de données connues',
    ],

    'change' => [
        'title' => 'Modifier le Mot de Passe',
        'current' => 'Mot de Passe Actuel',
        'new' => 'Nouveau Mot de Passe',
        'confirm' => 'Confirmer le Nouveau Mot de Passe',
        'submit' => 'Modifier le Mot de Passe',
        'success' => 'Votre mot de passe a été modifié avec succès.',
        'error' => 'Le mot de passe actuel est incorrect.',
    ],
];
