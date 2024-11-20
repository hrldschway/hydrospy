<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Courses
Breadcrumbs::for('trainings.courses', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Courses', route('trainings.courses'));
});
