<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody\productCodes\eventMeta;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody\productCodes\inspectionMeta;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody\productCodes\metricMeta;

class productCodes extends Model
{
    /**
     * @var eventMeta
     */
    public $eventMeta;

    /**
     * @var inspectionMeta
     */
    public $inspectionMeta;

    /**
     * @var metricMeta
     */
    public $metricMeta;

    /**
     * @var string
     */
    public $productCode;
    protected $_name = [
        'eventMeta' => 'eventMeta',
        'inspectionMeta' => 'inspectionMeta',
        'metricMeta' => 'metricMeta',
        'productCode' => 'productCode',
    ];

    public function validate()
    {
        if (null !== $this->eventMeta) {
            $this->eventMeta->validate();
        }
        if (null !== $this->inspectionMeta) {
            $this->inspectionMeta->validate();
        }
        if (null !== $this->metricMeta) {
            $this->metricMeta->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->eventMeta) {
            $res['eventMeta'] = null !== $this->eventMeta ? $this->eventMeta->toArray($noStream) : $this->eventMeta;
        }

        if (null !== $this->inspectionMeta) {
            $res['inspectionMeta'] = null !== $this->inspectionMeta ? $this->inspectionMeta->toArray($noStream) : $this->inspectionMeta;
        }

        if (null !== $this->metricMeta) {
            $res['metricMeta'] = null !== $this->metricMeta ? $this->metricMeta->toArray($noStream) : $this->metricMeta;
        }

        if (null !== $this->productCode) {
            $res['productCode'] = $this->productCode;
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
        if (isset($map['eventMeta'])) {
            $model->eventMeta = eventMeta::fromMap($map['eventMeta']);
        }

        if (isset($map['inspectionMeta'])) {
            $model->inspectionMeta = inspectionMeta::fromMap($map['inspectionMeta']);
        }

        if (isset($map['metricMeta'])) {
            $model->metricMeta = metricMeta::fromMap($map['metricMeta']);
        }

        if (isset($map['productCode'])) {
            $model->productCode = $map['productCode'];
        }

        return $model;
    }
}
