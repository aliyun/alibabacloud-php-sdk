<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionReplicationsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionReplicationsResponseBody\data\crossRegionReplications;

class data extends Model
{
    /**
     * @var crossRegionReplications[]
     */
    public $crossRegionReplications;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'crossRegionReplications' => 'crossRegionReplications',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->crossRegionReplications)) {
            Model::validateArray($this->crossRegionReplications);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->crossRegionReplications) {
            if (\is_array($this->crossRegionReplications)) {
                $res['crossRegionReplications'] = [];
                $n1 = 0;
                foreach ($this->crossRegionReplications as $item1) {
                    $res['crossRegionReplications'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->totalCount) {
            $res['totalCount'] = $this->totalCount;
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
        if (isset($map['crossRegionReplications'])) {
            if (!empty($map['crossRegionReplications'])) {
                $model->crossRegionReplications = [];
                $n1 = 0;
                foreach ($map['crossRegionReplications'] as $item1) {
                    $model->crossRegionReplications[$n1] = crossRegionReplications::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['totalCount'])) {
            $model->totalCount = $map['totalCount'];
        }

        return $model;
    }
}
