<?php

$dictionary = array(
	'USRIOT_ON' => 'ON',
	'USRIOT_OFF' => 'OFF',
	'USRIOT_DEBUG' => 'Debug',
	'USRIOT_LOG_SENDING_PREFIX' => 'Sending: ',
	'USRIOT_LOG_SENDING' => 'Sending: %s',
	'USRIOT_LOG_RECEIVED_PREFIX' => 'Data received: ',
	'USRIOT_LOG_RECEIVED' => 'Received: %s',
	'USRIOT_LOG_AUTHORIZED' => 'Authorized!',
	'USRIOT_ERROR_WRITE' => "Couldn't write to socket: [%s] %s",
	'USRIOT_ERROR_SELECT_READ' => "Couldn't select read socket: [%s] %s",
	'USRIOT_ERROR_SELECT_DATA' => "Couldn't select read data from socket: [%s] %s",
	'USRIOT_ERROR_CREATE_SOCKET' => "Couldn't create socket: [%s] %s",
	'USRIOT_ERROR_CONNECT' => 'Could not connect socket (%s:%s) : [%s] %s',
	'USRIOT_LOG_CONNECTED' => 'Connected to %s:%s',
	'USRIOT_LOG_RUNNING' => 'running %s',
	'USRIOT_LOG_NO_DEVICES' => 'No USRIoT devices in the system.',
	'USRIOT_COMING_SOON' => 'Coming soon...',
	'USRIOT_LOG_COMMAND' => 'CMD: %s Params: %s',
	'USRIOT_LOG_OUTPUTS' => 'Outputs: %s',
	'USRIOT_LOG_INPUTS' => 'Inputs: %s',
	'USRIOT_LOG_PARITY_FAIL' => 'Parity FAIL',
	'USRIOT_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
