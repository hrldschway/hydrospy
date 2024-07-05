<?php

use App\Models\Sensor;
use App\Models\User;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;
use Spatie\Permission\Models\Role;

// Home
Breadcrumbs::for('home', function (BreadcrumbTrail $trail) {
  $trail->push('Home', route('dashboard'));
});

// Home > Sensors
Breadcrumbs::for('sensor.index', function (BreadcrumbTrail $trail) {
  $trail->parent('home');
  $trail->push('Sensors', route('sensors.index'));
});

// Home > Sensors > Sensor Details
Breadcrumbs::for('sensor.show', function (BreadcrumbTrail $trail, Sensor $sensor) {
  $trail->parent('home');
  $trail->push('Sensors', route('sensors.index'));
  $trail->push($sensor->type . ' Details', route('sensors.show', $sensor));
});

// Home > User Management
Breadcrumbs::for('user-management.index', function (BreadcrumbTrail $trail) {
  $trail->parent('home');
  $trail->push('User Management', route('user-management.users.index'));
});

// Home > User Management > Users
Breadcrumbs::for('user-management.users.index', function (BreadcrumbTrail $trail) {
  $trail->parent('user-management.index');
  $trail->push('Users', route('user-management.users.index'));
});

// Home > User Management > Users > [User]
Breadcrumbs::for('user-management.users.show', function (BreadcrumbTrail $trail, User $user) {
  $trail->parent('user-management.users.index');
  $trail->push(ucwords($user->name), route('user-management.users.show', $user));
});

// Home > User Management > Roles
Breadcrumbs::for('user-management.roles.index', function (BreadcrumbTrail $trail) {
  $trail->parent('user-management.index');
  $trail->push('Roles', route('user-management.roles.index'));
});

// Home > User Management > Roles > [Role]
Breadcrumbs::for('user-management.roles.show', function (BreadcrumbTrail $trail, Role $role) {
  $trail->parent('user-management.roles.index');
  $trail->push(ucwords($role->name), route('user-management.roles.show', $role));
});

// Home > User Management > Permission
Breadcrumbs::for('user-management.permissions.index', function (BreadcrumbTrail $trail) {
  $trail->parent('user-management.index');
  $trail->push('Permissions', route('user-management.permissions.index'));
});
