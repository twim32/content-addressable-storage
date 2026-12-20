<?php

namespace Eartal\ContentAddressableStorage\Tests\Unit;

use Eartal\ContentAddressableStorage\Sync\Plan;
use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\TestCase;

class PlannerTest extends TestCase
{

    public function testPlanner(): Plan
    {
        $planner = TestFactory::getPlanner();

        $plan = $planner->create(
            TestFactory::getLocalSource(),
            TestFactory::getLocalStorage()
        );
        echo "Plan created\n";
        return $plan;
    }

    #[Depends('testPlanner')]
    public function testExcecute(Plan $plan): void
    {
        $executor = TestFactory::getExecutor(TestFactory::getLocalSource());
        $executor->execute($plan);
    }

}
