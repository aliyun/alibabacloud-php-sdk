<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeZoneMappingsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeZoneMappingsResponseBody\zoneMappings\zoneMapping;

class zoneMappings extends Model
{
    /**
     * @var zoneMapping[]
     */
    public $zoneMapping;
    protected $_name = [
        'zoneMapping' => 'ZoneMapping',
    ];

    public function validate()
    {
        if (\is_array($this->zoneMapping)) {
            Model::validateArray($this->zoneMapping);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->zoneMapping) {
            if (\is_array($this->zoneMapping)) {
                $res['ZoneMapping'] = [];
                $n1 = 0;
                foreach ($this->zoneMapping as $item1) {
                    $res['ZoneMapping'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['ZoneMapping'])) {
            if (!empty($map['ZoneMapping'])) {
                $model->zoneMapping = [];
                $n1 = 0;
                foreach ($map['ZoneMapping'] as $item1) {
                    $model->zoneMapping[$n1] = zoneMapping::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
