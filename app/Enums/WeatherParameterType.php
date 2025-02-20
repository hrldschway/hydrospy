<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static WATER_LEVEL()
 * @method static static RAINFALL()
 * @method static static PRECIPITATION()
 * @method static static WIND_DIRECTION()
 * @method static static WIND_SPEED()
 * @method static static WIND_GUST()
 * @method static static TEMPERATURE()
 * @method static static HUMIDITY()
 * @method static static HEAT_INDEX()
 * @method static static SOLAR_RADIATION()
 * @method static static SOLAR_IRRADIANCE()
 * @method static static UV_INDEX()
 * @method static static SOIL_MOISTURE()
 * @method static static BAROMETRIC_PRESSURE()
 * @method static static SEA_LEVEL_PRESSURE()
 * @method static static VAPOR_PRESSURE()
 * @method static static LIGHTNING_DISTANCE()
 * @method static static LIGHTNING_EVENT_COUNT()
 */
final class WeatherParameterType extends Enum
{
    const WATER_LEVEL           = 'Water Level';
    const RAINFALL              = 'Rainfall';
    const PRECIPITATION         = 'Precipitation';
    const WIND_DIRECTION        = 'Wind Direction';
    const WIND_SPEED            = 'Wind Speed';
    const WIND_GUST             = 'Wind Gust';
    const TEMPERATURE           = 'Temperature';
    const HUMIDITY              = 'Humidity';
    const HEAT_INDEX            = 'Heat Index';
    const SOLAR_RADIATION       = 'Solar Radiation';
    const SOLAR_IRRADIANCE      = 'Solar Irradiance';
    const UV_INDEX              = 'UV Index';
    const SOIL_MOISTURE         = 'Soil Moisture';
    const BAROMETRIC_PRESSURE   = 'Barometric Pressure';
    const SEA_LEVEL_PRESSURE    = 'Sea Level Pressure';
    const VAPOR_PRESSURE        = 'Vapor Pressure';
    const LIGHTNING_DISTANCE    = 'Lightning Distance';
    const LIGHTNING_EVENT_COUNT = 'Lightning Event Count';
}
