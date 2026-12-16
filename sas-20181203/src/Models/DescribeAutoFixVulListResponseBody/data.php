<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\DescribeAutoFixVulListResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\DescribeAutoFixVulListResponseBody\data\pageInfo;
use AlibabaCloud\SDK\Sas\V20181203\Models\DescribeAutoFixVulListResponseBody\data\vulRecords;

class data extends Model
{
    /**
     * @var pageInfo
     */
    public $pageInfo;

    /**
     * @var vulRecords[]
     */
    public $vulRecords;
    protected $_name = [
        'pageInfo' => 'PageInfo',
        'vulRecords' => 'VulRecords',
    ];

    public function validate()
    {
        if (null !== $this->pageInfo) {
            $this->pageInfo->validate();
        }
        if (\is_array($this->vulRecords)) {
            Model::validateArray($this->vulRecords);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->pageInfo) {
            $res['PageInfo'] = null !== $this->pageInfo ? $this->pageInfo->toArray($noStream) : $this->pageInfo;
        }

        if (null !== $this->vulRecords) {
            if (\is_array($this->vulRecords)) {
                $res['VulRecords'] = [];
                $n1 = 0;
                foreach ($this->vulRecords as $item1) {
                    $res['VulRecords'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['PageInfo'])) {
            $model->pageInfo = pageInfo::fromMap($map['PageInfo']);
        }

        if (isset($map['VulRecords'])) {
            if (!empty($map['VulRecords'])) {
                $model->vulRecords = [];
                $n1 = 0;
                foreach ($map['VulRecords'] as $item1) {
                    $model->vulRecords[$n1] = vulRecords::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
