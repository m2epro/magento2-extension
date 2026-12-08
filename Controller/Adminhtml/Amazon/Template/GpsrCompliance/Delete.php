<?php

declare(strict_types=1);

namespace Ess\M2ePro\Controller\Adminhtml\Amazon\Template\GpsrCompliance;

use Ess\M2ePro\Controller\Adminhtml\Amazon\Template;

class Delete extends Template
{
    private \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\Repository $gpsrComplianceRepository;
    private \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\IsLocked $isLocked;

    public function __construct(
        \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\Repository $gpsrComplianceRepository,
        \Ess\M2ePro\Model\Amazon\Template\GpsrCompliance\IsLocked $isLocked,
        \Ess\M2ePro\Model\ActiveRecord\Component\Parent\Amazon\Factory $amazonFactory,
        \Ess\M2ePro\Controller\Adminhtml\Context $context
    ) {
        parent::__construct($amazonFactory, $context);
        $this->gpsrComplianceRepository = $gpsrComplianceRepository;
        $this->isLocked = $isLocked;
    }

    public function execute()
    {
        $idsToDelete = array_map(
            fn($id) => (int)$id,
            $this->getRequestIds()
        );

        if (count($idsToDelete) == 0) {
            $this->messageManager->addError(__('Please select Item(s) to remove.'));

            return $this->_redirect('*/*/index');
        }

        $deletedCount = $lockedCount = 0;
        $templates = $this->gpsrComplianceRepository->getByIds($idsToDelete);
        foreach ($templates as $template) {
            if ($this->isLocked->execute($template->getId())) {
                $lockedCount++;

                continue;
            }

            $this->gpsrComplianceRepository->delete($template);
            $deletedCount++;
        }

        if ($deletedCount) {
            $deletedMessage = __('%deleted_count record(s) were deleted.', [
                'deleted_count' => $deletedCount,
            ]);

            $this->getMessageManager()->addSuccess($deletedMessage);
        }

        if ($lockedCount) {
            $lockedMessage = __(
                '%locked_count record(s) are used in Listing(s). Policy must not be in use to be deleted.',
                ['locked_count' => $lockedCount]
            );

            $this->getMessageManager()->addError($lockedMessage);
        }

        return $this->_redirect('*/amazon_template/index');
    }
}
