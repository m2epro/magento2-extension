<?php

declare(strict_types=1);

namespace Ess\M2ePro\Controller\Adminhtml\Amazon\Listing\Product\Template\GpsrCompliance;

class Assign extends \Ess\M2ePro\Controller\Adminhtml\Amazon\Listing\Product\Template\GpsrCompliance
{
    private \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\SetForProducts $setGpsrComplianceTemplateForProducts;

    public function __construct(
        \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\SetForProducts $setGpsrComplianceTemplateForProducts,
        \Ess\M2ePro\Model\ActiveRecord\Component\Parent\Amazon\Factory $amazonFactory,
        \Ess\M2ePro\Controller\Adminhtml\Context $context
    ) {
        parent::__construct($amazonFactory, $context);
        $this->setGpsrComplianceTemplateForProducts = $setGpsrComplianceTemplateForProducts;
    }

    public function execute()
    {
        try {
            $productsIds = $this->getProductIdsFromRequest();
            $templateId = $this->getTemplateIdFromRequest();
        } catch (\Ess\M2ePro\Model\Exception\Logic $exception) {
            $this->setAjaxContent($exception->getMessage(), false);

            return $this->getResult();
        }

        $messages = [];
        $productsIdsLocked = $this->filterLockedProducts($productsIds);

        if (count($productsIdsLocked) < count($productsIds)) {
            $messages[] = [
                'type' => 'warning',
                'text' => __('GPSR Compliance Policy cannot be assigned to some ' .
                    'Products because the Products are in Action'),
            ];
        }

        if (!empty($productsIdsLocked)) {
            $messages[] = [
                'type' => 'success',
                'text' => __('GPSR Compliance Policy was assigned.'),
            ];

            $this->setGpsrComplianceTemplateForProducts->execute($productsIdsLocked, $templateId);
            $this->runProcessorForParents($productsIdsLocked);
        }

        $this->setJsonContent(['messages' => $messages]);

        return $this->getResult();
    }

    private function getTemplateIdFromRequest(): int
    {
        $templateId = $this->getRequest()->getParam('template_id');
        if (empty($templateId)) {
            throw new \Ess\M2ePro\Model\Exception\Logic((string)__('Template id cannot be empty.'));
        }

        return (int)$templateId;
    }
}
