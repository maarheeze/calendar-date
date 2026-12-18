# maarheeze/calendar-date

Timezone-agnostic value objects for PHP: a calendar date, and a period of calendar dates. No time component, no timezone concerns.

## Installation

```bash
composer require maarheeze/calendar-date
```

## Usage

### Creating a date

```php
CalendarDate::today();
CalendarDate::parse('2000-01-01');
CalendarDate::parse('today');
CalendarDate::parse('+3 weeks');
CalendarDate::instance($dateTimeInterface);
CalendarDate::createFromFormat('d-m-Y', '01-01-2000');
```

### Formatting

```php
$date->format('Y-m-d');
$date->__toString(); // defaults to Y-m-d
```

### Arithmetic

```php
$date->addDays(7);
$date->subDays(7);
$date->addMonths(1);
$date->subMonths(1);
$date->addYears(1);
$date->subYears(1);
$date->firstDayOfMonth();
```

All arithmetic methods return a new `CalendarDate` instance.

### Comparison

```php
$date->equalTo($other);
$date->isBefore($other);
$date->isAfter($other);
$date->isToday();
$date->isPast();
$date->isFuture();
```

### CalendarPeriod

A first and a last calendar day, both inclusive.

```php
$period = new CalendarPeriod(CalendarDate::parse('2000-01-01'), CalendarDate::parse('2000-01-31'));

$period->startsOn;
$period->endsOn;
```

A period of one day, where both dates are the same, is valid. A period that ends before it starts throws a
`CalendarPeriodException`.

## License

MIT