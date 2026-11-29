<?php

namespace App\Services;

use App\Models\Agente;
use App\Models\Device;
use Illuminate\Support\Facades\Log;

/**
 * Grant or revoke device administrator rights for an agent: stores the
 * is_device_admin flag (so later populates keep it) and queues the change on
 * every terminal of the agent's office (same idempresa + idoficina).
 *
 * @author XMindware
 */
class MakeAgentAdminService
{
    /**
     * @return array{devices: int, commands: int}
     */
    public function forAgent(Agente $agente, bool $admin = true): array
    {
        $agente->forceFill(['is_device_admin' => $admin])->save();

        $devices = Device::where('idempresa', $agente->idempresa)
            ->where('idoficina', $agente->idoficina)
            ->get();

        $commands = 0;
        foreach ($devices as $device) {
            $commands += $device->makeAdmin($agente, $admin);
        }

        Log::info('MakeAgentAdminService: privilege queued', [
            'idempresa' => $agente->idempresa,
            'idoficina' => $agente->idoficina,
            'idagente' => $agente->idagente,
            'admin' => $admin,
            'devices' => $devices->count(),
            'commands' => $commands,
        ]);

        return ['devices' => $devices->count(), 'commands' => $commands];
    }
}
