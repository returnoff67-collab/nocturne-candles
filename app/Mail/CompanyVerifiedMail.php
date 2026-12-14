<?php

namespace App\Mail;

use App\Models\Company;
use App\Models\Setting;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CompanyVerifiedMail extends BrandedMailable
{
    public function __construct(public Company $companyModel)
    {
    }

    public function envelope(): Envelope
    {
        return $this->brandedEnvelope("Wholesale account verified — " . Setting::get('brand_name', '[BRAND]'));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.company-verified',
            text: 'emails.company-verified-text',
            with: ['companyModel' => $this->companyModel, 'company' => Setting::companyDetails()],
        );
    }
}
