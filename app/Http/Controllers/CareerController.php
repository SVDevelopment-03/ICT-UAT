<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\JobDepartment;
use App\Models\JobLocation;
use App\Models\JobType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;

class CareerController extends Controller
{
    public function show($slug)
    {
        $career = Career::where('slug', $slug)
            ->where('status', "active")
            ->where('approval_status', 'approved')
            ->firstOrFail();

        return view('pages.careers.show', compact('career'));
    }


    public function index()
    {
        $careers = Career::with(['department', 'location', 'type'])
            ->where('status', 'active')
            ->where('approval_status', 'approved')
            ->latest()
            ->get()
            ->map(function ($career) {


                $getValue = function ($field) {
                    return is_array($field)
                        ? ($field[App::getLocale()] ?? reset($field))
                        : $field;
                };

                return [
                    'id' => $career->id,

                    'title' => $getValue($career->title),

                    'description' => Str::limit(
                        $getValue($career->description),
                        100
                    ),

                    'experience' => $career->experience ?? '',


                    'department' => $career->department
                        ? $getValue($career->department->name)
                        : '',

                    'location' => $career->location
                        ? $getValue($career->location->name)
                        : '',

                    'url' => app()->getLocale() === 'ar'
                        ? url('/ar/careers/' . $career->slug)
                        : url('/careers/' . $career->slug),

                    'type' => $career->type
                        ? $getValue($career->type->name)
                        : '',

                    'slug' => $career->slug,
                ];
            });


        // $departments = JobDepartment::get()->map(
        //     fn($d) =>
        //     is_array($d->name)
        //         ? ($d->name[App::getLocale()] ?? reset($d->name))
        //         : $d->name
        // )->toArray();


        $departments = JobDepartment::get()->map(function ($d) {
            $name = $d->name;

            return is_array($name)
                ? ($name[App::getLocale()] ?? array_values($name)[0] ?? '')
                : $name;
        })->toArray();

        // $locations = JobLocation::get()->map(
        //     fn($l) =>
        //     is_array($l->name)
        //         ? ($l->name[App::getLocale()] ?? reset($l->name))
        //         : $l->name
        // )->toArray();

        $locations = JobLocation::get()->map(function ($l) {
            $name = $l->name;

            return is_array($name)
                ? ($name[App::getLocale()] ?? array_values($name)[0] ?? '')
                : $name;
        })->toArray();
        // $types = JobType::get()->map(
        //     fn($t) =>
        //     is_array($t->name)
        //         ? ($t->name[App::getLocale()] ?? reset($t->name))
        //         : $t->name
        // )->toArray();


        $types = JobType::get()->map(function ($t) {
            $name = $t->name;

            return is_array($name)
                ? ($name[App::getLocale()] ?? array_values($name)[0] ?? '')
                : $name;
        })->toArray();

        return view('pages.careers.index', [
            'careers' => $careers->values()->toArray(),
            'departments' => $departments,
            'locations' => $locations,
            'types' => $types,
        ]);
    }
}
