<?php

declare(strict_types=1);

namespace Maarheeze\CalendarDate;

final readonly class CalendarPeriod
{
    /**
     * @throws CalendarPeriodException
     */
    public function __construct(
        public CalendarDate $startsOn,
        public CalendarDate $endsOn,
    ) {
        if ($endsOn->isBefore($startsOn)) {
            throw new CalendarPeriodException('Period cannot end before it starts');
        }
    }
}
