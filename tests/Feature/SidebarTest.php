<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_tidak_ada_bar_navigasi_horizontal_di_atas(): void
    {
        $halaman = [
            'admin' => [
                route('dashboard.santri'),
                route('santri.index'),
                route('rekap.otomatis'),
                route('laporan.tunggakan'),
            ],
            'guru1' => [route('dashboard.guru'), route('setoran-hafalan.index')],
            'pengampu' => [route('dashboard.pengampu'), route('pelanggaran.index')],
            'wali1' => [route('dashboard.wali'), route('portal-wali.index')],
        ];

        foreach ($halaman as $username => $urls) {
            foreach ($urls as $url) {
                $html = $this->actingAs($this->user($username))->get($url)->assertOk()->getContent();

                foreach (['Navigasi santri', 'Navigasi guru', 'Navigasi pengampu', 'Navigasi wali'] as $label) {
                    $this->assertStringNotContainsString($label, $html, "Bar {$label} masih ada di {$url}.");
                }
            }
        }
    }

    public function test_sidebar_admin_hanya_berisi_tujuh_menu_yang_diminta(): void
    {
        $nav = $this->navSidebar($this->htmlAdmin(route('dashboard.santri')));

        $menu = [
            'Dashboard' => route('dashboard.santri'),
            'Data Santri' => route('santri.index'),
            'Pembayaran SPP' => route('spp.cari'),
            'Tunggakan Santri' => route('laporan.tunggakan'),
            'Kwitansi Pembayaran' => route('spp.cari', ['kuitansi' => 1]),
            'Pembayaran Infaq' => route('infak.index'),
            'Laporan' => route('rekap.otomatis'),
        ];

        $this->assertSame(array_keys($menu), $this->teksTautan($nav));

        foreach ($menu as $label => $href) {
            $this->assertSame($href, $this->hrefTautan($label, $nav), "Tautan {$label} salah.");
        }

        foreach (['Data Guru', 'Data Pengampu', 'Data Wali', 'Audit Log', 'Keaktifan', 'Absensi', 'Rekap Otomatis', 'Pelanggaran', 'Profile', 'Log Out'] as $terbuang) {
            $this->assertStringNotContainsString($terbuang, $nav, "Menu {$terbuang} harus dibuang dari sidebar admin.");
        }
    }

    public function test_menu_admin_aktif_mengikuti_halaman_saat_ini(): void
    {
        $pasangan = [
            route('dashboard.santri') => 'Dashboard',
            route('santri.index') => 'Data Santri',
            route('spp.cari', ['kuitansi' => 1]) => 'Kwitansi Pembayaran',
            route('rekap.otomatis') => 'Laporan',
            route('infak.index') => 'Pembayaran Infaq',
            route('spp.cari') => 'Pembayaran SPP',
            route('laporan.tunggakan') => 'Tunggakan Santri',
        ];

        foreach ($pasangan as $halaman => $labelAktif) {
            $nav = $this->navSidebar($this->htmlAdmin($halaman));

            foreach ($this->teksTautan($nav) as $label) {
                $aktif = str_contains($this->kelasTautan($label, $nav), 'border-emerald-400');
                $this->assertSame(
                    $label === $labelAktif,
                    $aktif,
                    "Menu \"{$label}\" aktifnya salah di {$halaman}."
                );
            }
        }
    }

    public function test_menu_non_admin_tetap_ada_di_sidebar(): void
    {
        $kasus = [
            'guru1' => [route('setoran-hafalan.index'), route('absensi.index')],
            'pengampu' => [route('pelanggaran.index'), route('rekap.otomatis')],
            'wali1' => [route('portal-wali.index'), route('pelanggaran.index')],
        ];

        foreach ($kasus as $username => $menu) {
            $sidebar = $this->sidebar(
                $this->followingRedirects()
                    ->actingAs($this->user($username))
                    ->get(route('dashboard'))
                    ->assertOk()
                    ->getContent()
            );

            foreach ($menu as $href) {
                $this->assertStringContainsString('href="'.$href.'"', $sidebar, "Menu {$href} tidak ada di sidebar.");
            }

            $this->assertStringNotContainsString(route('profile.edit'), $sidebar);
            $this->assertStringNotContainsString(route('logout'), $sidebar);
        }

        // Di halaman Dashboard Wali, menu "Dashboard Saya" harus aktif (bukan "Portal Anak")
        $navWali = $this->navSidebar(
            $this->actingAs($this->user('wali1'))
                ->get(route('dashboard.wali'))
                ->assertOk()
                ->getContent()
        );
        $this->assertStringContainsString('border-emerald-400', $this->kelasTautan('Dashboard Saya', $navWali));
        $this->assertStringNotContainsString('border-emerald-400', $this->kelasTautan('Portal Anak', $navWali));
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    private function htmlAdmin(string $url): string
    {
        return $this->actingAs($this->user('admin'))->get($url)->assertOk()->getContent();
    }

    private function sidebar(string $html): string
    {
        preg_match('/<aside[^>]*>.*?<\/aside>/s', $html, $cocok);

        $this->assertNotEmpty($cocok[0] ?? null, 'Sidebar tidak ditemukan.');

        return $cocok[0];
    }

    private function navSidebar(string $html): string
    {
        preg_match('/<nav class="flex-1.*?<\/nav>/s', $this->sidebar($html), $cocok);

        $this->assertNotEmpty($cocok[0] ?? null, 'Navigasi sidebar tidak ditemukan.');

        return $cocok[0];
    }

    /** @return array<int, string> */
    private function teksTautan(string $html): array
    {
        $dom = new \DOMDocument;
        @$dom->loadHTML($html);

        $hasil = [];
        foreach ($dom->getElementsByTagName('a') as $tautan) {
            $teks = trim(preg_replace('/\s+/', ' ', $tautan->nodeValue) ?? '');
            if ($teks !== '') {
                $hasil[] = $teks;
            }
        }

        return $hasil;
    }

    private function hrefTautan(string $teks, string $html): string
    {
        $dom = new \DOMDocument;
        @$dom->loadHTML($html);

        foreach ($dom->getElementsByTagName('a') as $tautan) {
            if (trim($tautan->nodeValue) === $teks) {
                return html_entity_decode($tautan->getAttribute('href'));
            }
        }

        $this->fail("Tautan dengan teks {$teks} tidak ditemukan di sidebar.");
    }

    private function kelasTautan(string $teks, string $html): string
    {
        $dom = new \DOMDocument;
        @$dom->loadHTML($html);

        foreach ($dom->getElementsByTagName('a') as $tautan) {
            if (trim($tautan->nodeValue) === $teks) {
                return $tautan->getAttribute('class');
            }
        }

        $this->fail("Tautan dengan teks {$teks} tidak ditemukan di sidebar.");
    }
}
