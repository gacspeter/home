<?php

namespace App\Http\Controllers;

use App\Support\PortfolioCsv;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class PortfolioController extends Controller
{
    private const EMPTY_CSV = "id;date;type;asset;amount;costBasis;bondCapital;bondValue;etfCapital;etfValue;currentValue;note\r\n";

    public function show(): Response
    {
        $page = file_get_contents(resource_path('portfolio/index.html'));
        if ($page === false) {
            throw new \RuntimeException('Unable to read the portfolio page.');
        }

        return response($page)->header('Cache-Control', 'no-store');
    }

    public function index(Request $request): JsonResponse
    {
        $portfolio = DB::table('portfolios')
            ->where('user_id', $request->user()->id)
            ->first(['csv', 'revision']);

        return response()->json([
            'csv' => $portfolio?->csv ?? self::EMPTY_CSV,
            'revision' => (int) ($portfolio?->revision ?? 0),
        ])->header('Cache-Control', 'no-store');
    }

    public function update(Request $request): Response
    {
        try {
            $input = json_decode($request->getContent(), false, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return response('Érvénytelen kérés.', 400);
        }

        if (! $input instanceof \stdClass || ! isset($input->csv, $input->revision)
            || ! is_string($input->csv) || ! is_int($input->revision)) {
            return response('Érvénytelen kérés.', 400);
        }

        if ($input->revision < 0 || ! PortfolioCsv::isValid($input->csv)) {
            return response('Érvénytelen portfólióadat.', 422);
        }

        $userId = $request->user()->id;
        if ($input->revision === 0) {
            $saved = DB::table('portfolios')->insertOrIgnore([
                'user_id' => $userId,
                'csv' => $input->csv,
                'revision' => 1,
            ]);

            if ($saved === 1) {
                return response()->json(['revision' => 1])
                    ->header('Cache-Control', 'no-store');
            }
        } else {
            $saved = DB::table('portfolios')
                ->where('user_id', $userId)
                ->where('revision', $input->revision)
                ->update([
                    'csv' => $input->csv,
                    'revision' => DB::raw('revision + 1'),
                ]);

            if ($saved === 1) {
                return response()->json(['revision' => $input->revision + 1])
                    ->header('Cache-Control', 'no-store');
            }
        }

        return response('Az adatok időközben megváltoztak. Olvasd újra az adatokat.', 409)
            ->header('Cache-Control', 'no-store');
    }
}
