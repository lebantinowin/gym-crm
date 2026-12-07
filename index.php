<?php

$target = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
header('Location: ' . ($target ?: '') . '/public/login', true, 302);
exit;
