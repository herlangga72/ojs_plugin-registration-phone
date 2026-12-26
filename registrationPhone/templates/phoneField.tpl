<div class="fields">
	<div class="phone">
		<label>
			<span class="label">
				{translate key="user.phone"}
				<span class="required" aria-hidden="true">*</span>
				<span class="pkp_screen_reader">
					{translate key="common.required"}
				</span>
			</span>
			<input type="text" name="phone" id="phone" value="{$phone|default:""|escape}" maxlength="32" required aria-required="true">
		</label>
	</div>
</div>
