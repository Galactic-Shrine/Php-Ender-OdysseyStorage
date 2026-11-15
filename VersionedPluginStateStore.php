<?php
declare(strict_types=1);
namespace GalacticShrine\Ender\OdysseyStorageBridge;

use GalacticShrine\Ender\Storage\DocumentCodec;
use GalacticShrine\Ender\Storage\Exception\StorageConflictException;
use GalacticShrine\Ender\Storage\VersionedStoreInterface;
use GalacticShrine\Odyssey\Admin\Exception\StateConflictException;
use GalacticShrine\Odyssey\Admin\Storage\PluginStateStoreInterface;

/** Optional adapter: Odyssey itself remains independent of Ender. */
final readonly class VersionedPluginStateStore implements PluginStateStoreInterface
{
    public function __construct(private VersionedStoreInterface $Store, private string $Key = 'odyssey.plugins')
    {
        DocumentCodec::CheckKey($Key);
    }

    public function Load(): array
    {
        $Snapshot = $this->Store->Load($this->Key);
        return ['revision' => $Snapshot['revision'], 'plugins' => $Snapshot['data']];
    }

    public function Save(int $ExpectedRevision, array $Plugins): int
    {
        try { return $this->Store->Save($this->Key, $ExpectedRevision, $Plugins); }
        catch (StorageConflictException $Error) {
            throw new StateConflictException('Plugin state changed concurrently.', 0, $Error);
        }
    }
}
