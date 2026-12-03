<?php

namespace App\Services;

/**
 * Provides catalog data for categories, events, and ticket stock calculations
 * aligned with PRD TIKETIN Section 1.3, 4.2, 4.3, 8.1, and 8.4.
 */
class EventCatalogService
{
    /**
     * Five initial ticket/event categories defined in PRD Section 1.3.
     *
     * @return list<array<string, string>>
     */
    public function getCategories(): array
    {
        return [
            [
                'id' => '1',
                'slug' => 'seminar-workshop',
                'category_name' => 'Seminar dan Workshop',
                'short_name' => 'Seminar & Workshop',
                'icon' => 'bi-mic-fill',
                'description' => 'Konferensi teknologi, pelatihan praktis, dan talkshow profesional.',
                'event_count' => '24',
            ],
            [
                'id' => '2',
                'slug' => 'konser-pertunjukan',
                'category_name' => 'Konser dan Pertunjukan',
                'short_name' => 'Konser & Pertunjukan',
                'icon' => 'bi-music-note-beamed',
                'description' => 'Live music, teater, orkestra, dan panggung hiburan unggulan.',
                'event_count' => '18',
            ],
            [
                'id' => '3',
                'slug' => 'kegiatan-pendidikan',
                'category_name' => 'Kegiatan Pendidikan',
                'short_name' => 'Pendidikan',
                'icon' => 'bi-mortarboard-fill',
                'description' => 'Kuliah umum, bootcamp kampus, olimpiade, dan sertifikasi akademik.',
                'event_count' => '15',
            ],
            [
                'id' => '4',
                'slug' => 'festival-pameran',
                'category_name' => 'Festival dan Pameran',
                'short_name' => 'Festival & Pameran',
                'icon' => 'bi-stars',
                'description' => 'Expo industri kreatif, pameran seni, bazar kuliner, dan festival budaya.',
                'event_count' => '12',
            ],
            [
                'id' => '5',
                'slug' => 'kegiatan-komunitas',
                'category_name' => 'Kegiatan Komunitas',
                'short_name' => 'Komunitas',
                'icon' => 'bi-people-fill',
                'description' => 'Meetup developer, fun run, gathering hobi, dan aksi sosial.',
                'event_count' => '21',
            ],
        ];
    }

