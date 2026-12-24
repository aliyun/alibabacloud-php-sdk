<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListDashboardBucketsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListDashboardBucketsResponseBody\items\modelTags;

class items extends Model
{
    /**
     * @var string
     */
    public $countDetails;

    /**
     * @var string
     */
    public $id;

    /**
     * @var int
     */
    public $lastFinishTime;

    /**
     * @var modelTags[]
     */
    public $modelTags;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $productCode;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $regionName;

    /**
     * @var int
     */
    public $riskLevelId;

    /**
     * @var int
     */
    public $sensitiveCount;

    /**
     * @var int
     */
    public $templateId;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'countDetails' => 'CountDetails',
        'id' => 'Id',
        'lastFinishTime' => 'LastFinishTime',
        'modelTags' => 'ModelTags',
        'name' => 'Name',
        'productCode' => 'ProductCode',
        'regionId' => 'RegionId',
        'regionName' => 'RegionName',
        'riskLevelId' => 'RiskLevelId',
        'sensitiveCount' => 'SensitiveCount',
        'templateId' => 'TemplateId',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->modelTags)) {
            Model::validateArray($this->modelTags);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->countDetails) {
            $res['CountDetails'] = $this->countDetails;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->lastFinishTime) {
            $res['LastFinishTime'] = $this->lastFinishTime;
        }

        if (null !== $this->modelTags) {
            if (\is_array($this->modelTags)) {
                $res['ModelTags'] = [];
                $n1 = 0;
                foreach ($this->modelTags as $item1) {
                    $res['ModelTags'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->regionName) {
            $res['RegionName'] = $this->regionName;
        }

        if (null !== $this->riskLevelId) {
            $res['RiskLevelId'] = $this->riskLevelId;
        }

        if (null !== $this->sensitiveCount) {
            $res['SensitiveCount'] = $this->sensitiveCount;
        }

        if (null !== $this->templateId) {
            $res['TemplateId'] = $this->templateId;
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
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
        if (isset($map['CountDetails'])) {
            $model->countDetails = $map['CountDetails'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['LastFinishTime'])) {
            $model->lastFinishTime = $map['LastFinishTime'];
        }

        if (isset($map['ModelTags'])) {
            if (!empty($map['ModelTags'])) {
                $model->modelTags = [];
                $n1 = 0;
                foreach ($map['ModelTags'] as $item1) {
                    $model->modelTags[$n1] = modelTags::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RegionName'])) {
            $model->regionName = $map['RegionName'];
        }

        if (isset($map['RiskLevelId'])) {
            $model->riskLevelId = $map['RiskLevelId'];
        }

        if (isset($map['SensitiveCount'])) {
            $model->sensitiveCount = $map['SensitiveCount'];
        }

        if (isset($map['TemplateId'])) {
            $model->templateId = $map['TemplateId'];
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
