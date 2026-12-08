<?php

declare(strict_types=1);

namespace Ess\M2ePro\Controller\Adminhtml\Amazon\Template\GpsrCompliance;

use Ess\M2ePro\Controller\Adminhtml\Amazon\Template;

class Index extends Template
{
    public function execute()
    {
        return $this->_redirect('*/amazon_template/index');
    }
}
