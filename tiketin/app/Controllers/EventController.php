<?php

namespace App\Controllers;

use App\Services\EventCatalogService;
use CodeIgniter\Exceptions\PageNotFoundException;

class EventController extends BaseController
{
    public function index(): string
    {
        $catalog = new EventCatalogService();
        $query = $this->request->getGet('q');
        $category = $this->request->getGet('category');

        return view('events/index', [
            'title' => 'Jelajah Acara — TIKETIN',
            'categories' => $catalog->getCategories(),
            'events' => $catalog->filterEvents(is_string($query) ? $query : null, is_string($category) ? $category : null),
            'activeQuery' => is_string($query) ? $query : '',
            'activeCategory' => is_string($category) ? $category : 'all',
        ]);
    }

    public function show(string $slug): string
    {
        $catalog = new EventCatalogService();
        $event = $catalog->findBySlug($slug);

        if ($event === null) {
            throw PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
        }

        return view('events/show', [
            'title' => $event['event_name'] . ' — TIKETIN',
            'event' => $event,
            'adminFee' => 5000,
        ]);
    }
}
