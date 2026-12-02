<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models;

use AlibabaCloud\Dara\Model;

class DescribeSaeMsgByPodListRequest extends Model
{
    /**
     * @var string
     */
    public $lang;

    /**
     * @var string[]
     */
    public $podIdList;
    protected $_name = [
        'lang' => 'Lang',
        'podIdList' => 'PodIdList',
    ];

    public function validate()
    {
        if (\is_array($this->podIdList)) {
            Model::validateArray($this->podIdList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->podIdList) {
            if (\is_array($this->podIdList)) {
                $res['PodIdList'] = [];
                $n1 = 0;
                foreach ($this->podIdList as $item1) {
                    $res['PodIdList'][$n1] = $item1;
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
        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['PodIdList'])) {
            if (!empty($map['PodIdList'])) {
                $model->podIdList = [];
                $n1 = 0;
                foreach ($map['PodIdList'] as $item1) {
                    $model->podIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
