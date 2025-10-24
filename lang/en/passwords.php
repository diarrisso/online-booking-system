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

    'reset' => 'Your password has been reset.',
    'sent' => 'We have emailed your password reset link.',
    'throttled' => 'Please wait before retrying.',
    'token' => 'This password reset token is invalid.',
    'user' => "We can't find a user with that email address.",

    // Custom password messages
    'forgot' => [
        'title' => 'Forgot Your Password?',
        'description' => 'No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.',
        'send_link' => 'Email Password Reset Link',
        'success' => 'Password reset link has been sent to your email.',
    ],

    'reset_form' => [
        'title' => 'Reset Password',
        'description' => 'Please enter your new password',
        'password' => 'Password',
        'password_confirmation' => 'Confirm Password',
        'submit' => 'Reset Password',
        'success' => 'Your password has been reset successfully. You can now log in with your new password.',
    ],

    'requirements' => [
        'min' => 'At least :min characters',
        'mixed_case' => 'Include both uppercase and lowercase letters',
        'numbers' => 'Include at least one number',
        'symbols' => 'Include at least one symbol',
        'uncompromised' => 'Not found in any known data breaches',
    ],

    'change' => [
        'title' => 'Change Password',
        'current' => 'Current Password',
        'new' => 'New Password',
        'confirm' => 'Confirm New Password',
        'submit' => 'Change Password',
        'success' => 'Your password has been changed successfully.',
        'error' => 'Current password is incorrect.',
    ],
];
