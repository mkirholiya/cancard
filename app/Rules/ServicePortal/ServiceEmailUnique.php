<?php

namespace App\Rules\ServicePortal;

use Illuminate\Contracts\Validation\Rule;
use App\Models\ServiceUser;

class ServiceEmailUnique implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if (!$value) {
            return true;
        }
        return !ServiceUser::where('email', strtolower(trim($value)))->exists();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Email already registered. Go to login.';
    }
}
