<?php

use App\Support\Panel;

if (Panel::current(request()) === Panel::ADMIN) {
    require __DIR__.'/admin.php';
} else {
    require __DIR__.'/public.php';
}
