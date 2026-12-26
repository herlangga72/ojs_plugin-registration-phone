<?php

/**
 * @file plugins/generic/registrationPhone/RegistrationPhoneSettingsForm.inc.php
 *
 * Settings form for the Registration Phone plugin.
 */

import('lib.pkp.classes.form.Form');

class RegistrationPhoneSettingsForm extends Form
{
    /** @var RegistrationPhonePlugin */
    public $_plugin;

    /**
     * Constructor
     *
     * @param RegistrationPhonePlugin $plugin
     */
    public function __construct($plugin)
    {
        $this->_plugin = $plugin;
        parent::__construct($plugin->getTemplateResource('settingsForm.tpl'));

        $this->addCheck(new FormValidatorPost($this));
        $this->addCheck(new FormValidatorCSRF($this));
        $this->addCheck(new FormValidatorInSet(
            $this,
            'phoneFieldMode',
            'required',
            'common.required',
            [
                RegistrationPhonePlugin::MODE_HIDDEN,
                RegistrationPhonePlugin::MODE_OPTIONAL,
                RegistrationPhonePlugin::MODE_REQUIRED,
            ]
        ));
    }

    /**
     * @copydoc Form::initData()
     */
    public function initData()
    {
        $this->_data = [
            'phoneFieldMode' => $this->_plugin->getPhoneFieldMode(),
        ];
    }

    /**
     * @copydoc Form::readInputData()
     */
    public function readInputData()
    {
        $this->readUserVars(['phoneFieldMode']);
    }

    /**
     * @copydoc Form::fetch()
     */
    public function fetch($request, $template = null, $display = false)
    {
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign('pluginName', $this->_plugin->getName());
        $templateMgr->assign('phoneFieldModeOptions', [
            RegistrationPhonePlugin::MODE_HIDDEN => __('plugins.generic.registrationPhone.settings.mode.hidden'),
            RegistrationPhonePlugin::MODE_OPTIONAL => __('plugins.generic.registrationPhone.settings.mode.optional'),
            RegistrationPhonePlugin::MODE_REQUIRED => __('plugins.generic.registrationPhone.settings.mode.required'),
        ]);
        return parent::fetch($request, $template, $display);
    }

    /**
     * @copydoc Form::execute()
     */
    public function execute(...$functionArgs)
    {
        $this->_plugin->updateSetting(
            CONTEXT_SITE,
            'phoneFieldMode',
            $this->getData('phoneFieldMode'),
            'string'
        );
        parent::execute(...$functionArgs);
    }
}
