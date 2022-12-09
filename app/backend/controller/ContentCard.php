<?php

namespace app\backend\controller;

use think\facade\Db;
use think\Loader;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

require_once '../vendor/phpoffice/phpspreadsheet/src/PhpSpreadsheet/IOFactory.php';


//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class ContentCard extends Finance
{


    /**
     * 交易导入
     * @return \think\response\Json
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     * @throws \PhpOffice\PhpSpreadsheet\Reader\Exception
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

        $objPHPExcel = $objReader->load(runtime_path() . 'storage/' . $savename);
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
            if (trim($objPHPExcel->getActiveSheet()->getCell("B" . $row)->getValue()) == '') {
                break;
            }
            $data[$row]['pos_sn'] = trim($objPHPExcel->getActiveSheet()->getCell("A" . $row)->getValue());//SN
            $data[$row]['merchantid'] = trim($objPHPExcel->getActiveSheet()->getCell("B" . $row)->getValue());//商户编号
            $data[$row]['merchant_name'] = trim($objPHPExcel->getActiveSheet()->getCell("C" . $row)->getValue());//商户名称
            $data[$row]['amount'] = trim($objPHPExcel->getActiveSheet()->getCell("D" . $row)->getValue());//交易金额
            $data[$row]['service_charge_fee'] = trim($objPHPExcel->getActiveSheet()->getCell("E" . $row)->getValue());//手续费
            $data[$row]['fee_type'] = trim($objPHPExcel->getActiveSheet()->getCell("F" . $row)->getValue());//交易类型
            $data[$row]['card_type'] = trim($objPHPExcel->getActiveSheet()->getCell("G" . $row)->getValue());//卡类型
            $data[$row]['category'] = trim($objPHPExcel->getActiveSheet()->getCell("H" . $row)->getValue());//推送类型
            $data[$row]['rrn'] = $data[$row]['order_id'] = trim($objPHPExcel->getActiveSheet()->getCell("I" . $row)->getValue());//订单号
            $data[$row]['tran_time'] = date("Y-m-d H:i:s", trim((trim($objPHPExcel->getActiveSheet()->getCell("J" . $row)->getValue()) - 25569) * 24 * 60 * 60 - 8 * 60 * 60));//交易时间
            $data[$row]['traceno'] = trim($objPHPExcel->getActiveSheet()->getCell("K" . $row)->getValue());//批次号
            $data[$row]['sys_resp_code'] = 'success';//状态
            $data[$row]['add_time'] = date('Y-m-d H:i:s');//添加时间
            $data[$row]['affiliation'] = $_POST['affiliation'];
        }
        $data = array_values($data);
        $res = Db::name("excel")->insertAll($data);
        $rt = $this->uploadflashdata($data);
        if ($rt !== false) {
            return json(['code' => '000000', 'message' => '导入成功']);
        } else {
            return json(['code' => '000001', 'message' => '导入失败']);
        }
    }


    /**
     * 商户编号导入
     * @return \think\response\Json
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     * @throws \PhpOffice\PhpSpreadsheet\Reader\Exception
     */
    public function uploadMerchant()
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

        $objPHPExcel = $objReader->load(runtime_path() . 'storage/' . $savename);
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
            if (trim($objPHPExcel->getActiveSheet()->getCell("B" . $row)->getValue()) == '') {
                break;
            }
            $data[$row]['pos_sn'] = trim($objPHPExcel->getActiveSheet()->getCell("A" . $row)->getValue());//SN
            $data[$row]['merchantid'] = trim($objPHPExcel->getActiveSheet()->getCell("B" . $row)->getValue());//商户编号
            $data[$row]['merchant_name'] = trim($objPHPExcel->getActiveSheet()->getCell("C" . $row)->getValue());//商户名称
            Db::name('pos')->where(['pos_sn' => $data[$row]['pos_sn']])->update(['customer_no' => $data[$row]['merchantid'], 'merchants_name' => $data[$row]['merchant_name'], 'update_time' => time()]);
        }

        return json(['code' => '000000', 'message' => '导入成功']);

    }


}
