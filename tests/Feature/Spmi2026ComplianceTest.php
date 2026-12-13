<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\EdomToken;
use App\Models\Evaluation;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\Prodi;
use App\Models\Question;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Spmi2026ComplianceTest extends TestCase
{
    use RefreshDatabase;

    public function test_edom_prevents_duplicate_nim_submission_per_class(): void
    {
        $prodi = Prodi::create(['name' => 'ILMU KOMPUTER', 'unit_type' => 'prodi']);
        $dosen = Dosen::create(['name' => 'Dosen Uji']);
        $mk = MataKuliah::create(['name' => 'Pemrograman Web', 'code' => 'IF101']);
        $jadwal = Jadwal::create([
            'dosen_id' => $dosen->id,
            'mata_kuliah_id' => $mk->id,
            'prodi_id' => $prodi->id,
            'periode' => '2026/2027 Ganjil',
        ]);
        $q = Question::create([
            'section' => 'A. PEDAGOGIK',
            'question_text' => 'Materi jelas.',
            'order_num' => 1,
            'is_active' => true,
        ]);

        $payload = [
            'jadwal_id' => $jadwal->id,
            'nim' => '231011001',
            'q_' . $q->id => '4',
        ];

        $this->post(route('form.submit'), $payload)->assertRedirect(route('form.success'));
        $this->assertDatabaseCount('evaluations', 1);

        // Pengisian ulang dengan NIM sama pada kelas sama harus ditolak
        $this->post(route('form.submit'), $payload)->assertSessionHasErrors('identitas');
        $this->assertDatabaseCount('evaluations', 1);
    }

    public function test_edom_single_use_token_can_only_be_used_once(): void
    {
        $prodi = Prodi::create(['name' => 'MANAJEMEN', 'unit_type' => 'prodi']);
        $dosen = Dosen::create(['name' => 'Dosen Token']);
        $mk = MataKuliah::create(['name' => 'Manajemen Mutu', 'code' => 'MN201']);
        $jadwal = Jadwal::create([
            'dosen_id' => $dosen->id,
            'mata_kuliah_id' => $mk->id,
            'prodi_id' => $prodi->id,
            'periode' => '2026/2027 Ganjil',
        ]);
        $q = Question::create([
            'section' => 'A. PEDAGOGIK',
            'question_text' => 'Penilaian adil.',
            'order_num' => 1,
            'is_active' => true,
        ]);

        $token = EdomToken::create([
            'jadwal_id' => $jadwal->id,
            'token' => 'TOKEN12345',
        ]);

        $payload = [
            'jadwal_id' => $jadwal->id,
            'edom_token' => $token->token,
            'q_' . $q->id => 'TB',
        ];

        $this->post(route('form.submit'), $payload)->assertRedirect(route('form.success'));
        $this->assertNotNull($token->fresh()->used_at);
        $this->assertNull(Evaluation::first()->answers['q_' . $q->id]);

        $this->post(route('form.submit'), $payload)->assertSessionHasErrors('identitas');
    }

    public function test_scale_4_tb_exclusion_and_legacy_scale_5_conversion_in_amira_api(): void
    {
        config(['services.amira.api_token' => 'secret-amira-token']);

        $unit = Prodi::create([
            'amira_unit_id' => 'AMIRA-P-01',
            'name' => 'ILMU KOMPUTER',
            'unit_type' => 'prodi',
        ]);

        $survey = Survey::where('kode_instrumen', 'IS-USS-26-02')->firstOrFail();
        $q = $survey->questions()->firstOrFail();

        // 5 responden: 4 responden skala 4 (skor 4, 3, 4, TB), 1 responden lama skala 5 (skor 5 -> konversi 4.0)
        for ($i = 0; $i < 2; $i++) {
            SurveyResponse::create([
                'survey_id' => $survey->id,
                'periode' => '2026/2027',
                'prodi_id' => $unit->id,
                'skala_maks' => 4,
                'answers' => ['sq_' . $q->id => 4],
            ]);
        }
        SurveyResponse::create([
            'survey_id' => $survey->id,
            'periode' => '2026/2027',
            'prodi_id' => $unit->id,
            'skala_maks' => 4,
            'answers' => ['sq_' . $q->id => 3],
        ]);
        SurveyResponse::create([
            'survey_id' => $survey->id,
            'periode' => '2026/2027',
            'prodi_id' => $unit->id,
            'skala_maks' => 4,
            'answers' => ['sq_' . $q->id => null],
        ]);
        SurveyResponse::create([
            'survey_id' => $survey->id,
            'periode' => '2026/2027',
            'prodi_id' => $unit->id,
            'skala_maks' => 5,
            'answers' => ['sq_' . $q->id => 5],
        ]);

        // Tanpa token harus 401
        $this->getJson('/api/v1/surveys/summary?kode_instrumen=IS-USS-26-02')->assertStatus(401);

        // Dengan Bearer token valid
        $res = $this->withToken('secret-amira-token')
            ->getJson('/api/v1/surveys/summary?kode_instrumen=IS-USS-26-02&periode=2026/2027&amira_unit_id=AMIRA-P-01');

        $res->assertOk()
            ->assertJsonPath('kode_instrumen', 'IS-USS-26-02')
            ->assertJsonPath('jumlah_responden', 5)
            ->assertJsonPath('konversi_skala5', true)
            ->assertJsonPath('butir.0.n', 4)
            ->assertJsonPath('butir.0.n_tb', 1)
            ->assertJsonPath('butir.0.rata_rata', 3.75)
            ->assertJsonPath('butir.0.persentase_puas', 100);
    }

    public function test_tracer_study_structured_submission_and_report(): void
    {
        $admin = User::factory()->create(['role' => 'admin_lpma']);
        $unit = Prodi::first() ?? Prodi::create(['name' => 'ILMU KOMPUTER', 'unit_type' => 'prodi']);
        $tracer = Survey::where('slug', 'tracer-study-alumni')->firstOrFail();

        $answers = [];
        foreach ($tracer->activeQuestions as $q) {
            $answers['sq_' . $q->id] = '4';
        }

        $kompetensi = [];
        foreach (['etika', 'keahlian_bidang', 'bahasa_inggris', 'penggunaan_ti', 'komunikasi', 'kerja_sama', 'pengembangan_diri', 'kewirausahaan'] as $k) {
            $kompetensi[$k] = ['dikuasai' => 4, 'dibutuhkan' => 5];
        }

        $payload = array_merge($answers, [
            'periode' => '2026/2027',
            'prodi_id' => $unit->id,
            'nim' => '201011009',
            'nama' => 'Alumni Uji',
            'tahun_masuk' => 2020,
            'tahun_lulus' => 2024,
            'kontak' => '08123456789',
            'status_kerja' => 'bekerja',
            'waktu_tunggu_bulan' => 2.5,
            'tingkat_tempat_kerja' => 'nasional',
            'keeratan_bidang' => 'erat',
            'kompetensi' => $kompetensi,
        ]);

        $this->post(route('survey.submit', $tracer->slug), $payload)->assertRedirect(route('form.success'));
        $this->assertDatabaseHas('tracer_responses', [
            'nim' => '201011009',
            'status_kerja' => 'bekerja',
            'tingkat_tempat_kerja' => 'nasional',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.surveys.report', ['survey_id' => $tracer->id]))
            ->assertOk()
            ->assertSee('2.5 bulan')
            ->assertSee('100%');
    }
}
