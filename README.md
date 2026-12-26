# ojs_plugin-registration-phone

Site-wide (global) OJS 3 **Generic Plugin** that adds a **Phone Number (`phone`)** field to the user registration form using PKP hooks — no core file edits required, so OJS updates will not overwrite it.

Part of the **`ojs_plugin-*`** series.

## Target OJS Version
- **OJS 3.3.x** (`GenericPlugin` + `HookRegistry` + `import()`).

## Database
No new table or column is created. OJS 3 already includes `users.phone` by default; the plugin saves the submitted value into that existing column.

## Installation
1. Copy the `registrationPhone` folder to:
   ```text
   <your-ojs-root>/plugins/generic/registrationPhone
   ```
   (Or extract `registrationPhone.zip` into `<your-ojs-root>/plugins/generic/`.)
2. Enable it globally via **Administration → Site Settings → Plugins → Generic Plugins**, **or** via SQL:
   ```sql
   INSERT INTO versions (major, minor, revision, build, date_installed, current, product_type, product, product_class_name, lazy_load, sitewide)
   VALUES (1, 0, 0, 0, NOW(), 1, 'plugins.generic', 'registrationPhone', 'RegistrationPhonePlugin', 1, 1);

   INSERT INTO plugin_settings (plugin_name, context_id, setting_name, setting_value, setting_type)
   VALUES ('registrationphoneplugin', 0, 'enabled', '1', 'bool')
   ON DUPLICATE KEY UPDATE setting_value = '1', setting_type = 'bool';
   ```
3. Clear cache:
   ```bash
   rm -rf cache/t_compile/* cache/fc-*.php
   ```
   (Or **Administration → Clear Template Cache** and **Clear Data Cache**.)

## Plugin Settings
Open **Administration → Site Settings → Plugins → Generic Plugins**, click **Settings** on **Registration Phone Number**, and choose one of three modes:
- **Hidden (Optional)** — field is not shown on the registration form and is not required.
- **Optional** — field is shown on the registration form, but not required.
- **Required** *(default)* — field is shown on the registration form and required.
