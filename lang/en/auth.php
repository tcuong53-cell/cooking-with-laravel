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

    'failed' => 'These credentials do not match our records.',
    'incorrect_password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',
    'verified' => 'Your email address has been successfully verified. You can now get started!',
    'register' => 'Register',
    'register_waitinglist' => 'Register for the waitinglist',
    'email' => 'Email',
    'password' => 'Password',
    'remember_me' => 'Remember me',
    'name' => 'Name',
    'confirm_password' => 'Confirm Password',
    'already_registered' => 'Already registered? Sign in here.',
    'verify_email_title' => 'Email verification',
    'verify_email_description' => 'Before you start, you can verify your email address by clicking the link we just emailed you. If you did not receive the email, we will gladly send you another.',
    'verification_link_sent' => 'A new verification link has been sent to the email address you provided during registration.',
    'resend_verification_email' => 'Resend verification email',
    'logout' => 'Logout',
    'confirm_password_title' => 'Confirm your password',
    'confirm_password_description' => 'This is a secure area of the application. Please confirm your password before continuing.',
    'confirm_password_button' => 'Confirm',
    'agree_terms' => 'By signing up you agree to our',
    'terms' => 'terms',
    'welcome' => 'Welcome!',
    'register_text' => 'Sign up and start collecting and cooking your favorite dishes.',
    'welcome_back' => 'Welcome back!',
    'already_registered_text' => 'Already signed up? Sign in and start collecting and cooking your favorite dishes.',
    'registration_successful' => 'Thanks for signing up! We have sent you a verification email. You can get started as soon as you have verified your email address.',

    'waitinglist_registration_successful' => 'Thanks for signing up! You have been added to our waitinglist. We will send you an email when your account is activated.',
    'waitinglist_not_activated' => 'Your account is still on the waitinglist. You will receive an email when your account is activated.',
    'early_access_description' => ':app is in active development. You can get early access by signing up for the waitinglist.',

    'forgot_password' => [
        'title' => 'Forgot Password',
        'description' => 'Forgot your password? No problem. Leave your email address and we will send you a password reset link with which you can create a new password.',
        'send_password_reset_link' => 'Send password reset link',
    ],
    'back_to_login' => 'Back to login',
    'login' => [
        'forgot_password' => 'Forgot your password?',
        'title' => 'Login',
    ],
    'reset_password' => [
        'title' => 'Reset your password',
        'email' => 'Email',
        'password' => 'Password',
        'confirm_password' => 'Confirm Password',
        'button' => 'Reset your password',
    ],

    'emails' => [
        'verify_email' => [
            'subject' => 'Verify Email Address',
            'line_1' => 'Please click the button below to verify your email address.',
            'action' => 'Verify Email Address',
            'line_2' => 'This email verification link will expire in :count minutes.',
            'line_3' => 'If you did not create an account, no further action is required.',
        ],
        'reset_password' => [
            'subject' => 'Reset Password Notification',
            'line_1' => 'You are receiving this email because we received a password reset request for your account.',
            'action' => 'Reset Password',
            'line_2' => 'This password reset link will expire in :count minutes.',
            'line_3' => 'If you did not request a password reset, no further action is required.',
        ],
        'user_created' => [
            'subject' => 'Your account on :app',
            'line_1' => 'An account has been created for you on :app. You have to reset your password before you can use your account and start to collect all you favorite recipes.',
            'action' => 'Reset your password',
            'line_2' => 'This password reset link will expire in :count minutes.',
            'line_3' => 'If you did not request an account, no further action is required.',
        ],
        'waitinglist_confirmation' => [
            'subject' => 'You are on the waitinglist for :app',
            'line_1' => 'Thank you for signing up for :app!',
            'line_2' => 'Your account has been added to our waitinglist. We will notify you via email as soon as your account is activated.',
            'line_3' => 'We appreciate your patience and look forward to having you join us.',
        ],
        'account_accepted' => [
            'subject' => 'Your :app account has been activated!',
            'line_1' => 'Great news! Your account on :app has been activated.',
            'line_2' => 'You can now login and start collecting your favorite recipes.',
            'action' => 'Login',
        ],
        'account_denied' => [
            'subject' => 'Your :app registration',
            'line_1' => 'Unfortunately, your registration on :app has not been accepted.',
            'line_2' => 'Reason: :reason',
            'line_3' => 'Your account has been deleted from our system.',
        ],
        'admin_waitinglist_signup' => [
            'subject' => 'New waitinglist signup on :app',
            'line_1' => 'A new user has signed up for the waitinglist: :name (:email).',
            'action' => 'Manage waitinglist',
            'line_2' => 'You can accept or deny this user in the admin panel.',
        ],
        'general' => [
            'hello' => 'Hello!',
            'regards' => 'Regards,',
            'thanks' => 'Thanks,',
            'all_rights_reserved' => 'All rights reserved.',
            'trouble_clicking' => 'If you\'re having trouble clicking the ":actionText" button, copy and paste the URL below into your web browser:',
        ],
    ],
];
