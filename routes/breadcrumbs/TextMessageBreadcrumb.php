<?php

use App\Models\TextMessage;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

Breadcrumbs::for('text-messages.index', function (BreadcrumbTrail $trail) {
  $trail->parent('home');
  $trail->push('Text Messages', route('text-messages.index'));
});

Breadcrumbs::for('text-messages.show', function (BreadcrumbTrail $trail, TextMessage $textMessage) {
  $trail->parent('home');
  $trail->push('Text Message', route('text-messages.index'));
  $trail->push('Text Message Details', route('text-messages.show', compact('textMessage')));
});
