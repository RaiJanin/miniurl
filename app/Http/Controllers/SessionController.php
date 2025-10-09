<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class SessionController extends Controller
{
    public function sessionDrive(Request $request) {

        if(!$request->session()->has('uuid'))
        {
            $uuid = (string) Str::uuid();
            $request->session()->put('uuid', $uuid);
            $request->session()->save();
            return view('pages.home')->with('displayAnn', true);
        }

        return view('pages.home')->with('displayAnn', false);
    }

    public function checkSession(Request $request) {

        dd([
            'hasSession' => $request->hasSession(),
            'sessionObject' => $request->session(),
        ]);
    }
}
