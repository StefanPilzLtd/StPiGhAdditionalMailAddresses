
# 2.1.0
- Added support for PHP 8.4 and PHP 8.5 – composer constraint widened to `^8.2 || ^8.3 || ^8.4 || ^8.5`

# 2.0.2
- Fixed separator line placement in admin – now targets the outer sw-inherit-wrapper (class `sw-form-field-renderer-field__<name>`) so the line sits above the label instead of between label and input

# 2.0.1
- Added administration SCSS with visual grouping for the three e-mail address blocks in the customer custom fields card (separator line, spacing, indented status checkboxes)

# 2.0.0
- Compatibility with Shopware 6.7
- Migrated routing from Symfony annotations to PHP 8 attributes
- Updated controller to use SalesChannelContext method parameter instead of request attribute
- Fixed MailSendSubscriber to retrieve orderId from event data instead of removed message method
- Changed translator type hint to TranslatorInterface for dev/prod compatibility
- Added _loginRequired route default for account pages
- Updated PHP requirement to ^8.2 || ^8.3

# 1.0.0
- First version of the plugin for Shopware 6
