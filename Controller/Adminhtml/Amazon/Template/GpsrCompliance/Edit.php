<?php

declare(strict_types=1);

namespace Ess\M2ePro\Controller\Adminhtml\Amazon\Template\GpsrCompliance;

use Ess\M2ePro\Controller\Adminhtml\Amazon\Template;

class Edit extends Template
{
    private \Ess\M2ePro\Model\Amazon\Template\GpsrComplianceFactory $gpsrComplianceFactory;
    private \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\Repository $gpsrComplianceRepository;
    private \Ess\M2ePro\Helper\Data $dataHelper;

    public function __construct(
        \Ess\M2ePro\Model\Amazon\Template\GpsrComplianceFactory $gpsrComplianceFactory,
        \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\Repository $gpsrComplianceRepository,
        \Ess\M2ePro\Helper\Data $dataHelper,
        \Ess\M2ePro\Model\ActiveRecord\Component\Parent\Amazon\Factory $amazonFactory,
        \Ess\M2ePro\Controller\Adminhtml\Context $context
    ) {
        parent::__construct($amazonFactory, $context);
        $this->gpsrComplianceFactory = $gpsrComplianceFactory;
        $this->gpsrComplianceRepository = $gpsrComplianceRepository;
        $this->dataHelper = $dataHelper;
    }

    public function execute()
    {
        try {
            $template = $this->findOrCreateTemplate();
        } catch (\Ess\M2ePro\Model\Exception\Logic $exception) {
            $this->messageManager->addError($exception->getMessage());

            return $this->_redirect('*/amazon_template/index');
        }

        $this->getResultPage()->getConfig()->getTitle()->prepend(__('Policies'));
        $this->getResultPage()->getConfig()->getTitle()->prepend(__('GPSR Compliance Policies'));
        $this->getResultPage()->getConfig()->getTitle()->prepend($this->getPageTitle($template));

        $this->setPageHelpLink('amazon-gpsr-compliance-policy');

        $this->addContent(
            $this
                ->getLayout()
                ->createBlock(
                    \Ess\M2ePro\Block\Adminhtml\Amazon\Template\GpsrCompliance\Edit::class,
                    '',
                    ['gpsrComplianceTemplate' => $template]
                )
        );

        return $this->getResultPage();
    }

    private function findOrCreateTemplate(): \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance
    {
        $templateId = (int)$this->getRequest()->getParam('id');
        if ($templateId === 0) {
            return $this->gpsrComplianceFactory->create();
        }

        $template = $this->gpsrComplianceRepository->find($templateId);
        if ($template === null) {
            throw new \Ess\M2ePro\Model\Exception\Logic((string)__('Policy does not exist'));
        }

        return $template;
    }

    private function getPageTitle(\Ess\M2ePro\Model\Amazon\Template\GpsrCompliance $template): string
    {
        if ($template->isObjectNew()) {
            return (string)__("Add GPSR Compliance Policy");
        }

        return (string)__('Edit GPSR Compliance Policy "%policy_title"', [
            'policy_title' => $this->dataHelper->escapeHtml($template->getTitle())
        ]);
    }
}
