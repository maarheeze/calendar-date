<?php

declare(strict_types=1);

namespace Tests;

use Maarheeze\CalendarDate\CalendarDate;
use Maarheeze\CalendarDate\CalendarPeriod;
use Maarheeze\CalendarDate\CalendarPeriodException;
use PHPUnit\Framework\TestCase;

class CalendarPeriodTest extends TestCase
{
    public function testKeepsBothDates(): void
    {
        $startsOn = CalendarDate::parse('2000-01-01');
        $endsOn = CalendarDate::parse('2000-01-31');

        $period = new CalendarPeriod($startsOn, $endsOn);

        $this->assertSame($startsOn, $period->startsOn);
        $this->assertSame($endsOn, $period->endsOn);
    }

    public function testOneDayPeriodIsValid(): void
    {
        $period = new CalendarPeriod(CalendarDate::parse('2000-01-01'), CalendarDate::parse('2000-01-01'));

        $this->assertTrue($period->startsOn->equalTo($period->endsOn));
    }

    public function testEndBeforeStartIsRefused(): void
    {
        $this->expectException(CalendarPeriodException::class);

        new CalendarPeriod(CalendarDate::parse('2000-01-02'), CalendarDate::parse('2000-01-01'));
    }
}
