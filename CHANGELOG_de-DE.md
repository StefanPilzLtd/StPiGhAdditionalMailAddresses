
# 2.1.0
- Unterstützung für PHP 8.4 und PHP 8.5 ergänzt – Composer-Constraint auf `^8.2 || ^8.3 || ^8.4 || ^8.5` erweitert

# 2.0.2
- Trennlinien-Position im Admin korrigiert – zielt jetzt auf den äußeren sw-inherit-wrapper (Klasse `sw-form-field-renderer-field__<name>`), sodass die Linie oberhalb des Labels sitzt und nicht mehr zwischen Label und Eingabefeld

# 2.0.1
- Administration-SCSS hinzugefügt, das die drei E-Mail-Adressen-Blöcke im Kunden-Custom-Field-Kartenbereich visuell gruppiert (Trennlinie, Abstände, eingerückte Status-Checkboxen)

# 2.0.0
- Kompatibilität mit Shopware 6.7
- Routing von Symfony-Annotations auf PHP 8 Attributes migriert
- Controller verwendet nun SalesChannelContext als Methodenparameter statt Request-Attribut
- MailSendSubscriber: OrderId wird nun aus Event-Daten statt entfernter Message-Methode gelesen
- Translator Type-Hint auf TranslatorInterface geändert (Dev/Prod-Kompatibilität)
- _loginRequired als Route-Default für Account-Seiten hinzugefügt
- PHP-Anforderung auf ^8.2 || ^8.3 aktualisiert

# 1.0.0
- Erste Version des Plugins für Shopware 6
