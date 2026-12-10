<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Appstreamcenter\V20210901\Models\ListModelProvidersForRoutingResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Appstreamcenter\V20210901\Models\ListModelProvidersForRoutingResponseBody\data\providerList;

class data extends Model
{
    /**
     * @var providerList[]
     */
    public $providerList;
    protected $_name = [
        'providerList' => 'ProviderList',
    ];

    public function validate()
    {
        if (\is_array($this->providerList)) {
            Model::validateArray($this->providerList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->providerList) {
            if (\is_array($this->providerList)) {
                $res['ProviderList'] = [];
                $n1 = 0;
                foreach ($this->providerList as $item1) {
                    $res['ProviderList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['ProviderList'])) {
            if (!empty($map['ProviderList'])) {
                $model->providerList = [];
                $n1 = 0;
                foreach ($map['ProviderList'] as $item1) {
                    $model->providerList[$n1] = providerList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
