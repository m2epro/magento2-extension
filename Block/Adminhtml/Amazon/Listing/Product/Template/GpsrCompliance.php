<?php

declare(strict_types=1);

namespace Ess\M2ePro\Block\Adminhtml\Amazon\Listing\Product\Template;

class GpsrCompliance extends \Ess\M2ePro\Block\Adminhtml\Amazon\Listing\Product\Template
{
    public function _construct()
    {
        parent::_construct();
        $this->setTemplate('amazon/listing/product/template/gpsrCompliance/main.phtml');
    }
}
