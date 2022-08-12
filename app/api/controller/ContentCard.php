<?php

namespace app\backend\controller;

use app\BaseController;
use think\facade\Db;
use think\Loader;
use PhpOffice\PhpSpreadsheet\IOFactory;


//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class ContentCard extends BaseController
{


    /**
     * 交易导入
     * @return \think\response\Json|void
     */
    public function uploadTradings()
    {
        set_time_limit(0);

        // 获取表单上传文件
        $file[] = request()->file('file');
        $savename = \think\facade\Filesystem::putFile('file', $file[0]);
        $fileExtendName = substr(strrchr($savename, '.'), 1);
        // 有Xls和Xlsx格式两种
        if ($fileExtendName == 'xlsx') {
            $objReader = IOFactory::createReader('Xlsx');
        } else {
            $objReader = IOFactory::createReader('Xls');
        }
        $objReader->setReadDataOnly(TRUE);
// 读取文件，tp6默认上传的文件，在runtime的相应目录下，可根据实际情况自己更改

        $objPHPExcel = $objReader->load(root_path() . '/runtime/storage/' . $savename);
        $sheet = $objPHPExcel->getSheet(0);   //excel中的第一张sheet

        $highestRow = $sheet->getHighestRow();       // 取得总行数
        $highestColumn = $sheet->getHighestColumn();   // 取得总列数
        \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
        $lines = $highestRow - 1;
        if ($lines <= 0) {
            return json(['code' => 0, 'message' => '保存失败']);
        }
        $data = array();
        for ($row = 3; $row <= $highestRow; $row++) {
            $data['pos_sn'] = trim($objPHPExcel->getActiveSheet()->getCell("A" . $row)->getValue());//SN
            $data['tran_time'] = trim($objPHPExcel->getActiveSheet()->getCell("K" . $row)->getValue());//交易时间
            $data['merchantid'] = trim($objPHPExcel->getActiveSheet()->getCell("B" . $row)->getValue());//商户编号
            $data['merchant_name'] = trim($objPHPExcel->getActiveSheet()->getCell("C" . $row)->getValue());//商户名称
            $data['amount'] = trim($objPHPExcel->getActiveSheet()->getCell("D" . $row)->getValue());//交易金额
            $data['service_charge_fee'] = trim($objPHPExcel->getActiveSheet()->getCell("E" . $row)->getValue());//手续费
            $data['fee_type'] = trim($objPHPExcel->getActiveSheet()->getCell("G" . $row)->getValue());//交易类型
            $data['card_type'] = trim($objPHPExcel->getActiveSheet()->getCell("H" . $row)->getValue());//卡类型
            $data['category'] = trim($objPHPExcel->getActiveSheet()->getCell("I" . $row)->getValue());//推送类型
            $data['order_id'] = trim($objPHPExcel->getActiveSheet()->getCell("J" . $row)->getValue());//订单号
            if ($data['pos_sn'] == "") {
                $return["message"] = "导入成功";
                header("Access-Control-Allow-Origin: *");
                return $this->tojson($return);
            }
        }
        $rt = Db::name('excel')->insert($data);

        if ($rt !== false) {
            return json(['code' => 20000, 'message' => '导入成功']);
        } else {
            return json(['code' => 0, 'message' => '导入失败']);
        }
    }

    /**
     * 交易导入
     * @return \think\response\Json|void
     */
    public function uploadTrading()
    {
        set_time_limit(0);
        $path = 'public' . DS . 'uploads' . DS . 'finance';
        $file = request()->file('file_excel');
        $date = date("Y_m", time());
        if ($file) {
            $info = $file->validate(array('ext' => 'xlsx'))->move(ROOT_PATH . $path);
            if ($info) {
                Loader::import('PHPExcel.PHPExcel');
                Loader::import('PHPExcel.PHPExcel.PHPExcel_IOFactory');
                $reader = PHPExcel_IOFactory::createReader('Excel2007'); //设置以Excel5格式(Excel97-2003工作簿)
                $PHPExcel = $reader->load($path . DS . $info->getSaveName()); // 载入excel文件
                $sheet = $PHPExcel->getSheet(0); // 读取第一個工作表
                $highestRow = $sheet->getHighestRow(); // 取得总行数
                $highestColumm = $sheet->getHighestColumn(); // 取得总列数
                for ($row = 3; $row <= $highestRow; $row++) {
                    $return["code"] = "000000";
                    $data = array();
                    $data[]['pos_sn'] = $this->rep_blank($sheet->getCell("A" . $row)->getValue());//SN
                    $data[]['tran_time'] = $this->rep_blank($sheet->getCell("K" . $row)->getValue());//交易时间
                    $data[]['merchantid'] = $this->rep_blank($sheet->getCell("B" . $row)->getValue());//商户编号
                    $data[]['merchant_name'] = $this->rep_blank($sheet->getCell("C" . $row)->getValue());//商户名称
                    $data[]['amount'] = $this->rep_blank($sheet->getCell("D" . $row)->getValue());//交易金额
                    $data[]['service_charge_fee'] = $this->rep_blank($sheet->getCell("E" . $row)->getValue());//手续费
//                    $data[]['merchant_name'] = $this->rep_blank($sheet->getCell("F" . $row)->getValue());//单笔手续费
                    $data[]['fee_type'] = $this->rep_blank($sheet->getCell("G" . $row)->getValue());//交易类型
                    $data[]['card_type'] = $this->rep_blank($sheet->getCell("H" . $row)->getValue());//卡类型
                    $data[]['category'] = $this->rep_blank($sheet->getCell("I" . $row)->getValue());//推送类型
                    $data[]['order_id'] = $this->rep_blank($sheet->getCell("J" . $row)->getValue());//订单号
                    if ($data['pos_sn'] == "") {
                        $return["message"] = "导入成功";
                        header("Access-Control-Allow-Origin: *");
                        return $this->tojson($return);
                    }
                }

                $this->add_logs("导入了交易数据");
                $filename = $info->getSaveName();
                unset($info);
                unlink($path . DS . $filename);
                header("Access-Control-Allow-Origin: *");
                return $this->tojson($return);
            }
        }
    }


}
