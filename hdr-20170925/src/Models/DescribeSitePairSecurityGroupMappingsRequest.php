<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class DescribeSitePairSecurityGroupMappingsRequest extends Model
{
    /**
     * @var string
     */
    public $securityGroupMappingId;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $siteScopeType;
    protected $_name = [
        'securityGroupMappingId' => 'SecurityGroupMappingId',
        'sitePairId' => 'SitePairId',
        'siteScopeType' => 'SiteScopeType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->securityGroupMappingId) {
            $res['SecurityGroupMappingId'] = $this->securityGroupMappingId;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->siteScopeType) {
            $res['SiteScopeType'] = $this->siteScopeType;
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
        if (isset($map['SecurityGroupMappingId'])) {
            $model->securityGroupMappingId = $map['SecurityGroupMappingId'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SiteScopeType'])) {
            $model->siteScopeType = $map['SiteScopeType'];
        }

        return $model;
    }
}
