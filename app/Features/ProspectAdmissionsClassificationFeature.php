<?php

namespace App\Features;

use App\Support\AbstractFeatureFlag;

class ProspectAdmissionsClassificationFeature extends AbstractFeatureFlag
{
    public function resolve(mixed $scope): mixed
    {
        return false;
    }
}
