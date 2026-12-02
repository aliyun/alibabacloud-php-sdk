<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionGroupsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionGroupsResponseBody\protectionGroups\protectionGroup;

class protectionGroups extends Model
{
    /**
     * @var protectionGroup[]
     */
    public $protectionGroup;
    protected $_name = [
        'protectionGroup' => 'ProtectionGroup',
    ];

    public function validate()
    {
        if (\is_array($this->protectionGroup)) {
            Model::validateArray($this->protectionGroup);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->protectionGroup) {
            if (\is_array($this->protectionGroup)) {
                $res['ProtectionGroup'] = [];
                $n1 = 0;
                foreach ($this->protectionGroup as $item1) {
                    $res['ProtectionGroup'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['ProtectionGroup'])) {
            if (!empty($map['ProtectionGroup'])) {
                $model->protectionGroup = [];
                $n1 = 0;
                foreach ($map['ProtectionGroup'] as $item1) {
                    $model->protectionGroup[$n1] = protectionGroup::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
