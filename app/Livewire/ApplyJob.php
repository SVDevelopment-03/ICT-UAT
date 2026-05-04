<?php

namespace App\Livewire;

use App\Mail\JobApplicationAdminMail;
use App\Mail\JobApplicationUserMail;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\CareerApplication;
use App\Models\Career;
use Illuminate\Support\Facades\Mail;

class ApplyJob extends Component
{
    use WithFileUploads;

    protected $listeners = [
        'open-apply-job' => 'openModal',
    ];

    public $careerId;

    public $name = '';
    public $email = '';
    public $phone = '';
    public $resume;

    // ✅ NEW FIELDS
    public $current_location = '';
    public $experience = '';
    public $current_job_title = '';
    public $current_company = '';
    public $linkedin = '';
    public $notice_period = '';
    public $consent = false;

    public $showModal = false;
    public $submitted = false;

    // ✅ VALIDATION
    protected $rules = [
        'name'   => 'required|string|max:255',
        'email'  => 'required|email|max:255',
        'phone' => [
            'required',
            'regex:/^[0-9+\-\s]{10,15}$/'
        ],

        'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',

        'current_location'   => 'required|string|max:255',
        'experience'         => 'nullable|string|max:50',
        'current_job_title'  => 'required|string|max:255',
        'current_company'    => 'nullable|string|max:255',

        // 🔥 Strong LinkedIn validation
        'linkedin' => [
            'required',
            'url',
            'regex:/^(https?:\/\/)?(www\.)?linkedin\.com\/.+$/i'
        ],

        'notice_period' => 'required|string|max:100',

        // 🔥 Consent must be checked
        'consent' => 'accepted',
    ];

    protected $messages = [
        'phone.required' => 'Phone number is required.',
        'phone.regex'    => 'Enter a valid 10-digit mobile number.',
    ];

    public function openModal()
    {
        $this->resetErrorBag();
        $this->resetValidation();

        $this->submitted = false;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function submit()
    {
        $this->validate();

        // ✅ Upload Resume
        $resumePath = $this->resume->store('resumes', 'public');

        // ✅ Get Job (FIXED BUG)
        $job = Career::find($this->careerId);

        // ✅ Save Data
        CareerApplication::create([
            'career_id' => $this->careerId,
            'name'      => $this->name,
            'email'     => $this->email,
            'phone'     => $this->phone,
            'resume'    => $resumePath,

            'current_location'  => $this->current_location,
            'experience'        => $this->experience,
            'current_job_title' => $this->current_job_title,
            'current_company'   => $this->current_company,
            'linkedin'          => $this->linkedin,
            'notice_period'     => $this->notice_period,
            'consent'           => $this->consent,
        ]);

        // ✅ Mail Data
        $data = [
            'name'       => $this->name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'job_title'  => $job->title['en'] ?? 'Job Position',
            'crm_url'    => url('/admin/career-applications'),
        ];

        $settings = app(\App\Settings\SiteSettings::class);
        $emails = array_map('trim', explode(',', $settings->career_recipients));

        // ✅ Send Emails
        Mail::to($emails)->send(new JobApplicationAdminMail($data));
        Mail::to($this->email)->send(new JobApplicationUserMail($data));

        // ✅ Reset Form
        $this->reset([
            'name',
            'email',
            'phone',
            'resume',
            'current_location',
            'experience',
            'current_job_title',
            'current_company',
            'linkedin',
            'notice_period',
            'consent',
        ]);

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.apply-job');
    }
}
