<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function checkRole(string $role): void
    {
        if (!auth()->check()) {
            abort(403, 'Please login first.');
        }

        if (auth()->user()->role !== $role) {
            abort(403, 'Unauthorized access.');
        }
    }
}