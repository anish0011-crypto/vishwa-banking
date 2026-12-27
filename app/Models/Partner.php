<?php

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Partner extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'name',
        'icon',
        'logo',
        'services',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getSlugAttribute(): string
    {
        return Str::slug($this->name);
    }

    /**
     * Curated detail content for each service/partner offering with a fallback built from DB services.
     *
     * @return array{lead_text: string, highlights: list<string>, note_text: string}
     */
    public function getDetailsAttribute(): array
    {
        $catalog = [
            'airtel-payments-bank' => [
                'lead_text' => 'Get clear guidance and assisted support for Airtel Payments Bank services — from everyday AEPS transactions and savings account opening to Mini Branch banking, FASTag, insurance, and Atal Pension Yojana.',
                'highlights' => [
                    'AEPS cash withdrawal, balance enquiry and mini statement assistance',
                    'Savings account opening process and KYC documentation checklist',
                    'Mini Branch banking support, FASTag and insurance services',
                    'Atal Pension Yojana (APY) and retailer/BC onboarding guidance',
                ],
                'note_text' => 'Service availability, KYC norms, charges and eligibility are governed by Airtel Payments Bank terms and may change.',
            ],
            'roi-net-solution-pvt-ltd' => [
                'lead_text' => 'We provide fintech distribution guidance and onboarding support for ROI Net Solution Pvt Ltd services, helping retailers and customers access AEPS, Micro ATM, insurance and digital financial solutions.',
                'highlights' => [
                    'AEPS (Aadhaar Enabled Payment System) and Micro ATM service guidance',
                    'Retailer ID onboarding and required KYC documentation support',
                    'Insurance and essential assisted financial service options',
                    'Ongoing operational guidance for retailers and local agents',
                ],
                'note_text' => 'Features, commissions, onboarding rules and charges are set by ROI Net Solution Pvt Ltd and may be updated.',
            ],
            'googlepay-business' => [
                'lead_text' => 'Support for businesses adopting GooglePay Business digital payments along with field opportunities for Business Development Executives (BDE) and freelancers.',
                'highlights' => [
                    'Merchant onboarding and UPI QR acceptance guidance',
                    'Understanding business payment tracking and digital workflows',
                    'Information on BDE (Business Development Executive) and freelancer roles',
                    'Consultative guidance for merchants moving to digital payments',
                ],
                'note_text' => 'Merchant verification, terms and BDE/freelancer engagements are subject to the respective onboarding policies.',
            ],
            'phonepe-business' => [
                'lead_text' => 'Complete guidance for PhonePe Business merchant onboarding, QR code setup and Soundbox deployment, plus field opportunities for freelancers.',
                'highlights' => [
                    'Merchant onboarding and official PhonePe Business QR code setup',
                    'Soundbox deployment information and everyday usage guidance',
                    'Freelancer opportunities in merchant acquisition and field support',
                    'Best practices for safe, instant UPI payment acceptance',
                ],
                'note_text' => 'Device availability, Soundbox plans and merchant terms are governed by PhonePe Business policies.',
            ],
            'computer-services' => [
                'lead_text' => 'Reliable computer setup and maintenance services for individuals, offices and banking points — covering Windows installation, antivirus security and software/hardware upgrades.',
                'highlights' => [
                    'Windows installation, driver setup and system configuration',
                    'Antivirus installation and basic security hygiene for office/banking PCs',
                    'Software installation, troubleshooting and performance tuning',
                    'Hardware upgrade guidance including RAM, SSD and peripherals',
                ],
                'note_text' => 'Service scope, timelines and hardware/software costs depend on your device condition and requirements.',
            ],
            'jio-digital-life' => [
                'lead_text' => 'Assistance with Jio Digital Life Retailer ID onboarding and Jio SIM services for customers and local retail partners.',
                'highlights' => [
                    'Retailer ID availability and onboarding documentation checklist',
                    'Jio SIM activation, portability (MNP) and service guidance',
                    'Step-by-step KYC verification assistance',
                    'Support for local shopkeepers starting telecom and digital services',
                ],
                'note_text' => 'SIM activation, KYC verification and retailer eligibility are subject to Jio Digital Life guidelines.',
            ],
            'reli-pay' => [
                'lead_text' => 'Assisted banking and fintech services through Reli Pay — covering AEPS, Micro ATM, insurance, PAN card services and Retailer ID onboarding.',
                'highlights' => [
                    'AEPS (Aadhaar Enabled Payment System) and Micro ATM service support',
                    'PAN card application assistance and document verification checklist',
                    'Retailer ID onboarding and fintech distribution guidance',
                    'Insurance and everyday digital financial services support',
                ],
                'note_text' => 'Service terms, charges and verification requirements are decided by Reli Pay and applicable authorities.',
            ],
        ];

        if (isset($catalog[$this->slug])) {
            return $catalog[$this->slug];
        }

        $items = collect(explode(',', str_replace('... etc.', '', $this->services)))
            ->map(fn (string $item) => trim($item, " .\t\n\r\0\x0B"))
            ->filter()
            ->values()
            ->all();

        return [
            'lead_text' => "Learn more about {$this->name} services offered through Vishwajeet Banking Point, including {$this->services}",
            'highlights' => $items !== [] ? $items : [$this->services],
            'note_text' => 'Availability, documentation requirements and terms depend on the respective service provider. Contact us to confirm details.',
        ];
    }
}
