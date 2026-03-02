<?php
namespace App\Helpers;

class Helper
{
    public static function formatNumber(float $number): string
    {
        return number_format($number, 0, ',', ' ');
    }

    public static function daysToYMD($days): string
    {
        $daysInMonth = 30; // Условное значение
        $daysInYear = 365.25;
        $years = floor($days / $daysInYear);
        $months = floor(($days % $daysInYear) / $daysInMonth);
        $remaingDays = floor(($days % $daysInYear) % $daysInMonth);
        $res =
            (!empty($years) ? self::declension($years, ['год', 'года', 'лет']) : '') .
            (!empty($months) ? ' ' . self::declension($months, ['месяц', 'месяца', 'месяцев']) : '') .
            (!empty($remaingDays) ? ' ' . self::declension($remaingDays, ['день', 'дня', 'дней']) : '');
        return trim($res);
    }

    public static function hoursToYMDHM($hours): string
    {
        $hoursInDay = 24;
        $minInHour = 60;
        $days = floor($hours / $hoursInDay);
        $remaingHours = $hours % $hoursInDay;
        $minutes = ($hours * $minInHour) % $minInHour;
        $ymd = self::daysToYMD($days);
        $res =
            (!empty($ymd) ? $ymd : '') .
            (!empty($remaingHours) ? ' ' . self::declension($remaingHours, ['час', 'часа', 'часов']) : '') . 
            (!empty($minutes) ? ' ' . self::declension($minutes, ['минута', 'минуты', 'минут']) : '');
        return trim($res);
    }

    public static function tempNumber(float $number): string 
    {
        $res = $number;
        if ($number > 0) {
            $res = "+$number";
        }
        $res .= ' °C';
        return $res;
    }

    public static function wordNumber(float $number): float|string
    {
        $numberLength = strlen((string) floor($number));
        $digit = floor(($numberLength - 1) / 3) * 3;
        $numberDigits = self::numberDigits();
        if (empty($numberDigits[$digit])) {
            return $number;
        }
        $cutNumber = round($number / 10 ** $digit, 2);
        return self::declension($cutNumber, $numberDigits[$digit]);
    }

    public static function numberDigits(): array
    {
        return [
            3 => ['тысяча', 'тысячи', 'тысяч'],
            6 => ['миллион', 'миллиона', 'миллионов'],
            9 => ['миллиард', 'миллиарда', 'миллиардов'],
            12 => ['триллион', 'триллиона', 'триллионов'],
            15 => ['квадриллион', 'квадриллиона', 'квадриллионов'],
        ];
    }

    public static function declension(float $number, array $expr, $onlyword = false): float|string
    {
        if (empty($expr[1])) {
            return $number;
        }
        if (empty($expr[2])) {
            $expr[2] = $expr[1];
        }
        // $intNumber = floor($number);
        $i = $number % 100;
        if ($onlyword) {
            $number = '';
        }
        if ($i >= 5 && $i <= 20) {
            $res = $expr[2];
        } else {
            $i %= 10;
            if ($i == 1) {
                $res = $expr[0];
            } elseif ($i >= 2 && $i <= 4) {
                $res = $expr[1];
            } else {
                $res = $expr[2];
            }
        }
        $res = $number . ' ' . $res;
        return $res;
    }
    

    public static function formatDate(string $date): string
    {
        $timestamp = strtotime($date);
        $day = date('j', $timestamp);
        $rusMonths = self::monthFullDecl1();
        $month = mb_strtolower($rusMonths[date('n', $timestamp)]);
        $year = date('Y', $timestamp);
        return "$day $month $year";
    }

    public static function monthFullDecl1(): array
    {
        return [
            1 => 'Января',
            'Февраля',
            'Марта',
            'Апреля',
            'Мая',
            'Июня',
            'Июля',
            'Августа',
            'Сентября',
            'Октября',
            'Ноября',
            'Декабря',
        ];
    }

    public static function compareEarthDiameter(float $diameter): bool|string
    {
        $earthDiameter = 12756;
        if ($diameter > $earthDiameter) {
            $diff = round(($diameter / $earthDiameter), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' больше Земли)' : '(примерно равен Земле)';
        }
        if ($diameter < $earthDiameter) {
            $diff = round(($earthDiameter / $diameter), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' меньше Земли)' : '(примерно равен Земле)';
        }
        return '';
    }

    public static function compareMoonDiameter(float $diameter): bool|string
    {
        $moonDiameter = 3475;
        if ($diameter > $moonDiameter) {
            $diff = round(($diameter / $moonDiameter), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' больше Луны)' : '(примерно равен Луне)';
        }
        if ($diameter < $moonDiameter) {
            $diff = round(($moonDiameter / $diameter), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' меньше Луны)' : '(примерно равен Луне)';
        }
        return '';
    }

    public static function compareEarthDistSun(float $dist): bool|string
    {
        $earthDist = 149600000;
        if ($dist > $earthDist) {
            $diff = round(($dist / $earthDist), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' дальше, чем Земля)' : '';
        }
        if ($dist < $earthDist) {
            $diff = round(($earthDist / $dist), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' ближе, чем Земля)' : '';
        }
        return '';
    }

    public static function compareEarthMass(float $mass): bool|string
    {
        $earthMass = 5972600;
        if ($mass > $earthMass) {
            $diff = round(($mass / $earthMass), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' тяжелее Земли)' : '(примерно равна Земле)';
        }
        if ($mass < $earthMass) {
            $diff = round(($earthMass / $mass), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' меньше Земли)' : '(примерно равна Земле)';
        }
        return '';
    }

    public static function compareMoonMass(float $mass): bool|string
    {
        $moonMass = 73477000;
        if ($mass > $moonMass) {
            $diff = round(($mass / $moonMass), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' тяжелее Луны)' : '(примерно равна Луне)';
        }
        if ($mass < $moonMass) {
            $diff = round(($moonMass / $mass), 1);
            return $diff != 1 ? '(в ' . self::declension($diff, ['раз', 'раза', 'раз']) . ' меньше Луны)' : '(примерно равна Луне)';
        }
        return '';
    }
}