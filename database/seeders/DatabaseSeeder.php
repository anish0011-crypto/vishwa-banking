<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Expertise;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'account-assistance',
                'title' => 'Account Assistance',
                'icon' => 'bi-person-vcard',
                'short_description' => 'Guidance on banking accounts, documentation and getting started.',
                'lead_text' => 'Getting started with a bank account can feel confusing. We offer guidance on the process, the documents usually required and the next steps, so you feel prepared before you visit or apply.',
                'highlights' => [
                    'Understanding which type of account may suit your needs',
                    'Checking commonly required documents such as photo ID, address proof and photographs',
                    'Guidance on forms and the application process',
                    'Information on getting started with digital access once your account is open',
                ],
                'note_text' => 'Eligibility, documents and charges are decided by the bank concerned and can change. Please confirm the latest requirements with the bank.',
                'extra_cta_label' => null,
                'extra_cta_route' => null,
                'sort_order' => 1,
            ],
            [
                'slug' => 'digital-payment-solutions',
                'title' => 'Digital Payment Solutions',
                'icon' => 'bi-credit-card-2-front',
                'short_description' => 'Support with digital payments and fintech services for individuals and businesses.',
                'lead_text' => 'Drawing on experience across digital payment and fintech platforms, we help individuals and businesses understand the digital payment options available to them.',
                'highlights' => [
                    'Understanding digital payment options for personal and business use',
                    'Information on fintech distribution and financial service solutions',
                    'Guidance on limits, charges and safe usage',
                    'Help choosing a solution that fits how you or your business operate',
                ],
                'note_text' => 'Features, charges and availability are set by the respective payment or fintech provider and may change.',
                'extra_cta_label' => null,
                'extra_cta_route' => null,
                'sort_order' => 2,
            ],
            [
                'slug' => 'mobile-internet-banking',
                'title' => 'Mobile & Internet Banking',
                'icon' => 'bi-phone',
                'short_description' => 'Help understanding and setting up mobile banking, UPI and online banking.',
                'lead_text' => 'Mobile and internet banking save time, but they are easier to use confidently with a little guidance. We explain how they work and how to use them safely.',
                'highlights' => [
                    'Understanding how mobile banking, UPI and internet banking work',
                    'Guidance on using official banking apps and registering for services',
                    'Tips on using digital payments safely',
                    'How to recognise common fraud and phishing attempts',
                ],
                'note_text' => 'Always use official apps and websites. A bank will never ask for your PIN, OTP or password. Never share them with anyone.',
                'extra_cta_label' => null,
                'extra_cta_route' => null,
                'sort_order' => 3,
            ],
            [
                'slug' => 'business-support',
                'title' => 'Business Support',
                'icon' => 'bi-briefcase',
                'short_description' => 'Business development and financial service solutions to help your business grow.',
                'lead_text' => 'With experience in business development, consultative selling and marketing, we help businesses understand financial service requirements and find convenient solutions.',
                'highlights' => [
                    'Understanding the financial service needs of your business',
                    'Consultative guidance on suitable digital payment and financial solutions',
                    'Marketing campaign development support',
                    'Training program implementation for teams on banking and digital payments',
                ],
                'note_text' => 'Support is advisory in nature. Specific products and terms are offered by the relevant banks and providers.',
                'extra_cta_label' => null,
                'extra_cta_route' => null,
                'sort_order' => 4,
            ],
            [
                'slug' => 'loan-guidance',
                'title' => 'Loan Guidance',
                'icon' => 'bi-house-heart',
                'short_description' => 'Understand options, eligibility and paperwork before you apply.',
                'lead_text' => 'Applying for a loan goes more smoothly when you know what to expect. We help you understand the options, typical eligibility and paperwork before you apply.',
                'highlights' => [
                    'Understanding common loan types at a high level',
                    'Preparing a checklist of documents',
                    'Planning repayments with the EMI calculator on this website',
                    'Knowing what questions to ask the lender',
                ],
                'note_text' => 'Loan approval, interest rates and terms are decided by the lending institution. The EMI calculator gives estimates only.',
                'extra_cta_label' => 'Try the EMI Calculator',
                'extra_cta_route' => 'calculator',
                'sort_order' => 5,
            ],
            [
                'slug' => 'customer-support',
                'title' => 'Customer Support',
                'icon' => 'bi-headset',
                'short_description' => 'Clear communication and ongoing assistance for your banking-related questions.',
                'lead_text' => 'Our focus is customer-oriented assistance and clear communication. If you have a banking-related question, we aim to explain things in simple words and point you the right way.',
                'highlights' => [
                    'Answering banking-related questions in clear, simple language',
                    'Helping you understand the steps for a service or request',
                    'Follow-up by phone or email',
                    'Pointing you to the right official channel when needed',
                ],
                'note_text' => "For suspected fraud or a disputed transaction, contact your bank's official helpline immediately.",
                'extra_cta_label' => null,
                'extra_cta_route' => null,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }

        $partners = [
            [
                'name' => 'Airtel Payments Bank',
                'icon' => 'bi-bank',
                'logo' => 'images/partners/airtel.png',
                'services' => 'AEPS, Account opening, Mini Branch, Fast Tag, Insurance, Atal Pension Yojna,... etc.',
                'sort_order' => 1,
            ],
            [
                'name' => 'ROI Net Solution Pvt Ltd',
                'icon' => 'bi-fingerprint',
                'logo' => 'images/partners/roinet.png',
                'services' => 'AEPS (Aadhaar Enabled Payment System), Micro ATM Services, Insurance, Retailer ID,... etc.',
                'sort_order' => 2,
            ],
            [
                'name' => 'GooglePay Business',
                'icon' => 'bi-google',
                'logo' => 'images/partners/googlepay.png',
                'services' => 'BDE (Business Development Executive), Freelancer,... etc.',
                'sort_order' => 3,
            ],
            [
                'name' => 'PhonePe Business',
                'icon' => 'bi-phone',
                'logo' => 'images/partners/phonepe.png',
                'services' => 'Freelancer, Merchant Onboarding, Deploy Soundbox, QR Service,... etc.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Computer Services',
                'icon' => 'bi-pc-display',
                'logo' => 'images/partners/computer.png',
                'services' => 'Windows installation, Antivirus, Software and Hardware upgrade,... etc.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Jio Digital Life',
                'icon' => 'bi-sim',
                'logo' => 'images/partners/jio.png',
                'services' => 'Retailer ID available, Jio SIM service available,... etc.',
                'sort_order' => 6,
            ],
            [
                'name' => 'Reli Pay',
                'icon' => 'bi-credit-card-2-front',
                'logo' => 'images/partners/relipay.png',
                'services' => 'AEPS (Aadhaar Enabled Payment System), Micro ATM Services, Insurance, Retailer ID, PAN card services,... etc.',
                'sort_order' => 7,
            ],
        ];

        foreach ($partners as $partner) {
            Partner::updateOrCreate(['name' => $partner['name']], $partner);
        }

        $teamMembers = [
            ['name' => 'Shashi Prakash Singh', 'role' => 'Team Leader', 'experience' => '5+', 'photo' => 'images/team/shashi-prakash-singh.jpg', 'sort_order' => 1],
            ['name' => 'Vivekanand', 'role' => 'Team Leader', 'experience' => '6+', 'photo' => 'images/team/vivekanand.jpg', 'sort_order' => 2],
            ['name' => 'Rajat Raj', 'role' => 'Digital Marketing', 'experience' => '5+', 'photo' => 'images/team/rajat_raj.jpg', 'sort_order' => 3],
            ['name' => 'Ramu Verma', 'role' => 'Promoter at Vishwajeet Banking Point', 'experience' => '5+', 'photo' => 'images/team/ramu-verma.jpg', 'sort_order' => 4],
            ['name' => 'Satyam Gupta', 'role' => 'Business Development Executive at Vishwajeet Banking Point', 'experience' => '2+', 'photo' => 'images/team/satyam-gupta.jpg', 'sort_order' => 5],
            ['name' => 'Ramji Gupta', 'role' => 'Accountant at Vishwajeet Banking Point', 'experience' => '7+', 'photo' => 'images/team/ramji-gupta.jpg', 'sort_order' => 6],
            ['name' => 'Ritik Kumar Gupta', 'role' => 'Assistant Accountant at Vishwajeet Banking Point', 'experience' => '4+', 'photo' => 'images/team/ritik-kumar-gupta.jpg', 'sort_order' => 7],
            ['name' => 'Rohit Gupta', 'role' => 'Business Development Executive at Vishwajeet Banking Point', 'experience' => '3+', 'photo' => 'images/team/rohit-gupta.jpg', 'sort_order' => 8],
            ['name' => 'Vinay Kumar Singh', 'role' => 'Area Sales Manager', 'experience' => '4+', 'photo' => 'images/team/vinay-kumar-singh.jpg', 'sort_order' => 9],
            ['name' => 'Akash Kasaudhan', 'role' => 'Service DDE at Vishwajeet Banking Point', 'experience' => '2+', 'photo' => 'images/team/akash-kasaudhan.jpg', 'sort_order' => 10],
        ];

        foreach ($teamMembers as $member) {
            TeamMember::updateOrCreate(['name' => $member['name']], $member);
        }

        $testimonials = [
            [
                'name' => 'Avinash Kumar Gupta',
                'photo' => 'images/customers/avinash-kumar-gupta.jpg',
                'stars' => 5,
                'text' => 'This company has an awesome team and dedicated staff. I am very impressed by their vision, hard work, outstanding performance, and wonderful teammates. Their reputation is well-earned.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Arpita Gupta',
                'photo' => 'images/customers/arpita-gupta.jpg',
                'stars' => 5,
                'text' => "It's a rare thing to discover a bank that genuinely cares about the people. Vishwajeet banking point serves all kinds of banking services. They always showed me kindness, respect and a friendly smile. I can't recommend them enough for all your banking needs. You won't be disappointed.",
                'sort_order' => 2,
            ],
            [
                'name' => 'Dr. Shushil',
                'photo' => 'images/customers/dr-shushil.jpg',
                'stars' => 5,
                'text' => 'Vishwajeet banking point has a wonderful staff of kind and helpful people. Their locations are very clean, comfortable, friendly and beautiful. This includes them at him branch at (city). If only every other business were to conduct the same level of customer service. The world would be a much friendlier one.',
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(['name' => $testimonial['name']], $testimonial);
        }

        $faqs = [
            [
                'question' => 'What documents are usually needed for banking services?',
                'answer_html' => 'Usually a valid photo ID, address proof and recent photographs are needed. Requirements differ by service and bank, so please contact us to confirm the exact list for your case.',
                'show_on_home' => true,
                'home_order' => 1,
                'sort_order' => 1,
            ],
            [
                'question' => 'Is Vishwajeet Banking Point a bank?',
                'answer_html' => 'Vishwajeet Banking Point provides banking-related guidance and assistance. Accounts, products and their terms are provided by the respective banks and financial institutions.',
                'show_on_home' => false,
                'home_order' => null,
                'sort_order' => 2,
            ],
            [
                'question' => 'How can I stay safe while banking?',
                'answer_html' => 'Never share your PIN, OTP or password with anyone, including bank staff. Use only official banking apps and channels, and keep your transaction receipts.',
                'show_on_home' => true,
                'home_order' => 2,
                'sort_order' => 3,
            ],
            [
                'question' => 'Can you help me understand loan options?',
                'answer_html' => 'We can explain options, eligibility and paperwork so you are better prepared. Final approval and terms always rest with the lending institution.',
                'show_on_home' => true,
                'home_order' => 3,
                'sort_order' => 4,
            ],
            [
                'question' => 'How accurate is the EMI calculator?',
                'answer_html' => "It gives an estimate based on the amount, rate and tenure you choose. Your lender's actual EMI may differ because of processing fees, rounding and other charges.",
                'show_on_home' => false,
                'home_order' => null,
                'sort_order' => 5,
            ],
            [
                'question' => 'Can you help my business with digital payments?',
                'answer_html' => 'Yes. We offer guidance on digital payment solutions and business support based on experience in fintech distribution and business development.',
                'show_on_home' => false,
                'home_order' => null,
                'sort_order' => 6,
            ],
            [
                'question' => 'What should I do if I suspect fraud?',
                'answer_html' => "Contact your bank's official helpline immediately and report the transaction. Do not share OTPs or install apps at the request of unknown callers.",
                'show_on_home' => false,
                'home_order' => null,
                'sort_order' => 7,
            ],
            [
                'question' => 'How can I contact Vishwajeet Banking Point?',
                'answer_html' => 'Call <a href="tel:+919506562637">9506562637</a> or email <a href="mailto:vishwajeetbankingpoint@gmail.com">vishwajeetbankingpoint@gmail.com</a>, or use the contact form on the Contact page.',
                'show_on_home' => true,
                'home_order' => 4,
                'sort_order' => 8,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }

        $experiences = [
            [
                'title' => 'Manager – Airtel Payments Bank',
                'description' => 'Experience in banking-related operations, business development and customer relationship management.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Business Development Executive – Google Pay Business',
                'description' => 'Experience in business development and digital payment solutions.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Distributor – ROI Net Solution Pvt Ltd',
                'description' => 'Experience in fintech distribution and financial service solutions.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Distributor – Relipay Fintech Pvt. Ltd.',
                'description' => 'Experience in distribution and fintech business development.',
                'sort_order' => 4,
            ],
            [
                'title' => 'Former Distributor – PhonePe Business Pvt. Ltd.',
                'description' => 'Experience in digital payment services and business distribution.',
                'sort_order' => 5,
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::updateOrCreate(['title' => $exp['title']], $exp);
        }

        $expertises = [
            ['name' => 'Banking & Financial Services', 'sort_order' => 1],
            ['name' => 'Digital Payment Solutions', 'sort_order' => 2],
            ['name' => 'Business Development', 'sort_order' => 3],
            ['name' => 'Customer Relationship Management', 'sort_order' => 4],
            ['name' => 'Consultative Selling Strategies', 'sort_order' => 5],
            ['name' => 'Marketing Campaign Development', 'sort_order' => 6],
            ['name' => 'Training Program Implementation', 'sort_order' => 7],
        ];

        foreach ($expertises as $expertise) {
            Expertise::updateOrCreate(['name' => $expertise['name']], $expertise);
        }
    }
}
