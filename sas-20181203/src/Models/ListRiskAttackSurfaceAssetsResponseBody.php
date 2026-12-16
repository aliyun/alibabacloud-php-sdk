<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListRiskAttackSurfaceAssetsResponseBody\pageInfo;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListRiskAttackSurfaceAssetsResponseBody\riskAssets;

class ListRiskAttackSurfaceAssetsResponseBody extends Model
{
    /**
     * @var pageInfo
     */
    public $pageInfo;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var riskAssets[]
     */
    public $riskAssets;
    protected $_name = [
        'pageInfo' => 'PageInfo',
        'requestId' => 'RequestId',
        'riskAssets' => 'RiskAssets',
    ];

    public function validate()
    {
        if (null !== $this->pageInfo) {
            $this->pageInfo->validate();
        }
        if (\is_array($this->riskAssets)) {
            Model::validateArray($this->riskAssets);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->pageInfo) {
            $res['PageInfo'] = null !== $this->pageInfo ? $this->pageInfo->toArray($noStream) : $this->pageInfo;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->riskAssets) {
            if (\is_array($this->riskAssets)) {
                $res['RiskAssets'] = [];
                $n1 = 0;
                foreach ($this->riskAssets as $item1) {
                    $res['RiskAssets'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['RiskAssets'])) {
            if (!empty($map['RiskAssets'])) {
                $model->riskAssets = [];
                $n1 = 0;
                foreach ($map['RiskAssets'] as $item1) {
                    $model->riskAssets[$n1] = riskAssets::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
