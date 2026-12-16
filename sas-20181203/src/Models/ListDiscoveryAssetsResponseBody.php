<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListDiscoveryAssetsResponseBody\discoveryAssets;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListDiscoveryAssetsResponseBody\pageInfo;

class ListDiscoveryAssetsResponseBody extends Model
{
    /**
     * @var discoveryAssets[]
     */
    public $discoveryAssets;

    /**
     * @var pageInfo
     */
    public $pageInfo;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'discoveryAssets' => 'DiscoveryAssets',
        'pageInfo' => 'PageInfo',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->discoveryAssets)) {
            Model::validateArray($this->discoveryAssets);
        }
        if (null !== $this->pageInfo) {
            $this->pageInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->discoveryAssets) {
            if (\is_array($this->discoveryAssets)) {
                $res['DiscoveryAssets'] = [];
                $n1 = 0;
                foreach ($this->discoveryAssets as $item1) {
                    $res['DiscoveryAssets'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pageInfo) {
            $res['PageInfo'] = null !== $this->pageInfo ? $this->pageInfo->toArray($noStream) : $this->pageInfo;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['DiscoveryAssets'])) {
            if (!empty($map['DiscoveryAssets'])) {
                $model->discoveryAssets = [];
                $n1 = 0;
                foreach ($map['DiscoveryAssets'] as $item1) {
                    $model->discoveryAssets[$n1] = discoveryAssets::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PageInfo'])) {
            $model->pageInfo = pageInfo::fromMap($map['PageInfo']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
