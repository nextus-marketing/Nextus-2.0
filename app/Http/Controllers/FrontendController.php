<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\CareerEnquiry;
use App\Services\BrevoMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FrontendController extends Controller
{
    protected BrevoMailService $brevoMailService;

    public function __construct(BrevoMailService $brevoMailService)
    {
        $this->brevoMailService = $brevoMailService;
    }

    /**
     * Submit Contact Form
     */
    public function submitContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname' => 'required|string|max:191',
            'lname' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'required|string|max:50',
            'message' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Save enquiry to database
        $enquiry = Enquiry::create([
            'first_name' => $request->fname,
            'last_name' => $request->lname,
            'email' => $request->email,
            'mobile' => $request->phone,
            'message' => $request->message,
        ]);

        // Send emails via Brevo (Admin notification to hr@nextusglobalservices.com & User Thank You)
        try {
            $this->brevoMailService->sendContactEnquiry($enquiry);
        } catch (\Throwable $e) {
            \Log::error('Brevo Contact Mail Error: ' . $e->getMessage());
        }

        $thankYouMessage = 'Thank you! Your enquiry has been submitted successfully to hr@nextusglobalservices.com. We have sent a confirmation email to you and our team will get in touch soon.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $thankYouMessage,
                'redirect_url' => route('thankyou'),
            ]);
        }

        return redirect()->route('thankyou')->with('success', $thankYouMessage);
    }

    /**
     * Submit Careers Form
     */
    public function submitCareer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:191',
            'department' => 'required|string|max:191',
            'location' => 'required|string|max:191',
            'message' => 'nullable|string',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Handle Resume Upload
        $resumeFileName = null;
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $cleanName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file->getClientOriginalName());
            $resumeFileName = time() . '_' . $cleanName;
            $destinationPath = public_path('uploads/resumes');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $resumeFileName);
        }

        // Save career application to database
        $career = CareerEnquiry::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'department' => $request->department,
            'location' => $request->location,
            'message' => $request->message,
            'resume' => $resumeFileName,
        ]);

        // Send emails via Brevo (Admin notification to hr@nextusglobalservices.com & Candidate Thank You)
        try {
            $this->brevoMailService->sendCareerApplication($career);
        } catch (\Throwable $e) {
            \Log::error('Brevo Career Mail Error: ' . $e->getMessage());
        }

        $thankYouMessage = 'Thank you! Your application has been submitted successfully to hr@nextusglobalservices.com. We have sent a confirmation email to you and our HR team will review your profile.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $thankYouMessage,
                'redirect_url' => route('career.received'),
            ]);
        }

        return redirect()->route('career.received')->with('success', $thankYouMessage);
    }
}
