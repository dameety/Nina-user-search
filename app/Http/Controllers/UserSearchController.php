<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = trim($request->q);
        if (! $query || strlen($query) < 2) {
            return response()->json(['data' => [], 'facet_counts' => []]);
        }

        $hasCountry = $request->has('country');

        $search = User::search($query)
            ->options([
                'num_typos' => 2,
                'infix' => 'always,always,always,off,off,off',
                'query_by_weights' => '3,3,4,1,1,1',
                'per_page' => 100,
                ...(! $hasCountry ? ['facet_by' => 'address_country'] : []),
            ])
            ->query(fn ($builder) => $builder->with('address'));

        if ($hasCountry) {
            $search->where('address_country', $request->country);
        }

        $raw = $search->raw();

        return response()->json([
            'data' => $search
                ->get()
                ->map(function ($user, $i) use ($raw) {
                    $user->highlights = collect($raw['hits'][$i]['highlights'] ?? [])
                        ->keyBy('field')
                        ->map(fn ($h) => $h['snippet']);

                    return $user;
                }),
            'facet_counts' => $raw['facet_counts'] ?? [],
        ]);
    }
}
