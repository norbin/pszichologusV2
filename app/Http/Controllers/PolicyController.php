<?php

namespace App\Http\Controllers;

use League\CommonMark\CommonMarkConverter;

class PolicyController extends Controller
{
    public function index()
    {
        $converter = new CommonMarkConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
        $file = file_get_contents(base_path('resources/markdown/policy.md'));
        $policy = $converter->convert($file);

        return view('policy', compact('policy'));
    }
}
