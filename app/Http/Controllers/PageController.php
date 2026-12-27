<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Expertise;
use App\Models\Faq;
use App\Models\Testimonial;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'experiences' => Experience::active()->get(),
            'expertises' => Expertise::active()->get(),
        ]);
    }

    public function calculator(): View
    {
        return view('pages.calculator');
    }

    public function testimonials(): View
    {
        return view('pages.testimonials', [
            'testimonials' => Testimonial::active()->get(),
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', [
            'faqs' => Faq::active()->get(),
        ]);
    }
}
