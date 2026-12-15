<?php

namespace App\Enums;

/** Indikator pada tabel acuan WHO (growth_references). */
enum Indicator: string
{
    case Wfa = 'wfa';
    case Lhfa = 'lhfa';
    case Wfl = 'wfl';
    case Wfh = 'wfh';
}
