<?php

namespace App\Http\Validators;

use Illuminate\Support\Facades\Validator;

class BookValidator {
    public static function validate($data) {
        return Validator::make($data, [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'description' => 'nullable|string',
        ]);
    }
}
