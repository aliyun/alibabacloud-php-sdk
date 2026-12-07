<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models;

use AlibabaCloud\Dara\Model;

class ModifySdnNameRequest extends Model
{
    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $officeSiteId;

    /**
     * @var string
     */
    public $officeSiteRegion;

    /**
     * @var string
     */
    public $sdnId;
    protected $_name = [
        'name' => 'Name',
        'officeSiteId' => 'OfficeSiteId',
        'officeSiteRegion' => 'OfficeSiteRegion',
        'sdnId' => 'SdnId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->officeSiteId) {
            $res['OfficeSiteId'] = $this->officeSiteId;
        }

        if (null !== $this->officeSiteRegion) {
            $res['OfficeSiteRegion'] = $this->officeSiteRegion;
        }

        if (null !== $this->sdnId) {
            $res['SdnId'] = $this->sdnId;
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
        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['OfficeSiteId'])) {
            $model->officeSiteId = $map['OfficeSiteId'];
        }

        if (isset($map['OfficeSiteRegion'])) {
            $model->officeSiteRegion = $map['OfficeSiteRegion'];
        }

        if (isset($map['SdnId'])) {
            $model->sdnId = $map['SdnId'];
        }

        return $model;
    }
}
