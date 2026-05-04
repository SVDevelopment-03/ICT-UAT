<?php

namespace App\Http\Controllers;

use App\Mail\ReportAdminMail;
use App\Mail\ReportUserMail;
use App\Models\WhistleReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class WhistleReportController extends Controller
{
    public function create()
    {
        return view('report.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'how_found' => 'required|string',
            'attachment' => 'nullable|file|max:4096',
        ]);

        $filePath = null;

        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')
                ->store('whistleblower', 'public');
        }

        $report = WhistleReport::create([
            'reference_no' => 'WB-' . strtoupper(Str::random(8)),
            'is_anonymous' => $request->anonymous === 'yes',

            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'email' => $request->email,

            'violator_types' => $request->violator_types,
            'violator_names' => $request->violator_names,

            'allegation_types' => $request->allegation_types,

            'incident_date' => $request->incident_date,
            'how_found' => $request->how_found,

            'description' => $request->description,
            'attachment' => $filePath,
        ]);



        Mail::to(env('WHISTLE_REPORT_EMAIL', 'vignesh@svdigital.ae'))
            ->send(new ReportAdminMail([
                'dashboard_url' => url('/admin/whistle-reports/'),
            ]));


        if ($request->anonymous === 'no' && $request->email) {
            Mail::to($request->email)
                ->send(new ReportUserMail());
        }
        return back()->with(
            'success',
            "Report submitted successfully."
        );
    }
}
