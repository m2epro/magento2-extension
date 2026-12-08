<?php

namespace Ess\M2ePro\Model\Amazon\Listing;

use Ess\M2ePro\Model\ResourceModel\Amazon\Listing\Product as AmazonListingProductResource;

/**
 * @method \Ess\M2ePro\Model\Listing\Product getParentObject()
 * @method AmazonListingProductResource getResource()
 */
class Product extends \Ess\M2ePro\Model\ActiveRecord\Component\Child\Amazon\AbstractModel
{
    public const INSTRUCTION_TYPE_CHANNEL_STATUS_CHANGED = 'channel_status_changed';
    public const INSTRUCTION_TYPE_CHANNEL_QTY_CHANGED = 'channel_qty_changed';
    public const INSTRUCTION_TYPE_CHANNEL_REGULAR_PRICE_CHANGED = 'channel_regular_price_changed';

    public const IS_AFN_CHANNEL_NO = 0;
    public const IS_AFN_CHANNEL_YES = 1;

    public const IS_REPRICING_NO = 0;
    public const IS_REPRICING_YES = 1;

    public const VARIATION_PARENT_IS_AFN_STATE_ALL_NO = 0;
    public const VARIATION_PARENT_IS_AFN_STATE_PARTIAL = 1;
    public const VARIATION_PARENT_IS_AFN_STATE_ALL_YES = 2;

    public const VARIATION_PARENT_IS_REPRICING_STATE_ALL_NO = 0;
    public const VARIATION_PARENT_IS_REPRICING_STATE_PARTIAL = 1;
    public const VARIATION_PARENT_IS_REPRICING_STATE_ALL_YES = 2;

    public const IS_ISBN_GENERAL_ID_NO = 0;
    public const IS_ISBN_GENERAL_ID_YES = 1;

    public const IS_GENERAL_ID_OWNER_NO = 0;
    public const IS_GENERAL_ID_OWNER_YES = 1;

    public const SEARCH_SETTINGS_STATUS_IN_PROGRESS = 1;
    public const SEARCH_SETTINGS_STATUS_NOT_FOUND = 2;
    public const SEARCH_SETTINGS_STATUS_ACTION_REQUIRED = 3;
    public const SEARCH_SETTINGS_IDENTIFIER_INVALID = 4;

    public const GENERAL_ID_STATE_SET = 0;
    public const GENERAL_ID_STATE_NOT_SET = 1;
    public const GENERAL_ID_STATE_ACTION_REQUIRED = 2;
    public const GENERAL_ID_STATE_READY_FOR_NEW_ASIN = 3;

    public const BUSINESS_DISCOUNTS_MAX_RULES_COUNT_ALLOWED = 5;

    private Product\MultiLocationInventory $multiLocationInventory;

    /** @var \Ess\M2ePro\Model\Amazon\Listing\Product\PriceCalculatorFactory */
    private $amazonPriceCalculatorFactory;
    private Product\RetrieveIdentifiers $retrieveIdentifiers;
    /** @var \Ess\M2ePro\Model\Amazon\Search\Dispatcher */
    private $searchDispatcher;
    /** @var \Ess\M2ePro\Helper\Component\Amazon\Configuration */
    private $configuration;
    /** @var \Ess\M2ePro\Helper\Data */
    private $helperData;
    /** @var \Ess\M2ePro\Model\Amazon\Listing\Product\Variation\Manager|null */
    private $variationManager = null;
    /** @var \Ess\M2ePro\Model\Amazon\Listing\Product\Repricing|null */
    private $repricingModel = null;
    private \Ess\M2ePro\Model\Amazon\Template\ProductType\Repository $productTypeTemplateRepository;
    private \Ess\M2ePro\Model\Amazon\Template\Shipping\Repository $shippingTemplateRepository;
    private \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\Repository $gpsrComplianceTemplateRepository;
    private Product\MultiLocationInventoryFactory $multiLocationInventoryFactory;
    private \Ess\M2ePro\Helper\Magento $magentoHelper;

    public function __construct(
        Product\MultiLocationInventoryFactory $multiLocationInventoryFactory,
        \Ess\M2ePro\Model\Amazon\Template\Shipping\Repository $shippingTemplateRepository,
        \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\Repository $gpsrComplianceTemplateRepository,
        \Ess\M2ePro\Model\Amazon\Template\ProductType\Repository $productTypeTemplateRepository,
        \Ess\M2ePro\Model\Amazon\Listing\Product\PriceCalculatorFactory $amazonPriceCalculatorFactory,
        \Ess\M2ePro\Model\Amazon\Listing\Product\RetrieveIdentifiers $retrieveIdentifiers,
        \Ess\M2ePro\Model\Amazon\Search\Dispatcher $searchDispatcher,
        \Ess\M2ePro\Helper\Component\Amazon\Configuration $configuration,
        \Ess\M2ePro\Helper\Data $helperData,
        \Ess\M2ePro\Helper\Magento $magentoHelper,
        \Ess\M2ePro\Model\ActiveRecord\Component\Parent\Factory $parentFactory,
        \Ess\M2ePro\Model\Factory $modelFactory,
        \Ess\M2ePro\Model\ActiveRecord\Factory $activeRecordFactory,
        \Ess\M2ePro\Helper\Factory $helperFactory,
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        ?\Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        ?\Magento\Framework\Data\Collection\AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        parent::__construct(
            $parentFactory,
            $modelFactory,
            $activeRecordFactory,
            $helperFactory,
            $context,
            $registry,
            $resource,
            $resourceCollection,
            $data
        );

        $this->multiLocationInventoryFactory = $multiLocationInventoryFactory;
        $this->amazonPriceCalculatorFactory = $amazonPriceCalculatorFactory;
        $this->retrieveIdentifiers = $retrieveIdentifiers;
        $this->searchDispatcher = $searchDispatcher;
        $this->configuration = $configuration;
        $this->helperData = $helperData;
        $this->productTypeTemplateRepository = $productTypeTemplateRepository;
        $this->shippingTemplateRepository = $shippingTemplateRepository;
        $this->gpsrComplianceTemplateRepository = $gpsrComplianceTemplateRepository;
        $this->magentoHelper = $magentoHelper;
    }

