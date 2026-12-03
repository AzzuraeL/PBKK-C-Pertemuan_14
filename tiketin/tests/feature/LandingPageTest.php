<?php

namespace Tests\Feature;

use App\Services\EventCatalogService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class LandingPageTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testLandingPageRendersPrdSections(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertSee('TIKETIN');
        $result->assertSee('Seminar dan Workshop');
        $result->assertSee('Konser dan Pertunjukan');
        $result->assertSee('Kegiatan Pendidikan');
        $result->assertSee('Festival dan Pameran');
        $result->assertSee('Kegiatan Komunitas');
        $result->assertSee('Event Populer');
        $result->assertSee('Event Terbaru');
        $result->assertSee('Customer Portal');
        $result->assertSee('Management Portal');
        $result->assertSee('Super Admin');
        $result->assertSee('Event Organizer');
        $result->assertSee('Ticket Officer');
    }

    public function testCatalogServiceComputesStockFormulaAccurately(): void
    {
        $service = new EventCatalogService();
        $categories = $service->getCategories();
        $events = $service->getEvents();

        $this->assertCount(5, $categories);
        $this->assertNotEmpty($events);

        foreach ($events as $event) {
            $expectedTotal = 0;
            foreach ($event['ticket_categories'] as $tier) {
                $expectedAvailable = max(0, $tier['quota'] - $tier['reserved_qty'] - $tier['sold_qty']);
                $this->assertSame($expectedAvailable, $tier['available_qty']);
                $expectedTotal += $expectedAvailable;
            }
            $this->assertSame($expectedTotal, $event['total_available']);
        }
    }

    public function testEventsCatalogSupportsSearchAndCategoryFilter(): void
    {
        $all = $this->get('/events');
        $all->assertOK();
        $all->assertSee('Daftar Acara TIKETIN');

        $filteredCategory = $this->get('/events?category=seminar-workshop');
        $filteredCategory->assertOK();
        $filteredCategory->assertSee('Indonesia Fullstack &amp; Cloud Summit 2026');
        $filteredCategory->assertDontSee('Senandung Malam Nusantara Live Concert');

        $filteredQuery = $this->get('/events?q=Yogyakarta');
        $filteredQuery->assertOK();
        $filteredQuery->assertSee('Simposium Nasional AI &amp; Rekayasa Perangkat Lunak');
    }

    public function testEventDetailRendersAndReturns404ForMissingSlug(): void
    {
        $found = $this->get('/events/indonesia-fullstack-cloud-summit-2026');
        $found->assertOK();
        $found->assertSee('Indonesia Fullstack &amp; Cloud Summit 2026');
        $found->assertSee('Early Bird');
        $found->assertSee('Regular');
        $found->assertSee('VIP');

        $this->expectException(PageNotFoundException::class);
        $this->get('/events/acara-tidak-tersedia');
    }

    public function testAuthPagesRenderSuccessfully(): void
    {
        $login = $this->get('/login');
        $login->assertOK();
        $login->assertSee('Masuk ke TIKETIN');

        $register = $this->get('/register');
        $register->assertOK();
        $register->assertSee('Daftar Akun TIKETIN');
    }
}
