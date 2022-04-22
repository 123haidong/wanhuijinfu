<?php

namespace app\backend\model;
use think\Model;

class Index extends Model
{
    public function getDemoDataByCategoryId($cateId, $limit = 10){
        return $this->where("id", $cateId)->limit($limit)->select()->toArray();
    }
}
