<?php

declare(strict_types=1);

namespace Ess\M2ePro\Model\Amazon\Template\GpsrCompliance;

class Repository
{
    private \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance\CollectionFactory $collectionFactory;
    private \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance $resource;

    public function __construct(
        \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance\CollectionFactory $collectionFactory,
        \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance $resource
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->resource = $resource;
    }

    public function get(int $id): \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance
    {
        $result = $this->find($id);
        if ($result === null) {
            throw new \Ess\M2ePro\Model\Exception\EntityNotFound(
                "Not found GPSR Compliance Policy with ID $id."
            );
        }

        return $result;
    }

    public function find(int $id): ?\Ess\M2ePro\Model\Amazon\Template\GpsrCompliance
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter(
            \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::COLUMN_ID,
            ['eq' => $id]
        );

        $result = $collection->getFirstItem();
        if ($result->isObjectNew()) {
            return null;
        }

        return $result;
    }

    /**
     * @param int[] $ids
     *
     * @return \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance[]
     */
    public function getByIds(array $ids): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter(
            \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::COLUMN_ID,
            ['in' => $ids]
        );

        return array_values($collection->getItems());
    }

    // ----------------------------------------

    public function create(\Ess\M2ePro\Model\Amazon\Template\GpsrCompliance $template)
    {
        $template->isObjectCreatingState(true);
        $this->resource->save($template);
    }

    public function update(\Ess\M2ePro\Model\Amazon\Template\GpsrCompliance $template)
    {
        $this->resource->save($template);
    }

    public function delete(\Ess\M2ePro\Model\Amazon\Template\GpsrCompliance $template)
    {
        $this->resource->delete($template);
    }

    public function getAll(): array
    {
        $collection = $this->collectionFactory->create();

        return array_values($collection->getItems());
    }
}
