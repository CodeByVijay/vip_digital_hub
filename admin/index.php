<?php

require __DIR__ . '/private/bootstrap.php';

adminRequireUser();
adminRedirect('dashboard.php');
