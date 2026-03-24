<?php
require_once 'includes/config.php';
require_once 'includes/session.php';

logoutUser();
set_flash_message('success', 'Вы успешно вышли из системы');
redirect('index.php');
?>