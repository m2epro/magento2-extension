define([
    'Magento_Ui/js/modal/modal',
    'M2ePro/Plugin/Messages',
    'mage/translate',
    'M2ePro/Action'
], function (modal, MessageObj, $t) {

    window.AmazonListingProductTemplateGpsrCompliance = Class.create(Action, {

        // ---------------------------------------

        initialize: function ($super, gridHandler) {
            var self = this;
            $super(gridHandler);
        },

        // ---------------------------------------

        openPopUp: function (productsIds) {
            const self = this;
            self.gridHandler.unselectAll();

            new Ajax.Request(M2ePro.url.get('amazon_listing_product_template_gpsrCompliance/viewPopup'), {
                method: 'post',
                parameters: {
                    products_ids: productsIds
                },
                onSuccess: function (transport) {
                    if (!transport.responseText.isJSON()) {
                        self.alert(transport.responseText);
                        return;
                    }

                    const response = transport.responseText.evalJSON();

                    if (!response.html) {
                        if (response.messages.length > 0) {
                            MessageObj.clear();
                            response.messages.each(function (msg) {
                                MessageObj['add' + msg.type[0].toUpperCase() + msg.type.slice(1)](msg.text);
                            });
                        }

                        return;
                    }

                    const popupElId = '#template_gpsr_compliance_pop_up_content';

                    var popupEl = jQuery(popupElId);

                    if (popupEl.length) {
                        popupEl.remove();
                    }

                    $('html-body').insert({bottom: response.html});

                    self.templateGpsrCompliancePopup = jQuery(popupElId);

                    modal({
                        title: $t('Assign GPSR Compliance Template Policy'),
                        type: 'slide',
                        buttons: [{
                            text: $t('Cancel'),
                            click: function () {
                                self.templateGpsrCompliancePopup.modal('closeModal');
                            }
                        }, {
                            text: $t('Add New GPSR Compliance Policy'),
                            class: 'action primary ',
                            click: function () {
                                self.createInNewTab(self.newTemplateUrl);
                            }
                        }]
                    }, self.templateGpsrCompliancePopup);

                    self.templateGpsrCompliancePopup.productsIds = response.products_ids;

                    self.templateGpsrCompliancePopup.modal('openModal');

                    $('template_gpsr_compliance_grid').observe('click', function (event) {
                        if (!event.target.hasClassName('assign-gpsr_compliance-template')) {
                            return;
                        }

                        self.assign(event.target.getAttribute('templateId'));
                    });

                    $('template_gpsr_compliance_grid').on('click', '.new-gpsr-compliance-template', function () {
                        self.createInNewTab(self.newTemplateUrl);
                    });

                    self.loadGrid();
                }
            });
        },

        loadGrid: function () {

            const self = this;

            new Ajax.Request(M2ePro.url.get('amazon_listing_product_template_gpsrCompliance/viewGrid'), {
                method: 'post',
                parameters: {
                    products_ids: self.templateGpsrCompliancePopup.productsIds,
                },
                onSuccess: function (transport) {
                    $('template_gpsr_compliance_grid').update(transport.responseText);
                    $('template_gpsr_compliance_grid').show();
                }
            });
        },

        // ---------------------------------------

        assign: function (templateId) {
            var self = this;

            self.confirm({
                actions: {
                    confirm: function () {
                        new Ajax.Request(M2ePro.url.get('amazon_listing_product_template_gpsrCompliance/assign'), {
                            method: 'post',
                            parameters: {
                                products_ids: self.templateGpsrCompliancePopup.productsIds,
                                template_id: templateId
                            },
                            onSuccess: function (transport) {

                                if (!transport.responseText.isJSON()) {
                                    self.alert(transport.responseText);
                                    return;
                                }

                                self.gridHandler.unselectAllAndReload();

                                var response = transport.responseText.evalJSON();

                                MessageObj.clear();
                                response.messages.each(function (msg) {
                                    MessageObj['add' + msg.type[0].toUpperCase() + msg.type.slice(1)](msg.text);
                                });
                            }
                        });

                        self.templateGpsrCompliancePopup.modal('closeModal');
                    },
                    cancel: function () {
                        return false;
                    }
                }
            });
        },

        // ---------------------------------------

        unassign: function (productsIds) {
            var self = this;

            new Ajax.Request(M2ePro.url.get('amazon_listing_product_template_gpsrCompliance/unassign'), {
                method: 'post',
                parameters: {
                    products_ids: productsIds
                },
                onSuccess: function (transport) {

                    if (!transport.responseText.isJSON()) {
                        self.alert(transport.responseText);
                        return;
                    }

                    self.gridHandler.unselectAllAndReload();

                    var response = transport.responseText.evalJSON();

                    MessageObj.clear();
                    response.messages.each(function (msg) {
                        MessageObj['add' + msg.type[0].toUpperCase() + msg.type.slice(1)](msg.text);
                    });
                }
            });
        },

        // ---------------------------------------

        createInNewTab: function (url) {
            var self = this;
            var win = window.open(url);

            var intervalId = setInterval(function () {
                if (!win.closed) {
                    return;
                }

                clearInterval(intervalId);

                self.loadGrid();
            }, 1000);
        }

        // ---------------------------------------
    });
});
