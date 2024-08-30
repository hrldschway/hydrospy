<?php

use App\Models\Advisory;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Advisory
Breadcrumbs::for('advisories.index', function (BreadcrumbTrail $trail) {
  $trail->parent('home');
  $trail->push('Advisories', route('advisories.index'));
});

Breadcrumbs::for('advisories.show', function (BreadcrumbTrail $trail, Advisory $advisory) {
  $trail->parent('home');
  $trail->push('Advisories', route('advisories.index'));
  $trail->push('Advisory Details', route('advisories.show', compact('advisory')));
});
