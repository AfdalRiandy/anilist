<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AnimeService;

class AnimeController extends Controller
{
    protected $animeService;

    public function __construct(AnimeService $animeService)
    {
        $this->animeService = $animeService;
    }


    public function index(Request $request)
    {
        $query = $request->input('q');
        $animes = $this->animeService->searchAnime($query);
        return response()->json($animes);
    }

    public function show($id)
    {
        $anime = $this->animeService->getAnimeDetail($id);
        return response()->json($anime);
    }
}
