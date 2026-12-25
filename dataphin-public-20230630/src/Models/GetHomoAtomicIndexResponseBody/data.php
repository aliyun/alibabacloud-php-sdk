<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetHomoAtomicIndexResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetHomoAtomicIndexResponseBody\data\derivedAtomicIndexGroups;

class data extends Model
{
    /**
     * @var derivedAtomicIndexGroups[]
     */
    public $derivedAtomicIndexGroups;
    protected $_name = [
        'derivedAtomicIndexGroups' => 'DerivedAtomicIndexGroups',
    ];

    public function validate()
    {
        if (\is_array($this->derivedAtomicIndexGroups)) {
            Model::validateArray($this->derivedAtomicIndexGroups);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->derivedAtomicIndexGroups) {
            if (\is_array($this->derivedAtomicIndexGroups)) {
                $res['DerivedAtomicIndexGroups'] = [];
                $n1 = 0;
                foreach ($this->derivedAtomicIndexGroups as $item1) {
                    $res['DerivedAtomicIndexGroups'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['DerivedAtomicIndexGroups'])) {
            if (!empty($map['DerivedAtomicIndexGroups'])) {
                $model->derivedAtomicIndexGroups = [];
                $n1 = 0;
                foreach ($map['DerivedAtomicIndexGroups'] as $item1) {
                    $model->derivedAtomicIndexGroups[$n1] = derivedAtomicIndexGroups::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
