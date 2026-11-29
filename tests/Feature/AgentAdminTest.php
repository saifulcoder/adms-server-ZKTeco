<?php

namespace Tests\Feature;

use App\Models\Agente;
use App\Models\Command;
use App\Models\Device;
use App\Models\EmpresaApiKey;
use App\Models\Oficina;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentAdminTest extends TestCase
{
    use RefreshDatabase;

    private function agente(int $id, int $empresa = 10, int $oficina = 1): Agente
    {
        return Agente::create([
            'idempresa' => $empresa, 'idoficina' => $oficina, 'idagente' => $id,
            'shortname' => "A$id", 'fullname' => "Agent $id",
        ]);
    }

    private function device(string $sn, int $empresa = 10, int $oficina = 1): Device
    {
        return Device::create(['serial_number' => $sn, 'idempresa' => $empresa, 'idoficina' => $oficina]);
    }

    public function test_api_makes_agent_admin_on_office_devices(): void
    {
        [, $key] = EmpresaApiKey::issue('10');
        $this->agente(700);
        $a = $this->device('SN-A');
        $b = $this->device('SN-B');
        $other = $this->device('SN-OTHER', 10, 2);

        $this->withHeaders(['Authorization' => "Bearer $key"])
            ->postJson('/api/empresa/agentes/700/admin', ['admin' => true])
            ->assertStatus(202)
            ->assertJson(['idagente' => 700, 'admin' => true, 'devices' => 2, 'commands' => 2]);

        foreach ([$a, $b] as $device) {
            $this->assertStringContainsString("PIN=700\t", $device->commands()->first()->data);
            $this->assertStringContainsString("\tPri=14\t", $device->commands()->first()->data);
        }
        $this->assertSame(0, $other->commands()->count());
    }

    public function test_api_revokes_admin(): void
    {
        [, $key] = EmpresaApiKey::issue('10');
        $this->agente(701);
        $device = $this->device('SN-A');

        $this->withHeaders(['Authorization' => "Bearer $key"])
            ->postJson('/api/empresa/agentes/701/admin', ['admin' => false])
            ->assertStatus(202)
            ->assertJson(['admin' => false, 'commands' => 1]);

        $this->assertStringContainsString("\tPri=0\t", $device->commands()->first()->data);
    }

    public function test_api_hides_agents_of_other_empresas(): void
    {
        [, $key] = EmpresaApiKey::issue('10');
        $this->agente(702, 99);
        $this->device('SN-X', 99);

        $this->withHeaders(['Authorization' => "Bearer $key"])
            ->postJson('/api/empresa/agentes/702/admin')
            ->assertNotFound();

        $this->assertSame(0, Command::count());
    }

    public function test_api_requires_key(): void
    {
        $this->agente(703);

        $this->postJson('/api/empresa/agentes/703/admin')->assertUnauthorized();
    }

    public function test_employee_list_button_queues_admin_and_redirects(): void
    {
        $user = User::factory()->create();
        $office = Oficina::create([
            'idempresa' => 10, 'idoficina' => 1, 'ubicacion' => 'Station 1',
            'public_url' => 'https://station.test', 'token' => 'token', 'iatacode' => 'CUN',
        ]);
        $agente = $this->agente(704);
        $device = $this->device('SN-A');

        $this->actingAs($user)->get(route('agentes.index', ['oficina_id' => $office->id]))
            ->assertOk()
            ->assertSee(route('agentes.admin', $agente));

        $this->actingAs($user)->post(route('agentes.admin', $agente), ['admin' => 1])
            ->assertRedirect(route('agentes.index', ['oficina_id' => $office->id]))
            ->assertSessionHas('status');

        $this->assertStringContainsString("\tPri=14\t", $device->commands()->first()->data);
    }

    public function test_making_admin_stores_flag_and_populate_keeps_it(): void
    {
        [, $key] = EmpresaApiKey::issue('10');
        $admin = $this->agente(710);
        $this->agente(711);
        $device = $this->device('SN-A');

        $this->withHeaders(['Authorization' => "Bearer $key"])
            ->postJson('/api/empresa/agentes/710/admin', ['admin' => true])
            ->assertStatus(202);

        $this->assertTrue($admin->fresh()->is_device_admin);

        Command::query()->delete();
        $this->assertSame(2, $device->populate());

        $data = $device->commands()->pluck('data')->implode("\n");
        $this->assertMatchesRegularExpression("/PIN=710\t[^\n]*\tPri=14\t/", $data);
        $this->assertMatchesRegularExpression("/PIN=711\t[^\n]*\tPri=0\t/", $data);
    }

    public function test_revoking_admin_clears_flag(): void
    {
        $user = User::factory()->create();
        $agente = $this->agente(712);
        $agente->forceFill(['is_device_admin' => true])->save();

        $this->actingAs($user)->post(route('agentes.admin', $agente), ['admin' => 0])->assertRedirect();

        $this->assertFalse($agente->fresh()->is_device_admin);
    }

    public function test_flag_is_saved_when_office_has_no_devices(): void
    {
        [, $key] = EmpresaApiKey::issue('10');
        $agente = $this->agente(713);

        $this->withHeaders(['Authorization' => "Bearer $key"])
            ->postJson('/api/empresa/agentes/713/admin')
            ->assertStatus(202)
            ->assertJson(['devices' => 0, 'commands' => 0]);

        $this->assertTrue($agente->fresh()->is_device_admin);
    }

    public function test_api_list_reports_admin_flag(): void
    {
        [, $key] = EmpresaApiKey::issue('10');
        $this->agente(714)->forceFill(['is_device_admin' => true])->save();
        $this->agente(715);

        $rows = $this->withHeaders(['Authorization' => "Bearer $key"])
            ->getJson('/api/empresa/agentes')->assertOk()->json('data');

        $this->assertSame([714 => true, 715 => false], collect($rows)->pluck('is_device_admin', 'idagente')->all());
    }
}
