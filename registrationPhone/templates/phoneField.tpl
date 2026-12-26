<div class="fields">
	<div class="phone">
		<label>
			<span class="label">
				{translate key="user.phone"}
				{if $phoneRequired}
					<span class="required" aria-hidden="true">*</span>
					<span class="pkp_screen_reader">
						{translate key="common.required"}
					</span>
				{/if}
			</span>
			<input type="text" name="phone" id="phone" value="{$phone|default:""|escape}" maxlength="32"{if $phoneRequired} required aria-required="true"{/if}>
		</label>
	</div>
</div>
