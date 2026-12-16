<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\DescribeAutoFixVulListResponseBody\data\vulRecords\extendContentJson;

use AlibabaCloud\Dara\Model;

class necessity extends Model
{
    /**
     * @var string
     */
    public $assetsFactor;

    /**
     * @var string
     */
    public $cvssFactor;

    /**
     * @var string
     */
    public $enviromentFactor;

    /**
     * @var string
     */
    public $isCalc;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $timeFactor;

    /**
     * @var string
     */
    public $totalScore;
    protected $_name = [
        'assetsFactor' => 'AssetsFactor',
        'cvssFactor' => 'CvssFactor',
        'enviromentFactor' => 'EnviromentFactor',
        'isCalc' => 'IsCalc',
        'status' => 'Status',
        'timeFactor' => 'TimeFactor',
        'totalScore' => 'TotalScore',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetsFactor) {
            $res['AssetsFactor'] = $this->assetsFactor;
        }

        if (null !== $this->cvssFactor) {
            $res['CvssFactor'] = $this->cvssFactor;
        }

        if (null !== $this->enviromentFactor) {
            $res['EnviromentFactor'] = $this->enviromentFactor;
        }

        if (null !== $this->isCalc) {
            $res['IsCalc'] = $this->isCalc;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->timeFactor) {
            $res['TimeFactor'] = $this->timeFactor;
        }

        if (null !== $this->totalScore) {
            $res['TotalScore'] = $this->totalScore;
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
        if (isset($map['AssetsFactor'])) {
            $model->assetsFactor = $map['AssetsFactor'];
        }

        if (isset($map['CvssFactor'])) {
            $model->cvssFactor = $map['CvssFactor'];
        }

        if (isset($map['EnviromentFactor'])) {
            $model->enviromentFactor = $map['EnviromentFactor'];
        }

        if (isset($map['IsCalc'])) {
            $model->isCalc = $map['IsCalc'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TimeFactor'])) {
            $model->timeFactor = $map['TimeFactor'];
        }

        if (isset($map['TotalScore'])) {
            $model->totalScore = $map['TotalScore'];
        }

        return $model;
    }
}
