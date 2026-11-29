<?php

namespace Tests\Feature;

use App\Models\Agente;
use App\Models\Device;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceMakeAdminTest extends TestCase
{
    use RefreshDatabase;

    private function device(): Device
    {
        return Device::create(['serial_number' => 'ADMIN-SN', 'idempresa' => 1, 'idoficina' => 2]);
    }

    private function agent(int $id): Agente
    {
        return Agente::create(['idempresa' => 1, 'idoficina' => 2, 'idagente' => $id, 'shortname' => "a{$id}", 'fullname' => "Agent {$id}"]);
    }

    public function test_it_queues_userinfo_with_admin_privilege(): void
    {
        $device = $this->device();

        $this->assertSame(1, $device->makeAdmin($this->agent(5001)));

        $data = $device->commands()->first()->data;
        $this->assertStringContainsString('DATA UPDATE USERINFO PIN=5001', $data);
        $this->assertStringContainsString("\tPri=14\t", $data);
    }

    public function test_it_revokes_admin_and_accepts_collections(): void
    {
        $device = $this->device();

        $this->assertSame(2, $device->makeAdmin(collect([$this->agent(5002), $this->agent(5003)]), false));

        foreach ($device->commands as $command) {
            $this->assertStringContainsString("\tPri=0\t", $command->data);
        }
    }

    public function test_admin_privilege_is_configurable(): void
    {
        config(['adms.admin_privilege' => 6]);
        $device = $this->device();

        $device->makeAdmin($this->agent(5004));

        $this->assertStringContainsString("\tPri=6\t", $device->commands()->first()->data);
    }
}
