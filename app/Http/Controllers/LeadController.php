<?php

namespace App\Http\Controllers;

use App\Mail\LeadNotificationMail;
use App\Models\Lead;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class LeadController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:wholesale,hotel,contact,quotation'],
            'company' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'business_type' => ['nullable', 'string', 'max:60'],
            'volume' => ['nullable', 'string', 'max:120'],
            'properties_count' => ['nullable', 'integer', 'min:1'],
            'rooms_count' => ['nullable', 'integer', 'min:1'],
            'message' => ['nullable', 'string', 'max:3000'],
            'consent' => ['accepted'],
        ]);

        // Optional Cloudflare Turnstile verification if secret is configured
        $turnstileSecret = config('services.turnstile.secret');
        if ($turnstileSecret) {
            $token = $request->input('cf-turnstile-response');
            $resp = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $turnstileSecret,
                'response' => $token,
                'remoteip' => $request->ip(),
            ]);
            if (! ($resp->json('success') === true)) {
                return back()->withErrors(['captcha' => 'Captcha verification failed.'])->withInput();
            }
        }

        $lead = Lead::create($data);

        Mail::to($lead->email)->queue(new LeadNotificationMail($lead, false));
        $targetEmail = $lead->type === Lead::TYPE_CONTACT
            ? Setting::get('email_info')
            : Setting::get('email_sales');

        if ($targetEmail && filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            Mail::to($targetEmail)->queue(new LeadNotificationMail($lead, true));
        }

        return back()->with('success', 'Thank you! Your request has been received. Our manager will contact you within 1 business day.');
    }
}
