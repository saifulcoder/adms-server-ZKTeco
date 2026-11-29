<?php

namespace App\Services;

use App\Models\Agente;
use App\Models\Device;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class PopulateEmployeesService
{
    /** ADMS Pri value for a normal (non-admin) user. */
    public const PRIVILEGE_USER = 0;

    /**
     * ADMS Pri value for a device administrator (config adms.admin_privilege,
     * 14 = super administrator on ZKTeco PUSH firmware).
     */
    public static function adminPrivilege(): int
    {
        return (int) config('adms.admin_privilege', 14);
    }

    /**
     * Pri value an employee should have on the terminal, from their stored
     * is_device_admin flag.
     */
    public static function privilegeFor($employee): int
    {
        return !empty($employee->is_device_admin) ? self::adminPrivilege() : self::PRIVILEGE_USER;
    }

    protected $device;
    protected $commandIdService;

    /**
     * Constructor
     *
     * Inisialisasi service dengan model Device
     *
     * @author XMindware
     * @link https://github.com/hallobayi/webroster-adms-server/blob/main/app/Services/PopulateEmployeesService.php
     */
    public function __construct(Device $device, ?CommandIdService $commandIdService = null)
    {
        $this->device = $device;
        $this->commandIdService = $commandIdService ?? app(CommandIdService::class);
    }

    /**
     * Run Service
     *
     * Menjalankan proses populasi data karyawan ke tabel commands untuk disinkronkan ke mesin
     *
     * @author XMindware
     * @link https://github.com/hallobayi/webroster-adms-server/blob/main/app/Services/PopulateEmployeesService.php
     */
    public function run($employees = null, ?int $privilege = null): int
    {
        Log::info('PopulateEmployeesService', ['job' => self::class]);

        $employees = $employees instanceof Collection
            ? $employees->values()
            : collect($employees ?? Agente::where('idempresa', $this->device->idempresa)
                ->where('idoficina', $this->device->idoficina)
                ->get())->values();

        if ($employees->isEmpty()) {
            Log::info('No employees to populate', ['device_id' => $this->device->id]);
            return 0;
        }

        Log::info('Employees retrieved', [
            'device_id' => $this->device->id,
            'employee_count' => $employees->count(),
        ]);

        foreach ($employees as $employee) {
            $cmdId = $this->commandIdService->getNextCmdId();

            // create a command to populate the employee
            $command = $this->device->commands()->create([
                'command' => $cmdId,
                'device_id' => $this->device->id,
                'data' => $this->updateEmployee($employee, $cmdId, $privilege ?? self::privilegeFor($employee))
            ]);
            Log::info('Command created', ['command' => $command]);
        }

        return $employees->count();
    }

    /**
     * Update Employee Data Format
     *
     * Memformat string perintah update data user sesuai protokol ADMS
     *
     * @author mdestafadilah
     * @link https://github.com/hallobayi/webroster-adms-server/blob/main/app/Services/PopulateEmployeesService.php
     */
    protected function updateEmployee($employee, $CmdId, int $privilege = self::PRIVILEGE_USER)
    {
        return "C:{$CmdId}:DATA UPDATE USERINFO PIN={$employee->idagente}	Name={$employee->fullname}	Passwd=	Card=	Grp=1	TZ=0000000100000000	Pri={$privilege}	Category=0";
    }
}
