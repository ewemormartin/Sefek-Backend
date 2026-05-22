<?php

namespace App\Http\Controllers;

use App\Models\Berles;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BerlesController extends Controller
{
    /**
     * GET /api/berlesek
     * Lekéri az összes séfbérlést.
     */
    public function index(): JsonResponse
    {
        $berlesek = Berles::all();
        return response()->json($berlesek);
    }

    /**
     * GET /api/berlesek/{id}
     * Lekér egy adott bérlést ID alapján.
     */
    public function show(int $id): JsonResponse
    {
        $berles = Berles::find($id);

        if (!$berles) {
            return response()->json(['error' => 'A bérlés nem található.'], 404);
        }

        return response()->json($berles);
    }

    /**
     * POST /api/berlesek
     * Új séfbérlés rögzítése üzleti szabályokkal.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'uid'       => 'required|integer',
            'chefId'    => 'required|integer',
            'startDate' => 'required|date',
            'endDate'   => 'required|date',
            'dailyRate' => 'required|integer|min:0',
            'baseFee'   => 'required|integer|min:0',
        ]);

        $start = Carbon::parse($data['startDate'])->startOfDay();
        $end   = Carbon::parse($data['endDate'])->startOfDay();
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        // 1. szabály: a kezdőnap nem lehet korábbi, mint a holnapi nap
        if ($start->lt($tomorrow)) {
            return response()->json(
                ['error' => 'A bérlés kezdőnapja nem lehet korábbi, mint a holnapi nap.'],
                400
            );
        }

        // Az időtartam számítása (kezdőnapot beleszámolva)
        $days = $start->diffInDays($end) + 1;

        // 2. szabály: legalább 3 nap
        if ($days < 3) {
            return response()->json(
                ['error' => 'A minimális séfbérlési időtartam 3 nap.'],
                400
            );
        }

        // 3. szabály: legfeljebb 14 nap
        if ($days > 14) {
            return response()->json(
                ['error' => 'A maximális séfbérlési időtartam 14 nap.'],
                400
            );
        }

        // 4. szabály: ugyanazt a séfet nem lehet átfedő időszakra lefoglalni
        $overlap = Berles::where('chefId', $data['chefId'])
            ->where(function ($query) use ($start, $end) {
                $query->where('startDate', '<=', $end)
                      ->where('endDate', '>=', $start);
            })
            ->exists();

        if ($overlap) {
            return response()->json(
                ['error' => 'A kiválasztott séf az adott időszakban már foglalt.'],
                400
            );
        }

        // Mentés
        $berles = Berles::create([
            'uid'       => $data['uid'],
            'chefId'    => $data['chefId'],
            'startDate' => $start,
            'endDate'   => $end,
            'dailyRate' => $data['dailyRate'],
            'baseFee'   => $data['baseFee'],
        ]);

        return response()->json($berles, 201);
    }

    /**
     * DELETE /api/berlesek/{id}
     * Egy adott bérlés törlése ID alapján.
     */
    public function destroy(int $id): JsonResponse
    {
        $berles = Berles::find($id);

        if (!$berles) {
            return response()->json(['error' => 'A bérlés nem található.'], 404);
        }

        $berles->delete();

        return response()->json(['message' => 'A bérlés sikeresen törölve.'], 200);
    }
}
