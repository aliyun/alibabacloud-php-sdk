<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayFileSharesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayFileSharesResponseBody\fileShares\fileShare;

class fileShares extends Model
{
    /**
     * @var fileShare[]
     */
    public $fileShare;
    protected $_name = [
        'fileShare' => 'FileShare',
    ];

    public function validate()
    {
        if (\is_array($this->fileShare)) {
            Model::validateArray($this->fileShare);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileShare) {
            if (\is_array($this->fileShare)) {
                $res['FileShare'] = [];
                $n1 = 0;
                foreach ($this->fileShare as $item1) {
                    $res['FileShare'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['FileShare'])) {
            if (!empty($map['FileShare'])) {
                $model->fileShare = [];
                $n1 = 0;
                foreach ($map['FileShare'] as $item1) {
                    $model->fileShare[$n1] = fileShare::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
