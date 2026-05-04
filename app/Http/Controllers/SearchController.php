<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = strtolower(trim($request->search));

        // 🔥 Loose matching (hdf → h%d%f)
        $looseKeyword = $keyword ? implode('%', str_split($keyword)) : null;

        // 🔥 Smart keyword mapping
        $map = [
            'villa' => ['villa', 'vila', 'vilaa'],
            'apartment' => ['apartment', 'aprtment', 'flat'],
            'dubai' => ['dubai', 'duabi', 'dxb'],
        ];

        foreach ($map as $key => $variants) {
            if (in_array($keyword, $variants)) {
                $keyword = $key;
                break;
            }
        }

        // 🔥 MAIN QUERY
        $query = Property::with(['location', 'developer', 'type'])
            ->whereHas('approval', fn($q) => $q->where('status', 'approved'))
            ->where('status', 'published');

        if ($keyword) {
            $words = explode(' ', $keyword);

            $query->where(function ($q) use ($words, $keyword, $looseKeyword) {

                foreach ($words as $word) {

                    $q->orWhere('name_en', 'LIKE', "%{$word}%")
                        ->orWhere('name_ar', 'LIKE', "%{$word}%")

                        // 🔥 Loose match
                        ->orWhere('name_en', 'LIKE', "%{$looseKeyword}%")

                        ->orWhereHas('location', function ($loc) use ($word) {
                            $loc->where('name_en', 'LIKE', "%{$word}%")
                                ->orWhere('name_ar', 'LIKE', "%{$word}%");
                        })

                        ->orWhereHas('developer', function ($dev) use ($word) {
                            $dev->where('name_en', 'LIKE', "%{$word}%")
                                ->orWhere('name_ar', 'LIKE', "%{$word}%");
                        })

                        ->orWhereHas('type', function ($type) use ($word) {
                            $type->where('name_en', 'LIKE', "%{$word}%")
                                ->orWhere('name_ar', 'LIKE', "%{$word}%");
                        });
                }
            });
        }

        $properties = $query->latest()->paginate(9)->withQueryString();

        // 🔥 TYPO FALLBACK (Levenshtein)
        $suggested = null;

        if ($properties->isEmpty() && $keyword) {

            $allNames = Property::pluck('name_en')->toArray();

            $closest = null;
            $shortest = -1;

            foreach ($allNames as $name) {
                $lev = levenshtein($keyword, strtolower($name));

                if ($lev == 0) {
                    $closest = $name;
                    break;
                }

                if ($lev <= $shortest || $shortest < 0) {
                    $closest = $name;
                    $shortest = $lev;
                }
            }

            if ($closest) {
                $suggested = $closest;

                // 🔥 Re-run search using closest match
                $properties = Property::with(['location', 'developer', 'type'])
                    ->where('name_en', 'LIKE', "%{$closest}%")
                    ->paginate(9)
                    ->withQueryString();
            }
        }

        return view('frontend.properties.search-results', [
            'properties' => $properties,
            'suggested' => $suggested
        ]);
    }

    public function suggestions(Request $request)
    {
        $keyword = strtolower(trim($request->search));

        if (!$keyword) {
            return response()->json([]);
        }

        // 🔥 Loose matching
        $looseKeyword = implode('%', str_split($keyword));

        $properties = Property::with(['location', 'type'])
            ->whereHas('approval', fn($q) => $q->where('status', 'approved'))
            ->where('status', 'published')
            ->where(function ($q) use ($keyword, $looseKeyword) {
                $q->where('name_en', 'LIKE', "%{$keyword}%")
                    ->orWhere('name_ar', 'LIKE', "%{$keyword}%")
                    ->orWhere('name_en', 'LIKE', "%{$looseKeyword}%");
            })
            ->take(5)
            ->get();

        // 🔥 If no results → fallback using closest match
        if ($properties->isEmpty()) {
            $allNames = Property::pluck('name_en');

            $closest = $allNames->sortBy(
                fn($name) =>
                levenshtein($keyword, strtolower($name))
            )->first();

            if ($closest) {
                $properties = Property::where('name_en', 'LIKE', "%{$closest}%")
                    ->take(5)
                    ->get();
            }
        }

        // 🔥 Keyword suggestions
        $keywords = [
            'Villa',
            'Apartment',
            'Studio',
            'Office',
            'Shop',
            'Dubai Marina',
            'Downtown',
        ];

        $keywordSuggestions = collect($keywords)
            ->filter(fn($k) => stripos($k, $keyword) !== false)
            ->map(fn($k) => [
                'id' => 'k_' . $k,
                'title' => $k,
                'meta' => 'Keyword'
            ]);

        // 🔥 Property suggestions
        $propertySuggestions = $properties->map(function ($p) {
            return [
                'id' => $p->id,
                'title' => $p->name,
                'meta' => $p->location_name . ' • ' . $p->property_type_name,
                'link' => $p->url,
            ];
        });

        return response()->json(
            $keywordSuggestions->merge($propertySuggestions)->values()
        );
    }
}
