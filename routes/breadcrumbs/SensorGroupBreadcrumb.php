<?php

use App\Models\SensorGroup;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Sensor Group
Breadcrumbs::for('sensorGroup.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Sensor Groups', route('sensorGroups.index'));
});

// Home > Sensor Group > Sensor Group Details
Breadcrumbs::for('sensorGroups.show', function (BreadcrumbTrail $trail, SensorGroup $sensorGroup) {
    $trail->parent('home');
    $trail->push('Sensor Groups', route('sensorGroups.index'));
    $trail->push('Sensor Group Details', route('sensorGroups.show', $sensorGroup));
});

// Home > Sensor Group > Sensor Group Details > Sensor Group Dashboard
Breadcrumbs::for('sensorGroups.dashboard', function (BreadcrumbTrail $trail, SensorGroup $sensorGroup) {
    $trail->parent('home');
    $trail->push('Sensor Groups', route('sensorGroups.index'));
    $trail->push('Sensor Group Details', route('sensorGroups.show', $sensorGroup));
    $trail->push('Sensor Group Dashboard', route('sensorGroups.dashboard', $sensorGroup));
});
