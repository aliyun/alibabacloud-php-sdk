<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeExpressSyncSharesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeExpressSyncSharesResponseBody\shares\share;

class shares extends Model
{
    /**
     * @var share[]
     */
    public $share;
    protected $_name = [
        'share' => 'Share',
    ];

    public function validate()
    {
        if (\is_array($this->share)) {
            Model::validateArray($this->share);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->share) {
            if (\is_array($this->share)) {
                $res['Share'] = [];
                $n1 = 0;
                foreach ($this->share as $item1) {
                    $res['Share'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Share'])) {
            if (!empty($map['Share'])) {
                $model->share = [];
                $n1 = 0;
                foreach ($map['Share'] as $item1) {
                    $model->share[$n1] = share::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
