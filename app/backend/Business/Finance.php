<?php

namespace app\backend\business;
use app\backend\Model\Finance as FinanceModel;

class Finance
{
    public function getDemoDataByCategoryId($cateId, $limit = 10){
        $model = new FinanceModel();
        $results = $model->getDemoDataByCategoryId($cateId, $limit);
        if(empty($results)){
            return [];
        }
        return $results;
    }
}
