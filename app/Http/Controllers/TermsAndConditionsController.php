<?php

namespace App\Http\Controllers;

use League\CommonMark\CommonMarkConverter;

class TermsAndConditionsController extends Controller
{
    public function index()
    {
        $converter = new CommonMarkConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
        $file = file_get_contents(base_path('resources/markdown/terms_and_conditions.md'));
        $terms = $converter->convert($file);

        return view('terms-and-conditions', compact('terms'));
    }
}
