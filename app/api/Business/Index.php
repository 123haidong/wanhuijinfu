<?php

namespace app\backend\business;
use app\backend\Model\Index as IndexModel;

class Index
{
    public function getDemoDataByCategoryId($cateId, $limit = 10){
        $model = new IndexModel();
        $results = $model->getDemoDataByCategoryId($cateId, $limit);
        if(empty($results)){
            return [];
        }
        return $results;
    }
}
