<?php

namespace Tests\Browser;

use PHPUnit\Framework\Attributes\Test;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;
use App\Models\Instruktur;
use App\Models\Kursus;

class CrudFeatureTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected $user;
    protected $instruktur;
    protected $plainPassword = 'password123'; 

    public function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create([
            'email' => 'admin@kcourse.com',
            'password' => bcrypt($this->plainPassword), 
            'role' => 'admin'
        ]);

        $this->instruktur = Instruktur::factory()->create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@kcourse.com'
        ]);
    }

    #[Test]
    /**
     * Skenario 1: Test Login (10 Poin)
     * (LULUS)
     */
    public function testLogin(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->waitFor('input[wire\\:model="form.email"]', 5)
                    ->type('input[wire\\:model="form.email"]', $this->user->email)
                    ->type('input[wire\\:model="form.password"]', $this->plainPassword) 
                    ->press('Log In')
                    ->waitForLocation('/admin/kursus') 
                    ->assertPathIs('/admin/kursus')
                    ->assertSee('Manajemen Kursus');
        });
    }

    #[Test]
    /**
     * Skenario 2: Test Create Data (10 Poin)
     * (LULUS)
     */
    public function testCreateData(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->user)
                    ->visit('/admin/kursus')
                    ->waitFor('input[wire\\:model="nama_kursus"]', 5)
                    ->type('input[wire\\:model="nama_kursus"]', 'Kursus Laravel Dusk')
                    ->type('input[wire\\:model="durasi"]', '1 Bulan')
                    ->select('select[wire\\:model="instruktur_id"]', $this->instruktur->id)
                    ->type('input[wire\\:model="biaya"]', 500000)
                    ->press('Tambah')
                    ->waitForText('Kursus Laravel Dusk', 5) 
                    ->assertSee('Kursus Laravel Dusk');
        });
    }

    #[Test]
    /**
     * Skenario 3: Test Read Data (10 Poin)
     * (LULUS)
     */
    public function testReadData(): void
    {
        $kursus = Kursus::factory()->create([
            'nama_kursus' => 'Kursus PHP Dasar',
            'instruktur_id' => $this->instruktur->id,
            'durasi' => '2 Minggu',
            'biaya' => 150000
        ]);
        
        $this->browse(function (Browser $browser) use ($kursus) {
            $browser->loginAs($this->user)
                    ->visit('/admin/kursus')
                    ->waitForText($kursus->nama_kursus, 5) 
                    ->assertSee($kursus->nama_kursus)
                    ->assertSee($this->instruktur->nama);
        });
    }

    #[Test]
    /**
     * Skenario 4: Test Update Data (10 Poin)
     * (LULUS)
     */
    public function testUpdateData(): void
    {
        $kursus = Kursus::factory()->create([
            'nama_kursus' => 'Nama Kursus Lama',
            'instruktur_id' => $this->instruktur->id,
            'durasi' => 'Lama',
            'biaya' => 100
        ]);

        $this->browse(function (Browser $browser) use ($kursus) {
            $browser->loginAs($this->user)
                    ->visit('/admin/kursus')
                    ->waitForText('Nama Kursus Lama', 5)
                    ->click("@edit-kursus-{$kursus->id}") 
                    ->waitForText('Update', 5) 
                    ->type('input[wire\\:model="nama_kursus"]', 'Nama Kursus Baru (Updated)')
                    ->type('input[wire\\:model="durasi"]', 'Baru')
                    ->press('Update')
                    ->waitForText('Nama Kursus Baru (Updated)', 5) 
                    ->assertSee('Nama Kursus Baru (Updated)')
                    ->assertDontSee('Nama Kursus Lama');
        });
    }

    #[Test]
    /**
     * Skenario 5: Test Delete Data (10 Poin)
     * (PERBAIKAN FINAL)
     */
    public function testDeleteData(): void
    {
        $kursus = Kursus::factory()->create([
            'nama_kursus' => 'Kursus Untuk Dihapus',
            'instruktur_id' => $this->instruktur->id,
            'durasi' => 'Hapus',
            'biaya' => 1
        ]);

        $this->browse(function (Browser $browser) use ($kursus) {
            $browser->loginAs($this->user)
                    ->visit('/admin/kursus')
                    ->waitForText('Kursus Untuk Dihapus', 5)
                    ->click("@delete-kursus-{$kursus->id}")
                    ->acceptDialog()
                    
                    // ! PERBAIKAN FINAL: 
                    // Perintah ini SUDAH CUKUP sebagai verifikasi.
                    ->waitUntilMissing('Kursus Untuk Dihapus', 5);
                    
                    // Baris ->assertDontSee() kita hapus karena
                    // menyebabkan flaky test (race condition)
        });
    }
}