<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class DescribeSQLCatalogTemplateRequest extends Model
{
    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var bool
     */
    public $includeAnomalyEvidence;

    /**
     * @var bool
     */
    public $includeSQL;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $templateId;
    protected $_name = [
        'DBInstanceId' => 'DBInstanceId',
        'includeAnomalyEvidence' => 'IncludeAnomalyEvidence',
        'includeSQL' => 'IncludeSQL',
        'regionId' => 'RegionId',
        'templateId' => 'TemplateId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->includeAnomalyEvidence) {
            $res['IncludeAnomalyEvidence'] = $this->includeAnomalyEvidence;
        }

        if (null !== $this->includeSQL) {
            $res['IncludeSQL'] = $this->includeSQL;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->templateId) {
            $res['TemplateId'] = $this->templateId;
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
        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['IncludeAnomalyEvidence'])) {
            $model->includeAnomalyEvidence = $map['IncludeAnomalyEvidence'];
        }

        if (isset($map['IncludeSQL'])) {
            $model->includeSQL = $map['IncludeSQL'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['TemplateId'])) {
            $model->templateId = $map['TemplateId'];
        }

        return $model;
    }
}
