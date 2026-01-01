<?php

declare(strict_types=1);

require 'includes/init.php';

Auth::logout();

Url::redirect('/');