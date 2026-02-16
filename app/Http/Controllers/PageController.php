<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        // static information about the creators
        $creators = [
            ['nim' => '2357401028', 'name' => 'Zuhrotun Nufus', 'kelas' => 'MI 23', 'github' => 'https://github.com/username'],
            // add more entries if necessary
        ];
        return view('pages.about', compact('creators'));
    }
}
