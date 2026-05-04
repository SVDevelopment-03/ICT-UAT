<?php



namespace App\Http\Controllers;

use App\Helpers\Seo;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function show($property)
    {
        // If slug string is passed manually from another controller
        if (! $property instanceof Property) {
            $property = Property::where('slug', $property)
                ->whereHas('approval', function ($q) {
                    $q->where('status', 'approved');
                })
                ->with([
                    'location',
                    'developer',
                    'manager',
                    'type'
                ])
                ->firstOrFail();
        } else {
            // If route model binding already gave Property model
            abort_unless(
                $property->approval && $property->approval->status === 'approved',
                404
            );

            $property->load([
                'location',
                'developer',
                'manager',
                'type'
            ]);
        }

        $relatedProperties = Property::whereHas('approval', function ($q) {
            $q->where('status', 'approved');
        })
            ->where('property_type_id', $property->property_type_id)
            ->where('id', '!=', $property->id)
            ->with(['location', 'type', 'amenities'])
            ->latest()
            ->take(3)
            ->get();


        Seo::set($property);

        return view('pages.properties.show', compact('property', 'relatedProperties'));

        // return view('pages.properties.show', compact('property'));
    }

    public function properties(Request $request)
    {
        $locale = $request->get('lang', app()->getLocale());

        app()->setLocale($locale);

        $properties = Property::whereHas('approval', function ($q) {
            $q->where('status', 'approved');
        })
            ->with(['location', 'type'])
            ->latest()
            ->take(20)
            ->get();

        return response()->json(
            $properties->map(function ($property) {
                return [
                    'title' => $property->name, // will now respect locale
                    'category' => $property->property_type_name,
                    'image' => $property->featuredImage?->url
                        ?? asset('images/placeholder.jpg'),
                    'location' => $property->location_name,
                    'link' => $property->url,
                ];
            })
        );
    }


    public function search(Request $request)
    {
        app()->setLocale($request->get('lang', app()->getLocale()));

        $query = Property::whereHas('approval', function ($q) {
            $q->where('status', 'approved');
        })
            ->with(['location', 'type', 'amenities']);


        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name_en', 'like', '%' . $request->search . '%')
                    ->orWhere('name_ar', 'like', '%' . $request->search . '%');
            });
        }


        if ($request->location) {
            $query->whereHas('location', function ($q) use ($request) {
                $q->where('name_en', $request->location)
                    ->orWhere('name_ar', $request->location);
            });
        }


        if ($request->type) {
            $query->whereHas('type', function ($q) use ($request) {
                $q->where('name_en', $request->type)
                    ->orWhere('name_ar', $request->type);
            });
        }


        if ($request->availability) {
            $query->where('status', strtolower($request->availability));
        }

        $properties = $query->latest()->paginate(6);

        return response()->json([
            'data' => $properties->map(function ($property) {
                return [
                    'name' => $property->name,
                    'location' => $property->location_name,
                    'type' => $property->property_type_name,
                    'availability' => ucfirst($property->status),
                    'units' => $property->total_units,
                    'amenities' => $property->amenities->count(),
                    'link' => $property->url,
                    'image' => $property->featuredImage?->url
                        ?? asset('images/default-property.jpg'),
                ];
            }),
            'next_page' => $properties->nextPageUrl()
        ]);
    }

    // public function index()
    // {
    //     $featuredProperties = Property::where('is_featured', true)
    //         ->whereHas('approval', function ($q) {
    //             $q->where('status', 'approved');
    //         })
    //         ->with(['location', 'type', 'amenities'])
    //         ->latest()
    //         ->take(6)
    //         ->get();

    //     return view('pages.properties.index', compact('featuredProperties'));
    // }
}
