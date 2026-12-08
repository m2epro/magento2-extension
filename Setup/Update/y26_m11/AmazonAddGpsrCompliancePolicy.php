<?php

declare(strict_types=1);

namespace Ess\M2ePro\Setup\Update\y26_m11;

use Ess\M2ePro\Helper\Module\Database\Tables;
use Magento\Framework\DB\Ddl\Table;

class AmazonAddGpsrCompliancePolicy extends \Ess\M2ePro\Model\Setup\Upgrade\Entity\AbstractFeature
{
    public function execute(): void
    {
        $this->createGpsrCompliancePolicyTable();
        $this->addColumnToAmazonListingTable();
        $this->addColumnToAmazonListingProductTable();
    }

    private function createGpsrCompliancePolicyTable()
    {
        $amazonTemplateGpsrComplianceTableName = $this
            ->getFullTableName(Tables::TABLE_AMAZON_TEMPLATE_GPSR_COMPLIANCE);

        if ($this->getConnection()->isTableExists($amazonTemplateGpsrComplianceTableName)) {
            return;
        }

        $amazonListingAutoAdvancedFilterTable = $this
            ->getConnection()
            ->newTable($amazonTemplateGpsrComplianceTableName)
            ->addColumn(
                \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::COLUMN_ID,
                Table::TYPE_INTEGER,
                null,
                [
                    'unsigned' => true,
                    'primary' => true,
                    'nullable' => false,
                    'auto_increment' => true,
                ]
            )
            ->addColumn(
                \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::COLUMN_TITLE,
                Table::TYPE_TEXT,
                255,
                ['nullable' => false]
            )
            ->addColumn(
                \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::COLUMN_SAFETY_ATTESTATION,
                Table::TYPE_SMALLINT,
                null,
                ['unsigned' => true, 'nullable' => false]
            )
            ->addColumn(
                \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::COLUMN_UPDATE_DATE,
                Table::TYPE_DATETIME,
                null,
                ['default' => null]
            )
            ->addColumn(
                \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::COLUMN_CREATE_DATE,
                Table::TYPE_DATETIME,
                null,
                ['default' => null]
            )
            ->addIndex('title', \Ess\M2ePro\Model\ResourceModel\Amazon\Template\GpsrCompliance::COLUMN_TITLE)
            ->setOption('type', 'INNODB')
            ->setOption('charset', 'utf8')
            ->setOption('collate', 'utf8_general_ci')
            ->setOption('row_format', 'dynamic');

        $this->getConnection()->createTable($amazonListingAutoAdvancedFilterTable);
    }

    private function addColumnToAmazonListingTable(): void
    {
        $modifier = $this->getTableModifier(Tables::TABLE_AMAZON_LISTING);

        $modifier->addColumn(
            \Ess\M2ePro\Model\ResourceModel\Amazon\Listing::COLUMN_TEMPLATE_GPSR_COMPLIANCE_ID,
            'INTEGER UNSIGNED',
            null,
            'template_shipping_id',
            true,
            false
        );

        $modifier->commit();
    }

    private function addColumnToAmazonListingProductTable()
    {
        $modifier = $this->getTableModifier(Tables::TABLE_AMAZON_LISTING_PRODUCT);

        $modifier->addColumn(
            \Ess\M2ePro\Model\ResourceModel\Amazon\Listing\Product::COLUMN_TEMPLATE_GPSR_COMPLIANCE_ID,
            'INT UNSIGNED',
            null,
            null,
            true,
            false
        );

        $modifier->commit();
    }
}
