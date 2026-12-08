<?php

declare(strict_types=1);

namespace Ess\M2ePro\Block\Adminhtml\Amazon\Listing\Product\Template\GpsrCompliance;

class Grid extends \Ess\M2ePro\Block\Adminhtml\Magento\Grid\AbstractGrid
{
    private array $productIds;
    private \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance\CollectionFactory $gpsrComplianceCollectionFactory;

    public function __construct(
        array $productIds,
        \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance\CollectionFactory $gpsrComplianceCollectionFactory,
        \Ess\M2ePro\Block\Adminhtml\Magento\Context\Template $context,
        \Magento\Backend\Helper\Data $backendHelper,
        array $data = []
    ) {
        $this->productIds = $productIds;
        $this->gpsrComplianceCollectionFactory = $gpsrComplianceCollectionFactory;
        parent::__construct($context, $backendHelper, $data);
    }

    public function _construct()
    {
        parent::_construct();

        $this->setId('amazonTemplateGpsrComplianceGrid');

        // Set default values
        // ---------------------------------------
        $this->setFilterVisibility(true);
        $this->setDefaultSort('title');
        $this->setDefaultDir('ASC');
        $this->setSaveParametersInSession(false);
        $this->setUseAjax(true);
        // ---------------------------------------
    }

    public function getProductIds(): array
    {
        return $this->productIds;
    }

    protected function _prepareCollection()
    {
        $this->setNoTemplatesText();

        $collection = $this->gpsrComplianceCollectionFactory->create();

        $this->setCollection($collection);

        return parent::_prepareCollection();
    }

    protected function _prepareColumns(): void
    {
        $this->addColumn('title', [
            'header' => __('Title'),
            'align' => 'left',
            'type' => 'text',
            'index' => 'title',
            'filter_index' => 'title',
            'escape' => false,
            'sortable' => true,
            'frame_callback' => [$this, 'callbackColumnTitle'],
        ]);

        $this->addColumn('action', [
            'header' => __('Action'),
            'align' => 'left',
            'type' => 'number',
            'index' => 'id',
            'filter' => false,
            'sortable' => false,
            'frame_callback' => [$this, 'callbackColumnAction'],
        ]);
    }

    /**
     * @return \Ess\M2ePro\Block\Adminhtml\Amazon\Listing\Product\Template\Shipping\Grid
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    protected function _prepareLayout(): self
    {
        $this->setChild(
            'refresh_button',
            $this->getLayout()->createBlock(\Ess\M2ePro\Block\Adminhtml\Magento\Button::class)
                 ->setData([
                     'id' => 'shipping_template_refresh_btn',
                     'label' => __('Refresh'),
                     'class' => 'action primary',
                     'onclick' => "ListingGridObj.templateShippingHandler.loadGrid()",
                 ])
        );

        return parent::_prepareLayout();
    }

    /**
     * @return string
     */
    public function getRefreshButtonHtml(): string
    {
        return $this->getChildHtml('refresh_button');
    }

    /**
     * @return string
     */
    public function getMainButtonsHtml(): string
    {
        return $this->getRefreshButtonHtml() . parent::getMainButtonsHtml();
    }

    public function callbackColumnTitle($value, $row, $column, $isExport): string
    {
        return sprintf(
            '<a target="_blank" href="%s">%s</a>',
            $this->getUrl('*/amazon_template_gpsrCompliance/edit', [
                'id' => $row->getData('id'),
                'close_on_save' => true,
            ]),
            $this->_escaper->escapeHtml($value)
        );
    }

    public function callbackColumnAction($value, $row, $column, $isExport): string
    {
        return sprintf(
            '<a href="javascript:void(0)" class="assign-gpsr_compliance-template" templateId="%s">%s</a>',
            $value,
            __('Assign')
        );
    }

    protected function _toHtml(): string
    {
        $this->js->add(
            <<<JS
ListingGridObj.templateGpsrComplianceHandler.newTemplateUrl='{$this->getNewTemplateUrl()}';
JS
        );

        return parent::_toHtml();
    }

    public function getGridUrl(): string
    {
        return $this->getUrl('*/*/viewGrid', [
            '_current' => true,
            'products_ids' => implode(',', $this->getProductIds()),
        ]);
    }

    public function getRowUrl($item): bool
    {
        return false;
    }

    protected function setNoTemplatesText(): void
    {
        $message = sprintf(
            '<p>%s <a href="javascript:void(0);" class="new-gpsr-compliance-template">%s</a></p>',
            __('GPSR Compliance Policies are not found.'),
            __('Create New GPSR Compliance Policy.')
        );

        $this->setEmptyText($message);
    }

    protected function getNewTemplateUrl(): string
    {
        return $this->getUrl('*/amazon_template_gpsrCompliance/new', [
            'close_on_save' => true,
        ]);
    }
}
