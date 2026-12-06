<?php

namespace Tests\Unit;

use App\Http\Controllers\PesananMakanController;
use App\Models\PeriodeMakan;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class PesananMakanPeriodTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_period_is_open_inside_dates_and_before_cutoff(): void
    {
        Carbon::setTestNow('2026-12-06 14:59:00', 'Asia/Jakarta');

        $this->assertTrue($this->checkPeriod([
            'tanggal_buka' => '2026-12-01',
            'tanggal_tutup' => '2026-12-10',
            'batas_input' => '15:00:00',
        ]));
    }

    public function test_period_closes_after_cutoff_or_outside_date_range(): void
    {
        $period = [
            'tanggal_buka' => '2026-12-01',
            'tanggal_tutup' => '2026-12-10',
            'batas_input' => '15:00:00',
        ];

        Carbon::setTestNow('2026-12-06 15:00:01', 'Asia/Jakarta');
        $this->assertFalse($this->checkPeriod($period));

        Carbon::setTestNow('2026-11-30 12:00:00', 'Asia/Jakarta');
        $this->assertFalse($this->checkPeriod($period));

        Carbon::setTestNow('2026-12-11 12:00:00', 'Asia/Jakarta');
        $this->assertFalse($this->checkPeriod($period));
    }

    private function checkPeriod(array $attributes): bool
    {
        $period = new PeriodeMakan($attributes);
        $method = new ReflectionMethod(PesananMakanController::class, 'periodeMasihTerbuka');

        return $method->invoke(new PesananMakanController(), $period);
    }
}
