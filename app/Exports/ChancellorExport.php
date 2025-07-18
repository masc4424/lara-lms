<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Database\Eloquent\Collection;

class ChancellorExport implements FromCollection
{
    protected $details;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($details){
        return $this->details= $details;
    }



    public function collection()
    {
        return new Collection($this->details);
    }
}
