<?php

return [
	'google' => [

		'application_name' => 'testing', //Use your own
		'client_id' => env('GOOGLE_DRIVE_CLIENT_ID'),
		'client_secret' => env('GOOGLE_DRIVE_CLIENT_SECRET'),
		'redirect_uri' => url('google_drive'), //Use your own
		'scopes' => [
			Google_Service_Drive::DRIVE,
			Google_Service_Oauth2::USERINFO_EMAIL,
			Google_Service_Oauth2::USERINFO_PROFILE,
			Google_Service_Drive::DRIVE_READONLY,
			Google_Service_Drive::DRIVE_METADATA_READONLY,
			Google_Service_Drive::DRIVE_METADATA,
			Google_Service_Drive::DRIVE_FILE,
			Google_Service_Drive::DRIVE_SCRIPTS
		],
		'access_type' => 'offline',
		'approval_prompt' => 'force',
		'developer_key' => env('GOOGLE_DEVELOPER_KEY', ''),
	],

	'user' => [
		'fileToken' => storage_path() . "/savedtoken.json", //Token will be saved here as a file
		'isUnlimited' => true, //Storage capacity
	],

	'service' => [
		'enable' => false, //For using service account
		'file' => storage_path() . "/.credentials/servicetoken.json"  //Service token location if using service account
	],

	'other' => [
		'dir_info' => 'directory.info' //Whatever is this
	],
];