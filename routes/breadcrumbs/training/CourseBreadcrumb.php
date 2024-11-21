<?php

use App\Models\Course;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Courses
Breadcrumbs::for('trainings.courses', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Courses', route('trainings.courses'));
});

Breadcrumbs::for('trainings.courseDetails', function (BreadcrumbTrail $trail, Course $course) {
    $trail->parent('home');
    $trail->push('Courses', route('trainings.courses'));
    $trail->push($course->title, route('trainings.courseDetails', compact('course')));
});
