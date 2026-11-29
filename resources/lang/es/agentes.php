<?php

return [
    'title' => 'Empleados',
    'employee' => 'Empleado',
    'employee_id' => 'ID del Empleado',
    'employee_name' => 'Nombre del Empleado',
    'pull_employees' => 'Obtener Empleados',
    'pull_from_device' => 'Obtener desde Dispositivo',
    
    // Messages
    'pulled_successfully' => 'Empleados obtenidos exitosamente.',
    'error_pulling' => 'Error al obtener empleados del dispositivo.',
    'pull_complete' => 'Obtención completada',
    'pull_failed' => 'Obtención fallida',
    'pulled' => 'Obtenidos de la estación',
    'new_agents' => 'Agentes nuevos',
    'updated_agents' => 'Agentes actualizados',
    'restored_agents' => 'Agentes restaurados',
    'removed_agents' => 'Agentes marcados para eliminar',
    'commands_queued' => 'Comandos encolados a dispositivos',
    'close' => 'Cerrar',

    // Removal / purge
    'purge_removed' => 'Eliminar de dispositivos',
    'purge_confirm' => '¿Encolar la eliminación en los dispositivos de los agentes dados de baja en esta estación?',
    'purge_complete' => 'Eliminación encolada',
    'purge_failed' => 'Eliminación fallida',
    'device_deletes_queued' => 'Comandos de eliminación encolados',

    // Tables
    'id_empresa' => 'ID Empresa',
    'id_oficina' => 'ID Oficina',
    'id_agente' => 'ID Agente',
    'shortname' => 'Shortname',
    'fullname' => 'Fullname',
    'last_update' => 'Last Update',
    'fingerprints' => 'Huellas',
    'face' => 'Rostro',
    'biometrics_pulled' => 'Obtenida (:count)',
    'biometrics_none' => 'Sin obtener',
    'device_admin' => 'Admin del dispositivo',
    'is_admin' => 'Admin',
    'make_admin' => 'Hacer admin',
    'remove_admin' => 'Quitar admin',
    'make_admin_confirm' => '¿Hacer a :name administrador en los dispositivos de esta estación?',
    'remove_admin_confirm' => '¿Quitar los permisos de administrador a :name en los dispositivos de esta estación?',
    'admin_granted' => ':name será administrador en :devices dispositivo(s) en su próxima sincronización.',
    'admin_revoked' => ':name será usuario normal en :devices dispositivo(s) en su próxima sincronización.',
    'admin_no_devices' => 'Guardado para :name, pero su estación aún no tiene dispositivos registrados; se aplicará cuando se carguen los dispositivos.',
];
