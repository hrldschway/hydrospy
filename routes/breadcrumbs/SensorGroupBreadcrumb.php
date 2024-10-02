<?php

use App\Models\SensorGroup;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Sensors
Breadcrumbs::for('sensorGroup.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Sensor Groups', route('sensorGroups.index'));
});

// Home > Sensors > Sensor Details
Breadcrumbs::for('sensorGroups.show', function (BreadcrumbTrail $trail, SensorGroup $sensorGroup) {
    $trail->parent('home');
    $trail->push('Sensor Groups', route('sensorGroups.index'));
    $trail->push('Sensor Group Details', route('sensorGroups.show', $sensorGroup));
});
