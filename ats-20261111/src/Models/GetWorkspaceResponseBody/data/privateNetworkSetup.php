<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data;

use AlibabaCloud\Dara\Model;

class privateNetworkSetup extends Model
{
    /**
     * @var string[]
     */
    public $sourceCidrs;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'sourceCidrs' => 'SourceCidrs',
        'state' => 'State',
    ];

    public function validate()
    {
        if (\is_array($this->sourceCidrs)) {
            Model::validateArray($this->sourceCidrs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->sourceCidrs) {
            if (\is_array($this->sourceCidrs)) {
                $res['SourceCidrs'] = [];
                $n1 = 0;
                foreach ($this->sourceCidrs as $item1) {
                    $res['SourceCidrs'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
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
        if (isset($map['SourceCidrs'])) {
            if (!empty($map['SourceCidrs'])) {
                $model->sourceCidrs = [];
                $n1 = 0;
                foreach ($map['SourceCidrs'] as $item1) {
                    $model->sourceCidrs[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        return $model;
    }
}
