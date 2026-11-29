<?php

return [
    'title' => 'Employees',
    'employee' => 'Employee',
    'employee_id' => 'Employee ID',
    'employee_name' => 'Employee Name',
    'pull_employees' => 'Pull Employees',
    'pull_from_device' => 'Pull from Device',
    
    // Messages
    'pulled_successfully' => 'Employees pulled successfully.',
    'error_pulling' => 'Error pulling employees from device.',
    'pull_complete' => 'Pull complete',
    'pull_failed' => 'Pull failed',
    'pulled' => 'Pulled from station',
    'new_agents' => 'New agents',
    'updated_agents' => 'Updated agents',
    'restored_agents' => 'Restored agents',
    'removed_agents' => 'Agents marked for removal',
    'commands_queued' => 'Device commands queued',
    'close' => 'Close',

    // Removal / purge
    'purge_removed' => 'Remove from devices',
    'purge_confirm' => 'Queue device removal for agents that were dropped from this station?',
    'purge_complete' => 'Removal queued',
    'purge_failed' => 'Removal failed',
    'device_deletes_queued' => 'Delete commands queued',

    // Tables
    'id_empresa' => 'ID Company',
    'id_oficina' => 'ID Official',
    'id_agente' => 'ID Agent',
    'shortname' => 'Shortname',
    'fullname' => 'Fullname',
    'last_update' => 'Last Update',
    'fingerprints' => 'Fingerprints',
    'face' => 'Face',
    'biometrics_pulled' => 'Pulled (:count)',
    'biometrics_none' => 'Not pulled',
    'device_admin' => 'Device admin',
    'is_admin' => 'Admin',
    'make_admin' => 'Make admin',
    'remove_admin' => 'Remove admin',
    'make_admin_confirm' => 'Make :name an administrator on this office\'s devices?',
    'remove_admin_confirm' => 'Remove administrator rights from :name on this office\'s devices?',
    'admin_granted' => ':name will become an administrator on :devices device(s) at their next sync.',
    'admin_revoked' => ':name will become a normal user on :devices device(s) at their next sync.',
    'admin_no_devices' => 'Saved for :name, but no devices are registered for their office yet; it will apply when the office\'s devices are populated.',
];
