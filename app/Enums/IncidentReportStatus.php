<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static IN_PROGRESS()
 * @method static static ACCEPTED()
 * @method static static REJECTED()
 */
final class IncidentReportStatus extends Enum
{
    const IN_PROGRESS       =       'In Progress';
    const ACCEPTED          =       'Accepted';
    const REJECTED          =       'Rejected';
}
