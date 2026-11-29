<?php

return [
    'title' => 'Karyawan',
    'employee' => 'Karyawan',
    'employee_id' => 'ID Karyawan',
    'employee_name' => 'Nama Karyawan',
    'pull_employees' => 'Tarik Data Karyawan',
    'pull_from_device' => 'Tarik dari Perangkat',
    
    // Messages
    'pulled_successfully' => 'Data karyawan berhasil ditarik.',
    'error_pulling' => 'Gagal menarik data karyawan dari perangkat.',
    'pull_complete' => 'Penarikan selesai',
    'pull_failed' => 'Penarikan gagal',
    'pulled' => 'Ditarik dari stasiun',
    'new_agents' => 'Karyawan baru',
    'updated_agents' => 'Karyawan diperbarui',
    'restored_agents' => 'Karyawan dipulihkan',
    'removed_agents' => 'Karyawan ditandai untuk dihapus',
    'commands_queued' => 'Perintah perangkat diantrekan',
    'close' => 'Tutup',

    // Removal / purge
    'purge_removed' => 'Hapus dari perangkat',
    'purge_confirm' => 'Antrekan penghapusan di perangkat untuk karyawan yang dihapus dari stasiun ini?',
    'purge_complete' => 'Penghapusan diantrekan',
    'purge_failed' => 'Penghapusan gagal',
    'device_deletes_queued' => 'Perintah hapus diantrekan',

    // Tables
    'id_empresa' => 'ID Perusahaan',
    'id_oficina' => 'ID Kantor Cabang',
    'id_agente' => 'ID Karyawan',
    'shortname' => 'Nama Pendek',
    'fullname' => 'Nama Panjang',
    'last_update' => 'Update Terakhir',
    'fingerprints' => 'Sidik Jari',
    'face' => 'Wajah',
    'biometrics_pulled' => 'Sudah diambil (:count)',
    'biometrics_none' => 'Belum diambil',
    'device_admin' => 'Admin perangkat',
    'is_admin' => 'Admin',
    'make_admin' => 'Jadikan admin',
    'remove_admin' => 'Hapus admin',
    'make_admin_confirm' => 'Jadikan :name administrator di perangkat stasiun ini?',
    'remove_admin_confirm' => 'Hapus hak administrator :name di perangkat stasiun ini?',
    'admin_granted' => ':name akan menjadi administrator di :devices perangkat pada sinkronisasi berikutnya.',
    'admin_revoked' => ':name akan menjadi pengguna biasa di :devices perangkat pada sinkronisasi berikutnya.',
    'admin_no_devices' => 'Disimpan untuk :name, tetapi belum ada perangkat terdaftar untuk stasiunnya; akan diterapkan saat perangkat diisi.',
];
