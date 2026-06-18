<?php

use App\Controllers\LaporanController;

class LaporanMemberTest extends \CodeIgniter\Test\CIUnitTestCase
{
    public function testLaporanControllerMemilikiMethodMemberDanCetakMember(): void
    {
        $controller = new LaporanController();

        $this->assertTrue(method_exists($controller, 'member'));
        $this->assertTrue(method_exists($controller, 'cetakMember'));
    }
}