    /**
     * All published events with PRD attributes & ticket categories (Early Bird, Regular, VIP).
     *
     * @return list<array<string, mixed>>
     */
    public function getEvents(): array
    {
        $events = [
            [
                'id' => 1,
                'organizer_name' => 'Nusantara Tech Forum',
                'category_id' => '1',
                'category_slug' => 'seminar-workshop',
                'category_name' => 'Seminar dan Workshop',
                'event_name' => 'Indonesia Fullstack & Cloud Summit 2026',
                'slug' => 'indonesia-fullstack-cloud-summit-2026',
                'description' => 'Konferensi dan hands-on workshop arsitektur web modern, CodeIgniter 4, microservices, serta keamanan transaksi digital bersama praktisi industri.',
                'event_date' => '2026-12-19',
                'date_label' => 'Sabtu, 19 Des 2026',
                'start_time' => '08:30',
                'end_time' => '16:30',
                'venue' => 'Dyandra Convention Center',
                'address' => 'Jl. Basuki Rahmat No. 93-105, Surabaya',
                'city' => 'Surabaya',
                'status' => 'Published',
                'is_popular' => true,
                'is_latest' => false,
                'accent_theme' => 'blue',
                'ticket_categories' => [
                    [
                        'id' => 101,
                        'ticket_name' => 'Early Bird',
                        'price' => 125000,
                        'quota' => 100,
                        'reserved_qty' => 6,
                        'sold_qty' => 82,
                        'max_per_order' => 4,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 102,
                        'ticket_name' => 'Regular',
                        'price' => 175000,
                        'quota' => 250,
                        'reserved_qty' => 12,
                        'sold_qty' => 140,
                        'max_per_order' => 5,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 103,
                        'ticket_name' => 'VIP',
                        'price' => 350000,
                        'quota' => 60,
                        'reserved_qty' => 4,
                        'sold_qty' => 41,
                        'max_per_order' => 3,
                        'status' => 'Active',
                    ],
                ],
            ],
            [
                'id' => 2,
                'organizer_name' => 'Harmoni Panggung ID',
                'category_id' => '2',
                'category_slug' => 'konser-pertunjukan',
                'category_name' => 'Konser dan Pertunjukan',
                'event_name' => 'Senandung Malam Nusantara Live Concert',
                'slug' => 'senandung-malam-nusantara-live-concert',
                'description' => 'Pertunjukan musik orkestra kontemporer dan kolaborasi musisi lintas generasi dengan tata cahaya spektakuler dan check-in QR Code cepat.',
                'event_date' => '2026-12-26',
                'date_label' => 'Sabtu, 26 Des 2026',
                'start_time' => '18:30',
                'end_time' => '22:30',
                'venue' => 'Balai Sarbini Hall',
                'address' => 'Jl. Jend. Sudirman Kav. 50, Jakarta Selatan',
                'city' => 'Jakarta',
                'status' => 'Published',
                'is_popular' => true,
                'is_latest' => false,
                'accent_theme' => 'indigo',
                'ticket_categories' => [
                    [
                        'id' => 201,
                        'ticket_name' => 'Early Bird',
                        'price' => 180000,
                        'quota' => 150,
                        'reserved_qty' => 0,
                        'sold_qty' => 150,
                        'max_per_order' => 4,
                        'status' => 'Sold Out',
                    ],
                    [
                        'id' => 202,
                        'ticket_name' => 'Regular',
                        'price' => 250000,
                        'quota' => 400,
                        'reserved_qty' => 18,
                        'sold_qty' => 270,
                        'max_per_order' => 5,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 203,
                        'ticket_name' => 'VIP',
                        'price' => 550000,
                        'quota' => 100,
                        'reserved_qty' => 5,
                        'sold_qty' => 68,
                        'max_per_order' => 4,
                        'status' => 'Active',
                    ],
                ],
            ],
            [
                'id' => 3,
                'organizer_name' => 'Kreasi Muda Expo',
                'category_id' => '4',
                'category_slug' => 'festival-pameran',
                'category_name' => 'Festival dan Pameran',
                'event_name' => 'Surabaya Creative & Digital Art Expo 2026',
                'slug' => 'surabaya-creative-digital-art-expo-2026',
                'description' => 'Festival seni instalasi digital, pameran desain produk lokal, talkshow kreatif, dan showcase UMKM teknologi selama tiga hari penuh.',
                'event_date' => '2026-12-20',
                'date_label' => 'Minggu, 20 Des 2026',
                'start_time' => '10:00',
                'end_time' => '21:00',
                'venue' => 'Grand City Convention',
                'address' => 'Jl. Gubeng Pojok No. 1, Surabaya',
                'city' => 'Surabaya',
                'status' => 'Published',
                'is_popular' => true,
                'is_latest' => true,
                'accent_theme' => 'amber',
                'ticket_categories' => [
                    [
                        'id' => 301,
                        'ticket_name' => 'Early Bird',
                        'price' => 45000,
                        'quota' => 200,
                        'reserved_qty' => 8,
                        'sold_qty' => 132,
                        'max_per_order' => 6,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 302,
                        'ticket_name' => 'Regular',
                        'price' => 75000,
                        'quota' => 500,
                        'reserved_qty' => 15,
                        'sold_qty' => 210,
                        'max_per_order' => 6,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 303,
                        'ticket_name' => 'VIP',
                        'price' => 150000,
                        'quota' => 80,
                        'reserved_qty' => 2,
                        'sold_qty' => 39,
                        'max_per_order' => 4,
                        'status' => 'Active',
                    ],
                ],
            ],
            [
                'id' => 4,
                'organizer_name' => 'Akademi Riset Nusantara',
                'category_id' => '3',
                'category_slug' => 'kegiatan-pendidikan',
                'category_name' => 'Kegiatan Pendidikan',
                'event_name' => 'Simposium Nasional AI & Rekayasa Perangkat Lunak',
                'slug' => 'simposium-nasional-ai-rekayasa-perangkat-lunak',
                'description' => 'Kegiatan pendidikan tinggi berupa kuliah umum, presentasi makalah mahasiswa, dan sertifikasi kompetensi pengembang sistem informasi.',
                'event_date' => '2027-01-09',
                'date_label' => 'Sabtu, 9 Jan 2027',
                'start_time' => '08:00',
                'end_time' => '15:30',
                'venue' => 'Auditorium Grha Widya',
                'address' => 'Kawasan Kampus Terpadu, Yogyakarta',
                'city' => 'Yogyakarta',
                'status' => 'Published',
                'is_popular' => false,
                'is_latest' => true,
                'accent_theme' => 'teal',
                'ticket_categories' => [
                    [
                        'id' => 401,
                        'ticket_name' => 'Early Bird',
                        'price' => 65000,
                        'quota' => 120,
                        'reserved_qty' => 5,
                        'sold_qty' => 64,
                        'max_per_order' => 3,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 402,
                        'ticket_name' => 'Regular',
                        'price' => 95000,
                        'quota' => 200,
                        'reserved_qty' => 4,
                        'sold_qty' => 72,
                        'max_per_order' => 4,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 403,
                        'ticket_name' => 'VIP',
                        'price' => 185000,
                        'quota' => 40,
                        'reserved_qty' => 1,
                        'sold_qty' => 18,
                        'max_per_order' => 2,
                        'status' => 'Active',
                    ],
                ],
            ],
            [
                'id' => 5,
                'organizer_name' => 'Komunitas Web Jawa Timur',
                'category_id' => '5',
                'category_slug' => 'kegiatan-komunitas',
                'category_name' => 'Kegiatan Komunitas',
                'event_name' => 'PHP & Open Source Community Meetup #14',
                'slug' => 'php-open-source-community-meetup-14',
                'description' => 'Temu komunitas developer membahas praktik terbaik CodeIgniter 4, optimasi query MySQL, dan sesi networking antar praktisi teknologi.',
                'event_date' => '2027-01-16',
                'date_label' => 'Sabtu, 16 Jan 2027',
                'start_time' => '13:00',
                'end_time' => '17:30',
                'venue' => 'Koridor Co-Working Space',
                'address' => 'Gedung Siola Lt. 3, Jl. Tunjungan, Surabaya',
                'city' => 'Surabaya',
                'status' => 'Published',
                'is_popular' => false,
                'is_latest' => true,
                'accent_theme' => 'navy',
                'ticket_categories' => [
                    [
                        'id' => 501,
                        'ticket_name' => 'Early Bird',
                        'price' => 35000,
                        'quota' => 60,
                        'reserved_qty' => 3,
                        'sold_qty' => 34,
                        'max_per_order' => 3,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 502,
                        'ticket_name' => 'Regular',
                        'price' => 50000,
                        'quota' => 90,
                        'reserved_qty' => 2,
                        'sold_qty' => 28,
                        'max_per_order' => 4,
                        'status' => 'Active',
                    ],
                ],
            ],
            [
                'id' => 6,
                'organizer_name' => 'Bandung Design Guild',
                'category_id' => '1',
                'category_slug' => 'seminar-workshop',
                'category_name' => 'Seminar dan Workshop',
                'event_name' => 'UI/UX Product Sprint & Design System Workshop',
                'slug' => 'ui-ux-product-sprint-design-system-workshop',
                'description' => 'Workshop intensif membangun design system modern untuk aplikasi transaksi digital yang responsif, aksesibel, dan cepat diimplementasikan.',
                'event_date' => '2027-01-23',
                'date_label' => 'Sabtu, 23 Jan 2027',
                'start_time' => '09:00',
                'end_time' => '16:00',
                'venue' => 'Bandung Creative Hub',
                'address' => 'Jl. Laswi No. 7, Bandung',
                'city' => 'Bandung',
                'status' => 'Published',
                'is_popular' => true,
                'is_latest' => true,
                'accent_theme' => 'blue',
                'ticket_categories' => [
                    [
                        'id' => 601,
                        'ticket_name' => 'Early Bird',
                        'price' => 110000,
                        'quota' => 50,
                        'reserved_qty' => 2,
                        'sold_qty' => 31,
                        'max_per_order' => 3,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 602,
                        'ticket_name' => 'Regular',
                        'price' => 160000,
                        'quota' => 80,
                        'reserved_qty' => 4,
                        'sold_qty' => 29,
                        'max_per_order' => 4,
                        'status' => 'Active',
                    ],
                    [
                        'id' => 603,
                        'ticket_name' => 'VIP',
                        'price' => 290000,
                        'quota' => 25,
                        'reserved_qty' => 1,
                        'sold_qty' => 12,
                        'max_per_order' => 2,
                        'status' => 'Active',
                    ],
                ],
            ],
        ];

        return array_map(fn (array $event): array => $this->enrichEvent($event), $events);
    }

