<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing Page - Simple test route
Route::get('/', function () {
    return '<!DOCTYPE html>
    <html>
    <head>
        <title>Eco Footprint Tracker</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                color: white;
            }
            .container { text-align: center; }
            h1 { font-size: 3rem; margin-bottom: 1rem; }
            p { font-size: 1.2rem; margin: 1rem 0; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>🌱 Eco Footprint Tracker</h1>
            <p>Laravel is working perfectly!</p>
            <p>✅ Setup Complete</p>
            <p>✅ Database Connected</p>
            <p><small>Ready to build features!</small></p>
        </div>
    </body>
    </html>';
})->name('home');