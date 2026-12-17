<?php

namespace App\Domain\Services;

use App\Models\Service as ServiceModel;

// Factory: mengubah model Eloquent menjadi domain service yang tepat.
class LaundryServiceFactory
{
    public static function make(ServiceModel $service): LaundryService
    {
        $args = [
            $service->id,
            $service->name,
            (float) $service->price,
            $service->unit ?? 'pcs',
        ];

        return $service->type === ServiceModel::TYPE_KILOAN
            ? new KiloanService(...$args)
            : new SatuanService(...$args);
    }
}
