# Oil Change Checker

An app that helps determine whether a car is due for an oil change based on odometer and date inputs. A car needs an oil change if either of the following is true:
- It’s been more than 5000 km since the last oil change, or
- It’s been more than 6 months since the last oil change.

## Requirements

- PHP 8.2+
- Composer

## Setup

1. Clone the repository and navigate into it
2. Run 'composer install'
3. Copy the environment file: 'copy .env.example .env'
4. Run 'php artisan key:generate'
5. Run 'php artisan migrate'
6. Run 'php artisan serve'
7. Visit http://localhost:8000

## Test Cases

To test the app, use the following scenarios:

**Due by km** (oil change should be recommended):
- Current odometer: 65000
- Previous odometer: 59000 (6000 km difference, over the 5000 km limit)
- Date: any date within the last 6 months

**Due by months** (oil change should be recommended):
- Current odometer: 65000
- Previous odometer: 64800 (200 km difference, under the 5000 km limit)
- Date: any date more than 6 months ago

**Due by both** (oil change should be recommended):
- Current odometer: 65000
- Previous odometer: 59000 (over the 5000 km limit)
- Date: any date more than 6 months ago

**Not due** (no oil change needed):
- Current odometer: 65000
- Previous odometer: 64800 (200 km difference, under the 5000 km limit)
- Date: any date within the last 6 months

## Validation

The following inputs should be rejected with an error message:

**Empty fields**
- Leave any field blank and submit (all fields are required)

**Invalid odometer**
- Current odometer lower than previous odometer (e.g. current: 50000, previous: 60000)
- Error: current odometer must be greater than or equal to the previous odometer

**Invalid date**
- A future date (e.g. tomorrow or next year)
- Error: the date of the previous oil change must be in the past

**Non-numeric odometer**
- Letters or symbols in the odometer fields
- Error: odometer fields must be integers