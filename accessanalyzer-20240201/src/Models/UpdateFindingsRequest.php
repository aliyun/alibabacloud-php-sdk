<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;

class UpdateFindingsRequest extends Model
{
    /**
     * @var string
     */
    public $analyzerName;

    /**
     * @var string[]
     */
    public $findingIds;

    /**
     * @var string
     */
    public $resourceArn;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'analyzerName' => 'AnalyzerName',
        'findingIds' => 'FindingIds',
        'resourceArn' => 'ResourceArn',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (\is_array($this->findingIds)) {
            Model::validateArray($this->findingIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzerName) {
            $res['AnalyzerName'] = $this->analyzerName;
        }

        if (null !== $this->findingIds) {
            if (\is_array($this->findingIds)) {
                $res['FindingIds'] = [];
                $n1 = 0;
                foreach ($this->findingIds as $item1) {
                    $res['FindingIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->resourceArn) {
            $res['ResourceArn'] = $this->resourceArn;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['AnalyzerName'])) {
            $model->analyzerName = $map['AnalyzerName'];
        }

        if (isset($map['FindingIds'])) {
            if (!empty($map['FindingIds'])) {
                $model->findingIds = [];
                $n1 = 0;
                foreach ($map['FindingIds'] as $item1) {
                    $model->findingIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ResourceArn'])) {
            $model->resourceArn = $map['ResourceArn'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
