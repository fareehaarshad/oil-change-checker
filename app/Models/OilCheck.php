<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class OilCheck extends Model
{
    protected $fillable = [
        'current_odometer',
        'previous_odometer',
        'previous_oil_change_date',
    ];

    protected $casts = [
        'previous_oil_change_date' => 'date',
    ];

    public function isDue(): bool
    {
        $sixMonthsAfterLastChange = $this->previous_oil_change_date->addMonths(6);

        return $this->kmSinceLastOilChange() > 5000
            || Carbon::today()->isAfter($sixMonthsAfterLastChange);
    }

    public function kmSinceLastOilChange(): int
    {
        return $this->current_odometer - $this->previous_odometer;
    }

    public function monthsSinceLastOilChange(): int
    {
        return $this->previous_oil_change_date->diffInMonths(Carbon::today());
    }
    
}
