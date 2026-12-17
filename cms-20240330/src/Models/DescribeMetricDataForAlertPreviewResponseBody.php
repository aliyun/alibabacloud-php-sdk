<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeMetricDataForAlertPreviewResponseBody\metricList;

class DescribeMetricDataForAlertPreviewResponseBody extends Model
{
    /**
     * @var metricList[]
     */
    public $metricList;

    /**
     * @var mixed
     */
    public $previewResult;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string[]
     */
    public $warnings;
    protected $_name = [
        'metricList' => 'metricList',
        'previewResult' => 'previewResult',
        'requestId' => 'requestId',
        'warnings' => 'warnings',
    ];

    public function validate()
    {
        if (\is_array($this->metricList)) {
            Model::validateArray($this->metricList);
        }
        if (\is_array($this->warnings)) {
            Model::validateArray($this->warnings);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->metricList) {
            if (\is_array($this->metricList)) {
                $res['metricList'] = [];
                $n1 = 0;
                foreach ($this->metricList as $item1) {
                    $res['metricList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->previewResult) {
            $res['previewResult'] = $this->previewResult;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->warnings) {
            if (\is_array($this->warnings)) {
                $res['warnings'] = [];
                $n1 = 0;
                foreach ($this->warnings as $item1) {
                    $res['warnings'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['metricList'])) {
            if (!empty($map['metricList'])) {
                $model->metricList = [];
                $n1 = 0;
                foreach ($map['metricList'] as $item1) {
                    $model->metricList[$n1] = metricList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['previewResult'])) {
            $model->previewResult = $map['previewResult'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['warnings'])) {
            if (!empty($map['warnings'])) {
                $model->warnings = [];
                $n1 = 0;
                foreach ($map['warnings'] as $item1) {
                    $model->warnings[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
