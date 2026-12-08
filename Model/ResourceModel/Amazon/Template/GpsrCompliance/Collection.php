<?php

declare(strict_types=1);

namespace Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance;

/**
 * @method \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance getFirstItem()
 * @method \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance[] getItems()
 */
class Collection extends \Ess\M2ePro\Model\ResourceModel\ActiveRecord\Collection\AbstractModel
{
    public function _construct()
    {
        parent::_construct();
        $this->_init(
            \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance::class,
            \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::class
        );
    }
}
