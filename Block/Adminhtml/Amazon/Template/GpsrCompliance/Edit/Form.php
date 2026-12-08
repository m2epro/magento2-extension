<?php

declare(strict_types=1);

namespace Ess\M2ePro\Block\Adminhtml\Amazon\Template\GpsrCompliance\Edit;

class Form extends \Ess\M2ePro\Block\Adminhtml\Magento\Form\AbstractForm
{
    protected array $formData;

    private \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance $gpsrComplianceTemplate;
    private \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\BuilderFactory $templateGpsrComplianceBuilderFactory;

    public function __construct(
        \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance $gpsrComplianceTemplate,
        \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\BuilderFactory $templateGpsrComplianceBuilderFactory,
        \Ess\M2ePro\Block\Adminhtml\Magento\Context\Template $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Data\FormFactory $formFactory,
        array $data = []
    ) {
        $this->gpsrComplianceTemplate = $gpsrComplianceTemplate;
        $this->templateGpsrComplianceBuilderFactory = $templateGpsrComplianceBuilderFactory;
        parent::__construct($context, $registry, $formFactory, $data);
    }

    /**
     * @return void
     */
    public function _construct()
    {
        parent::_construct();
        $this->setId('amazonTemplateGpsrComplianceEditForm');
    }

    protected function _prepareForm(): self
    {
        $formData = $this->getFormData();

        $form = $this->_formFactory->create(
            [
                'data' => [
                    'id' => 'edit_form',
                    'method' => 'post',
                    'action' => $this->getUrl('*/*/save'),
                    'enctype' => 'multipart/form-data',
                    'class' => 'admin__scope-old',
                ],
            ]
        );

        $form->addField(
            'help',
            self::HELP_BLOCK,
            [
                'content' => __('Use this policy to configure the GPSR (General Product Safety Regulation) ' .
                    'fields required for your Amazon listings. Select the options available in Amazon, and they ' .
                    'will be applied to all products that use this policy.'),
            ]
        );

        $generalFieldset = $form->addFieldset(
            'magento_block_amazon_template_gpsr_compliance_general',
            [
                'legend' => __('General'),
                'collapsable' => false,
            ]
        );

        $this->addTitleField($generalFieldset, $formData);

        $channelFieldset = $form->addFieldset(
            'magento_block_amazon_template_gpsr_compliance_channel',
            [
                'legend' => __('Channel'),
                'collapsable' => false,
            ]
        );

        $this->addSafetyAttestationField($channelFieldset, $formData);

        $form->setUseContainer(true);
        $this->setForm($form);

        return parent::_prepareForm();
    }

    private function getFormData(): array
    {
        /** @psalm-suppress RedundantPropertyInitializationCheck */
        if (!isset($this->formData)) {
            $tmpFormData = array_merge(
                $this->templateGpsrComplianceBuilderFactory->create()->getDefaultData(),
                $this->gpsrComplianceTemplate->toArray()
            );

            $accountId = $this->getRequest()->getParam('account_id');
            if (!empty($accountId)) {
                $tmpFormData['account_id'] = (int)$accountId;
            }

            $this->formData = $tmpFormData;
        }

        return $this->formData;
    }

    private function addTitleField(
        \Magento\Framework\Data\Form\Element\Fieldset $fieldset,
        array $formData
    ): void {
        $fieldset->addField(
            'title',
            'text',
            [
                'name' => 'title',
                'label' => __('Title'),
                'value' => $formData['title'],
                'class' => 'M2ePro-gpsr-compliance-tpl-title',
                'tooltip' => __('Short meaningful Policy Title for your internal use.'),
                'required' => true,
            ]
        );
    }

    private function addSafetyAttestationField(
        \Magento\Framework\Data\Form\Element\Fieldset $fieldset,
        array $formData
    ): void {
        $fieldset->addField(
            'safety_attestation',
            \Ess\M2ePro\Block\Adminhtml\Magento\Form\Element\Select::class,
            [
                'name' => 'safety_attestation',
                'label' => __('Safety Attestation'),
                'required' => true,
                'values' => [
                    \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance::SAFETY_ATTESTATION_NO => __('No'),
                    \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance::SAFETY_ATTESTATION_YES => __('Yes'),
                ],
                'value' => $formData['safety_attestation'],
                'tooltip' => __("Check 'yes' if your product doesn`t have any warning and safety information, " .
                    "as it can be used safely and as intended without it.")
            ]
        );
    }
}
