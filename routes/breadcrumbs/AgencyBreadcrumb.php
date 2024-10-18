<?php

use App\Models\Agency;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Agency
Breadcrumbs::for('agencies.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Agencies', route('agencies.index'));
});

// Home > Agency > Agency Details
Breadcrumbs::for('agencies.show', function (BreadcrumbTrail $trail, Agency $agency) {
    $trail->parent('home');
    $trail->push('Agencies', route('agencies.index'));
    $trail->push('Agency Details', route('agencies.show', compact('agency')));
});
