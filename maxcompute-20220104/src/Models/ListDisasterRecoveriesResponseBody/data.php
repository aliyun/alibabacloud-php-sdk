<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveriesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveriesResponseBody\data\disasterRecoveries;

class data extends Model
{
    /**
     * @var disasterRecoveries[]
     */
    public $disasterRecoveries;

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
        'disasterRecoveries' => 'disasterRecoveries',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->disasterRecoveries)) {
            Model::validateArray($this->disasterRecoveries);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->disasterRecoveries) {
            if (\is_array($this->disasterRecoveries)) {
                $res['disasterRecoveries'] = [];
                $n1 = 0;
                foreach ($this->disasterRecoveries as $item1) {
                    $res['disasterRecoveries'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['disasterRecoveries'])) {
            if (!empty($map['disasterRecoveries'])) {
                $model->disasterRecoveries = [];
                $n1 = 0;
                foreach ($map['disasterRecoveries'] as $item1) {
                    $model->disasterRecoveries[$n1] = disasterRecoveries::fromMap($item1);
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
