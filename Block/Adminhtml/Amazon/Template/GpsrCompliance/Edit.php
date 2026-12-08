<?php

declare(strict_types=1);

namespace Ess\M2ePro\Block\Adminhtml\Amazon\Template\GpsrCompliance;

class Edit extends \Ess\M2ePro\Block\Adminhtml\Amazon\Template\Edit
{
    private \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance $gpsrComplianceTemplate;
    private \Ess\M2ePro\Helper\Url $urlHelper;

    public function __construct(
        \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance $gpsrComplianceTemplate,
        \Ess\M2ePro\Helper\Url $urlHelper,
        \Ess\M2ePro\Block\Adminhtml\Magento\Context\Widget $context,
        \Ess\M2ePro\Helper\Data $dataHelper,
        \Ess\M2ePro\Helper\Data\GlobalData $globalDataHelper,
        array $data = []
    ) {
        $this->urlHelper = $urlHelper;
        $this->gpsrComplianceTemplate = $gpsrComplianceTemplate;
        parent::__construct($context, $dataHelper, $globalDataHelper, $data);
    }

    public function _construct()
    {
        parent::_construct();

        // Initialization block
        // ---------------------------------------
        $this->setId('amazonTemplateGpsrComplianceEdit');
        $this->_mode = 'edit';
        // ---------------------------------------

        // Set buttons actions
        // ---------------------------------------
        $this->removeButton('back');
        $this->removeButton('reset');
        $this->removeButton('delete');
        $this->removeButton('add');
        $this->removeButton('save');
        $this->removeButton('edit');
        // ---------------------------------------

        // ---------------------------------------
        $this->addButton('back', [
            'label' => __('Back'),
            'onclick' => sprintf(
                'AmazonTemplateGpsrComplianceObj.backClick("%s")',
                $this->urlHelper->getBackUrl('list')
            ),
            'class' => 'back',
        ]);
        // ---------------------------------------

        $isSaveAndClose = (bool)$this->getRequest()->getParam('close_on_save', false);

        if (
            !$isSaveAndClose
            && !$this->gpsrComplianceTemplate->isObjectNew()
        ) {
            // ---------------------------------------
            $this->addButton('duplicate', [
                'label' => __('Duplicate'),
                'onclick' => 'AmazonTemplateGpsrComplianceObj.duplicateClick("amazon-template-gpsr_compliance")',
                'class' => 'action-primary M2ePro_duplicate_button',
            ]);
            // ---------------------------------------

            // ---------------------------------------
            $this->addButton('delete', [
                'label' => __('Delete'),
                'onclick' => 'AmazonTemplateGpsrComplianceObj.deleteClick()',
                'class' => 'action-primary delete M2ePro_delete_button',
            ]);
            // ---------------------------------------
        }

        // ---------------------------------------

        $saveAndCloseOnclick = sprintf(
            "AmazonTemplateGpsrComplianceObj.saveAndCloseClick('%s', '%s')",
            $this->getSaveConfirmationText(),
            \Ess\M2ePro\Block\Adminhtml\Amazon\Template\Grid::TEMPLATE_GPSR_COMPLIANCE
        );

        $saveAndEditOnclick = sprintf(
            "AmazonTemplateGpsrComplianceObj.saveAndEditClick('', undefined, '%s', '%s')",
            $this->getSaveConfirmationText(),
            \Ess\M2ePro\Block\Adminhtml\Amazon\Template\Grid::TEMPLATE_GPSR_COMPLIANCE
        );

        $saveAndBackOnClick = sprintf(
            "AmazonTemplateGpsrComplianceObj.saveClick('%s', '%s')",
            $this->getSaveConfirmationText(),
            \Ess\M2ePro\Block\Adminhtml\Amazon\Template\Grid::TEMPLATE_GPSR_COMPLIANCE
        );
        if ($isSaveAndClose) {
            $saveButtons = [
                'id' => 'save_and_close',
                'label' => __('Save And Close'),
                'class' => 'add',
                'button_class' => '',
                'onclick' => $saveAndCloseOnclick,
                'class_name' => \Ess\M2ePro\Block\Adminhtml\Magento\Button\SplitButton::class,
                'options' => [
                    'save' => [
                        'label' => __('Save And Continue Edit'),
                        'onclick' => $saveAndEditOnclick,
                    ],
                ],
            ];
            $this->removeButton('back');
        } else {
            $saveButtons = [
                'id' => 'save_and_continue',
                'label' => __('Save And Continue Edit'),
                'class' => 'add',
                'onclick' => $saveAndEditOnclick,
                'class_name' => \Ess\M2ePro\Block\Adminhtml\Magento\Button\SplitButton::class,
                'options' => [
                    'save' => [
                        'label' => __('Save And Back'),
                        'onclick' => $saveAndBackOnClick,
                    ],
                ],
            ];
        }
        // ---------------------------------------

        $this->addButton('save_buttons', $saveButtons);

        $this->css->addFile('amazon/template.css');
        // ---------------------------------------
    }

    protected function _prepareLayout()
    {
        $this->jsUrl->addUrls(
            [
                'formSubmit' => $this->getUrl(
                    '*/amazon_template_gpsrCompliance/save',
                    [
                        '_current' => $this->getRequest()->getParam('id'),
                        'close_on_save' => $this->getRequest()->getParam('close_on_save'),
                    ]
                ),
                'formSubmitNew' => $this->getUrl('*/amazon_template_gpsrCompliance/save'),
                'deleteAction' => $this->getUrl(
                    '*/amazon_template_gpsrCompliance/delete',
                    [
                        'id' => $this->getRequest()->getParam('id'),
                        'close_on_save' => $this->getRequest()->getParam('close_on_save'),
                    ]
                ),
            ]
        );

        $this->js->add(
            <<<JS
require(['M2ePro/Amazon/Template/GpsrCompliance'], function() {
    window.AmazonTemplateGpsrComplianceObj = new AmazonTemplateGpsrCompliance({
        "currentId": "{$this->getRequest()->getParam('id', '')}",
    });
});
JS
        );

        $formBlock = $this
            ->getLayout()
            ->createBlock(
                \Ess\M2ePro\Block\Adminhtml\Amazon\Template\GpsrCompliance\Edit\Form::class,
                '',
                ['gpsrComplianceTemplate' => $this->gpsrComplianceTemplate]
            );

        $this->setChild('form', $formBlock);

        return parent::_prepareLayout();
    }
}
