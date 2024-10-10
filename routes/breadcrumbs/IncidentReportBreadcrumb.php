<?php

use App\Models\IncidentReport;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Home > Incident Report
Breadcrumbs::for('incident-reports.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Incident Reports', route('incident-reports.index'));
});

// Home > Report Type
Breadcrumbs::for('incident-reports.reportTypes', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Report Types', route('incident-reports.reportTypes'));
});

// Home > Incident Report > Incident Report Details
Breadcrumbs::for('incident-reports.show', function (BreadcrumbTrail $trail, IncidentReport $incidentReport) {
    $trail->parent('home');
    $trail->push('Incident Reports', route('incident-reports.index'));
    $trail->push('Incident Report Details', route('incident-reports.show', $incidentReport));
});
