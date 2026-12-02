<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairsResponseBody\sitePairs\sitePair;

class sitePairs extends Model
{
    /**
     * @var sitePair[]
     */
    public $sitePair;
    protected $_name = [
        'sitePair' => 'sitePair',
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
                $res['sitePair'] = [];
                $n1 = 0;
                foreach ($this->sitePair as $item1) {
                    $res['sitePair'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['sitePair'])) {
            if (!empty($map['sitePair'])) {
                $model->sitePair = [];
                $n1 = 0;
                foreach ($map['sitePair'] as $item1) {
                    $model->sitePair[$n1] = sitePair::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