    public function _construct(): void
    {
        parent::_construct();
        $this->_init(AmazonListingProductResource::class);
    }

    public function getListingProductId(): int
    {
        return (int)$this->getData('listing_product_id');
    }

    //########################################

    /**
     * @return bool
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function isLocked()
    {
        if (parent::isLocked()) {
            return true;
        }

        if ($this->getVariationManager()->isRelationParentType()) {
            foreach ($this->getVariationManager()->getTypeModel()->getChildListingsProducts() as $child) {
                /** @var \Ess\M2ePro\Model\Listing\Product $child */
                if ($child->getStatus() == \Ess\M2ePro\Model\Listing\Product::STATUS_LISTED) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @return bool
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function delete()
    {
        if ($this->isLocked()) {
            return false;
        }

        if ($this->getVariationManager()->isRelationParentType()) {
            foreach ($this->getVariationManager()->getTypeModel()->getChildListingsProducts() as $child) {
                /** @var \Ess\M2ePro\Model\Listing\Product $child */
                $child->delete();
            }
        }

        if ($this->isRepricingUsed()) {
            $this->getRepricing()->delete();
        }

        $this->variationManager = null;

        return parent::delete();
    }

    //########################################

    /**
     * @return bool
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function isVariationMode()
    {
        if ($this->hasData(__METHOD__)) {
            return $this->getData(__METHOD__);
        }

        $result = $this->getMagentoProduct()->isProductWithVariations();

        if ($this->getParentObject()->isGroupedProductModeSet()) {
            $result = false;
        }

        $this->setData(__METHOD__, $result);

        return $result;
    }

    /**
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function afterSaveNewEntity()
    {
        /** @var \Ess\M2ePro\Model\Amazon\Listing\Product\Variation\Manager $variationManager */
        $variationManager = $this->getVariationManager();
        if ($variationManager->isVariationProduct() || !$this->isVariationMode()) {
            return null;
        }

        $this->setData('is_variation_product', 1);

