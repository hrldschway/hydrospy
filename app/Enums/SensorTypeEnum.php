<?php

declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static FLOOD_EARLY_WARNING_SYSTEM()
 * @method static static AUTOMATED_WEATHER_STATION()
 * @method static static STORM_SURGE_EARLY_WARNING_SYSTEM()
 * @method static static LANDSLIDE_EARLY_WARNING_SYSTEM()
 */
final class SensorTypeEnum extends Enum
{
  const FLOOD_EARLY_WARNING_SYSTEM = 'Flood Early Warning System';
  const AUTOMATED_WEATHER_STATION = 'Automated Weather Station';
  const STORM_SURGE_EARLY_WARNING_SYSTEM = 'Storm Surge Early Warning System';
  const LANDSLIDE_EARLY_WARNING_SYSTEM = 'Landslide Early Warning System';
  const AUTOMATED_RAINFALL_MONITORING_SYSTEM = 'Automated Rainfall Monitoring System';
}
