<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeExpressSyncsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeExpressSyncsResponseBody\expressSyncs\expressSync;

class expressSyncs extends Model
{
    /**
     * @var expressSync[]
     */
    public $expressSync;
    protected $_name = [
        'expressSync' => 'ExpressSync',
    ];

    public function validate()
    {
        if (\is_array($this->expressSync)) {
            Model::validateArray($this->expressSync);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expressSync) {
            if (\is_array($this->expressSync)) {
                $res['ExpressSync'] = [];
                $n1 = 0;
                foreach ($this->expressSync as $item1) {
                    $res['ExpressSync'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['ExpressSync'])) {
            if (!empty($map['ExpressSync'])) {
                $model->expressSync = [];
                $n1 = 0;
                foreach ($map['ExpressSync'] as $item1) {
                    $model->expressSync[$n1] = expressSync::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
