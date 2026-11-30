<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;

class ModifyOfficeSiteSecurityProtectionRequest extends Model
{
    /**
     * @var string[]
     */
    public $officeSiteIds;

    /**
     * @var string
     */
    public $securityProtection;
    protected $_name = [
        'officeSiteIds' => 'OfficeSiteIds',
        'securityProtection' => 'SecurityProtection',
    ];

    public function validate()
    {
        if (\is_array($this->officeSiteIds)) {
            Model::validateArray($this->officeSiteIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->officeSiteIds) {
            if (\is_array($this->officeSiteIds)) {
                $res['OfficeSiteIds'] = [];
                $n1 = 0;
                foreach ($this->officeSiteIds as $item1) {
                    $res['OfficeSiteIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->securityProtection) {
            $res['SecurityProtection'] = $this->securityProtection;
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
        if (isset($map['OfficeSiteIds'])) {
            if (!empty($map['OfficeSiteIds'])) {
                $model->officeSiteIds = [];
                $n1 = 0;
                foreach ($map['OfficeSiteIds'] as $item1) {
                    $model->officeSiteIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SecurityProtection'])) {
            $model->securityProtection = $map['SecurityProtection'];
        }

        return $model;
    }
}
