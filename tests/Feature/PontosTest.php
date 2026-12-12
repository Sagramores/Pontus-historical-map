<?php

namespace Tests\Feature;

use App\Models\Record;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PontosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function payload(array $over = []): array
    {
        return array_replace_recursive([
            'title' => ['el' => 'Δοκιμή'], 'summary' => ['el' => 'Σύνοψη'], 'subtype' => 'circle',
            'license_id' => 3, 'source_id' => 1, 'credit' => 'Ερευνητής', 'lat' => 41.0, 'lng' => 39.7,
            'details' => ['rhythm' => '2/4'], 'consent' => 1,
        ], $over);
    }

    public function test_public_api_lists_only_published_with_rights(): void
    {
        $this->assertGreaterThan(20, Record::published()->count());
        $draft = Record::first()->replicate(['uuid']);
        $draft->uuid = 'draft-1'; $draft->status = 'draft'; $draft->save();

        $j = $this->getJson('/api/v1/records')->assertOk()->json();
        $this->assertSame('FeatureCollection', $j['type']);
        $this->assertNotContains('draft-1', array_column(array_column($j['features'], 'properties'), 'id'));
        $this->getJson('/api/v1/records/draft-1')->assertNotFound();

        $one = $j['features'][0]['properties']['id'];
        $d = $this->getJson("/api/v1/records/$one")->assertOk()->json();
        foreach (['source', 'credit', 'license', 'registered_at', 'citation'] as $k) {
            $this->assertNotEmpty($d[$k], $k);
        }
        $this->assertStringContainsString($one, $d['citation']);
    }

    public function test_filters_and_text_search(): void
    {
        $dances = $this->getJson('/api/v1/records?type[]=dance')->json('features');
        $this->assertNotEmpty($dances);
        foreach ($dances as $f) { $this->assertSame('dance', $f['properties']['type']); }

        $kars = $this->getJson('/api/v1/records?q=Κοτσαρί')->json('features');
        $this->assertCount(1, $kars);

        $era = $this->getJson('/api/v1/records?year_from=1460&year_to=1462&type[]=event')->json('features');
        $this->assertNotEmpty($era);
    }

    public function test_pages_render(): void
    {
        $this->get('/')->assertOk();
        $this->get('/privacy')->assertOk();
        $this->get('/r/'.Record::first()->uuid)->assertOk()->assertSee('Δικαιώματα');
        $this->get('/api/v1/records.csv')->assertOk();
        $this->get('/api/v1/meta')->assertOk()->assertJsonStructure(['types', 'regions', 'licenses']);
        $this->get('/?lang=en')->assertOk()->assertSee('Digital Map of Pontos');
    }

    public function test_researcher_workflow_and_ownership(): void
    {
        $res = User::where('email', 'researcher@example.test')->first();
        $other = User::factory()->create(['role' => 'researcher']);
        $cur = User::where('email', 'curator@example.test')->first();

        $this->actingAs($res)->post('/admin/records/new/dance', $this->payload())->assertRedirect();
        $rec = Record::where('title->el', 'Δοκιμή')->firstOrFail();
        $this->assertSame('draft', $rec->status);
        $this->assertSame($res->id, $rec->researcher_id);

        // συναίνεση υποχρεωτική
        $this->actingAs($res)->post('/admin/records/new/dance', $this->payload(['consent' => 0, 'title' => ['el' => 'Χωρίς']]))->assertSessionHasErrors('consent');

        // ξένος ερευνητής δεν επεξεργάζεται
        $this->actingAs($other)->get("/admin/records/{$rec->id}/edit")->assertForbidden();
        $this->actingAs($other)->delete("/admin/records/{$rec->id}")->assertForbidden();

        // ο ερευνητής δεν δημοσιεύει, ο επιμελητής ναι
        $this->actingAs($res)->post("/admin/records/{$rec->id}/status/published")->assertForbidden();
        $this->actingAs($res)->post("/admin/records/{$rec->id}/status/review")->assertRedirect();
        $this->actingAs($cur)->post("/admin/records/{$rec->id}/status/published")->assertRedirect();
        $this->assertSame('published', $rec->fresh()->status);

        // επεξεργασία δημοσιευμένου από ερευνητή → review
        $this->actingAs($res)->put("/admin/records/{$rec->id}", $this->payload(['title' => ['el' => 'Δοκιμή 2']]))->assertRedirect();
        $this->assertSame('review', $rec->fresh()->status);
        $this->assertGreaterThanOrEqual(4, $rec->revisions()->count());

        // απόσυρση
        $this->actingAs($res)->delete("/admin/records/{$rec->id}")->assertRedirect();
        $this->assertSoftDeleted('records', ['id' => $rec->id]);
    }

    public function test_visitor_and_guest_cannot_use_backoffice(): void
    {
        $this->get('/admin/records')->assertRedirect('/login');
        $v = User::factory()->create(['role' => 'visitor']);
        $this->actingAs($v)->get('/admin/records')->assertForbidden();
    }

    public function test_csv_import_creates_drafts_and_reports_errors(): void
    {
        $res = User::where('email', 'researcher@example.test')->first();
        $csv = "type,subtype,title_el,license,source,credit,lat,lng,d_rhythm\n".
            "dance,circle,Εισαγόμενος,CC-BY-4.0,Βιβλίο Χ,Ερευνήτρια,40.1,39.2,2/4\n".
            "dance,circle,Χωρίς άδεια,,Βιβλίο Χ,Ερευνήτρια,40.1,39.2,2/4\n";
        $file = UploadedFile::fake()->createWithContent('i.csv', $csv);
        $this->actingAs($res)->post('/admin/import', ['file' => $file, 'consent' => 1])->assertSessionHas('import_errors');
        $r = Record::where('title->el', 'Εισαγόμενος')->firstOrFail();
        $this->assertSame('draft', $r->status);
        $this->assertSame('2/4', $r->details['rhythm']);
        $this->assertNull(Record::where('title->el', 'Χωρίς άδεια')->first());
    }

    public function test_registration_requires_consent_and_sends_verification(): void
    {
        $base = ['name' => 'Νέος', 'email' => 'new@example.test', 'password' => 'a-long-password-1', 'password_confirmation' => 'a-long-password-1'];
        $this->post('/register', $base)->assertSessionHasErrors('privacy');
        $this->post('/register', $base + ['privacy' => 1])->assertRedirect(route('verification.notice'));
        $u = User::where('email', 'new@example.test')->first();
        $this->assertSame('researcher', $u->role);
        $this->assertNotNull($u->privacy_accepted_at);
        $this->assertNull($u->email_verified_at);
        $this->actingAs($u)->get('/admin/records')->assertRedirect(route('verification.notice'));
    }

    public function test_researcher_can_add_source(): void
    {
        $res = User::where('email', 'researcher@example.test')->first();
        $this->actingAs($res)->post('/admin/sources', ['kind' => 'book', 'title' => 'Νέο βιβλίο'])->assertRedirect();
        $this->assertDatabaseHas('sources', ['title' => 'Νέο βιβλίο']);
        $this->actingAs($res)->get('/admin/records/new/costume')->assertOk()->assertSee('Νέο βιβλίο');
    }
}
