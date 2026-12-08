define([
    'jquery',
    'mage/translate',
    'M2ePro/Amazon/Template/Edit'
], function ($, $t) {

    window.AmazonTemplateGpsrCompliance = Class.create(AmazonTemplateEdit, {
        initialize: function (config) {
            this.setValidationCheckRepetitionValue(
                    'M2ePro-gpsr-compliance-tpl-title',
                    $t('The specified Title is already used for other Policy. Policy Title must be unique.'),
                    'Amazon\\Template\\GpsrCompliance',
                    'title',
                    'id',
                    config.currentId
            );

            this.initObservers();
        },

        initObservers: function () {

        },

        duplicateClick: function ($headId) {
            this.showConfirmMsg = false;

            this.setValidationCheckRepetitionValue(
                    'M2ePro-gpsr-compliance-tpl-title',
                    $t('The specified Title is already used for other Policy. Policy Title must be unique.'),
                    'Amazon\\Template\\GpsrCompliance', 'title', 'id', ''
            );

            CommonObj.duplicateClick($headId, $t('Add GPSR Compliance Policy'));
        },
    });
});
