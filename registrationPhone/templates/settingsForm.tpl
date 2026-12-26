{**
 * plugins/generic/registrationPhone/templates/settingsForm.tpl
 *
 * Settings form for the Registration Phone plugin.
 *}
<script>
	$(function() {ldelim}
		$('#registrationPhoneSettingsForm').pkpHandler('$.pkp.controllers.form.AjaxFormHandler');
	{rdelim});
</script>

<form class="pkp_form" id="registrationPhoneSettingsForm" method="post" action="{url router=$smarty.const.ROUTE_COMPONENT op="manage" category="generic" plugin=$pluginName verb="settings" save=true}">
	{csrf}
	{include file="controllers/notification/inPlaceNotification.tpl" notificationId="registrationPhoneSettingsFormNotification"}

	{fbvFormArea id="registrationPhoneSettingsArea"}
		{fbvFormSection label="plugins.generic.registrationPhone.settings.phoneFieldMode"}
			{fbvElement type="select" id="phoneFieldMode" from=$phoneFieldModeOptions selected=$phoneFieldMode translate=false}
		{/fbvFormSection}
	{/fbvFormArea}

	{fbvFormButtons}
</form>
