<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static POLICE_STATION()
 * @method static static HOSPITAL()
 * @method static static FIRE_STATION()
 * @method static static CLINIC()
 * @method static static MUNICIPALITY()
 * @method static static MDRRMO()
 */
final class AgencyType extends Enum
{
    const POLICE_STATION    =   'Police Station';
    const HOSPITAL          =   'Hospital';
    const FIRE_STATION      =   'Fire Station';
    const CLINIC            =   'Clinic';
    const MUNICIPALITY      =   'Municipality';
    const MDRRMO            =   'MDRRMO';
}
