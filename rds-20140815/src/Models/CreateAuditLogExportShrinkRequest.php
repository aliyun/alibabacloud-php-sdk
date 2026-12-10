<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class CreateAuditLogExportShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var string
     */
    public $endTime;

    /**
     * @var string
     */
    public $exportFormat;

    /**
     * @var string
     */
    public $fieldsShrink;

    /**
     * @var string
     */
    public $filterShrink;

    /**
     * @var string
     */
    public $orderByShrink;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $startTime;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'DBInstanceId' => 'DBInstanceId',
        'endTime' => 'EndTime',
        'exportFormat' => 'ExportFormat',
        'fieldsShrink' => 'Fields',
        'filterShrink' => 'Filter',
        'orderByShrink' => 'OrderBy',
        'regionId' => 'RegionId',
        'startTime' => 'StartTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->exportFormat) {
            $res['ExportFormat'] = $this->exportFormat;
        }

        if (null !== $this->fieldsShrink) {
            $res['Fields'] = $this->fieldsShrink;
        }

        if (null !== $this->filterShrink) {
            $res['Filter'] = $this->filterShrink;
        }

        if (null !== $this->orderByShrink) {
            $res['OrderBy'] = $this->orderByShrink;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['ExportFormat'])) {
            $model->exportFormat = $map['ExportFormat'];
        }

        if (isset($map['Fields'])) {
            $model->fieldsShrink = $map['Fields'];
        }

        if (isset($map['Filter'])) {
            $model->filterShrink = $map['Filter'];
        }

        if (isset($map['OrderBy'])) {
            $model->orderByShrink = $map['OrderBy'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        return $model;
    }
}
