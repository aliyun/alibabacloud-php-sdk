<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsResponseBody\sitePairs\sitePair;

class sitePairs extends Model
{
    /**
     * @var sitePair[]
     */
    public $sitePair;
    protected $_name = [
        'sitePair' => 'SitePair',
    ];

    public function validate()
    {
        if (\is_array($this->sitePair)) {
            Model::validateArray($this->sitePair);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->sitePair) {
            if (\is_array($this->sitePair)) {
                $res['SitePair'] = [];
                $n1 = 0;
                foreach ($this->sitePair as $item1) {
                    $res['SitePair'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['SitePair'])) {
            if (!empty($map['SitePair'])) {
                $model->sitePair = [];
                $n1 = 0;
                foreach ($map['SitePair'] as $item1) {
                    $model->sitePair[$n1] = sitePair::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
