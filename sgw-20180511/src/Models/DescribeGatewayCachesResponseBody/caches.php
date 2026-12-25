<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayCachesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayCachesResponseBody\caches\cache;

class caches extends Model
{
    /**
     * @var cache[]
     */
    public $cache;
    protected $_name = [
        'cache' => 'Cache',
    ];

    public function validate()
    {
        if (\is_array($this->cache)) {
            Model::validateArray($this->cache);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cache) {
            if (\is_array($this->cache)) {
                $res['Cache'] = [];
                $n1 = 0;
                foreach ($this->cache as $item1) {
                    $res['Cache'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Cache'])) {
            if (!empty($map['Cache'])) {
                $model->cache = [];
                $n1 = 0;
                foreach ($map['Cache'] as $item1) {
                    $model->cache[$n1] = cache::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