        $variationManager->setRelationParentType();
        $variationManager->getTypeModel()->resetProductAttributes(false);
        $variationManager->getTypeModel()->getProcessor()->process();
    }

    public function searchAsin(): bool
    {
        return $this->searchDispatcher->runSettings([$this->getParentObject()]);
    }

    /**
     * @return \Ess\M2ePro\Model\Account
     */
    public function getAccount()
    {
        return $this->getParentObject()->getAccount();
    }

    /**
     * @return \Ess\M2ePro\Model\Amazon\Account
     */
    public function getAmazonAccount()
    {
        return $this->getAccount()->getChildObject();
    }

    // ---------------------------------------

    /**
     * @return \Ess\M2ePro\Model\Marketplace
     */
    public function getMarketplace()
    {
        return $this->getParentObject()->getMarketplace();
    }

    /**
     * @return \Ess\M2ePro\Model\Amazon\Marketplace
     */
    public function getAmazonMarketplace()
    {
        return $this->getMarketplace()->getChildObject();
    }

    //########################################

    /**
     * @return \Ess\M2ePro\Model\Listing
     */
    public function getListing()
    {
        return $this->getParentObject()->getListing();
    }

    /**
     * @return \Ess\M2ePro\Model\Amazon\Listing
     */
    public function getAmazonListing()
    {
        return $this->getListing()->getChildObject();
    }

    // ---------------------------------------

    /**
     * @return \Ess\M2ePro\Model\Amazon\Listing\Source
     */
    public function getListingSource()
    {
        return $this->getAmazonListing()->getSource($this->getActualMagentoProduct());
    }

    public function getIdentifiers(): Product\RetrieveIdentifiers\Identifiers
    {
        return $this->retrieveIdentifiers->process(
            $this->getAmazonListing(),
            $this->getActualMagentoProduct()
        );
    }

    // ---------------------------------------

    /**
     * @return \Ess\M2ePro\Model\Template\SellingFormat
     */
    public function getSellingFormatTemplate()
    {
        return $this->getAmazonListing()->getSellingFormatTemplate();
    }

    /**
     * @return \Ess\M2ePro\Model\Amazon\Template\SellingFormat
     */
    public function getAmazonSellingFormatTemplate()
    {
        return $this->getSellingFormatTemplate()->getChildObject();
    }

    // ---------------------------------------

    /**
     * @return \Ess\M2ePro\Model\Template\Synchronization
     */
    public function getSynchronizationTemplate()
    {
        return $this->getAmazonListing()->getSynchronizationTemplate();
    }

    /**
     * @return \Ess\M2ePro\Model\Amazon\Template\Synchronization
     */
    public function getAmazonSynchronizationTemplate()
    {
        return $this->getSynchronizationTemplate()->getChildObject();
    }

    // ---------------------------------------

    public function isExistShippingTemplate(): bool
    {
        return $this->getTemplateShippingId() > 0;
    }

    public function getShippingTemplate(): ?\Ess\M2ePro\Model\Amazon\Template\Shipping
    {
        if (!$this->isExistShippingTemplate()) {
            return null;
        }

        return $this->shippingTemplateRepository->get($this->getTemplateShippingId());
    }

    // ---------------------------------------

    public function isExistGpsrComplianceTemplate(): bool
    {
        return $this->getTemplateGpsrComplianceId() > 0;
    }

    public function getGpsrComplianceTemplate(): \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance
    {
        return $this->gpsrComplianceTemplateRepository->get($this->getTemplateGpsrComplianceId());
    }

    // ----------------------------------------

    /**
     * @return \Ess\M2ePro\Model\Amazon\Template\Shipping\Source
     * @throws \Ess\M2ePro\Model\Exception
     */
    public function getShippingTemplateSource(): ?\Ess\M2ePro\Model\Amazon\Template\Shipping\Source
    {
        if (!$this->isExistShippingTemplate()) {
            return null;
        }

        return $this->getShippingTemplate()
                    ->getSource($this->getActualMagentoProduct());
    }

    // ---------------------------------------

    /**
     * @return bool
     */
    public function isExistProductTaxCodeTemplate()
    {
        return $this->getTemplateProductTaxCodeId() > 0;
    }

    /**
     * @return \Ess\M2ePro\Model\Amazon\Template\ProductTaxCode | null
     */
    public function getProductTaxCodeTemplate()
    {
        if (!$this->isExistProductTaxCodeTemplate()) {
            return null;
        }

        return $this->activeRecordFactory->getCachedObjectLoaded(
            'Amazon_Template_ProductTaxCode',
            $this->getTemplateProductTaxCodeId()
        );
    }

    // ---------------------------------------

    /**
     * @return \Ess\M2ePro\Model\Amazon\Template\ProductTaxCode\Source
     */
    public function getProductTaxCodeTemplateSource()
    {
        if (!$this->isExistProductTaxCodeTemplate()) {
            return null;
        }

        return $this->getProductTaxCodeTemplate()->getSource($this->getActualMagentoProduct());
    }

    // ---------------------------------------

    public function isExistsProductTypeTemplate(): bool
    {
        return $this->getTemplateProductTypeId() > 0;
    }

    public function getProductTypeTemplate(): ?\Ess\M2ePro\Model\Amazon\Template\ProductType
    {
        if (!$this->isExistsProductTypeTemplate()) {
            return null;
        }

        return $this->productTypeTemplateRepository->get($this->getTemplateProductTypeId());
    }

    /**
     * @return \Ess\M2ePro\Model\Magento\Product\Cache
     */
    public function getMagentoProduct()
    {
        return $this->getParentObject()->getMagentoProduct();
    }

    /**
     * @return \Ess\M2ePro\Model\Magento\Product\Cache
     * @throws \Ess\M2ePro\Model\Exception
     */
    public function getActualMagentoProduct()
    {
        if (
            !$this->getVariationManager()->isPhysicalUnit()
            || !$this->getVariationManager()->getTypeModel()->isVariationProductMatched()
        ) {
            return $this->getMagentoProduct();
        }

        if (
            $this->getMagentoProduct()->isConfigurableType()
            || $this->getMagentoProduct()->isGroupedType()
        ) {
            $variations = $this->getVariations(true);
            if (empty($variations)) {
                throw new \Ess\M2ePro\Model\Exception\Logic(
                    'There are no variations for a variation product.',
                    [
                        'listing_product_id' => $this->getId(),
                    ]
                );
            }
            $variation = reset($variations);
            $options = $variation->getOptions(true);
            $option = reset($options);

            return $option->getMagentoProduct();
        }

        return $this->getMagentoProduct();
    }

    /**
     * @param \Ess\M2ePro\Model\Magento\Product\Cache $instance
     *
     * @return \Ess\M2ePro\Model\Magento\Product\Cache
     * @throws \Ess\M2ePro\Model\Exception
     */
    public function prepareMagentoProduct(\Ess\M2ePro\Model\Magento\Product\Cache $instance)
    {
        if (!$this->getVariationManager()->isRelationMode()) {
            return $instance;
        }

        if ($this->getVariationManager()->isRelationParentType()) {
            $parentTypeModel = $this->getVariationManager()->getTypeModel();
        } else {
            $parentAmazonListingProduct = $this->getVariationManager()->getTypeModel()->getAmazonParentListingProduct();
            $parentTypeModel = $parentAmazonListingProduct->getVariationManager()->getTypeModel();
        }

        $instance->setVariationVirtualAttributes($parentTypeModel->getVirtualProductAttributes());
        $instance->setVariationFilterAttributes($parentTypeModel->getVirtualChannelAttributes());

        return $instance;
    }

    //########################################

    /**
     * @return \Ess\M2ePro\Model\Amazon\Item
     */
    public function getAmazonItem()
    {
        return $this->activeRecordFactory->getObject('Amazon\Item')->getCollection()
                                         ->addFieldToFilter('account_id', $this->getListing()->getAccountId())
                                         ->addFieldToFilter('marketplace_id', $this->getListing()->getMarketplaceId())
                                         ->addFieldToFilter('sku', $this->getSku())
                                         ->setOrder('create_date', \Magento\Framework\Data\Collection::SORT_ORDER_DESC)
                                         ->getFirstItem();
    }

    public function getVariationManager(): \Ess\M2ePro\Model\Amazon\Listing\Product\Variation\Manager
    {
        if ($this->variationManager === null) {
            $this->variationManager = $this->modelFactory->getObject('Amazon_Listing_Product_Variation_Manager');
            $this->variationManager->setListingProduct($this->getParentObject());
        }

        return $this->variationManager;
    }

    /**
     * @param bool $asObjects
     * @param array $filters
     * @param bool $tryToGetFromStorage
     *
     * @return array
     */
    public function getVariations($asObjects = false, array $filters = [], $tryToGetFromStorage = true)
    {
        return $this->getParentObject()->getVariations($asObjects, $filters, $tryToGetFromStorage);
    }

    //########################################

    /**
     * @return \Ess\M2ePro\Model\Amazon\Listing\Product\Repricing
     */
    public function getRepricing()
    {
        if ($this->repricingModel === null) {
            $this->repricingModel = $this->activeRecordFactory->getObjectLoaded(
                'Amazon_Listing_Product_Repricing',
                $this->getId(),
                null,
                false
            );
        }

        return $this->repricingModel;
    }

    /**
     * @return bool
     */
    public function isRepricingUsed()
    {
        return $this->isRepricing() && $this->getRepricing() !== null;
    }

    /**
     * @return bool
     */
    public function isRepricingManaged()
    {
        return $this->isRepricingUsed() &&
            !$this->getRepricing()->isOnlineDisabled() && !$this->getRepricing()->isOnlineInactive();
    }

    //########################################

    public function setTemplateShippingId(?int $templateId)
    {
        $this->setData(AmazonListingProductResource::COLUMN_TEMPLATE_SHIPPING_ID, $templateId);
    }

    public function getTemplateShippingId(): int
    {
        return (int)($this->getData(AmazonListingProductResource::COLUMN_TEMPLATE_SHIPPING_ID));
    }

    // ----------------------------------------

    public function setTemplateGpsrComplianceId(?int $templateId)
    {
        $this->setData(AmazonListingProductResource::COLUMN_TEMPLATE_GPSR_COMPLIANCE_ID, $templateId);
    }

    public function getTemplateGpsrComplianceId(): int
    {
        return (int)($this->getData(AmazonListingProductResource::COLUMN_TEMPLATE_GPSR_COMPLIANCE_ID));
    }

    // ----------------------------------------

    /**
     * @return int
     */
    public function getTemplateProductTaxCodeId()
    {
        return (int)($this->getData('template_product_tax_code_id'));
    }

    // ---------------------------------------

    /**
     * @return string
     */
    public function getSku()
    {
        return $this->getData('sku');
    }

    /**
     * @return int
     */
    public function getTemplateProductTypeId(): int
    {
        return (int)$this->getData(AmazonListingProductResource::COLUMN_TEMPLATE_PRODUCT_TYPE_ID);
    }

    /**
     * @param int|string|null $productType - null as default value
     *
     * @return void
     */
    public function setTemplateProductTypeId($productType)
    {
        $this->setData(AmazonListingProductResource::COLUMN_TEMPLATE_PRODUCT_TYPE_ID, $productType);
    }

    /**
     * @return string
     */
    public function getGeneralId()
    {
        return $this->getData('general_id');
    }

    // ---------------------------------------

    /**
     * @return float|null
     */
    public function getOnlineRegularPrice()
    {
        return $this->getData('online_regular_price');
    }

    public function getOnlineRegularSalePrice()
    {
        return $this->getData('online_regular_sale_price');
    }

    public function getOnlineRegularSalePriceStartDate()
    {
        return $this->getData('online_regular_sale_price_start_date');
    }

    public function getOnlineRegularSalePriceEndDate()
    {
        return $this->getData('online_regular_sale_price_end_date');
    }

    // ---------------------------------------

    /**
     * @return float|null
     */
    public function getOnlineBusinessPrice()
    {
        return (float)$this->getData('online_business_price');
    }

    public function getOnlineBusinessDiscounts()
    {
        return $this->getSettings('online_business_discounts');
    }

    // ---------------------------------------

    /**
     * @return bool - `true` if QTY decreased, `false` if not decreased.
     */
    public function decreaseOnlineQty(int $decreaseValue, \DateTime $updateDate): bool
    {
        $newOnlineQty = $this->getOnlineQty() - $decreaseValue;

        return $this->setOnlineQty($newOnlineQty, $updateDate);
    }

    /**
     * @return bool - `true` if QTY set, `false` if not set.
     */
    public function setOnlineQty(int $qty, \DateTime $updateDate): bool
    {
        $lastUpdateDate = $this->getOnlineQtyLastUpdateDate();
        if ($qty === $this->getOnlineQty()) {
            if (
                $lastUpdateDate === null
                || $updateDate > $lastUpdateDate
            ) {
                $this->setData(AmazonListingProductResource::COLUMN_ONLINE_QTY_LAST_UPDATE_DATE, $updateDate);
            }

            return false;
        }

        if ($lastUpdateDate === null) {
            $this->setData(AmazonListingProductResource::COLUMN_ONLINE_QTY, $qty);
            $this->setData(AmazonListingProductResource::COLUMN_ONLINE_QTY_LAST_UPDATE_DATE, $updateDate);

            return true;
        }

        if ($lastUpdateDate > $updateDate) {
            return false;
        }

        $this->setData(AmazonListingProductResource::COLUMN_ONLINE_QTY_LAST_UPDATE_DATE, $updateDate);
        $this->setData(AmazonListingProductResource::COLUMN_ONLINE_QTY, $qty);

        return true;
    }

    public function getOnlineQty(): int
    {
        return (int)$this->getData(AmazonListingProductResource::COLUMN_ONLINE_QTY);
    }

    public function getOnlineQtyLastUpdateDate(): ?\DateTime
    {
        $date = $this->getData(AmazonListingProductResource::COLUMN_ONLINE_QTY_LAST_UPDATE_DATE);
        if (empty($date)) {
            return null;
        }

        return \Ess\M2ePro\Helper\Date::createDateGmt($date);
    }

    public function getOnlineAfnQty(): ?int
    {
        return $this->getData('online_afn_qty');
    }

    // ---------------------------------------

    /**
     * @return bool
     */
    public function isRepricing()
    {
        return (int)$this->getData('is_repricing') == self::IS_REPRICING_YES;
    }

    /**
     * @return bool
     */
    public function isAfnChannel()
    {
        return (int)$this->getData('is_afn_channel') == self::IS_AFN_CHANNEL_YES;
    }

    /**
     * @return bool
     */
    public function isIsbnGeneralId()
    {
        return (int)$this->getData('is_isbn_general_id') == self::IS_ISBN_GENERAL_ID_YES;
    }

    /**
     * @return bool
     */
    public function isGeneralIdOwner()
    {
        return (int)$this->getData(AmazonListingProductResource::COLUMN_IS_GENERAL_ID_OWNER)
            == self::IS_GENERAL_ID_OWNER_YES;
    }

    public function setIsGeneralIdOwner($isGeneralId): void
    {
        $this->setData(AmazonListingProductResource::COLUMN_IS_GENERAL_ID_OWNER, (int)$isGeneralId);
    }

    // ---------------------------------------

    public function getVariationParentAfnState()
    {
        return $this->getData('variation_parent_afn_state');
    }

    public function isVariationParentAfnStateNo()
    {
        return (int)$this->getVariationParentAfnState() == self::VARIATION_PARENT_IS_AFN_STATE_ALL_NO;
    }

    public function isVariationParentAfnStatePartial()
    {
        return (int)$this->getVariationParentAfnState() == self::VARIATION_PARENT_IS_AFN_STATE_PARTIAL;
    }

    public function isVariationParentAfnStateYes()
    {
        return (int)$this->getVariationParentAfnState() == self::VARIATION_PARENT_IS_AFN_STATE_ALL_YES;
    }

    // ---------------------------------------

    public function getVariationParentRepricingState()
    {
        return $this->getData('variation_parent_repricing_state');
    }

    public function isVariationParentRepricingStateNo()
    {
        return (int)$this->getVariationParentRepricingState() == self::VARIATION_PARENT_IS_REPRICING_STATE_ALL_NO;
    }

    public function isVariationParentRepricingStatePartial()
    {
        return (int)$this->getVariationParentRepricingState() == self::VARIATION_PARENT_IS_REPRICING_STATE_PARTIAL;
    }

    public function isVariationParentRepricingStateYes()
    {
        return (int)$this->getVariationParentRepricingState() == self::VARIATION_PARENT_IS_REPRICING_STATE_ALL_YES;
    }

    // ---------------------------------------

    public function getOnlineHandlingTime(): ?int
    {
        $handlingTime = $this->getData('online_handling_time');
        if ($handlingTime === null) {
            return null;
        }

        return (int)$handlingTime;
    }

    public function getOnlineRestockDate()
    {
        return $this->getData('online_restock_date');
    }

    // ---------------------------------------

    /**
     * @return array
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getOnlineDetailsData()
    {
        return $this->getData('online_details_data');
    }

    // ---------------------------------------

    /**
     * @return array
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getDefectedMessages()
    {
        return $this->getSettings('defected_messages');
    }

    //########################################

    public function getSearchSettingsStatus()
    {
        return $this->getData('search_settings_status');
    }

    /**
     * @return array
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getSearchSettingsData()
    {
        return $this->getSettings('search_settings_data');
    }

    // ---------------------------------------

    /**
     * @return array
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getGeneralIdSearchInfo()
    {
        return $this->getSettings('general_id_search_info');
    }

    public function isAllowedForRegularCustomers()
    {
        return $this->getAmazonSellingFormatTemplate()->isRegularCustomerAllowed();
    }

    public function isAllowedForBusinessCustomers()
    {
        if (!$this->configuration->isEnabledBusinessMode()) {
            return false;
        }

        if (!$this->getAmazonMarketplace()->isBusinessAvailable()) {
            return false;
        }

        if (!$this->getAmazonSellingFormatTemplate()->isBusinessCustomerAllowed()) {
            return false;
        }

        return true;
    }

    /**
     * @param bool $magentoMode
     *
     * @return int
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getQty($magentoMode = false)
    {
        if ($this->isMultiLocationInventory()) {
            return $this->getMultiLocationInventory()->getTotalQuantity();
        }

        if (
            $this->getVariationManager()->isPhysicalUnit()
            && $this->getVariationManager()->getTypeModel()->isVariationProductMatched()
        ) {
            $variations = $this->getVariations(true);
            if (empty($variations)) {
                throw new \Ess\M2ePro\Model\Exception\Logic(
                    'There are no variations for a variation product.',
                    [
                        'listing_product_id' => $this->getId(),
                    ]
                );
            }
            /** @var \Ess\M2ePro\Model\Listing\Product\Variation $variation */
            $variation = reset($variations);

            return $variation->getChildObject()->getQty($magentoMode);
        }

        /** @var \Ess\M2ePro\Model\Amazon\Listing\Product\QtyCalculator $calculator */
        $calculator = $this->modelFactory->getObject('Amazon_Listing_Product_QtyCalculator');
        $calculator->setProduct($this->getParentObject());
        $calculator->setIsMagentoMode($magentoMode);

        return $calculator->getProductValue();
    }

    public function isMultiLocationInventory(): bool
    {
        return $this->magentoHelper->isMSISupportingVersion()
            && $this->getAmazonListing()->getAmazonSellingFormatTemplate()->isQtyModeMultiLocationInventory();
    }

    public function getOnlineMultiLocationInventory(): Product\MultiLocationInventory
    {
        $json = (string)$this->getData(AmazonListingProductResource::COLUMN_ONLINE_MULTI_LOCATION_INVENTORY);

        return self::createMultiLocationInventoryFromJson($json);
    }

    public static function createMultiLocationInventoryFromJson(string $json): Product\MultiLocationInventory
    {
        if (empty($json)) {
            return new \Ess\M2ePro\Model\Amazon\Listing\Product\MultiLocationInventory([]);
        }

        $locationsData = json_decode($json, true);

        $locations = [];
        foreach ($locationsData as $locationData) {
            $locations[] = new Product\MultiLocationInventory\LocationInventory(
                $locationData['amazon_location_code'],
                $locationData['amazon_location_title'],
                $locationData['quantity']
            );
        }

        return new Product\MultiLocationInventory($locations);
    }

    public function getMultiLocationInventory(): Product\MultiLocationInventory
    {
        /** @psalm-suppress RedundantPropertyInitializationCheck */
        if (!isset($this->multiLocationInventory)) {
            $this->multiLocationInventory = $this->multiLocationInventoryFactory->create($this);
        }

        return $this->multiLocationInventory;
    }

    //########################################

    /**
     * @return float|int
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getRegularPrice()
    {
        if (!$this->isAllowedForRegularCustomers()) {
            return null;
        }

        if (
            $this->getVariationManager()->isPhysicalUnit()
            && $this->getVariationManager()->getTypeModel()->isVariationProductMatched()
        ) {
            $variations = $this->getVariations(true);
            if (empty($variations)) {
                throw new \Ess\M2ePro\Model\Exception\Logic(
                    'There are no variations for a variation product.',
                    [
                        'listing_product_id' => $this->getId(),
                    ]
                );
            }
            /** @var \Ess\M2ePro\Model\Listing\Product\Variation $variation */
            $variation = reset($variations);

            return $variation->getChildObject()->getRegularPrice();
        }

        $src = $this->getAmazonSellingFormatTemplate()->getRegularPriceSource();

        $calculator = $this->amazonPriceCalculatorFactory->create();
        $calculator->setSource($src)->setProduct($this->getParentObject());
        $calculator->setModifier($this->getAmazonSellingFormatTemplate()->getRegularPriceModifier());
        $calculator->setRoundingMode($this->getAmazonSellingFormatTemplate()->getPriceRoundOption());
        $calculator->setVatPercent($this->getAmazonSellingFormatTemplate()->getRegularPriceVatPercent());

        return $calculator->getProductValue();
    }

    /**
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getRegularListPrice(): float
    {
        if (!$this->isAllowedForRegularCustomers()) {
            return 0.0;
        }

        if (
            $this->getVariationManager()->isPhysicalUnit()
            && $this->getVariationManager()->getTypeModel()->isVariationProductMatched()
        ) {
            $variations = $this->getVariations(true);
            if (empty($variations)) {
                throw new \Ess\M2ePro\Model\Exception\Logic(
                    'There are no variations for a variation product.',
                    [
                        'listing_product_id' => $this->getId(),
                    ]
                );
            }
            /** @var \Ess\M2ePro\Model\Listing\Product\Variation $variation */
            $variation = reset($variations);
            /** @var \Ess\M2ePro\Model\Amazon\Listing\Product\Variation $amazonVariation */
            $amazonVariation = $variation->getChildObject();

            return $amazonVariation->getRegularListPrice();
        }

        $listPriceSource = $this
            ->getAmazonSellingFormatTemplate()
            ->getRegularListPriceSource();

        $calculator = $this->amazonPriceCalculatorFactory->create();
        $calculator->setSource($listPriceSource);
        $calculator->setProduct($this->getParentObject());

        return (float)$calculator->getProductValue();
    }

    /**
     * @return null|float|int
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getRegularMapPrice()
    {
        if (!$this->isAllowedForRegularCustomers()) {
            return null;
        }

        if (
            $this->getVariationManager()->isPhysicalUnit()
            && $this->getVariationManager()->getTypeModel()->isVariationProductMatched()
        ) {
            $variations = $this->getVariations(true);
            if (empty($variations)) {
                throw new \Ess\M2ePro\Model\Exception(
                    'There are no variations for a variation product.',
                    [
                        'listing_product_id' => $this->getId(),
                    ]
                );
            }
            /** @var \Ess\M2ePro\Model\Listing\Product\Variation $variation */
            $variation = reset($variations);

            return $variation->getChildObject()->getRegularMapPrice();
        }

        $src = $this->getAmazonSellingFormatTemplate()->getRegularMapPriceSource();

        $calculator = $this->amazonPriceCalculatorFactory->create();
        $calculator->setSource($src)->setProduct($this->getParentObject());

        return $calculator->getProductValue();
    }

    public function getOnlineRegularMapPrice(): float
    {
        $onlineRegularMapPrice = $this->getDataByKey(
            AmazonListingProductResource::COLUMN_ONLINE_REGULAR_MAP_PRICE
        );

        if (empty($onlineRegularMapPrice)) {
            return 0.0;
        }

        return (float)$onlineRegularMapPrice;
    }

    // ---------------------------------------

    /**
     * @return float|int
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getRegularSalePrice()
    {
        if (!$this->isAllowedForRegularCustomers()) {
            return null;
        }

        if (
            $this->getVariationManager()->isPhysicalUnit()
            && $this->getVariationManager()->getTypeModel()->isVariationProductMatched()
        ) {
            $variations = $this->getVariations(true);
            if (empty($variations)) {
                throw new \Ess\M2ePro\Model\Exception(
                    'There are no variations for a variation product.',
                    [
                        'listing_product_id' => $this->getId(),
                    ]
                );
            }
            /** @var \Ess\M2ePro\Model\Listing\Product\Variation $variation */
            $variation = reset($variations);

            return $variation->getChildObject()->getRegularSalePrice();
        }

        $src = $this->getAmazonSellingFormatTemplate()->getRegularSalePriceSource();

        $calculator = $this->amazonPriceCalculatorFactory->create();
        $calculator->setSource($src)->setProduct($this->getParentObject());
        $calculator->setIsSalePrice(true);
        $calculator->setModifier($this->getAmazonSellingFormatTemplate()->getRegularSalePriceModifier());
        $calculator->setVatPercent($this->getAmazonSellingFormatTemplate()->getRegularPriceVatPercent());

        return $calculator->getProductValue();
    }

    /**
     * @return array|false
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getRegularSalePriceInfo()
    {
        $price = $this->getRegularPrice();
        $salePrice = $this->getRegularSalePrice();

        if ($salePrice <= 0 || $salePrice >= $price) {
            return false;
        }

        $startDate = $this->getRegularSalePriceStartDate();
        $endDate = $this->getRegularSalePriceEndDate();

        if (!$startDate || !$endDate) {
            return false;
        }

        $startDateTimestamp = (int)$this->helperData
            ->createGmtDateTime($startDate)
            ->format('U');
        $endDateTimestamp = (int)$this->helperData
            ->createGmtDateTime($endDate)
            ->format('U');

        $currentTimestamp = (int)$this->helperData
            ->createGmtDateTime($this->helperData->getCurrentGmtDate(false, 'Y-m-d 00:00:00'))
            ->format('U');

        if (
            $currentTimestamp > $endDateTimestamp
            || $startDateTimestamp >= $endDateTimestamp
        ) {
            return false;
        }

        return [
            'price' => $salePrice,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
    }

    // ---------------------------------------

    private function getRegularSalePriceStartDate()
    {
        if (
            $this->getAmazonSellingFormatTemplate()->isRegularSalePriceModeSpecial()
            && $this->getMagentoProduct()->isGroupedType()
        ) {
            $magentoProduct = $this->getActualMagentoProduct();
        } elseif ($this->getAmazonSellingFormatTemplate()->isRegularPriceVariationModeParent()) {
            $magentoProduct = $this->getMagentoProduct();
        } else {
            $magentoProduct = $this->getActualMagentoProduct();
        }

        $date = null;

        if ($this->getAmazonSellingFormatTemplate()->isRegularSalePriceModeSpecial()) {
            $date = $magentoProduct->getSpecialPriceFromDate();
        } else {
            $src = $this->getAmazonSellingFormatTemplate()->getRegularSalePriceStartDateSource();

            $date = $src['value'];

            if ($src['mode'] == \Ess\M2ePro\Model\Amazon\Template\SellingFormat::DATE_ATTRIBUTE) {
                $date = $magentoProduct->getAttributeValue($src['attribute']);
            }
        }

        if (strtotime($date) === false) {
            return false;
        }

        return $this->helperData
            ->createGmtDateTime($date)
            ->format('Y-m-d 00:00:00');
    }

    private function getRegularSalePriceEndDate()
    {
        if (
            $this->getAmazonSellingFormatTemplate()->isRegularSalePriceModeSpecial()
            && $this->getMagentoProduct()->isGroupedType()
        ) {
            $magentoProduct = $this->getActualMagentoProduct();
        } elseif ($this->getAmazonSellingFormatTemplate()->isRegularPriceVariationModeParent()) {
            $magentoProduct = $this->getMagentoProduct();
        } else {
            $magentoProduct = $this->getActualMagentoProduct();
        }

        $date = null;

        if ($this->getAmazonSellingFormatTemplate()->isRegularSalePriceModeSpecial()) {
            $date = $magentoProduct->getSpecialPriceToDate();

            $tempDate = new \DateTime($date, new \DateTimeZone('UTC'));
            $tempDate->modify('-1 day');
            $date = $tempDate->format('Y-m-d H:i:s');
        } else {
            $src = $this->getAmazonSellingFormatTemplate()->getRegularSalePriceEndDateSource();

            $date = $src['value'];

            if ($src['mode'] == \Ess\M2ePro\Model\Amazon\Template\SellingFormat::DATE_ATTRIBUTE) {
                $date = $magentoProduct->getAttributeValue($src['attribute']);
            }
        }

        if (strtotime($date) === false) {
            return false;
        }

        return $this->helperData
            ->createGmtDateTime($date)
            ->format('Y-m-d 00:00:00');
    }

    // ---------------------------------------

    /**
     * @return float|int
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getBusinessPrice()
    {
        if (!$this->isAllowedForBusinessCustomers()) {
            return null;
        }

        if (
            $this->getVariationManager()->isPhysicalUnit()
            && $this->getVariationManager()->getTypeModel()->isVariationProductMatched()
        ) {
            $variations = $this->getVariations(true);
            if (empty($variations)) {
                throw new \Ess\M2ePro\Model\Exception(
                    'There are no variations for a variation product.',
                    [
                        'listing_product_id' => $this->getId(),
                    ]
                );
            }
            /** @var \Ess\M2ePro\Model\Listing\Product\Variation $variation */
            $variation = reset($variations);

            return $variation->getChildObject()->getBusinessPrice();
        }

        $src = $this->getAmazonSellingFormatTemplate()->getBusinessPriceSource();

        $calculator = $this->amazonPriceCalculatorFactory->create();
        $calculator->setSource($src)->setProduct($this->getParentObject());
        $calculator->setModifier($this->getAmazonSellingFormatTemplate()->getBusinessPriceModifier());
        $calculator->setVatPercent($this->getAmazonSellingFormatTemplate()->getBusinessPriceVatPercent());

        return $calculator->getProductValue();
    }

    /**
     * @return array
     * @throws \Ess\M2ePro\Model\Exception
     * @throws \Ess\M2ePro\Model\Exception\Logic
     */
    public function getBusinessDiscounts()
    {
        if (!$this->isAllowedForBusinessCustomers()) {
            return null;
        }

        if ($this->getAmazonSellingFormatTemplate()->isBusinessDiscountsModeNone()) {
            return [];
        }

        if (
            $this->getVariationManager()->isPhysicalUnit()
            && $this->getVariationManager()->getTypeModel()->isVariationProductMatched()
        ) {
            $variations = $this->getVariations(true);
            if (empty($variations)) {
                throw new \Ess\M2ePro\Model\Exception\Logic(
                    'There are no variations for a variation product.',
                    [
                        'listing_product_id' => $this->getId(),
                    ]
                );
            }
            /** @var \Ess\M2ePro\Model\Listing\Product\Variation $variation */
            $variation = reset($variations);

            return $variation->getChildObject()->getBusinessDiscounts();
        }

        if ($this->getAmazonSellingFormatTemplate()->isBusinessDiscountsModeTier()) {
            $src = $this->getAmazonSellingFormatTemplate()->getBusinessDiscountsSource();
            $src['tier_website_id'] = $this->getHelper('Magento\Store')
                                           ->getWebsite($this->getListing()->getStoreId())->getId();

            $calculator = $this->amazonPriceCalculatorFactory->create();
            $calculator->setSource($src)->setProduct($this->getParentObject());
            $calculator->setSourceModeMapping([
                \Ess\M2ePro\Model\Listing\Product\PriceCalculator::MODE_TIER =>
                    \Ess\M2ePro\Model\Amazon\Template\SellingFormat::BUSINESS_DISCOUNTS_MODE_TIER,
            ]);
            $calculator->setModifier($this->getAmazonSellingFormatTemplate()->getBusinessDiscountsTierModifier());
            $calculator->setVatPercent($this->getAmazonSellingFormatTemplate()->getBusinessPriceVatPercent());

            return array_slice(
                $calculator->getProductValue(),
                0,
                self::BUSINESS_DISCOUNTS_MAX_RULES_COUNT_ALLOWED,
                true
            );
        }

        /** @var \Ess\M2ePro\Model\Amazon\Template\SellingFormat\BusinessDiscount[] $businessDiscounts */
        $businessDiscounts = $this->getAmazonSellingFormatTemplate()->getBusinessDiscounts(true);
        if (empty($businessDiscounts)) {
            return [];
        }

        $resultValue = [];

        foreach ($businessDiscounts as $businessDiscount) {
            $calculator = $this->amazonPriceCalculatorFactory->create();
            $calculator->setSource($businessDiscount->getSource())->setProduct($this->getParentObject());
            $calculator->setSourceModeMapping([
                \Ess\M2ePro\Model\Listing\Product\PriceCalculator::MODE_PRODUCT =>
                    \Ess\M2ePro\Model\Amazon\Template\SellingFormat\BusinessDiscount::MODE_PRODUCT,
                \Ess\M2ePro\Model\Listing\Product\PriceCalculator::MODE_SPECIAL =>
                    \Ess\M2ePro\Model\Amazon\Template\SellingFormat\BusinessDiscount::MODE_SPECIAL,
                \Ess\M2ePro\Model\Listing\Product\PriceCalculator::MODE_ATTRIBUTE =>
                    \Ess\M2ePro\Model\Amazon\Template\SellingFormat\BusinessDiscount::MODE_ATTRIBUTE,
            ]);
            $calculator->setCoefficient($businessDiscount->getCoefficient());
            $calculator->setVatPercent($this->getAmazonSellingFormatTemplate()->getBusinessPriceVatPercent());

            $resultValue[$businessDiscount->getQty()] = $calculator->getProductValue();

            if (count($resultValue) >= self::BUSINESS_DISCOUNTS_MAX_RULES_COUNT_ALLOWED) {
                break;
            }
        }

        return $resultValue;
    }

    // ---------------------------------------

    public function mapChannelItemProduct()
    {
        $this->getResource()->mapChannelItemProduct($this);
    }

    // ---------------------------------------

    /**
     * @return bool
     */
    public function isStoppedManually(): bool
    {
        return (bool)$this->getData('is_stopped_manually');
    }

    /**
     * @param bool $value
     *
     * @return void
     */
    public function setIsStoppedManually(bool $value): void
    {
        $this->setData('is_stopped_manually', $value);
    }

    // ---------------------------------------

    public function getAutoSearchAsinAttempt(): int
    {
        return (int)$this->getData(AmazonListingProductResource::COLUMN_AUTO_SEARCH_ASIN_ATTEMPT);
    }

    public function setAutoSearchAsinAttempt(int $attempt): void
    {
        $this->setData(AmazonListingProductResource::COLUMN_AUTO_SEARCH_ASIN_ATTEMPT, $attempt);
    }

    public function setAutoSearchAsinLastAttemptDate(\DateTime $date): void
    {
        $this->setData(
            AmazonListingProductResource::COLUMN_AUTO_SEARCH_ASIN_LAST_ATTEMPT_DATE,
            $date->format('Y-m-d H:i:s')
        );
    }
}
