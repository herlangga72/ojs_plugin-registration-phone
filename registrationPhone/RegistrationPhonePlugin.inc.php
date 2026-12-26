<?php

/**
 * @file plugins/generic/registrationPhone/RegistrationPhonePlugin.inc.php
 *
 * Generic plugin to add a Phone Number field to the OJS 3 registration form
 * without modifying core files.
 */

import('lib.pkp.classes.plugins.GenericPlugin');

class RegistrationPhonePlugin extends GenericPlugin
{
    /**
     * @copydoc Plugin::isSitePlugin()
     */
    public function isSitePlugin()
    {
        return true;
    }

    /**
     * @copydoc Plugin::register()
     */
    public function register($category, $path, $mainContextId = null)
    {
        $success = parent::register($category, $path, $mainContextId);
        if ($success && $this->getEnabled(CONTEXT_SITE)) {
            // 1. Read 'phone' from POST data
            HookRegistry::register('registrationform::readuservars', [$this, 'handleReadUserVars']);
            // 2. Require 'phone' on validation
            HookRegistry::register('registrationform::validate', [$this, 'handleValidate']);
            // 3. Save 'phone' to the new User object
            HookRegistry::register('registrationform::execute', [$this, 'handleExecute']);
            // 4. Inject the Phone input field into the registration form template
            HookRegistry::register('TemplateManager::display', [$this, 'handleTemplateDisplay']);
        }
        return $success;
    }

    /**
     * @copydoc Plugin::getDisplayName()
     */
    public function getDisplayName()
    {
        return __('plugins.generic.registrationPhone.displayName');
    }

    /**
     * @copydoc Plugin::getDescription()
     */
    public function getDescription()
    {
        return __('plugins.generic.registrationPhone.description');
    }

    /**
     * Add 'phone' to the list of user vars read by RegistrationForm.
     *
     * @param string $hookName
     * @param array $args [RegistrationForm, &$userVars]
     * @return bool
     */
    public function handleReadUserVars($hookName, $args)
    {
        $userVars =& $args[1];
        $userVars[] = 'phone';
        return false;
    }

    /**
     * Validate that the phone number field is not empty.
     * Remove or comment out the addCheck line below to make it optional.
     *
     * @param string $hookName
     * @param array $args [RegistrationForm]
     * @return bool
     */
    public function handleValidate($hookName, $args)
    {
        $form = $args[0];
        $form->addCheck(new FormValidator($form, 'phone', 'required', 'plugins.generic.registrationPhone.required'));
        return false;
    }

    /**
     * Save the submitted phone number to the User object.
     *
     * @param string $hookName
     * @param array $args [RegistrationForm]
     * @return bool
     */
    public function handleExecute($hookName, $args)
    {
        $form = $args[0];
        $phone = trim((string) $form->getData('phone'));

        if ($phone !== '' && isset($form->user) && is_object($form->user)) {
            $form->user->setPhone($phone);
            $userDao = DAORegistry::getDAO('UserDAO');
            $userDao->updateObject($form->user);
        }

        return false;
    }

    /**
     * Register output filter on the user registration page.
     *
     * @param string $hookName
     * @param array $args [TemplateManager, $template, $sendContentType, $charset, $output]
     * @return bool
     */
    public function handleTemplateDisplay($hookName, $args)
    {
        $templateMgr = $args[0];
        $template = $args[1];

        if ($template === 'frontend/pages/userRegister.tpl') {
            $templateMgr->registerFilter('output', [$this, 'injectPhoneField']);
        }

        return false;
    }

    /** @var bool Guard against recursive output filter invocation */
    private $_injecting = false;

    /**
     * Inject the phone field HTML into the identity fieldset of registrationForm.tpl.
     *
     * @param string $output
     * @param TemplateManager $templateMgr
     * @return string
     */
    public function injectPhoneField($output, $templateMgr)
    {
        if ($this->_injecting) {
            return $output;
        }

        $pattern = '/(<fieldset\s+class="identity">.*?)(<\/fieldset>)/is';
        if (preg_match($pattern, $output)) {
            $this->_injecting = true;
            $fieldHtml = $templateMgr->fetch($this->getTemplateResource('phoneField.tpl'));
            $this->_injecting = false;

            $output = preg_replace($pattern, '$1' . $fieldHtml . "\n$2", $output, 1);
            $templateMgr->unregisterFilter('output', [$this, 'injectPhoneField']);
        }

        return $output;
    }
}
