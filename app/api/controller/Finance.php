<?php

namespace app\backend\controller;

use app\BaseController;
use think\facade\Db;
use app\backend\Business\Index as FinanceBusiness;

//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class Finance extends BaseController
{
    public function index()
    {
        $cateId = $this->request->param("id",0,"intval");
        $demo = new FinanceBusiness();
        $results = $demo->getDemoDataByCategoryId($cateId);
        var_dump($results);
    }

    /**
     * 接收畅捷数据接口
     * @return bool|\think\response\Json
     */
    public function getData()
    {
        //获取三方的数据
//        $data = request()->post();
        $data = file_get_contents('php://input');

        //        //测试数据
        if (@$this->array_iconv($data)) {//逐条推送
            try {
                $data = $this->array_iconv($data);
                $data = json_decode($data, true);
                $sign = $data['sign'];
                $data_key = $this->sign($data);
            } catch (\Exception $e) {
                //这里需要加控制，
                $re['responseCode'] = "01";
                $re['responseDesc'] = "通知失败";
                $re = $this->array_ic($re);
                $result = json_encode($re);
                $result = iconv("UTF-8", "GBK//IGNORE", $result);
                return $result;
            }
//            验签操作
//        header("content-type:text/html;charset=gbk");
            if ($sign == $data_key) {//验签成功
                if ($data['sysRespCode'] == "00") {//代表交易成功
                    //这里处理用户逻辑
                    try {
                        $this->uploadflashdata_detailed($data);
                    } catch (\Exception $e) {
                        //这里需要加控制，
                        $re['responseCode'] = "01";
                        $re['responseDesc'] = "通知失败";
                        $re = $this->array_ic($re);
                        $result = json_encode($re);
                        $result = iconv("UTF-8", "GBK//IGNORE", $result);
                        return $result;
                    }
                    $time = date("YmdHis", time());
                    $re['tranTime'] = $time;
                    $re['traceNo'] = $data['traceNo'];
                    $re['rrn'] = $data['rrn'];
                    $re['merchantId'] = $data['merchantId'];
                    $re['termId'] = $data['termId'];
                    $re['responseCode'] = "00";
                    $re['responseDesc'] = "通知成功";
                    $re['sign'] = $this->sign($re);
                } else {
                    $re['responseCode'] = "01";
                    $re['responseDesc'] = "交易失败";
                }
            } else {
                $re['responseCode'] = "01";
                $re['responseDesc'] = "通知失败";
            }
//            现在是GBK的，用json会报错
            $re = $this->array_ic($re);
            $result = json_encode($re);
            $result = iconv("UTF-8", "GBK//IGNORE", $result);
            return $result;
        } else {//分批次推送
            $data = json_decode($data, true);
            try {
                $sign = $data['sign'];
                $encryption = $data;
                unset($encryption['dataList']);
                $data_key = $this->sign($encryption);
            } catch (\Exception $e) {
                //这里需要加控制，
                $re['configAgentId'] = $data['configAgentId'];
                $re['dataType'] = $data['dataType'];
                $re['revTime'] = $data['sendTime'];
                $re['responseCode'] = "01";
                $re['responseDesc'] = "通知失败";
                $re['sendBatchNo'] = $data['sendBatchNo'];
                $re['sign'] = $this->sign($re);
//                $re = $this->array_ic($re);
                $result = json_encode($re);
                $result = iconv("UTF-8", "GBK//IGNORE", $result);
                return $result;
            }
            //验签操作
//        header("content-type:text/html;charset=gbk");
            if ($sign == $data_key) {//验签成功
                //这里处理用户逻辑
                try {
                    $this->uploadflashdata($data);
                } catch (\Exception $e) {
                    //这里需要加控制，
                    $re['configAgentId'] = $data['configAgentId'];
                    $re['dataType'] = $data['dataType'];
                    $re['revTime'] = $data['sendTime'];
                    $re['responseCode'] = "01";
                    $re['responseDesc'] = "通知失败";
                    $re['sendBatchNo'] = $data['sendBatchNo'];
                    $re['sign'] = $this->sign($re);
//                    $re = $this->array_ic($re);
                    $result = json_encode($re);
                    $result = iconv("UTF-8", "GBK//IGNORE", $result);
                    return $result;
                }
                $re['configAgentId'] = $data['configAgentId'];
                $re['dataType'] = $data['dataType'];
                $re['revTime'] = $data['sendTime'];
                $re['responseCode'] = "00";
                $re['responseDesc'] = "通知成功";
                $re['sendBatchNo'] = $data['sendBatchNo'];
                $re['sign'] = $this->sign($re);
            } else {
                $re['configAgentId'] = $data['configAgentId'];
                $re['dataType'] = $data['dataType'];
                $re['revTime'] = $data['sendTime'];
                $re['responseCode'] = "01";
                $re['responseDesc'] = "通知失败";
                $re['sendBatchNo'] = $data['sendBatchNo'];
                $re['sign'] = $this->sign($re);
            }
//        //现在是GBK的，用json会报错
//        $re = $this->array_ic($re);
            $result = json_encode($re);
            $result = iconv("UTF-8", "GBK//IGNORE", $result);
            return $result;
        }
    }
}
