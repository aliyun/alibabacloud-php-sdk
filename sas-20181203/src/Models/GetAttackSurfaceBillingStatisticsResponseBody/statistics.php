<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceBillingStatisticsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceBillingStatisticsResponseBody\statistics\assetTotal;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceBillingStatisticsResponseBody\statistics\postPaidTrend;

class statistics extends Model
{
    /**
     * @var assetTotal
     */
    public $assetTotal;

    /**
     * @var postPaidTrend
     */
    public $postPaidTrend;

    /**
     * @var string
     */
    public $scene;
    protected $_name = [
        'assetTotal' => 'AssetTotal',
        'postPaidTrend' => 'PostPaidTrend',
        'scene' => 'Scene',
    ];

    public function validate()
    {
        if (null !== $this->assetTotal) {
            $this->assetTotal->validate();
        }
        if (null !== $this->postPaidTrend) {
            $this->postPaidTrend->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetTotal) {
            $res['AssetTotal'] = null !== $this->assetTotal ? $this->assetTotal->toArray($noStream) : $this->assetTotal;
        }

        if (null !== $this->postPaidTrend) {
            $res['PostPaidTrend'] = null !== $this->postPaidTrend ? $this->postPaidTrend->toArray($noStream) : $this->postPaidTrend;
        }

        if (null !== $this->scene) {
            $res['Scene'] = $this->scene;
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
        if (isset($map['AssetTotal'])) {
            $model->assetTotal = assetTotal::fromMap($map['AssetTotal']);
        }

        if (isset($map['PostPaidTrend'])) {
            $model->postPaidTrend = postPaidTrend::fromMap($map['PostPaidTrend']);
        }

        if (isset($map['Scene'])) {
            $model->scene = $map['Scene'];
        }

        return $model;
    }
}
