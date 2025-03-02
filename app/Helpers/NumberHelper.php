<?php

if (!function_exists('formatWeatherData')) {
  function formatWeatherData(?float $value)
  {
    if (!$value) return 0;
    $formattedValue = number_format($value, 2, '.', '');
    if (strpos($formattedValue, '.00') !== false) {
      return (string) ((int) $value);
    } else {
      return $formattedValue;
    }
  }
}
