<?php

use App\Models\Notification;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Notification
Breadcrumbs::for('notification.index', function (BreadcrumbTrail $trail) {
  $trail->parent('home');
  $trail->push('Notifications', route('notifications.index'));
});

Breadcrumbs::for('notification.show', function (BreadcrumbTrail $trail, Notification $notification) {
  $trail->parent('home');
  $trail->push('Notifications', route('notifications.index'));
  $trail->push('Notification Details', route('notifications.show', compact('notification')));
});
