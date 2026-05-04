<?php

namespace App\Http\Controllers;

use App\Models\EnquiryStatusHistory;
use App\Models\Property;
use App\Models\PropertyEnquiry;
use Illuminate\Http\Request;

class PropertyEnquiryController extends Controller
{
    // public function store(Request $request, Property $property)
    // {
    //     $data = $request->validate([
    //         'enquiry_type' => 'required',
    //         'requester_name' => 'required',
    //         'email' => 'required|email',
    //         'phone' => 'nullable',
    //         'subject' => 'required',
    //         'description' => 'required',
    //     ]);

    //     $enquiry = PropertyEnquiry::create([
    //         ...$data,
    //         'property_id' => $property->id,
    //         'status' => 'New',
    //         'priority' => 'Medium',
    //         'source' => 'Website',
    //     ]);

    //     // Status history
    //     EnquiryStatusHistory::create([
    //         'property_enquiry_id' => $enquiry->id,
    //         'action' => 'Created as New',
    //         'performed_by' => null,
    //     ]);

    //     return back()->with('success', 'Enquiry submitted successfully');
    // }

    public function store(Request $request, Property $property)
    {
        $data = $request->validate([
            'enquiry_type' => 'required',
            'requester_name' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'subject' => 'required',
            'description' => 'required',
        ]);

        $enquiry = PropertyEnquiry::create([
            ...$data,
            'property_id' => $property->id,
            'status' => 'New',
            'priority' => 'Medium',
            'source' => 'Website',
        ]);

        EnquiryStatusHistory::create([
            'property_enquiry_id' => $enquiry->id,
            'action' => 'Created as New',
            'performed_by' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Enquiry submitted successfully'
        ]);
    }
}
