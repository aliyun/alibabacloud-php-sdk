<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models;

use AlibabaCloud\Dara\Model;

class DownloadControlMatchExpressionCondition extends Model
{
    /**
     * @var string
     */
    public $eleId;

    /**
     * @var string
     */
    public $eleItemNo;

    /**
     * @var string
     */
    public $eleName;

    /**
     * @var string
     */
    public $key;

    /**
     * @var string
     */
    public $operate;

    /**
     * @var string
     */
    public $valStr;

    /**
     * @var string
     */
    public $valType;
    protected $_name = [
        'eleId' => 'EleId',
        'eleItemNo' => 'EleItemNo',
        'eleName' => 'EleName',
        'key' => 'Key',
        'operate' => 'Operate',
        'valStr' => 'ValStr',
        'valType' => 'ValType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->eleId) {
            $res['EleId'] = $this->eleId;
        }

        if (null !== $this->eleItemNo) {
            $res['EleItemNo'] = $this->eleItemNo;
        }

        if (null !== $this->eleName) {
            $res['EleName'] = $this->eleName;
        }

        if (null !== $this->key) {
            $res['Key'] = $this->key;
        }

        if (null !== $this->operate) {
            $res['Operate'] = $this->operate;
        }

        if (null !== $this->valStr) {
            $res['ValStr'] = $this->valStr;
        }

        if (null !== $this->valType) {
            $res['ValType'] = $this->valType;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['EleId'])) {
            $model->eleId = $map['EleId'];
        }

        if (isset($map['EleItemNo'])) {
            $model->eleItemNo = $map['EleItemNo'];
        }

        if (isset($map['EleName'])) {
            $model->eleName = $map['EleName'];
        }

        if (isset($map['Key'])) {
            $model->key = $map['Key'];
        }

        if (isset($map['Operate'])) {
            $model->operate = $map['Operate'];
        }

        if (isset($map['ValStr'])) {
            $model->valStr = $map['ValStr'];
        }

        if (isset($map['ValType'])) {
            $model->valType = $map['ValType'];
        }

        return $model;
    }
}
