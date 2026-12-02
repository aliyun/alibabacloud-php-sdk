<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairSecurityGroupMappingsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairSecurityGroupMappingsResponseBody\securityGroupMappings\securityGroupMapping;

class securityGroupMappings extends Model
{
    /**
     * @var securityGroupMapping[]
     */
    public $securityGroupMapping;
    protected $_name = [
        'securityGroupMapping' => 'SecurityGroupMapping',
    ];

    public function validate()
    {
        if (\is_array($this->securityGroupMapping)) {
            Model::validateArray($this->securityGroupMapping);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->securityGroupMapping) {
            if (\is_array($this->securityGroupMapping)) {
                $res['SecurityGroupMapping'] = [];
                $n1 = 0;
                foreach ($this->securityGroupMapping as $item1) {
                    $res['SecurityGroupMapping'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['SecurityGroupMapping'])) {
            if (!empty($map['SecurityGroupMapping'])) {
                $model->securityGroupMapping = [];
                $n1 = 0;
                foreach ($map['SecurityGroupMapping'] as $item1) {
                    $model->securityGroupMapping[$n1] = securityGroupMapping::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
