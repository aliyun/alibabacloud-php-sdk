<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppServiceForPartnerResponseBody\module;

use AlibabaCloud\Dara\Model;

class profile extends Model
{
    /**
     * @var string
     */
    public $designDeliveryVersion;

    /**
     * @var string
     */
    public $designType;

    /**
     * @var string
     */
    public $serviceSpec;
    protected $_name = [
        'designDeliveryVersion' => 'DesignDeliveryVersion',
        'designType' => 'DesignType',
        'serviceSpec' => 'ServiceSpec',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->designDeliveryVersion) {
            $res['DesignDeliveryVersion'] = $this->designDeliveryVersion;
        }

        if (null !== $this->designType) {
            $res['DesignType'] = $this->designType;
        }

        if (null !== $this->serviceSpec) {
            $res['ServiceSpec'] = $this->serviceSpec;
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
        if (isset($map['DesignDeliveryVersion'])) {
            $model->designDeliveryVersion = $map['DesignDeliveryVersion'];
        }

        if (isset($map['DesignType'])) {
            $model->designType = $map['DesignType'];
        }

        if (isset($map['ServiceSpec'])) {
            $model->serviceSpec = $map['ServiceSpec'];
        }

        return $model;
    }
}
