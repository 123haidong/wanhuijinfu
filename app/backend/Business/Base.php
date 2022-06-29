<?php

namespace app\backend\business;
use think\facade\Db;
use app\backend\Model\Finance as FinanceModel;

class Base
{

    /**
     * 根据用户ID获取机构id
     */
    public function getInstitutionsId($id)
    {
        $institutions_id = Db::name("partner")->where(array('id' => $id))->field('affiliation')->find();
        if ($institutions_id['affiliation']) {
            $result = $institutions_id['affiliation'];
        } else {
            $result = 0;
        }
        return $result;
    }

    public function get_switch($id)
    {
        $result = Db::name('partner')->where('id', $id)->field('switch_fenrun,switch_card')->find();
        return $result;
    }
}
