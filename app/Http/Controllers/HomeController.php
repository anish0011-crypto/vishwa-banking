<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Partner;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'services' => Service::active()->get(),
            'partners' => Partner::active()->get(),
            'teamMembers' => TeamMember::active()->get(),
            'testimonials' => Testimonial::active()->get(),
            'faqs' => Faq::active()
                ->where('show_on_home', true)
                ->orderBy('home_order')
                ->get(),
        ]);
    }
}
