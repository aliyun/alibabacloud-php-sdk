<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryTablesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryTablesResponseBody\data\disasterRecoveriesTables;

class data extends Model
{
    /**
     * @var disasterRecoveriesTables[]
     */
    public $disasterRecoveriesTables;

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
        'disasterRecoveriesTables' => 'disasterRecoveriesTables',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->disasterRecoveriesTables)) {
            Model::validateArray($this->disasterRecoveriesTables);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->disasterRecoveriesTables) {
            if (\is_array($this->disasterRecoveriesTables)) {
                $res['disasterRecoveriesTables'] = [];
                $n1 = 0;
                foreach ($this->disasterRecoveriesTables as $item1) {
                    $res['disasterRecoveriesTables'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['disasterRecoveriesTables'])) {
            if (!empty($map['disasterRecoveriesTables'])) {
                $model->disasterRecoveriesTables = [];
                $n1 = 0;
                foreach ($map['disasterRecoveriesTables'] as $item1) {
                    $model->disasterRecoveriesTables[$n1] = disasterRecoveriesTables::fromMap($item1);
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
