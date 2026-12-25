<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Source\GoogleDriveSource;
use Eartal\ContentAddressableStorage\Source\SourceFile;
use Google\Service\Drive;
use Google\Service\Drive\Resource\Files;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

/**
 * Checks Drive downloads without credentials or network access.
 */
final class GoogleDriveTest extends TestCase
{
    /**
     * Verify that the adapter requests media by ID and exposes the response body.
     */
    public function testOpensMediaBySourceId(): void
    {
        $drive = $this->createStub(Drive::class);
        $drive->files = $this->createMock(Files::class);
        $drive->files->expects(self::once())->method('get')
            ->with('id-1', ['alt' => 'media'])
            ->willReturn(new Response(200, [], 'hello'));
        $file = new SourceFile('google-drive', 'id-1', null, 'a', md5('hello'), null, 5, null, null);

        $stream = (new GoogleDriveSource($drive))->open($file);
        try {
            self::assertSame('hello', $stream->getContents());
        } finally {
            $stream->close();
        }
    }
}
