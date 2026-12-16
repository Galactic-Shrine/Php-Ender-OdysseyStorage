# ender/odyssey-storage

Optional adapter from any Ender `VersionedStoreInterface` to Odyssey Admin's `PluginStateStoreInterface`. Standalone Odyssey does not depend on Ender; this bridge explicitly depends on both.

```php
use GalacticShrine\Ender\OdysseyStorageBridge\VersionedPluginStateStore;
use GalacticShrine\Ender\Storage\YamlStore;
use GalacticShrine\Odyssey\Admin\PluginAdministration;

$Backend = new YamlStore($ProjectRoot . '/var/state');
$Store = new VersionedPluginStateStore($Backend, 'odyssey.plugins');
$Admin = new PluginAdministration($Environment->Plugins(), $Store);
$Admin->Refresh();
```

All four general backends work with the adapter. It maps revision conflicts to Odyssey `StateConflictException`, preserving the HTTP bridge's 409 behavior. Register trusted plugins before refresh. Authorization, session and CSRF remain required in the host. Existing Odyssey JSON/SQLite files and tables are not imported automatically; see `../Php-Ender-Documentation/MIGRATION-ALPHA11.md`.
