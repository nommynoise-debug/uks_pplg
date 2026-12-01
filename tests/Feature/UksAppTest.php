<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Student;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UksAppTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::create([
            'name' => 'Lulu Petugas UKS',
            'email' => 'admin@ukslulu.sch.id',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_login_and_logout_flow_works_cleanly(): void
    {
        $this->createUser();

        $this->get('/login')->assertOk()->assertSee('UKATEL');

        $this->post('/login', [
            'email' => 'admin@ukslulu.sch.id',
            'password' => 'wrong-pass',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin@ukslulu.sch.id',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_medicine_stock_filters_separate_empty_and_low_stock(): void
    {
        $this->actingAs($this->createUser());

        Medicine::create([
            'name' => 'Obat Habis Test',
            'category' => 'Test',
            'stock' => 0,
            'min_stock' => 5,
            'unit' => 'tablet',
        ]);
        Medicine::create([
            'name' => 'Obat Menipis Test',
            'category' => 'Test',
            'stock' => 2,
            'min_stock' => 5,
            'unit' => 'tablet',
        ]);
        Medicine::create([
            'name' => 'Obat Aman Test',
            'category' => 'Test',
            'stock' => 10,
            'min_stock' => 5,
            'unit' => 'tablet',
        ]);

        $this->get('/medicines?stock_status=low')
            ->assertOk()
            ->assertSee('Obat Menipis Test')
            ->assertDontSee('Obat Habis Test')
            ->assertDontSee('Obat Aman Test');

        $this->get('/medicines?stock_status=empty')
            ->assertOk()
            ->assertSee('Obat Habis Test')
            ->assertDontSee('Obat Menipis Test')
            ->assertDontSee('Obat Aman Test');
    }

    public function test_dashboard_and_crud_modules_work_with_validation_upload_and_exports(): void
    {
        Storage::fake('public');
        $user = $this->createUser();
        $this->actingAs($user);

        // 1. Dashboard
        $this->get('/dashboard')->assertOk()->assertSee('Ringkasan Operasional UKS');

        // 2. CRUD Siswa + validasi + search/filter
        $this->post('/students', ['nis' => ''])->assertSessionHasErrors(['nis', 'name', 'class_name', 'gender']);

        $this->post('/students', [
            'nis' => '2026001',
            'name' => 'Siti Amina',
            'class_name' => 'XI IPA 1',
            'gender' => 'P',
            'allergy_notes' => 'Alergi dingin',
        ])->assertRedirect('/students');

        $student = Student::where('nis', '2026001')->firstOrFail();

        $this->get('/students?search=Amina&class_name=XI+IPA+1')
            ->assertOk()
            ->assertSee('Siti Amina');

        // 3. CRUD Obat + upload gambar
        $fakeImage = UploadedFile::fake()->image('paracetamol.jpg', 300, 300);

        $this->post('/medicines', [
            'name' => 'Paracetamol Test 500mg',
            'category' => 'Antipiretik & Analgesik',
            'form' => 'Tablet',
            'stock' => 20,
            'min_stock' => 5,
            'unit' => 'tablet',
            'image' => $fakeImage,
            'description' => 'Obat penurun demam',
        ])->assertRedirect('/medicines');

        $medicine = Medicine::where('name', 'Paracetamol Test 500mg')->firstOrFail();
        $this->assertNotNull($medicine->code);
        $this->assertNotNull($medicine->image);
        Storage::disk('public')->assertExists($medicine->image);

        // 4. CRUD Kunjungan terhubung ke Siswa dan Obat + auto decrement stok
        $this->post('/visits', [
            'student_id' => $student->id,
            'visited_at' => now()->format('Y-m-d\TH:i'),
            'complaint' => 'Pusing dan demam ringan setelah olahraga',
            'diagnosis' => 'Febris ringan',
            'action_taken' => 'Kompres hangat dan minum obat',
            'medicine_id' => $medicine->code,
            'medicine_qty' => 2,
            'status' => 'selesai',
        ])->assertRedirect('/visits');

        $this->assertEquals(18, $medicine->fresh()->stock);
        $visit = Visit::firstOrFail();

        $this->get('/visits?search=demam&status=selesai')
            ->assertOk()
            ->assertSee('Siti Amina')
            ->assertSee('Paracetamol Test 500mg');

        // 6. Export PDF & Export Excel
        $pdfRes = $this->get('/visits/export/pdf');
        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('Content-Type'));

        $excelRes = $this->get('/visits/export/excel');
        $excelRes->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $excelRes->headers->get('Content-Type')
        );

        // 7. Hapus kunjungan -> stok obat kembali 20
        $this->delete("/visits/{$visit->id}")->assertRedirect('/visits');
        $this->assertEquals(20, $medicine->fresh()->stock);
    }

    public function test_student_portal_login_sick_report_and_medicine_list_work(): void
    {
        $student = Student::create([
            'nis' => '2024999',
            'name' => 'Aisyah Putri Rahmawati',
            'class_name' => 'X IPA 1',
            'gender' => 'P',
            'allergy_notes' => 'Alergi debu',
        ]);

        $medicine = Medicine::create([
            'name' => 'Paracetamol 500 mg',
            'category' => 'Antipiretik & Analgesik',
            'form' => 'Tablet',
            'stock' => 25,
            'min_stock' => 5,
            'unit' => 'tablet',
            'description' => 'Meredakan demam dan sakit kepala',
        ]);

        // Belum login -> redirect ke /siswa/login
        $this->get('/siswa')->assertRedirect('/siswa/login');

        // Login gagal NIS salah
        $this->post('/siswa/login', [
            'name' => 'Aisyah Putri Rahmawati',
            'nis' => '0000000',
        ])->assertSessionHasErrors('name');

        // Login sukses pakai nama (case-insensitive) + NIS
        $this->post('/siswa/login', [
            'name' => 'aisyah putri rahmawati',
            'nis' => '2024999',
        ])->assertRedirect('/siswa');

        // Beranda siswa tampil
        $this->get('/siswa')->assertOk()->assertSee('Aisyah Putri Rahmawati');

        // Siswa mendaftar sakit -> tersimpan di tabel visits
        $this->post('/siswa/lapor-sakit', [
            'complaint' => 'Pusing dan sedikit mual saat jam pelajaran',
        ])->assertRedirect('/siswa');

        $this->assertDatabaseHas('visits', [
            'student_id' => $student->id,
            'complaint' => 'Pusing dan sedikit mual saat jam pelajaran',
            'status' => 'dirawat',
        ]);

        // Siswa melihat daftar obat
        $this->get('/siswa/obat?search=Paracetamol')
            ->assertOk()
            ->assertSee('Paracetamol 500 mg');

        // Logout siswa
        $this->post('/siswa/logout')->assertRedirect('/siswa/login');
        $this->get('/siswa')->assertRedirect('/siswa/login');
    }
}
