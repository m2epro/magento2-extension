<?php

declare(strict_types=1);

namespace Ess\M2ePro\Controller\Adminhtml\Amazon\Listing\Product\Template\GpsrCompliance;

class ViewGrid extends \Ess\M2ePro\Controller\Adminhtml\Amazon\Listing\Product\Template\GpsrCompliance
{
    public function execute()
    {
        try {
            $productsIds = $this->getProductIdsFromRequest();
        } catch (\Ess\M2ePro\Model\Exception\Logic $exception) {
            $this->setAjaxContent($exception->getMessage(), false);

            return $this->getResult();
        }

        $grid = $this
            ->getLayout()
            ->createBlock(
                \Ess\M2ePro\Block\Adminhtml\Amazon\Listing\Product\Template\GpsrCompliance\Grid::class,
                '',
                ['productIds' => $productsIds]
            );

        $this->setAjaxContent($grid);

        return $this->getResult();
    }
}
