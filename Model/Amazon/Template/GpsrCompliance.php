<?php

declare(strict_types=1);

namespace Ess\M2ePro\Model\Amazon\Template;

use Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance as GpsrComplianceResource;

class GpsrCompliance extends \Ess\M2ePro\Model\ActiveRecord\Component\AbstractModel
{
    public const SAFETY_ATTESTATION_NO = 0;
    public const SAFETY_ATTESTATION_YES = 1;

    public function _construct()
    {
        parent::_construct();
        $this->_init(GpsrComplianceResource::class);
    }

    public function getId(): ?int
    {
        $id = parent::getId();
        if (empty($id)) {
            return null;
        }

        return (int)$id;
    }

    public function setTitle(string $title): self
    {
        $this->setData(GpsrComplianceResource::COLUMN_TITLE, $title);

        return $this;
    }

    public function getTitle(): string
    {
        return (string)$this->getData(GpsrComplianceResource::COLUMN_TITLE);
    }

    public function setSafetyAttestation(bool $status): self
    {
        $this->setData(GpsrComplianceResource::COLUMN_SAFETY_ATTESTATION, $status);

        return $this;
    }

    public function getSafetyAttestation(): bool
    {
        return (bool)$this->getData(GpsrComplianceResource::COLUMN_SAFETY_ATTESTATION);
    }
}
