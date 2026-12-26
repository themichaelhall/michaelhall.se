<?php

declare(strict_types=1);

namespace Core\Models;

use App\Module\Milon\Model\Milon;
use PHPUnit\Framework\TestCase;

/**
 * Test Milon model.
 */
class MilonTest extends TestCase
{
    /**
     * Test loadAll method.
     */
    public function testLoadAll(): void
    {
        /** @var Milon[] $milons */
        $milons = array_values(
            array_filter(
                Milon::loadAll(),
                fn(Milon $m) => in_array($m->id, [$this->milon1->id, $this->milon2->id]),
            ),
        );

        self::assertCount(2, $milons);

        self::assertSame($this->milon1->id, $milons[0]->id);
        self::assertSame('Machine 1', $milons[0]->name);
        self::assertSame(50.0, $milons[0]->expectedWeight);
        self::assertSame(100, $milons[0]->currentWeight);
        self::assertSame(123, $milons[0]->lastChangeTimestamp);

        self::assertSame($this->milon2->id, $milons[1]->id);
        self::assertSame('Machine 2', $milons[1]->name);
        self::assertSame(0.5, $milons[1]->expectedWeight);
        self::assertSame(1, $milons[1]->currentWeight);
        self::assertSame(1794100453, $milons[1]->lastChangeTimestamp);
    }

    /**
     * Test save method.
     */
    public function testSave(): void
    {
        $this->milon1->currentWeight = 150;
        $this->milon1->lastChangeTimestamp = 456;
        $this->milon1->save();

        $milon = Milon::loadById($this->milon1->id);
        self::assertSame($this->milon1->id, $milon->id);
        self::assertSame('Machine 1', $milon->name);
        self::assertSame(50.0, $milon->expectedWeight);
        self::assertSame(150, $milon->currentWeight);
        self::assertSame(456, $milon->lastChangeTimestamp);
    }

    /**
     * Set up.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->milon1 = Milon::build('Machine 1', 50.0, 100, 123);
        $this->milon1->create();

        $this->milon2 = Milon::build('Machine 2', 0.5, 1, 1794100453);
        $this->milon2->create();
    }

    /**
     * Tear down.
     */
    protected function tearDown(): void
    {
        $this->milon1->remove();
        $this->milon2->remove();

        parent::tearDown();
    }

    /**
     * @var Milon
     */
    private Milon $milon1;

    /**
     * @var Milon
     */
    private Milon $milon2;
}
