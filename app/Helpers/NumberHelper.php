<?php

if (!function_exists('formatWeatherData')) {
  function formatWeatherData(?float $value)
  {
    $formattedValue = number_format($value ?? 0, 2, '.', '');
    if (strpos($formattedValue, '.00') !== false) {
      return (string) ((int) $value);
    } else {
      return $formattedValue;
    }
  }
}
