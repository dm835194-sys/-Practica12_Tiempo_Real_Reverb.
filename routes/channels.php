<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;

Broadcast::channel('admin-panel', function (User $user) {
    // Verificamos que el rol del usuario sea administrador
    return $user->rol === 'admin'; 
});