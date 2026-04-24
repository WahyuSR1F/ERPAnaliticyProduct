<?php

namespace App\Http\Controllers;

use App\Services\SpkService;
use Inertia\Inertia;

class SpkController extends Controller
{
    public function __construct(
        private SpkService $spkService
    ) {}

    public function index()
    {
        $data = $this->spkService->calculateRankings();

        return Inertia::render('Spk/Index', [
            'rankings' => $data['rankings'],
            'top5' => $data['top5'],
            'worst' => $data['worst'],
            'recommendations' => $data['recommendations'],
        ]);
    }
}
