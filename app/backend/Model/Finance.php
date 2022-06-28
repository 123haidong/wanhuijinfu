<?php

namespace app\backend\model;
use think\Model;

class Finance extends Model
{
    public function getDemoDataByCategoryId($cateId, $limit = 10){
        return $this->where("id", $cateId)->limit($limit)->select()->toArray();
    }
}
