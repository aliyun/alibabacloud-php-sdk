<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectDrProgressResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectDrProgressResponseBody\data\disasterRecoveriesProgress;

class data extends Model
{
    /**
     * @var disasterRecoveriesProgress[]
     */
    public $disasterRecoveriesProgress;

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
        'disasterRecoveriesProgress' => 'disasterRecoveriesProgress',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->disasterRecoveriesProgress)) {
            Model::validateArray($this->disasterRecoveriesProgress);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->disasterRecoveriesProgress) {
            if (\is_array($this->disasterRecoveriesProgress)) {
                $res['disasterRecoveriesProgress'] = [];
                $n1 = 0;
                foreach ($this->disasterRecoveriesProgress as $item1) {
                    $res['disasterRecoveriesProgress'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['disasterRecoveriesProgress'])) {
            if (!empty($map['disasterRecoveriesProgress'])) {
                $model->disasterRecoveriesProgress = [];
                $n1 = 0;
                foreach ($map['disasterRecoveriesProgress'] as $item1) {
                    $model->disasterRecoveriesProgress[$n1] = disasterRecoveriesProgress::fromMap($item1);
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
