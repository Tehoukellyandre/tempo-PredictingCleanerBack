<?php 
namespace App\Helpers  ;



class Utils 
{
    
        public static function  interpretAqi($aqi)
    {
        // OpenWeather: 1=Good,2=Fair,3=Moderate,4=Poor,5=Very Poor
        return match($aqi) {
            1 => 'Bon',
            2 => 'Modéré',
            3 => 'Mauvais',
            4 => 'Très Mauvais',
            5 => 'Dangereux',
            default => 'Inconnu',
        };
    }


}