<?php

declare(strict_types=1);

namespace Ess\M2ePro\Model\Amazon\Template\GpsrCompliance;

class Diff extends \Ess\M2ePro\Model\ActiveRecord\Diff
{
    public function isDifferent(): bool
    {
        return $this->isDetailsDifferent();
    }

    public function isDetailsDifferent(): bool
    {
        $keys = [
            \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::COLUMN_SAFETY_ATTESTATION,
        ];

        return $this->isSettingsDifferent($keys);
    }
}
