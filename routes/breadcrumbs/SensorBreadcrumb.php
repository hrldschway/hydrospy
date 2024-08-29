<?php

use App\Models\Sensor;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Sensors
Breadcrumbs::for('sensor.index', function (BreadcrumbTrail $trail) {
  $trail->parent('home');
  $trail->push('Sensors', route('sensors.index'));
});

// Home > Sensors > Sensor Details
Breadcrumbs::for('sensor.show', function (BreadcrumbTrail $trail, Sensor $sensor) {
  $trail->parent('home');
  $trail->push('Sensors', route('sensors.index'));
  $trail->push('Sensor Details', route('sensors.show', $sensor));
});
