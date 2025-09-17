<?php

namespace App\Http\Controllers;

use League\CommonMark\CommonMarkConverter;

class ReadmeController extends Controller
{
    public function index()
    {
        $converter = new CommonMarkConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
        $file = file_get_contents(base_path('README.md'));
        $readme = $converter->convert($file);

        return view('readme', compact('readme'));
    }
}
