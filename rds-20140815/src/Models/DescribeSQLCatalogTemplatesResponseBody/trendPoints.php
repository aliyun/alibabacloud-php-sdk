<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\DescribeSQLCatalogTemplatesResponseBody;

use AlibabaCloud\Dara\Model;

class trendPoints extends Model
{
    /**
     * @var string
     */
    public $bucketStart;

    /**
     * @var int
     */
    public $executionCount;

    /**
     * @var string
     */
    public $templateId;
    protected $_name = [
        'bucketStart' => 'BucketStart',
        'executionCount' => 'ExecutionCount',
        'templateId' => 'TemplateId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bucketStart) {
            $res['BucketStart'] = $this->bucketStart;
        }

        if (null !== $this->executionCount) {
            $res['ExecutionCount'] = $this->executionCount;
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
        if (isset($map['BucketStart'])) {
            $model->bucketStart = $map['BucketStart'];
        }

        if (isset($map['ExecutionCount'])) {
            $model->executionCount = $map['ExecutionCount'];
        }

        if (isset($map['TemplateId'])) {
            $model->templateId = $map['TemplateId'];
        }

        return $model;
    }
}
