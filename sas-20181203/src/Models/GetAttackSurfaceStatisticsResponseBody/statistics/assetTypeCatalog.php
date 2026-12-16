<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceStatisticsResponseBody\statistics;

use AlibabaCloud\Dara\Model;

class assetTypeCatalog extends Model
{
    /**
     * @var int[]
     */
    public $assetTypes;

    /**
     * @var int
     */
    public $vendor;
    protected $_name = [
        'assetTypes' => 'AssetTypes',
        'vendor' => 'Vendor',
    ];

    public function validate()
    {
        if (\is_array($this->assetTypes)) {
            Model::validateArray($this->assetTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetTypes) {
            if (\is_array($this->assetTypes)) {
                $res['AssetTypes'] = [];
                $n1 = 0;
                foreach ($this->assetTypes as $item1) {
                    $res['AssetTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->vendor) {
            $res['Vendor'] = $this->vendor;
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
        if (isset($map['AssetTypes'])) {
            if (!empty($map['AssetTypes'])) {
                $model->assetTypes = [];
                $n1 = 0;
                foreach ($map['AssetTypes'] as $item1) {
                    $model->assetTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Vendor'])) {
            $model->vendor = $map['Vendor'];
        }

        return $model;
    }
}
