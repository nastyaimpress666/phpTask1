<?php
namespace Middlewares;

use Src\Request;

class TrimMiddleware
{
    public function handle(Request $request, $arg = null)
    {
        foreach ($request->all() as $key => $value) {
            if (is_string($value)) {
                $request->set($key, trim($value));
            }
        }
        return $request;
    }
}