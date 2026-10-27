<?php

use App\Core\Constants\AuthConstants;

return [
    'rules' => [
        'email' => [
            'required' => 'Email is required',
            'email' => 'Email has to be valid',
            'unique' => 'User with same e-mail already exists'
        ],
        'password' => [
            'required' => 'Password is required',
            'min' => 'Password has to have at least 6 characters'
        ],
        'passwordConfirm' => [
            'required_with' => 'It is necessary to fill password again',
            'same' => 'Passwords does not match'
        ],
        'name' => [
            'required' => 'Username is required'
        ]
    ],
    'alerts' => [
        'error' => [
            'login' => 'Your login information is not valid'
        ],
        'success' => [
            'register' => "Account ':name' is registered"
        ]
    ],
    'form' => [
        'login' => 'Login',
        'register' => 'Register',
        'name' => 'Username',
        'namePlaceholder' => 'Fill in username ',
        'email' => 'E-mail',
        'emailPlaceholder' => 'Fill in e-mail',
        'password' => 'Password',
        'passwordPlaceholder' => 'Fill in password',
        'passwordConfirm' => 'Password again',
        'passwordConfirmPlaceholder' => 'Fill in password again',
        'remember' => 'Remember me',
        'loginButton' => 'Log in',
        'registerButton' => 'Register account',
        'logoutButton' => 'Log out'
    ],
    'roles' => [
        AuthConstants::ROLE_SUPERADMIN => 'Developer',
        AuthConstants::ROLE_ADMIN => 'Administrator',
        AuthConstants::ROLE_USER => 'User',
        AuthConstants::ROLE_LOGWATCH => 'Log Watcher'
    ]
];
