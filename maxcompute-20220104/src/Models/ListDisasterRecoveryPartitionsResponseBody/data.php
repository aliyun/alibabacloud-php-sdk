<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryPartitionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryPartitionsResponseBody\data\disasterRecoveriesPartitions;

class data extends Model
{
    /**
     * @var disasterRecoveriesPartitions[]
     */
    public $disasterRecoveriesPartitions;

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
        'disasterRecoveriesPartitions' => 'disasterRecoveriesPartitions',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->disasterRecoveriesPartitions)) {
            Model::validateArray($this->disasterRecoveriesPartitions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->disasterRecoveriesPartitions) {
            if (\is_array($this->disasterRecoveriesPartitions)) {
                $res['disasterRecoveriesPartitions'] = [];
                $n1 = 0;
                foreach ($this->disasterRecoveriesPartitions as $item1) {
                    $res['disasterRecoveriesPartitions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['disasterRecoveriesPartitions'])) {
            if (!empty($map['disasterRecoveriesPartitions'])) {
                $model->disasterRecoveriesPartitions = [];
                $n1 = 0;
                foreach ($map['disasterRecoveriesPartitions'] as $item1) {
                    $model->disasterRecoveriesPartitions[$n1] = disasterRecoveriesPartitions::fromMap($item1);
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
