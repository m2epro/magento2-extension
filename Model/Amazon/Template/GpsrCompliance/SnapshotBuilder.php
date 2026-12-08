<?php

declare(strict_types=1);

namespace Ess\M2ePro\Model\Amazon\Template\GpsrCompliance;

use Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance as GpsrComplianceResource;

/**
 * @method \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance getModel()
 */
class SnapshotBuilder extends \Ess\M2ePro\Model\ActiveRecord\SnapshotBuilder
{
    public function getSnapshot(): array
    {
        $model = $this->getModel();

        if ($model->isObjectNew()) {
            return [];
        }

        return [
            GpsrComplianceResource::COLUMN_SAFETY_ATTESTATION => $model->getSafetyAttestation() ? 'Y' : 'N',
        ];
    }
}
