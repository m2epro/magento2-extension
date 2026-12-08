<?php

declare(strict_types=1);

namespace Ess\M2ePro\Controller\Adminhtml\Amazon\Listing\Product\Template\GpsrCompliance;

class ViewPopup extends \Ess\M2ePro\Controller\Adminhtml\Amazon\Listing\Product\Template\GpsrCompliance
{
    public function execute()
    {
        try {
            $productsIds = $this->getProductIdsFromRequest();
        } catch (\Ess\M2ePro\Model\Exception\Logic $exception) {
            $this->setAjaxContent($exception->getMessage(), false);

            return $this->getResult();
        }

        $messages = [];
        $productsIdsLocked = $this->filterLockedProducts($productsIds);

        if (count($productsIdsLocked) < count($productsIds)) {
            $messages[] = [
                'type' => 'warning',
                'text' => __('The GPSR Compliance Policy was not assigned because ' .
                    'the Products have In Action Status.'),
            ];
        }

        if (empty($productsIdsLocked)) {
            $this->setJsonContent([
                'messages' => $messages,
            ]);

            return $this->getResult();
        }

        $mainBlock = $this
            ->getLayout()
            ->createBlock(\Ess\M2ePro\Block\Adminhtml\Amazon\Listing\Product\Template\GpsrCompliance::class);

        if (!empty($messages)) {
            $mainBlock->setMessages($messages);
        }

        $this->setJsonContent([
            'html' => $mainBlock->toHtml(),
            'messages' => $messages,
            'products_ids' => implode(',', $productsIdsLocked),
        ]);

        return $this->getResult();
    }
}
