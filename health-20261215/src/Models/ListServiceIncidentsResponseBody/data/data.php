<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models\ListServiceIncidentsResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Health\V20261215\Models\ListServiceIncidentsResponseBody\data\data\impactProducts;
use AlibabaCloud\SDK\Health\V20261215\Models\ListServiceIncidentsResponseBody\data\data\impactRegions;
use AlibabaCloud\SDK\Health\V20261215\Models\ListServiceIncidentsResponseBody\data\data\title;

class data extends Model
{
    /**
     * @var int
     */
    public $gmtCreateTimeStamp;

    /**
     * @var impactProducts[]
     */
    public $impactProducts;

    /**
     * @var impactRegions[]
     */
    public $impactRegions;

    /**
     * @var int
     */
    public $lastUpdateTimeStamp;

    /**
     * @var string
     */
    public $phdType;

    /**
     * @var int
     */
    public $startTimeStamp;

    /**
     * @var int
     */
    public $status;

    /**
     * @var title
     */
    public $title;

    /**
     * @var string
     */
    public $vid;
    protected $_name = [
        'gmtCreateTimeStamp' => 'GmtCreateTimeStamp',
        'impactProducts' => 'ImpactProducts',
        'impactRegions' => 'ImpactRegions',
        'lastUpdateTimeStamp' => 'LastUpdateTimeStamp',
        'phdType' => 'PhdType',
        'startTimeStamp' => 'StartTimeStamp',
        'status' => 'Status',
        'title' => 'Title',
        'vid' => 'Vid',
    ];

    public function validate()
    {
        if (\is_array($this->impactProducts)) {
            Model::validateArray($this->impactProducts);
        }
        if (\is_array($this->impactRegions)) {
            Model::validateArray($this->impactRegions);
        }
        if (null !== $this->title) {
            $this->title->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gmtCreateTimeStamp) {
            $res['GmtCreateTimeStamp'] = $this->gmtCreateTimeStamp;
        }

        if (null !== $this->impactProducts) {
            if (\is_array($this->impactProducts)) {
                $res['ImpactProducts'] = [];
                $n1 = 0;
                foreach ($this->impactProducts as $item1) {
                    $res['ImpactProducts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->impactRegions) {
            if (\is_array($this->impactRegions)) {
                $res['ImpactRegions'] = [];
                $n1 = 0;
                foreach ($this->impactRegions as $item1) {
                    $res['ImpactRegions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->lastUpdateTimeStamp) {
            $res['LastUpdateTimeStamp'] = $this->lastUpdateTimeStamp;
        }

        if (null !== $this->phdType) {
            $res['PhdType'] = $this->phdType;
        }

        if (null !== $this->startTimeStamp) {
            $res['StartTimeStamp'] = $this->startTimeStamp;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->title) {
            $res['Title'] = null !== $this->title ? $this->title->toArray($noStream) : $this->title;
        }

        if (null !== $this->vid) {
            $res['Vid'] = $this->vid;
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
        if (isset($map['GmtCreateTimeStamp'])) {
            $model->gmtCreateTimeStamp = $map['GmtCreateTimeStamp'];
        }

        if (isset($map['ImpactProducts'])) {
            if (!empty($map['ImpactProducts'])) {
                $model->impactProducts = [];
                $n1 = 0;
                foreach ($map['ImpactProducts'] as $item1) {
                    $model->impactProducts[$n1] = impactProducts::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ImpactRegions'])) {
            if (!empty($map['ImpactRegions'])) {
                $model->impactRegions = [];
                $n1 = 0;
                foreach ($map['ImpactRegions'] as $item1) {
                    $model->impactRegions[$n1] = impactRegions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['LastUpdateTimeStamp'])) {
            $model->lastUpdateTimeStamp = $map['LastUpdateTimeStamp'];
        }

        if (isset($map['PhdType'])) {
            $model->phdType = $map['PhdType'];
        }

        if (isset($map['StartTimeStamp'])) {
            $model->startTimeStamp = $map['StartTimeStamp'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Title'])) {
            $model->title = title::fromMap($map['Title']);
        }

        if (isset($map['Vid'])) {
            $model->vid = $map['Vid'];
        }

        return $model;
    }
}
