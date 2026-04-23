<?php
namespace Middlewares;

use Src\Request;

class SpecialCharsMiddleware
{
    public function handle(Request $request, $arg = null)
    {
        foreach ($request->all() as $key => $value) {
            if (is_string($value)) {
                $request->set($key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
            }
        }
        return $request;
    }
}