# Content-addressable storage

This PHP library synchronizes files from a local directory or Google Drive into a local directory. Each stored file is named after the MD5 checksum of its contents. Two files with identical bytes share one stored copy, even when their names and paths differ.

For example, if `notes.txt` and `archive/copy.txt` both contain the five bytes `hello`, the destination contains one file named `5d41402abc4b2a76b9719d911017c592`. Renaming either source file requires no download. Removing both schedules the stored copy for deletion.

**Use a dedicated destination outside the source tree.** Synchronization can delete unrelated files in the destination. An empty source schedules every stored file for deletion. The library stores no history or mapping back to original filenames and folders.

## Install

To run the examples and tests from this repository, use Composer and PHP 8.4.1 or later with the Fileinfo extension enabled. The PHP version reflects the locked PHPUnit dependency.

```sh
composer install
composer check-platform-reqs
```

## Try a local sync

From the repository root, create a fresh workspace with two identical files. Run the following commands in the same shell.

```sh
demo=$(mktemp -d)
mkdir "$demo/source" "$demo/storage"
printf hello > "$demo/source/notes.txt"
cp "$demo/source/notes.txt" "$demo/source/copy.txt"
```

Save the following as `sync.php` in the repository root. By default it prints the plan and leaves the destination unchanged.

```php
<?php

use Eartal\ContentAddressableStorage\Source\LocalSource;
use Eartal\ContentAddressableStorage\Storage\Storage;
use Eartal\ContentAddressableStorage\Sync\Executor;
use Eartal\ContentAddressableStorage\Sync\Planner;

require __DIR__ . '/vendor/autoload.php';

if ($argc < 3) {
    exit("Usage: php sync.php SOURCE DESTINATION [--apply]\n");
}

$source = new LocalSource($argv[1]);
$storage = new Storage($argv[2]);
$plan = (new Planner())->create($source, $storage);

printf("Downloads: %d, deletions: %d\n", count($plan->downloads), count($plan->deletes));
foreach ($plan->downloads as $download) {
    printf("Download %s as %s\n", $download->file->filename, $download->file->hash);
}
foreach ($plan->deletes as $delete) {
    printf("Delete %s\n", $delete->filename);
}

if (($argv[3] ?? null) === '--apply') {
    (new Executor($source, $storage))->execute($plan);
}
```

Preview the plan, apply it, then check for remaining work.

```sh
php sync.php "$demo/source" "$demo/storage"
php sync.php "$demo/source" "$demo/storage" --apply
php sync.php "$demo/source" "$demo/storage"
```

The first run should show one download and zero deletions. The final run should show `Downloads: 0, deletions: 0`. Each invocation builds a fresh plan, so keep the source and destination stable between preview and execution.

## Use Google Drive

To use Drive with the same example, replace the line that creates `LocalSource` with the following code. Pass the path to a service account JSON file as the first argument. Keep the credentials outside the repository and both sync directories.

```php
$source = \Eartal\ContentAddressableStorage\Source\GoogleDriveSource::fromCredentials($argv[1]);
```

Enable the Drive API for the account's project and grant the service account read access to the files. The adapter requests read-only access and lists accessible, non-trashed files across pages. It has no folder filter.

Planning stops with an `UnexpectedValueException` if any file lacks a checksum. This can happen with native Google Docs files. The adapter does not export them. Check the preview carefully, especially after changing account permissions.

## How synchronization works

1. **Scan.** [LocalSource](src/Source/LocalSource.php) walks the source recursively and computes MD5 checksums. [GoogleDriveSource](src/Source/GoogleDriveSource.php) reads checksums from Drive metadata.
2. **Plan.** [Planner](src/Sync/Planner.php) indexes source files by hash and compares them with stored filenames. It picks the first source file for each missing hash and schedules obsolete files for deletion. Comparing the two listings takes linear time in their combined size.
3. **Execute.** [Executor](src/Sync/Executor.php) downloads missing files before deleting obsolete ones. [Storage](src/Storage/Storage.php) streams each download to a temporary file and renames it after a successful write. If a download throws, execution stops before deletions. Earlier successful downloads remain in place.

### Storage limits

- Keep the destination flat. The scanner finds nested files, but writes and sync deletions resolve filenames at the destination root.
- The planner trusts stored filenames. It does not rehash existing files or verify downloaded bytes against the expected checksum. Use trusted sources and keep a separate backup.
- Run one sync at a time per destination. There is no locking or rollback for a whole plan.
- Calling `Storage::purge()` directly removes files recursively without a preview.

## Run the tests

```sh
vendor/bin/phpunit tests --fail-on-all-issues
```

The suite uses temporary directories and mocked Google Drive responses. It runs without Google credentials and does not check live Drive connectivity.
