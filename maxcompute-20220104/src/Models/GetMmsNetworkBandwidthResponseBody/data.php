<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsNetworkBandwidthResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsNetworkBandwidthResponseBody\data\detail;

class data extends Model
{
    /**
     * @var detail[]
     */
    public $detail;

    /**
     * @var string
     */
    public $inAvg;

    /**
     * @var float
     */
    public $maxBandwidth;

    /**
     * @var string
     */
    public $networklink;

    /**
     * @var string
     */
    public $outAvg;
    protected $_name = [
        'detail' => 'detail',
        'inAvg' => 'inAvg',
        'maxBandwidth' => 'maxBandwidth',
        'networklink' => 'networklink',
        'outAvg' => 'outAvg',
    ];

    public function validate()
    {
        if (\is_array($this->detail)) {
            Model::validateArray($this->detail);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->detail) {
            if (\is_array($this->detail)) {
                $res['detail'] = [];
                $n1 = 0;
                foreach ($this->detail as $item1) {
                    $res['detail'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->inAvg) {
            $res['inAvg'] = $this->inAvg;
        }

        if (null !== $this->maxBandwidth) {
            $res['maxBandwidth'] = $this->maxBandwidth;
        }

        if (null !== $this->networklink) {
            $res['networklink'] = $this->networklink;
        }

        if (null !== $this->outAvg) {
            $res['outAvg'] = $this->outAvg;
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
        if (isset($map['detail'])) {
            if (!empty($map['detail'])) {
                $model->detail = [];
                $n1 = 0;
                foreach ($map['detail'] as $item1) {
                    $model->detail[$n1] = detail::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['inAvg'])) {
            $model->inAvg = $map['inAvg'];
        }

        if (isset($map['maxBandwidth'])) {
            $model->maxBandwidth = $map['maxBandwidth'];
        }

        if (isset($map['networklink'])) {
            $model->networklink = $map['networklink'];
        }

        if (isset($map['outAvg'])) {
            $model->outAvg = $map['outAvg'];
        }

        return $model;
    }
}