    /**
     * Filter events by search query and category slug.
     *
     * @return list<array<string, mixed>>
     */
    public function filterEvents(?string $query = null, ?string $categorySlug = null): array
    {
        $events = $this->getEvents();
        $q = trim((string) $query);
        $cat = trim((string) $categorySlug);

        return array_values(array_filter($events, static function (array $event) use ($q, $cat): bool {
            if ($cat !== '' && $cat !== 'all' && $event['category_slug'] !== $cat) {
                return false;
            }

            if ($q !== '') {
                $haystack = strtolower(
                    $event['event_name'] . ' ' .
                    $event['category_name'] . ' ' .
                    $event['venue'] . ' ' .
                    $event['city'] . ' ' .
                    $event['organizer_name']
                );
                return str_contains($haystack, strtolower($q));
            }

            return true;
        }));
    }

    /**
     * Find a single event by slug.
     *
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        foreach ($this->getEvents() as $event) {
            if ($event['slug'] === $slug) {
                return $event;
            }
        }

        return null;
    }

    /**
     * Compute Available = Quota - Reserved Qty - Sold Qty (PRD Section 8.4)
     * and starting price for UI display.
     *
     * @param array<string, mixed> $event
     * @return array<string, mixed>
     */
    private function enrichEvent(array $event): array
    {
        $totalAvailable = 0;
        $totalQuota = 0;
        $minPrice = null;

        foreach ($event['ticket_categories'] as &$tier) {
            $available = max(0, (int) $tier['quota'] - (int) $tier['reserved_qty'] - (int) $tier['sold_qty']);
            $tier['available_qty'] = $available;
            $totalAvailable += $available;
            $totalQuota += (int) $tier['quota'];

            if ($available > 0 && ($minPrice === null || $tier['price'] < $minPrice)) {
                $minPrice = $tier['price'];
            }
        }
        unset($tier);

        if ($minPrice === null && ! empty($event['ticket_categories'])) {
            $minPrice = $event['ticket_categories'][0]['price'];
        }

        $event['total_available'] = $totalAvailable;
        $event['total_quota'] = $totalQuota;
        $event['starting_price'] = $minPrice ?? 0;

        return $event;
    }
}
