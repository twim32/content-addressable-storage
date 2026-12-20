<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Interfaces\SourceInterface;
use Eartal\ContentAddressableStorage\Interfaces\StorageInterface;
use Eartal\ContentAddressableStorage\Source\GoogleDriveSource;
use Eartal\ContentAddressableStorage\Source\LocalSource;
use Eartal\ContentAddressableStorage\Storage\Storage;
use Eartal\ContentAddressableStorage\Sync\Executor;
use Eartal\ContentAddressableStorage\Sync\Planner;
use Google\Exception;

class TestFactory
{
    public static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    public static function getLocalStorage(): StorageInterface
    {
        return new Storage(self::root().DIRECTORY_SEPARATOR.'tmp'.DIRECTORY_SEPARATOR);
    }

    public static function getLocalSource(): SourceInterface
    {
        return new LocalSource('/media/eartal/5E432F9475218DF3/dev/backups/an-bn.ru/property_rent');
    }

    /**
     * @throws Exception
     */
    public static function getGoogleDriveSource(): SourceInterface
    {
        return GoogleDriveSource::fromCredentials(self::root().DIRECTORY_SEPARATOR.'gd-service-account.json');
    }

    public static function getPlanner(): Planner
    {
        return new Planner();
    }

    public static function getExecutor(SourceInterface $source): Executor
    {
        return new Executor(
            $source,
            self::getLocalStorage()
        );
    }
}