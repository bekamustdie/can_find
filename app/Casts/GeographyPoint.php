<?php

namespace App\Casts;

use App\ValueObjects\Point;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * Casts a PostGIS geography(Point, 4326) column to a Point value object.
 *
 * Reading: Postgres returns the column as hex EWKB, which is decoded here.
 * Writing: the value is stored as EWKT text, which Postgres converts to geography.
 *
 * @implements CastsAttributes<Point, Point|array{lat: float, lng: float}>
 */
class GeographyPoint implements CastsAttributes
{
    private const SRID_FLAG = 0x20000000;

    public function get(Model $model, string $key, mixed $value, array $attributes): ?Point
    {
        if ($value === null) {
            return null;
        }

        if (str_starts_with($value, 'SRID=') || str_starts_with($value, 'POINT')) {
            return $this->fromEwkt($value);
        }

        return $this->fromHexEwkb($value);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_array($value)) {
            $value = new Point((float) $value['lat'], (float) $value['lng']);
        }

        if (! $value instanceof Point) {
            throw new InvalidArgumentException("The [{$key}] attribute must be a Point or an array with lat and lng.");
        }

        return $value->toEwkt();
    }

    private function fromHexEwkb(string $hex): Point
    {
        $bin = hex2bin($hex);
        $littleEndian = ord($bin[0]) === 1;

        $type = unpack($littleEndian ? 'V' : 'N', substr($bin, 1, 4))[1];
        $offset = 5 + (($type & self::SRID_FLAG) ? 4 : 0);

        [1 => $lng, 2 => $lat] = unpack($littleEndian ? 'e2' : 'E2', substr($bin, $offset, 16));

        return new Point($lat, $lng);
    }

    private function fromEwkt(string $ewkt): Point
    {
        if (! preg_match('/POINT\s*\(\s*(-?[\d.]+)\s+(-?[\d.]+)\s*\)/i', $ewkt, $m)) {
            throw new InvalidArgumentException("Cannot parse point: {$ewkt}");
        }

        return new Point((float) $m[2], (float) $m[1]);
    }
}
