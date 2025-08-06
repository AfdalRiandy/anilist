<?php

namespace App\Http\Controllers;

use App\Services\JikanService;

class CharacterController extends Controller
{
    protected $jikan;

    public function __construct(JikanService $jikan)
    {
        $this->jikan = $jikan;
    }

    public function show($id)
    {
        $character = $this->jikan->getCharacter($id);
        return response()->json($character);
    }
}
