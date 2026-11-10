<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;

class APIController extends Controller
{
    use ApiResponses;

    /**
     * Check if a relationship is requested through
     * the include query parameter.
     */
    protected function shouldInclude(string $relationship): bool
    {
        $includes = explode(',', request()->query('include', ''));

        return in_array($relationship, $includes, true);
    }

    /**
     * Check if the authenticated user is authorized.
     */
    protected function isAble(string $ability, $model): bool
    {
        return auth()->user()->can($ability, $model);
    }
}
