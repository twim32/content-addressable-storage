<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use PHPUnit\Framework\TestCase;

class SyncronizerTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->syncronizer = TestFactory::getSyncronizer();
    }

    public function testSync()
    {
        $this->syncronizer->sync();
    }
}
