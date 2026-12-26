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
    }

    /**
     * @copydoc Form::initData()
     */
    public function initData()
    {
        $this->_data = [
            'showPhoneField' => $this->_plugin->isPhoneFieldEnabled(),
            'phoneRequired' => $this->_plugin->isPhoneRequired(),
        ];
    }

    /**
     * @copydoc Form::readInputData()
     */
    public function readInputData()
    {
        $this->readUserVars(['showPhoneField', 'phoneRequired']);
    }

    /**
     * @copydoc Form::fetch()
     */
    public function fetch($request, $template = null, $display = false)
    {
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign('pluginName', $this->_plugin->getName());
        return parent::fetch($request, $template, $display);
    }

    /**
     * @copydoc Form::execute()
     */
    public function execute(...$functionArgs)
    {
        $this->_plugin->updateSetting(
            CONTEXT_SITE,
            'showPhoneField',
            (bool) $this->getData('showPhoneField'),
            'bool'
        );
        $this->_plugin->updateSetting(
            CONTEXT_SITE,
            'phoneRequired',
            (bool) $this->getData('phoneRequired'),
            'bool'
        );
        parent::execute(...$functionArgs);
    }
}
