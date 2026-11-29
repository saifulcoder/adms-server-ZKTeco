<?php

return [

    /*
    |--------------------------------------------------------------------------
    | TransFlag
    |--------------------------------------------------------------------------
    |
    | Mask returned in the handshake that tells the terminal which record
    | types to push to the server on its own. Position by position, as defined
    | by the ZKTeco attendance PUSH protocol:
    |
    |    1 AttLog      2 OpLog      3 AttPhoto    4 EnrollFP
    |    5 EnrollUser  6 FPImag     7 ChgUser     8 ChgFP
    |    9 FACE       10 UserPic   11 WORKCODE   12 BioPhoto
    |
    | Positions 4 and 8 make a terminal upload a fingerprint template as soon
    | as it is enrolled or changed. Position 9 does the same for face
    | templates, and position 12 for the comparison photo that visible-light
    | terminals (SpeedFace etc.) keep as the face enrolment. Without those
    | bits the only way to get the data is to ask for it explicitly.
    |
    | The default turns on everything except user pictures (10) and work
    | codes (11), which nothing here consumes. It was 1111111000 before, which
    | left ChgFP, FACE and BioPhoto off - so no face data ever arrived.
    |
    | Firmware that only understands the named form can be given that instead,
    | e.g. "TransData AttLog\tOpLog\tEnrollUser\tChgUser\tEnrollFP\tChgFP\tFACE\tBioPhoto".
    |
    */
    'trans_flag' => env('ADMS_TRANS_FLAG', '111111111001'),

    /*
    |--------------------------------------------------------------------------
    | Push protocol negotiation (opt-in)
    |--------------------------------------------------------------------------
    |
    | Terminals speak the lower of their own pushver and the PushProtVer the
    | server advertises; when the server says nothing they assume the oldest
    | protocol. Unified templates (BIODATA) and comparison photos (BIOPHOTO) -
    | the only face data a visible-light terminal has - only exist in the newer
    | protocol, so such a terminal may send no face data until it is told the
    | server speaks 2.4.1.
    |
    | This changes how the terminal talks to the server in general, so it is
    | off by default. Set ADMS_PUSH_PROT_VER=2.4.1 to turn it on, and list
    | serial numbers in ADMS_PUSH_PROT_VER_DEVICES to try it on a few terminals
    | first (empty = every terminal).
    |
    | multi_bio_*_support are the per-type capability masks sent with it,
    | indexed by biometric type: 0 general, 1 fingerprint, 2 near-infrared
    | face, ... 7 finger vein, 8 palm, 9 visible-light face. The defaults are
    | the masks other working ADMS servers send.
    |
    | push_options is the list of settings the terminal is asked to report
    | about itself; the answer is logged as "receiveRecords: device options".
    |
    */
    'push_prot_ver' => env('ADMS_PUSH_PROT_VER'),

    'push_prot_ver_devices' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('ADMS_PUSH_PROT_VER_DEVICES', ''))
    ))),

    'multi_bio_data_support' => env('ADMS_MULTI_BIO_DATA_SUPPORT', '0:1:1:0:0:0:0:1:1:1:1'),

    'multi_bio_photo_support' => env('ADMS_MULTI_BIO_PHOTO_SUPPORT', '0:0:0:0:0:0:0:0:0:1:0'),

    'push_options' => env(
        'ADMS_PUSH_OPTIONS',
        'UserCount,TransactionCount,FingerFunOn,FPVersion,FPCount,FaceFunOn,FaceVersion,FaceCount,'
        . 'BioPhotoFun,BioDataFun,VisilightFun,MultiBioDataSupport,MultiBioPhotoSupport'
    ),

    /*
    |--------------------------------------------------------------------------
    | Fingerprint pull
    |--------------------------------------------------------------------------
    |
    | finger_ids  Finger slots queried when pulling templates for an employee.
    |             A terminal stores up to ten (0-9); querying all ten costs ten
    |             commands per employee, so narrow this if your enrolment
    |             policy only uses a couple of fingers.
    |
    | query_userinfo  Also queue a DATA QUERY USERINFO alongside a bulk pull,
    |             so the user record arrives with the templates.
    |
    */
    'finger_ids' => array_map(
        'intval',
        explode(',', (string) env('ADMS_FINGER_IDS', '0,1,2,3,4,5,6,7,8,9'))
    ),

    'query_userinfo' => (bool) env('ADMS_QUERY_USERINFO', true),

    /*
    |--------------------------------------------------------------------------
    | Device administrators
    |--------------------------------------------------------------------------
    |
    | admin_privilege  Pri value sent by Device::makeAdmin(). ZKTeco PUSH
    |             firmware uses 14 for super administrator; some older models
    |             expect 3 or 6 instead.
    |
    */
    'admin_privilege' => (int) env('ADMS_ADMIN_PRIVILEGE', 14),

    /*
    |--------------------------------------------------------------------------
    | Face pull
    |--------------------------------------------------------------------------
    |
    | pull_faces  Also ask for face templates whenever fingerprints are pulled.
    |
    | face_types  Biometric types queried (DATA QUERY tablename=biodata,
    |             ...,filter=Type=n): 2 = near-infrared face, 9 = visible-light
    |             face. Only PUSH 3.x firmware answers these; anything else
    |             reports the command as failed, which is harmless.
    |
    | resend_on_pull  PUSH 2.x firmware has no face query: it hands faces over
    |             only when it re-uploads all its user data. With this on, a
    |             bulk pull makes the terminal's next handshake answer
    |             OpStamp=0, once, which triggers exactly that. The request
    |             lapses after resend_window_minutes if no handshake comes.
    |
    */
    'pull_faces' => (bool) env('ADMS_PULL_FACES', true),

    'resend_on_pull' => (bool) env('ADMS_RESEND_ON_PULL', true),

    'resend_window_minutes' => (int) env('ADMS_RESEND_WINDOW_MINUTES', 15),

    'face_types' => array_map(
        'intval',
        explode(',', (string) env('ADMS_FACE_TYPES', '2,9'))
    ),

    /*
    | Guard against queueing thousands of commands in a single click.
    */
    'max_pull_commands' => (int) env('ADMS_MAX_PULL_COMMANDS', 2000),

    /*
    | How many queued commands to hand a terminal in one /iclock/getrequest
    | response. Terminals poll every few seconds, so a small batch drains a
    | large pull quickly without sending a multi-megabyte reply. 0 = no limit.
    */
    'commands_per_request' => (int) env('ADMS_COMMANDS_PER_REQUEST', 20),

    /*
    | A device counts as online if it contacted the server within this many
    | minutes (same threshold devices:check-status alerts on).
    */
    'online_threshold_minutes' => (int) env('ADMS_ONLINE_THRESHOLD_MINUTES', 3),

];
