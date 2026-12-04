<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListNetworkLinksResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListNetworkLinksResponseBody\data\networkLinkInfoList;

class data extends Model
{
    /**
     * @var networkLinkInfoList[]
     */
    public $networkLinkInfoList;
    protected $_name = [
        'networkLinkInfoList' => 'networkLinkInfoList',
    ];

    public function validate()
    {
        if (\is_array($this->networkLinkInfoList)) {
            Model::validateArray($this->networkLinkInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->networkLinkInfoList) {
            if (\is_array($this->networkLinkInfoList)) {
                $res['networkLinkInfoList'] = [];
                $n1 = 0;
                foreach ($this->networkLinkInfoList as $item1) {
                    $res['networkLinkInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['networkLinkInfoList'])) {
            if (!empty($map['networkLinkInfoList'])) {
                $model->networkLinkInfoList = [];
                $n1 = 0;
                foreach ($map['networkLinkInfoList'] as $item1) {
                    $model->networkLinkInfoList[$n1] = networkLinkInfoList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
