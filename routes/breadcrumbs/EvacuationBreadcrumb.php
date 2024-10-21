<?php

use App\Models\Evacuation;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Evacuation
Breadcrumbs::for('evacuations.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Evacuations', route('evacuations.index'));
});

// Home > Evacuation > Evacuation Details
Breadcrumbs::for('evacuations.show', function (BreadcrumbTrail $trail, Evacuation $evacuation) {
    $trail->parent('home');
    $trail->push('Evacuations', route('evacuations.index'));
    $trail->push('Evacuation Details', route('evacuations.show', compact('evacuation')));
});
