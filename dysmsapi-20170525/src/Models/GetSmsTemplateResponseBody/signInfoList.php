<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsTemplateResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsTemplateResponseBody\signInfoList\signInfoList;

class signInfoList extends Model
{
    /**
     * @var signInfoList[]
     */
    public $signInfoList;
    protected $_name = [
        'signInfoList' => 'SignInfoList',
    ];

    public function validate()
    {
        if (\is_array($this->signInfoList)) {
            Model::validateArray($this->signInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->signInfoList) {
            if (\is_array($this->signInfoList)) {
                $res['SignInfoList'] = [];
                $n1 = 0;
                foreach ($this->signInfoList as $item1) {
                    $res['SignInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['SignInfoList'])) {
            if (!empty($map['SignInfoList'])) {
                $model->signInfoList = [];
                $n1 = 0;
                foreach ($map['SignInfoList'] as $item1) {
                    $model->signInfoList[$n1] = self::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
