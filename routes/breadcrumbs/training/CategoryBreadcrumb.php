<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Categories
Breadcrumbs::for('trainings.categories', function (BreadcrumbTrail $trail) {
  $trail->parent('home');
  $trail->push('Categories', route('trainings.categories'));
});
