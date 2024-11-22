<?php

use App\Models\Lesson;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Lessons
Breadcrumbs::for('trainings.lessons', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Lessons', route('trainings.lessons'));
});

// Home > Lessons > Lesson Details
Breadcrumbs::for('trainings.lessonDetails', function (BreadcrumbTrail $trail, Lesson $lesson) {
    $trail->parent('trainings.courseDetails', $lesson->course);
    $trail->push($lesson->title, route('trainings.lessonDetails', $lesson));
});
