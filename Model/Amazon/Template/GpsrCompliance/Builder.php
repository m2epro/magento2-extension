<?php

declare(strict_types=1);

namespace Ess\M2ePro\Model\Amazon\Template\GpsrCompliance;

class Builder extends \Ess\M2ePro\Model\ActiveRecord\AbstractBuilder
{
    /** @var \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance */
    protected $model;

    private Repository $templateGpsrComplianceRepository;

    public function __construct(
        Repository $templateGpsrComplianceRepository,
        \Ess\M2ePro\Helper\Factory $helperFactory,
        \Ess\M2ePro\Model\Factory $modelFactory,
        array $data = []
    ) {
        parent::__construct($helperFactory, $modelFactory, $data);
        $this->templateGpsrComplianceRepository = $templateGpsrComplianceRepository;
    }

    public function getDefaultData(): array
    {
        return [
            'title' => '',
            'safety_attestation' => \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance::SAFETY_ATTESTATION_NO,
        ];
    }

    /**
     * @param \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance $model
     * @param array $rawData
     *
     * @return \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function build($model, array $rawData)
    {
        if (empty($rawData)) {
            return $model;
        }

        $this->model = $model;
        $this->rawData = $rawData;

        $preparedData = $this->prepareData();

        if ($this->model->isObjectNew()) {
            $this->create($preparedData);
        } else {
            $this->update($preparedData);
        }

        return $this->model;
    }

    /**
     * @return array
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    protected function prepareData(): array
    {
        $data = [];

        if (isset($this->rawData['title'])) {
            $data['title'] = (string)$this->rawData['title'];
        }

        if (isset($this->rawData['safety_attestation'])) {
            $data['safety_attestation'] = (bool)$this->rawData['safety_attestation'];
        }

        return $data;
    }

    private function create(array $data): void
    {
        $this->model
            ->setTitle($data['title'])
            ->setSafetyAttestation($data['safety_attestation']);

        $this->templateGpsrComplianceRepository->create($this->model);
    }

    private function update(array $data)
    {
        $this->model
            ->setTitle($data['title'])
            ->setSafetyAttestation($data['safety_attestation']);

        $this->templateGpsrComplianceRepository->update($this->model);
    }
}
