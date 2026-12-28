<?php

$dictionary = array(
	'USRIOT_ON' => 'ВКЛ',
	'USRIOT_OFF' => 'ВЫКЛ',
	'USRIOT_DEBUG' => 'Отладка',
	'USRIOT_LOG_SENDING_PREFIX' => 'Отправка: ',
	'USRIOT_LOG_SENDING' => 'Отправка: %s',
	'USRIOT_LOG_RECEIVED_PREFIX' => 'Получены данные: ',
	'USRIOT_LOG_RECEIVED' => 'Получено: %s',
	'USRIOT_LOG_AUTHORIZED' => 'Авторизация выполнена!',
	'USRIOT_ERROR_WRITE' => 'Не удалось записать в сокет: [%s] %s',
	'USRIOT_ERROR_SELECT_READ' => 'Не удалось проверить сокет на чтение: [%s] %s',
	'USRIOT_ERROR_SELECT_DATA' => 'Не удалось прочитать данные из сокета: [%s] %s',
	'USRIOT_ERROR_CREATE_SOCKET' => 'Не удалось создать сокет: [%s] %s',
	'USRIOT_ERROR_CONNECT' => 'Не удалось подключиться к сокету (%s:%s): [%s] %s',
	'USRIOT_LOG_CONNECTED' => 'Подключено к %s:%s',
	'USRIOT_LOG_RUNNING' => 'запущен %s',
	'USRIOT_LOG_NO_DEVICES' => 'В системе нет устройств USRIoT.',
	'USRIOT_COMING_SOON' => 'Скоро будет доступно...',
	'USRIOT_LOG_COMMAND' => 'Команда: %s, параметры: %s',
	'USRIOT_LOG_OUTPUTS' => 'Выходы: %s',
	'USRIOT_LOG_INPUTS' => 'Входы: %s',
	'USRIOT_LOG_PARITY_FAIL' => 'Проверка чётности не пройдена',
	'USRIOT_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
