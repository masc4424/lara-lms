<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class OmpTransactionModel extends Model
{



    protected $table = 'adm_tran_omp_transactions';

    protected $primaryKey = 'omp_transaction_id ';


    public static function getRecordings($routine_id = null){
        $data = OmpTransactionModel::join('adm_tran_omp_routine', function ($join) use($routine_id){
        $join->on('adm_tran_omp_routine.omp_routine_id', '=', 'adm_tran_omp_transactions.omp_routine_id')
             ->where('adm_tran_omp_routine.routine_id', '=', $routine_id); // Adding an AND condition
        })->get();

        return $data;
    }

    

  
}
