<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_root_redirects_to_catalogue(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('catalogue.index'));
    }

    public function test_catalogue_page_loads(): void
    {
        $response = $this->get('/catalogue');

        $response->assertStatus(200);
    }

    public function test_catalogue_show_page_loads_for_published_memoire(): void
    {
        $memoire = \App\Models\Memoire::visibles()->first();

        if ($memoire) {
            $response = $this->get(route('catalogue.show', $memoire));
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_login_page_loads(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'login' => 'etudiant@eneam.bj',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_student_can_login_with_matricule(): void
    {
        $student = \App\Models\User::where('role', 'etudiant')->whereNotNull('matricule')->first();
        if ($student) {
            $response = $this->post('/login', [
                'login' => $student->matricule,
                'password' => 'password',
            ]);
            $response->assertRedirect('/dashboard');
            $this->assertAuthenticated();
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_student_binome_invitations_and_deposit_pages_load(): void
    {
        $student = \App\Models\User::where('role', 'etudiant')->first();
        $this->actingAs($student);

        $this->get(route('binome.invitations'))->assertStatus(200);
        $this->get(route('memoires.create'))->assertStatus(200)->assertSee('binome_matricule');
        $this->get(route('mes-memoires'))->assertStatus(200);
    }

    public function test_role_pages_load_for_responsable_chef_and_admin(): void
    {
        $responsable = \App\Models\User::where('role', 'responsable')->first();
        if ($responsable) {
            $this->actingAs($responsable)->get(route('validation.index'))->assertStatus(200);
        }

        $chef = \App\Models\User::where('role', 'chef_departement')->first();
        if ($chef && $chef->filiere_id) {
            $this->actingAs($chef)->get(route('filiere.memoires'))->assertStatus(200);
        }

        $admin = \App\Models\User::where('role', 'admin')->first();
        if ($admin) {
            $this->actingAs($admin)->get(route('admin.statistiques'))->assertStatus(200);
            $this->actingAs($admin)->get(route('admin.users.index'))->assertStatus(200);
            $this->actingAs($admin)->get(route('admin.filieres.index'))->assertStatus(200);
            $this->actingAs($admin)->get(route('admin.annees.index'))->assertStatus(200);
        }

        $this->assertTrue(true);
    }

    public function test_register_page_loads(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_dashboard_with_authenticated_user(): void
    {
        $user = \App\Models\User::first();
        $this->actingAs($user);

        $response = $this->get('/dashboard');

        $response->assertStatus(200);
    }
}
