<?php

$dictionary = array(
	'USRIOT_ON' => 'УВІМК',
	'USRIOT_OFF' => 'ВИМК',
	'USRIOT_DEBUG' => 'Налагодження',
	'USRIOT_LOG_SENDING_PREFIX' => 'Надсилання: ',
	'USRIOT_LOG_SENDING' => 'Надсилання: %s',
	'USRIOT_LOG_RECEIVED_PREFIX' => 'Отримано дані: ',
	'USRIOT_LOG_RECEIVED' => 'Отримано: %s',
	'USRIOT_LOG_AUTHORIZED' => 'Авторизацію виконано!',
	'USRIOT_ERROR_WRITE' => 'Не вдалося записати в сокет: [%s] %s',
	'USRIOT_ERROR_SELECT_READ' => 'Не вдалося перевірити сокет на читання: [%s] %s',
	'USRIOT_ERROR_SELECT_DATA' => 'Не вдалося прочитати дані із сокета: [%s] %s',
	'USRIOT_ERROR_CREATE_SOCKET' => 'Не вдалося створити сокет: [%s] %s',
	'USRIOT_ERROR_CONNECT' => 'Не вдалося підключитися до сокета (%s:%s): [%s] %s',
	'USRIOT_LOG_CONNECTED' => 'Підключено до %s:%s',
	'USRIOT_LOG_RUNNING' => 'запущено %s',
	'USRIOT_LOG_NO_DEVICES' => 'У системі немає пристроїв USRIoT.',
	'USRIOT_COMING_SOON' => 'Незабаром буде доступно...',
	'USRIOT_LOG_COMMAND' => 'Команда: %s, параметри: %s',
	'USRIOT_LOG_OUTPUTS' => 'Виходи: %s',
	'USRIOT_LOG_INPUTS' => 'Входи: %s',
	'USRIOT_LOG_PARITY_FAIL' => 'Перевірка парності не пройдена',
	'USRIOT_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
