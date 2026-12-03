<?php

namespace App\Controllers;

use App\Services\EventCatalogService;

class HomeController extends BaseController
{
    public function index(): string
    {
        $catalog = new EventCatalogService();
        $categories = $catalog->getCategories();
        $events = $catalog->getEvents();

        $popularEvents = array_values(array_filter(
            $events,
            static fn (array $event): bool => (bool) ($event['is_popular'] ?? false)
        ));

        $latestEvents = array_values(array_filter(
            $events,
            static fn (array $event): bool => (bool) ($event['is_latest'] ?? false)
        ));

        return view('home/landing', [
            'title' => 'TIKETIN — Platform Pemesanan Tiket & Manajemen Acara Digital',
            'categories' => $categories,
            'allEvents' => $events,
            'popularEvents' => $popularEvents,
            'latestEvents' => $latestEvents,
            'adminFee' => 5000,
        ]);
    }
}
