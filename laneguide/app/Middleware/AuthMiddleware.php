<?php

function requireAuth(): void {
    if (!isLoggedIn()) {
        flash('error', 'Please log in to access that page.');
        redirect('/login');
    }
}

function requireGuest(): void {
    if (isLoggedIn()) {
        redirect('/');
    }
}
