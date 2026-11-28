<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\CareerEnquiry;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoMailService
{
    protected string $apiKey;
    protected string $adminEmail;
    protected string $adminName;
    protected string $apiUrl = 'https://api.brevo.com/v3/smtp/email';

    public function __construct()
    {
        $this->apiKey = (string) (config('services.brevo.key') ?? env('BREVO_API_KEY', ''));
        $this->adminEmail = (string) (config('services.brevo.admin_email') ?? 'hr@nextusglobalservices.com');
        $this->adminName = (string) (config('services.brevo.admin_name') ?? 'Nextus Global Services');
    }

    /**
     * Send email via Brevo REST API v3
     */
    public function sendEmail(array $to, string $subject, string $htmlContent, ?array $replyTo = null, array $attachments = []): bool
    {
        if (empty($this->apiKey)) {
            Log::warning('Brevo API key is not configured.');
            return false;
        }

        $payload = [
            'sender' => [
                'name' => $this->adminName,
                'email' => $this->adminEmail,
            ],
            'to' => $to,
            'subject' => $subject,
            'htmlContent' => $htmlContent,
        ];

        if ($replyTo && !empty($replyTo['email'])) {
            $payload['replyTo'] = [
                'email' => $replyTo['email'],
                'name' => $replyTo['name'] ?? $replyTo['email'],
            ];
        }

        if (!empty($attachments)) {
            $payload['attachment'] = $attachments;
        }

        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout(15)->post($this->apiUrl, $payload);

            if ($response->successful()) {
                Log::info('Brevo email sent successfully to: ' . json_encode($to) . ' [Subject: ' . $subject . ']');
                return true;
            }

            Log::error('Brevo API returned error status ' . $response->status() . ': ' . $response->body());
            return false;
        } catch (\Throwable $e) {
            Log::error('Brevo email sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send contact enquiry emails (Admin notification + User Thank-you)
     */
    public function sendContactEnquiry(Enquiry $enquiry): void
    {
        $fullName = trim($enquiry->first_name . ' ' . $enquiry->last_name);
        $submissionTime = toIndianDateTime($enquiry->created_at ?? now());

        // 1. Send details to Admin (hr@nextusglobalservices.com)
        $adminSubject = "New Contact Enquiry from {$fullName} - Nextus Global Services";
        $adminHtml = $this->buildContactAdminEmailHtml($enquiry, $fullName, $submissionTime);
        $this->sendEmail(
            [['email' => $this->adminEmail, 'name' => 'Nextus HR Team']],
            $adminSubject,
            $adminHtml,
            ['email' => $enquiry->email, 'name' => $fullName]
        );

        // 2. Send Thank-you auto-reply to User
        if (!empty($enquiry->email)) {
            $userSubject = "Thank You for Contacting Nextus Global Services";
            $userHtml = $this->buildContactUserThankYouHtml($enquiry, $fullName);
            $this->sendEmail(
                [['email' => $enquiry->email, 'name' => $fullName]],
                $userSubject,
                $userHtml
            );
        }
    }

    /**
     * Send career application emails (Admin notification + Candidate Thank-you)
     */
    public function sendCareerApplication(CareerEnquiry $career): void
    {
        $submissionTime = toIndianDateTime($career->created_at ?? now());

        $attachments = [];
        if (!empty($career->resume)) {
            $resumePath = public_path('uploads/resumes/' . $career->resume);
            if (file_exists($resumePath)) {
                $attachments[] = [
                    'content' => base64_encode(file_get_contents($resumePath)),
                    'name' => basename($career->resume),
                ];
            }
        }

        // 1. Send details to Admin (hr@nextusglobalservices.com)
        $adminSubject = "New Career Application: [{$career->department}] - {$career->name}";
        $adminHtml = $this->buildCareerAdminEmailHtml($career, $submissionTime);
        $this->sendEmail(
            [['email' => $this->adminEmail, 'name' => 'Nextus HR Team']],
            $adminSubject,
            $adminHtml,
            ['email' => $career->email, 'name' => $career->name],
            $attachments
        );

        // 2. Send Thank-you auto-reply to Candidate
        if (!empty($career->email)) {
            $userSubject = "Thank You for Your Application - Nextus Global Services";
            $userHtml = $this->buildCareerUserThankYouHtml($career);
            $this->sendEmail(
                [['email' => $career->email, 'name' => $career->name]],
                $userSubject,
                $userHtml
            );
        }
    }

    /* ---------------- Email Templates ---------------- */

    protected function buildContactAdminEmailHtml(Enquiry $enquiry, string $fullName, string $submissionTime): string
    {
        $messageFormatted = nl2br(htmlspecialchars($enquiry->message ?? 'No message provided'));

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f7f9; margin: 0; padding: 20px; color: #333333; }
  .email-container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.06); }
  .email-header { background: linear-gradient(135deg, #0b2238 0%, #0d3b66 100%); color: #ffffff; padding: 25px; text-align: center; }
  .email-header h1 { margin: 0; font-size: 22px; font-weight: 700; }
  .email-header p { margin: 6px 0 0; font-size: 14px; opacity: 0.9; }
  .email-body { padding: 30px; }
  .info-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
  .info-table th { background: #f8fafc; text-align: left; padding: 12px 14px; font-size: 13px; color: #555555; width: 35%; border-bottom: 1px solid #e2e8f0; }
  .info-table td { padding: 12px 14px; font-size: 14px; color: #111111; border-bottom: 1px solid #e2e8f0; font-weight: 500; }
  .message-box { background: #f8fafc; border-left: 4px solid #0d3b66; padding: 15px; margin-top: 20px; border-radius: 4px; font-size: 14px; line-height: 1.6; color: #222222; }
  .cta-btn { display: inline-block; background: #0d3b66; color: #ffffff !important; padding: 12px 24px; border-radius: 5px; text-decoration: none; font-weight: 600; margin-top: 25px; }
  .email-footer { background: #f1f5f9; padding: 15px 30px; text-align: center; font-size: 12px; color: #777777; border-top: 1px solid #e2e8f0; }
</style>
</head>
<body>
<div class="email-container">
  <div class="email-header">
    <h1>Nextus Global Services</h1>
    <p>New Contact Form Enquiry Received</p>
  </div>
  <div class="email-body">
    <p style="font-size: 15px; margin-top: 0;">You have received a new lead from the <strong>Contact Us</strong> form on your website.</p>
    
    <table class="info-table">
      <tr>
        <th>Full Name</th>
        <td>{$fullName}</td>
      </tr>
      <tr>
        <th>Email Address</th>
        <td><a href="mailto:{$enquiry->email}" style="color: #0d3b66; text-decoration: none;">{$enquiry->email}</a></td>
      </tr>
      <tr>
        <th>Phone Number</th>
        <td><a href="tel:{$enquiry->mobile}" style="color: #0d3b66; text-decoration: none;">{$enquiry->mobile}</a></td>
      </tr>
      <tr>
        <th>Received At</th>
        <td>{$submissionTime}</td>
      </tr>
    </table>

    <div style="margin-top: 25px;">
      <strong style="font-size: 14px; color: #444;">Message:</strong>
      <div class="message-box">{$messageFormatted}</div>
    </div>

    <div style="text-align: center;">
      <a href="mailto:{$enquiry->email}?subject=Re:%20Inquiry%20with%20Nextus%20Global%20Services" class="cta-btn">Reply to {$enquiry->first_name}</a>
    </div>
  </div>
  <div class="email-footer">
    Nextus Global Services Pvt Ltd &bull; 4th Floor, Gate no 2, Soman Sun City, Bhoirwadi, opp Skydeck Hotel, Kalyan (W) 421301
  </div>
</div>
</body>
</html>
HTML;
    }

    protected function buildContactUserThankYouHtml(Enquiry $enquiry, string $fullName): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f7f9; margin: 0; padding: 20px; color: #333333; }
  .email-container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.06); }
  .email-header { background: linear-gradient(135deg, #0b2238 0%, #0d3b66 100%); color: #ffffff; padding: 25px; text-align: center; }
  .email-header h1 { margin: 0; font-size: 22px; font-weight: 700; }
  .email-header p { margin: 6px 0 0; font-size: 14px; opacity: 0.9; }
  .email-body { padding: 30px; font-size: 15px; line-height: 1.6; }
  .highlight-card { background: #f0fdfa; border: 1px solid #99f6e4; border-radius: 6px; padding: 16px; margin: 20px 0; }
  .email-footer { background: #f1f5f9; padding: 20px 30px; text-align: center; font-size: 12px; color: #777777; border-top: 1px solid #e2e8f0; }
</style>
</head>
<body>
<div class="email-container">
  <div class="email-header">
    <h1>Nextus Global Services</h1>
    <p>Thank You for Getting in Touch</p>
  </div>
  <div class="email-body">
    <p>Dear <strong>{$fullName}</strong>,</p>
    <p>Thank you for reaching out to <strong>Nextus Global Services</strong>. We have successfully received your inquiry!</p>
    
    <div class="highlight-card">
      <p style="margin: 0; color: #0f766e; font-weight: 600;">✓ Your message has been routed to our team.</p>
      <p style="margin: 6px 0 0; font-size: 14px; color: #115e59;">One of our business specialists is reviewing your message and will get back to you within 24 business hours.</p>
    </div>

    <p>In the meantime, if you have any urgent questions, feel free to contact us directly:</p>
    <ul style="padding-left: 20px; margin: 10px 0;">
      <li><strong>Phone:</strong> <a href="tel:+918956666659" style="color: #0d3b66;">+91 895 666 6659</a></li>
      <li><strong>Email:</strong> <a href="mailto:hr@nextusglobalservices.com" style="color: #0d3b66;">hr@nextusglobalservices.com</a></li>
      <li><strong>Office:</strong> 4th Floor, Gate no 2, Soman Sun City, Bhoirwadi, opp Skydeck Hotel, Kalyan (W) 421301</li>
    </ul>

    <p style="margin-top: 25px;">Warm regards,<br><strong>Nextus Global Services Team</strong></p>
  </div>
  <div class="email-footer">
    &copy; Nextus Global Services Pvt Ltd. All rights reserved.
  </div>
</div>
</body>
</html>
HTML;
    }

    protected function buildCareerAdminEmailHtml(CareerEnquiry $career, string $submissionTime): string
    {
        $messageFormatted = nl2br(htmlspecialchars($career->message ?? 'No details provided'));
        $resumeDisplay = '<span style="color:#888;">No resume uploaded</span>';
        if (!empty($career->resume)) {
            $resumeUrl = asset('uploads/resumes/' . $career->resume);
            $resumeDisplay = '<a href="' . $resumeUrl . '" style="background:#1e3a8a;color:#ffffff!important;padding:6px 14px;border-radius:4px;text-decoration:none;font-weight:600;font-size:13px;display:inline-block;" target="_blank">📄 View / Download Resume</a><br><small style="color:#666;margin-top:4px;display:block;">File: ' . htmlspecialchars($career->resume) . ' (Also attached)</small>';
        }

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f7f9; margin: 0; padding: 20px; color: #333333; }
  .email-container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.06); }
  .email-header { background: linear-gradient(135deg, #111827 0%, #1e3a8a 100%); color: #ffffff; padding: 25px; text-align: center; }
  .email-header h1 { margin: 0; font-size: 22px; font-weight: 700; }
  .email-header p { margin: 6px 0 0; font-size: 14px; opacity: 0.9; }
  .email-body { padding: 30px; }
  .info-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
  .info-table th { background: #f8fafc; text-align: left; padding: 12px 14px; font-size: 13px; color: #555555; width: 35%; border-bottom: 1px solid #e2e8f0; }
  .info-table td { padding: 12px 14px; font-size: 14px; color: #111111; border-bottom: 1px solid #e2e8f0; font-weight: 500; }
  .message-box { background: #f8fafc; border-left: 4px solid #1e3a8a; padding: 15px; margin-top: 20px; border-radius: 4px; font-size: 14px; line-height: 1.6; color: #222222; }
  .cta-btn { display: inline-block; background: #1e3a8a; color: #ffffff !important; padding: 12px 24px; border-radius: 5px; text-decoration: none; font-weight: 600; margin-top: 25px; }
  .email-footer { background: #f1f5f9; padding: 15px 30px; text-align: center; font-size: 12px; color: #777777; border-top: 1px solid #e2e8f0; }
</style>
</head>
<body>
<div class="email-container">
  <div class="email-header">
    <h1>Nextus Global Services</h1>
    <p>New Career Application Received</p>
  </div>
  <div class="email-body">
    <p style="font-size: 15px; margin-top: 0;">A candidate has applied through the <strong>Careers</strong> portal on your website.</p>
    
    <table class="info-table">
      <tr>
        <th>Applicant Name</th>
        <td>{$career->name}</td>
      </tr>
      <tr>
        <th>Department</th>
        <td><strong style="color: #1e3a8a;">{$career->department}</strong></td>
      </tr>
      <tr>
        <th>Email Address</th>
        <td><a href="mailto:{$career->email}" style="color: #1e3a8a; text-decoration: none;">{$career->email}</a></td>
      </tr>
      <tr>
        <th>Phone Number</th>
        <td><a href="tel:{$career->phone}" style="color: #1e3a8a; text-decoration: none;">{$career->phone}</a></td>
      </tr>
      <tr>
        <th>Location</th>
        <td>{$career->location}</td>
      </tr>
      <tr>
        <th>Submitted At</th>
        <td>{$submissionTime}</td>
      </tr>
      <tr>
        <th>Candidate Resume</th>
        <td>{$resumeDisplay}</td>
      </tr>
    </table>

    <div style="margin-top: 25px;">
      <strong style="font-size: 14px; color: #444;">Candidate Message / Experience:</strong>
      <div class="message-box">{$messageFormatted}</div>
    </div>

    <div style="text-align: center;">
      <a href="mailto:{$career->email}?subject=Nextus%20Careers%20Application%20-%20{$career->department}" class="cta-btn">Contact Candidate</a>
    </div>
  </div>
  <div class="email-footer">
    Nextus Global Services Pvt Ltd &bull; 4th Floor, Gate no 2, Soman Sun City, Bhoirwadi, opp Skydeck Hotel, Kalyan (W) 421301
  </div>
</div>
</body>
</html>
HTML;
    }

    protected function buildCareerUserThankYouHtml(CareerEnquiry $career): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f7f9; margin: 0; padding: 20px; color: #333333; }
  .email-container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.06); }
  .email-header { background: linear-gradient(135deg, #111827 0%, #1e3a8a 100%); color: #ffffff; padding: 25px; text-align: center; }
  .email-header h1 { margin: 0; font-size: 22px; font-weight: 700; }
  .email-header p { margin: 6px 0 0; font-size: 14px; opacity: 0.9; }
  .email-body { padding: 30px; font-size: 15px; line-height: 1.6; }
  .highlight-card { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; padding: 16px; margin: 20px 0; }
  .email-footer { background: #f1f5f9; padding: 20px 30px; text-align: center; font-size: 12px; color: #777777; border-top: 1px solid #e2e8f0; }
</style>
</head>
<body>
<div class="email-container">
  <div class="email-header">
    <h1>Nextus Global Services</h1>
    <p>Application Received</p>
  </div>
  <div class="email-body">
    <p>Dear <strong>{$career->name}</strong>,</p>
    <p>Thank you for your interest in building your career with <strong>Nextus Global Services</strong>!</p>
    
    <div class="highlight-card">
      <p style="margin: 0; color: #1e40af; font-weight: 600;">✓ We have received your application for: {$career->department}</p>
      <p style="margin: 6px 0 0; font-size: 14px; color: #1e3a8a;">Our Human Resources team is currently reviewing applications. If your profile matches our requirements, we will reach out to you directly for the next steps.</p>
    </div>

    <p>If you have any questions or want to follow up regarding your application, you can reach out to our HR department:</p>
    <ul style="padding-left: 20px; margin: 10px 0;">
      <li><strong>Email:</strong> <a href="mailto:hr@nextusglobalservices.com" style="color: #1e3a8a;">hr@nextusglobalservices.com</a></li>
      <li><strong>Phone:</strong> <a href="tel:+918956666659" style="color: #1e3a8a;">+91 895 666 6659</a></li>
    </ul>

    <p style="margin-top: 25px;">Wishing you the very best in your career journey!<br><br>Sincerely,<br><strong>Human Resources Team</strong><br>Nextus Global Services Pvt Ltd</p>
  </div>
  <div class="email-footer">
    &copy; Nextus Global Services Pvt Ltd. All rights reserved.
  </div>
</div>
</body>
</html>
HTML;
    }
}
