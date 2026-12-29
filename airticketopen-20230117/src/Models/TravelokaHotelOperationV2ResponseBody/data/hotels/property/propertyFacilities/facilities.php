<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyFacilities;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyFacilities\facilities\feeInfo;

class facilities extends Model
{
    /**
     * @var string
     */
    public $facilityType;

    /**
     * @var feeInfo
     */
    public $feeInfo;
    protected $_name = [
        'facilityType' => 'facilityType',
        'feeInfo' => 'feeInfo',
    ];

    public function validate()
    {
        if (null !== $this->feeInfo) {
            $this->feeInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->facilityType) {
            $res['facilityType'] = $this->facilityType;
        }

        if (null !== $this->feeInfo) {
            $res['feeInfo'] = null !== $this->feeInfo ? $this->feeInfo->toArray($noStream) : $this->feeInfo;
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
        if (isset($map['facilityType'])) {
            $model->facilityType = $map['facilityType'];
        }

        if (isset($map['feeInfo'])) {
            $model->feeInfo = feeInfo::fromMap($map['feeInfo']);
        }

        return $model;
    }
}
