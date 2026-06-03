<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// HARUS pakai 'presence-' agar fitur tracking kursor berfungsi
Broadcast::channel('presence-notes-channel', function ($user) {
    return [
        'id' => $user->id, 
        'name' => $user->name
    ];
});