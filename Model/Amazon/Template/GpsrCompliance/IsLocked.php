<?php

declare(strict_types=1);

namespace Ess\M2ePro\Model\Amazon\Template\GpsrCompliance;

class IsLocked
{
    private \Ess\M2ePro\Model\ResourceModel\Amazon\Listing\CollectionFactory $listingCollectionFactory;
    private \Ess\M2ePro\Model\ResourceModel\Amazon\Listing\Product\CollectionFactory $listingProductCollectionFactory;

    public function __construct(
        \Ess\M2ePro\Model\ResourceModel\Amazon\Listing\CollectionFactory $listingCollectionFactory,
        \Ess\M2ePro\Model\ResourceModel\Amazon\Listing\Product\CollectionFactory $listingProductCollectionFactory
    ) {
        $this->listingCollectionFactory = $listingCollectionFactory;
        $this->listingProductCollectionFactory = $listingProductCollectionFactory;
    }

    public function execute(int $templateId): bool
    {
        $listingCollection = $this->listingCollectionFactory->create();
        $listingCollection->addFieldToFilter(
            \Ess\M2ePro\Model\ResourceModel\Amazon\Listing::COLUMN_TEMPLATE_GPSR_COMPLIANCE_ID,
            ['eq' => $templateId]
        );

        if ($listingCollection->getSize() > 0) {
            return true;
        }

        $listingProductCollection = $this->listingProductCollectionFactory->create();
        $listingProductCollection->addFieldToFilter(
            \Ess\M2ePro\Model\ResourceModel\Amazon\Listing\Product::COLUMN_TEMPLATE_GPSR_COMPLIANCE_ID,
            ['eq' => $templateId]
        );

        if ($listingProductCollection->getSize() > 0) {
            return true;
        }

        return false;
    }
}
