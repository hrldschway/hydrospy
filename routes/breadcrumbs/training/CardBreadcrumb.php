<?php

use App\Models\Card;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home >   
Breadcrumbs::for('trainings.cards', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Cards', route('trainings.cards'));
});

// Home > Cards > Card Details
Breadcrumbs::for('trainings.cardDetails', function (BreadcrumbTrail $trail, Card $card) {
    $trail->parent('trainings.lessonDetails', $card->lesson);
    $trail->push($card->title, route('trainings.cardDetails', $card));
});
