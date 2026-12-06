<?php

namespace Tests\Feature;

use App\Models\CollaborationInquiry;
use App\Support\AgronexData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgronexRegenTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_core_narrative_and_endorsed_brand(): void
    {
        $response = $this->get(route('home'));

        $response->assertSuccessful();
        $response->assertSee('AGRONEX REGEN');
        $response->assertSee('AGRONEX Nusantara');
        $response->assertSee('Memulihkan Lahan');
        $response->assertSee('SoilSense');
        $response->assertSee('WaterSense');
        $response->assertSee('EnviroSense');
        $response->assertSee('EnergySense');
        $response->assertSee('https://app.agronex.id');
        $response->assertSee('images/brand/agronex-icon.webp');
        $response->assertSee('images/brand/agronex-icon.png');
        $response->assertSee('images/brand/agronex-nusantara-lockup.webp');
        $response->assertSee('data-auto-demo-start', false);
        $response->assertSee('data-auto-demo-dock', false);
        $response->assertSee('Mulai Auto Demo');
        $response->assertSee('data-validation-map', false);
        $response->assertSee('Validasi &amp; Diskusi Petani Kentang Pangalengan', false);
        $response->assertSee('PRIORITAS 01');
        $response->assertSee('PRIORITAS 02');
        $response->assertSee('PRIORITAS 03');
        $response->assertSee('images/covers/haki-01.webp');
        $response->assertSee('images/covers/buku-01.webp');
        $response->assertSee('11 Draft Abstrak Riset JTRDCS');
        $response->assertSee('data-wa-bot-showcase', false);
        $response->assertSee('AI Bot AGRONEX');
    }

    public function test_all_primary_and_document_pages_return_ok(): void
    {
        $routes = [
            route('regen') => ['Transisi Bertahap', 'Habibi Garden', 'Local Knowledge'],
            route('teknologi') => ['Terra AI', 'Regenerative System Explorer', 'ESP32', 'AI Bot AGRONEX'],
            route('aplikasi') => ['Smart Drip Irrigation', 'Smart Hydroponics', 'Smart Microgreen', 'Smart Water Treatment'],
            route('dampak') => ['Impact Observatory', 'Petani Kentang Pangalengan', 'Smart Hidroponik Pesantren Khoerul Umam', 'Den Rawit Pamarican', 'Greenhouse Cerdas Desa Karyamukti, Garut', 'Cianjur Selatan', 'Field Note #001', 'NO. 01', 'NO. 16', 'foto-01.webp'],
            route('tim') => ['Tri Febriansah', 'Dinar Robiatul Adawiyah', 'Giyar Riad Nurfadhil', 'Jumadi, S.T., M.Cs.', 'images/tim/tri.webp', 'images/tim/dinar.webp', 'images/tim/giyar.webp'],
            route('haki') => ['001675869', 'EC002026255675', '001510305', 'EC002026184233', '001376609', 'EC002026124181', 'SuratCiptaan_EC002026255675.pdf', 'haki-01.webp'],
            route('buku') => ['BK-01', 'BK-02', 'BK-03', 'Tanah yang Mengingat', 'Panduan Lengkap Menggunakan APP AGRONEX', 'AGRONEX: Technical Implementation Guide', 'buku-01.webp', 'buku-02.webp', 'buku-03.webp', 'TANAH%20YANG%20MENGINGAT%20A4.pdf'],
            route('abstrak') => ['NO. 01', 'NO. 11', 'JTRDCS', 'Explainable Artificial Intelligence', 'Random Forest'],
        ];

        foreach ($routes as $url => $expectedStrings) {
            $response = $this->get($url);
            $response->assertSuccessful();

            foreach ($expectedStrings as $expected) {
                $response->assertSee($expected);
            }
        }
    }

    public function test_all_four_module_pages_and_aliases_work(): void
    {
        $modules = [
            'soilsense' => 'SoilSense',
            'water' => 'WaterSense',
            'enviro' => 'EnviroSense',
            'energy' => 'EnergySense',
        ];

        foreach ($modules as $param => $name) {
            $response = $this->get(route('modul.show', ['module' => $param]));
            $response->assertSuccessful();
            $response->assertSee($name);
            $response->assertSee('data-module-simulator="'.$param.'"', false);
        }

        $this->get('/modul/watersense')->assertRedirect(route('modul.show', ['module' => 'water']));
        $this->get('/modul/envirosense')->assertRedirect(route('modul.show', ['module' => 'enviro']));
        $this->get('/modul/energysense')->assertRedirect(route('modul.show', ['module' => 'energy']));
        $this->get('/modul/unknown')->assertNotFound();
    }

    public function test_collaboration_inquiry_can_be_submitted_and_persisted(): void
    {
        $payload = [
            'name' => 'Asep Hidayat',
            'organization' => 'Gapoktan Cijayana',
            'email' => 'asep@gapoktan.id',
            'phone' => '081234567890',
            'segment' => 'Petani & Kelompok Tani',
            'interest_area' => 'Demplot SoilSense & Irigasi Tetes',
            'message' => 'Kami ingin berdiskusi mengenai pemasangan demplot SoilSense untuk lahan hortikultura.',
        ];

        $response = $this->from(route('tim'))->post(route('kolaborasi.store'), $payload);

        $response->assertRedirect(route('tim'));
        $response->assertSessionHas('collaboration_success');
        $this->assertDatabaseHas(CollaborationInquiry::class, [
            'email' => 'asep@gapoktan.id',
            'organization' => 'Gapoktan Cijayana',
        ]);
    }

    public function test_collaboration_inquiry_validates_required_fields(): void
    {
        $response = $this->from(route('tim'))->post(route('kolaborasi.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'segment' => '',
            'message' => 'short',
        ]);

        $response->assertRedirect(route('tim'));
        $response->assertSessionHasErrors(['name', 'email', 'segment', 'message']);
    }

    public function test_all_referenced_haki_abstract_pdfs_and_webp_photos_exist(): void
    {
        foreach (AgronexData::hakiDocuments() as $doc) {
            $this->assertFileExists(public_path(ltrim($doc['cover_image'], '/')));
            $this->assertFileExists(public_path(rawurldecode(ltrim($doc['pdf_url'], '/'))));
        }

        foreach (AgronexData::books() as $book) {
            $this->assertFileExists(public_path(ltrim($book['cover_image'], '/')));
            $this->assertFileExists(public_path(rawurldecode(ltrim($book['pdf_url'], '/'))));
        }

        foreach (AgronexData::abstracts() as $paper) {
            $this->assertFileExists(public_path(rawurldecode(ltrim($paper['pdf_url'], '/'))));
        }

        foreach (AgronexData::photoDeck() as $photo) {
            $this->assertFileExists(public_path(ltrim($photo['thumb'], '/')));
            $this->assertFileExists(public_path(ltrim($photo['full'], '/')));
        }

        $this->assertCount(21, AgronexData::impact()['sites']);
        foreach (AgronexData::impact()['sites'] as $site) {
            $this->assertFileExists(public_path(ltrim($site['image'], '/')));
        }

        $this->assertFileExists(public_path('images/brand/agronex-icon.webp'));
        $this->assertFileExists(public_path('images/brand/agronex-icon.png'));
        $this->assertFileExists(public_path('images/brand/agronex-nusantara-lockup.webp'));

        foreach (AgronexData::team()['members'] as $member) {
            $this->assertFileExists(public_path(ltrim($member['photo'], '/')));
        }

        foreach (AgronexData::team()['partners'] as $partner) {
            $this->assertFileExists(public_path(ltrim($partner['logo'], '/')));
        }

        $this->assertDirectoryDoesNotExist(public_path('haki'));
        $this->assertDirectoryDoesNotExist(public_path('buku'));
        $this->assertDirectoryDoesNotExist(public_path('abstrak'));
        $this->assertDirectoryDoesNotExist(public_path('tim'));
        $this->assertDirectoryDoesNotExist(public_path('mitra'));
    }
}
