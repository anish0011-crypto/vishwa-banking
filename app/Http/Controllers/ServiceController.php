<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('pages.services.index', [
            'services' => Service::active()->get(),
            'partners' => Partner::active()->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $service = Service::active()->where('slug', $slug)->firstOrFail();
        $otherServices = Service::active()->where('slug', '!=', $slug)->get();

        return view('pages.services.show', [
            'service' => $service,
            'otherServices' => $otherServices,
        ]);
    }

    public function showOffer(string $slug): View
    {
        $partners = Partner::active()->get();
        $partner = $partners->first(fn (Partner $item) => $item->slug === $slug);

        abort_if(! $partner, 404);

        $otherPartners = $partners->reject(fn (Partner $item) => $item->id === $partner->id);

        return view('pages.services.offer', [
            'partner' => $partner,
            'details' => $partner->details,
            'otherPartners' => $otherPartners,
        ]);
    }
}
