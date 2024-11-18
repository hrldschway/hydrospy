<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static INCIDENT_REPORT()
 * @method static static WEATHER_REPORT()
 */
final class ReportType extends Enum
{
    const INCIDENT_REPORT   =   'Incident Report';
    const WEATHER_REPORT    = 'Weather Report';
}
