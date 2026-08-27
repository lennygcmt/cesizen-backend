<?php

namespace Tests\Unit;

use App\Models\ExerciceRespiration;
use PHPUnit\Framework\TestCase;

class ExerciceRespirationTest extends TestCase
{
    public function test_duree_cycle_is_sum_of_all_phases(): void
    {
        $exercice = new ExerciceRespiration([
            'duree_inspiration' => 7,
            'duree_apnee'       => 4,
            'duree_expiration'  => 8,
        ]);
        $this->assertEquals(19, $exercice->getDureeCycleAttribute());
    }

    public function test_duree_cycle_without_apnee(): void
    {
        $exercice = new ExerciceRespiration([
            'duree_inspiration' => 5,
            'duree_apnee'       => 0,
            'duree_expiration'  => 5,
        ]);
        $this->assertEquals(10, $exercice->getDureeCycleAttribute());
    }

    public function test_table_name_is_exercice_respirations(): void
    {
        $exercice = new ExerciceRespiration();
        $this->assertEquals('exercice_respirations', $exercice->getTable());
    }
}
