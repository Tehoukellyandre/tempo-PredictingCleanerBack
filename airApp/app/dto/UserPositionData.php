<?php

namespace App\DTO;


use Illuminate\Http\Request;

class UserPositionData 
{
    public ?float $latitude;
    public ?float $longitude;
    public ?float $accuracy;
    public ?float $altitude;
    public ?float $altitudeAccuracy;
    public ?float $heading;
    public ?float $speed;
    public ?int $timestamp;

    public function __construct(
        ?float $latitude = null,
        ?float $longitude = null,
        ?float $accuracy = null,
        ?float $altitude = null,
        ?float $altitudeAccuracy = null,
        ?float $heading = null,
        ?float $speed = null,
        ?int $timestamp = null
    ) {
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->accuracy = $accuracy;
        $this->altitude = $altitude;
        $this->altitudeAccuracy = $altitudeAccuracy;
        $this->heading = $heading;
        $this->speed = $speed;
        $this->timestamp = $timestamp;
    }
}

