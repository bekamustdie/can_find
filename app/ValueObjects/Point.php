<?php

namespace App\ValueObjects;

use InvalidArgumentException;
use JsonSerializable;

/**
 * A WGS84 coordinate (SRID 4326).
 */
final readonly class Point implements JsonSerializable
{
    public function __construct(
        public float $lat,
        public float $lng,
    ) {
        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            throw new InvalidArgumentException("Invalid coordinates: {$lat}, {$lng}");
        }
    }

    /**
     * EWKT understood by PostGIS, e.g. "SRID=4326;POINT(135.4983 34.7055)".
     * Note: PostGIS expects longitude first.
     */
    public function toEwkt(): string
    {
        return sprintf('SRID=4326;POINT(%.7F %.7F)', $this->lng, $this->lat);
    }

    /**
     * @return array{lat: float, lng: float}
     */
    public function jsonSerialize(): array
    {
        return ['lat' => $this->lat, 'lng' => $this->lng];
    }
}
