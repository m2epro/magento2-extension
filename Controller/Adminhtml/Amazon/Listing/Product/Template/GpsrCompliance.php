<?php

declare(strict_types=1);

namespace Ess\M2ePro\Controller\Adminhtml\Amazon\Listing\Product\Template;

abstract class GpsrCompliance extends \Ess\M2ePro\Controller\Adminhtml\Amazon\Listing\Product\Template
{
    /**
     * @return int[]
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    protected function getProductIdsFromRequest(): array
    {
        $productsIds = $this->getRequest()->getParam('products_ids');

        if (empty($productsIds)) {
            throw new \Ess\M2ePro\Model\Exception\Logic(
                (string)__('You should provide correct parameters.')
            );
        }

        if (!is_array($productsIds)) {
            $productsIds = explode(',', $productsIds);
        }

        return array_map(
            fn($productId) => (int)$productId,
            $productsIds
        );
    }
}
